<?php

declare(strict_types=1);

namespace App\Backups;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use ZipArchive;

/**
 * Portable backups: every table as JSON plus the uploaded media, in one
 * zip kept in private storage. Works on shared hosting without shell
 * access. Temporary tables (sessions, cache, queue) are left out.
 */
final class Backups
{
    public const FOLDER = 'backups';

    /** Tables that are rebuilt on their own and never worth restoring. */
    private const SKIP = ['sessions', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs', 'password_reset_tokens', 'migrations'];

    private const CHUNK = 500;

    private const MEDIA_DISK = 'public';

    public static function disk(): Filesystem
    {
        return Storage::disk('local');
    }

    /** Creates a backup and removes the oldest beyond the number to keep. Returns the file name. */
    public function create(): string
    {
        $name = 'jpos-backup-'.now()->format('Ymd-His').'.zip';
        self::disk()->makeDirectory(self::FOLDER);
        $path = self::disk()->path(self::FOLDER.'/'.$name);

        $zip = new ZipArchive;
        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('The backup file could not be created.');
        }

        $tables = $this->tables();
        foreach ($tables as $table) {
            $zip->addFromString("database/{$table}.json", $this->export($table));
        }
        $media = Storage::disk(self::MEDIA_DISK);
        $files = collect($media->allFiles())->reject(fn (string $f): bool => str_starts_with(basename($f), '.'));
        foreach ($files as $file) {
            $zip->addFile($media->path($file), 'media/'.$file);
        }
        $zip->addFromString('backup.json', (string) json_encode([
            'created_at' => now()->toIso8601String(),
            'app' => config('app.name'),
            'tables' => $tables,
            'media_files' => $files->count(),
        ], JSON_PRETTY_PRINT));

        if (! $zip->close()) {
            self::disk()->delete(self::FOLDER.'/'.$name);
            throw new RuntimeException('The backup file could not be written.');
        }
        $this->prune();

        return $name;
    }

    /** @return Collection<int, array{name: string, size: int, created: int}> */
    public function all(): Collection
    {
        return collect(self::disk()->files(self::FOLDER))
            ->filter(fn (string $f): bool => (bool) preg_match('/^jpos-backup-\d{8}-\d{6}\.zip$/', basename($f)))
            ->map(fn (string $f): array => ['name' => basename($f), 'size' => self::disk()->size($f), 'created' => self::disk()->lastModified($f)])
            ->sortByDesc('name')->values();
    }

    /** Resolves a backup name to its path, refusing anything that is not one of ours. */
    public function path(string $name): ?string
    {
        if (! preg_match('/^jpos-backup-\d{8}-\d{6}\.zip$/', $name) || ! self::disk()->exists(self::FOLDER.'/'.$name)) {
            return null;
        }

        return self::disk()->path(self::FOLDER.'/'.$name);
    }

    public function delete(string $name): bool
    {
        return $this->path($name) !== null && self::disk()->delete(self::FOLDER.'/'.$name);
    }

    /**
     * Replaces the database and media with the contents of a backup.
     * Every table in the backup is emptied and reloaded in one transaction.
     */
    public function restore(string $file): void
    {
        $zip = new ZipArchive;
        if ($zip->open($file) !== true || $zip->locateName('backup.json') === false) {
            throw new RuntimeException('This is not a website backup.');
        }
        $manifest = json_decode((string) $zip->getFromName('backup.json'), true);
        $tables = array_values(array_intersect($manifest['tables'] ?? [], $this->tables()));

        Schema::disableForeignKeyConstraints();
        try {
            DB::transaction(function () use ($zip, $tables): void {
                foreach ($tables as $table) {
                    $rows = json_decode((string) $zip->getFromName("database/{$table}.json"), true, flags: JSON_THROW_ON_ERROR);
                    DB::table($table)->delete();
                    foreach (array_chunk($rows, self::CHUNK) as $chunk) {
                        DB::table($table)->insert($chunk);
                    }
                }
            });
        } finally {
            Schema::enableForeignKeyConstraints();
        }

        $media = Storage::disk(self::MEDIA_DISK);
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entry = (string) $zip->getNameIndex($i);
            // Only plain relative paths inside media/ are written back.
            if (str_starts_with($entry, 'media/') && ! str_contains($entry, '..') && ! str_ends_with($entry, '/')) {
                $media->put(substr($entry, 6), (string) $zip->getFromIndex($i));
            }
        }
        $zip->close();
    }

    /** @return list<string> */
    private function tables(): array
    {
        return collect(Schema::getTableListing(schemaQualified: false))
            ->reject(fn (string $t): bool => in_array($t, self::SKIP, true) || str_starts_with($t, 'sqlite_'))
            ->sort()->values()->all();
    }

    private function export(string $table): string
    {
        $rows = [];
        $query = DB::table($table);
        $key = Schema::hasColumn($table, 'id') ? 'id' : null;
        $key
            ? $query->orderBy($key)->chunk(self::CHUNK, function ($chunk) use (&$rows): void {
                array_push($rows, ...$chunk->map(fn ($r) => (array) $r)->all());
            })
            : $rows = $query->get()->map(fn ($r) => (array) $r)->all();

        return (string) json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    }

    private function prune(): void
    {
        $keep = max(1, (int) config('jpos.backups.keep', 14));
        $this->all()->slice($keep)->each(fn (array $b) => self::disk()->delete(self::FOLDER.'/'.$b['name']));
    }
}
