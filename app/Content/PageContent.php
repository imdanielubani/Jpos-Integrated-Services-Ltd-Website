<?php

declare(strict_types=1);

namespace App\Content;

use App\Media\PhotoInput;
use App\Models\PageSection;
use App\Support\Seo;
use Illuminate\Support\Facades\Auth;

/**
 * Editable wording, pictures and video for every public page, defined in
 * resources/data/pages.php. Published changes are cached; a signed in
 * editor previewing a page sees saved drafts instead. Anything left empty
 * falls back to the default, so a page is never left blank.
 */
final class PageContent
{
    /** Session flag set while an editor previews unpublished page changes. */
    public const SESSION_PREVIEW = 'jpos.page_preview';

    /** @var array<string, array<string, mixed>>|null */
    private static ?array $definitions = null;

    /** @return array<string, array<string, mixed>> */
    public static function pages(): array
    {
        if (self::$definitions === null) {
            $pages = require resource_path('data/pages.php');
            foreach ($pages as $key => $page) {
                if (($page['seo'] ?? true) !== false) {
                    $pages[$key]['sections']['seo'] = ['label' => 'Search results', 'fields' => [
                        'title' => ['Title in search results and browser tabs (empty uses the standard title)', ''],
                        'description' => ['Description in search results (empty uses the standard description)', '', 'textarea'],
                    ]];
                }
            }
            self::$definitions = $pages;
        }

        return self::$definitions;
    }

    /** @return array<string, mixed>|null */
    public static function page(string $page): ?array
    {
        return self::pages()[$page] ?? null;
    }

    /** @return array<string, array{0: string, 1: mixed, 2?: string}> */
    public static function fields(string $page, string $section): array
    {
        return self::pages()[$page]['sections'][$section]['fields'] ?? [];
    }

    /**
     * Every section of a page with its text, published or (while previewing) drafted.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function for(string $page): array
    {
        if (self::page($page) === null) {
            return [];
        }
        $sections = self::previewing()
            ? self::build($page, true)
            : ContentCache::remember("pages.{$page}", fn (): array => self::build($page, false));

        // Settings such as the age limit are filled in after the cache, so changing them shows at once.
        return array_map(fn (array $fields): array => array_map(self::tokens(...), $fields), $sections);
    }

    /** One section of a page. @return array<string, mixed> */
    public static function section(string $page, string $section): array
    {
        return self::for($page)[$section] ?? array_map(self::tokens(...), self::defaults($page, $section));
    }

    /**
     * The search title and description set for the page at this route, over
     * the standard ones. Empty fields keep the standard text.
     */
    public static function applySeo(Seo $seo, ?string $route): Seo
    {
        $page = collect(self::pages())->search(fn (array $definition): bool => $definition['route'] === $route && isset($definition['sections']['seo']));
        if ($page === false) {
            return $seo;
        }
        $custom = self::section((string) $page, 'seo');
        $title = trim((string) ($custom['title'] ?? ''));
        $description = trim((string) ($custom['description'] ?? ''));
        if ($title === '' && $description === '') {
            return $seo;
        }

        return new Seo(
            title: $title ?: $seo->title,
            description: $description ?: $seo->description,
            canonical: $seo->canonical, image: $seo->image, type: $seo->type, index: $seo->index, schema: $seo->schema,
        );
    }

    /** True while a signed in editor previews unpublished changes. */
    public static function previewing(): bool
    {
        return request()->hasSession()
            && (bool) session(self::SESSION_PREVIEW)
            && (bool) Auth::user()?->can('content.manage');
    }

    /** Creates any section missing from the database, keeping existing ones. */
    public static function sync(string $page): void
    {
        $order = 0;
        foreach (self::page($page)['sections'] ?? [] as $key => $section) {
            $order++;
            PageSection::firstOrCreate(['page' => $page, 'key' => $key], [
                'label' => $section['label'], 'content' => [], 'sort_order' => $order, 'is_enabled' => true,
            ]);
        }
    }

    /** @return array<string, mixed> */
    public static function defaults(string $page, string $section): array
    {
        $values = [];
        foreach (self::fields($page, $section) as $name => $field) {
            if (($field[2] ?? 'text') !== 'group') {
                $values[$name] = $field[1];
            }
        }

        return $values;
    }

    /**
     * Saved values merged over the defaults: empty text, a missing picture
     * or a picture that no longer exists keeps the default.
     *
     * @param  array<string, mixed>  $saved
     * @return array<string, mixed>
     */
    public static function merge(string $page, string $section, array $saved): array
    {
        $values = [];
        foreach (self::fields($page, $section) as $name => $field) {
            $type = $field[2] ?? 'text';
            if ($type === 'group') {
                continue;
            }
            $value = $saved[$name] ?? null;
            $values[$name] = match ($type) {
                'image' => is_array($value) && filled($value['src'] ?? null) && PhotoInput::exists((string) $value['src'])
                    ? ['src' => (string) $value['src'], 'alt' => filled($value['alt'] ?? null) || $value['src'] !== $field[1]['src'] ? (string) ($value['alt'] ?? '') : $field[1]['alt']]
                    : $field[1],
                // A video may be switched off on purpose, so an empty string is kept.
                'video' => is_string($value) ? $value : $field[1],
                default => is_string($value) && trim($value) !== '' ? trim($value) : $field[1],
            };
        }

        return $values;
    }

    /** @return array<string, array<string, mixed>> */
    private static function build(string $page, bool $drafts): array
    {
        $rows = PageSection::where('page', $page)->get()->keyBy('key');
        $sections = [];
        foreach (array_keys(self::page($page)['sections']) as $key) {
            $row = $rows->get($key);
            $saved = ($drafts ? ($row?->draft ?? $row?->content) : $row?->content) ?? [];
            $sections[$key] = self::merge($page, $key, $saved);
        }

        return $sections;
    }

    public static function tokens(mixed $value): mixed
    {
        if (! is_string($value)) {
            return $value;
        }

        return strtr($value, [
            '{min_age}' => (string) config('jpos.spirits.minimum_age'),
            '{partner}' => (string) config('jpos.spirits.partner'),
        ]);
    }
}
