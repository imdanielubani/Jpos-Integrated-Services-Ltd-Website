<?php

declare(strict_types=1);

namespace App\Audit;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Str;

/**
 * Writes the audit trail. Passwords, tokens, two factor secrets and other
 * sensitive values are replaced before anything is stored.
 */
final class Audit
{
    private const REDACTED = '[hidden]';

    /** Field names that must never be stored, matched anywhere in a key. */
    private const SENSITIVE = ['password', 'secret', 'token', 'recovery', 'api_key', 'apikey', 'private_key', 'card', 'cvv'];

    /** Fields that change on every save and say nothing useful. */
    private const IGNORED = ['updated_at', 'created_at', 'remember_token'];

    /**
     * @param  array<string, mixed>|null  $old
     * @param  array<string, mixed>|null  $new
     * @param  array<string, mixed>  $context
     */
    public static function record(
        string $action,
        string $module,
        ?Model $subject = null,
        ?string $description = null,
        ?array $old = null,
        ?array $new = null,
        array $context = [],
        ?User $user = null,
    ): AuditLog {
        $user ??= Auth::user();

        return AuditLog::create([
            'user_id' => $user?->getKey(),
            'user_name' => $user?->name,
            'action' => $action,
            'module' => $module,
            'auditable_type' => $subject?->getMorphClass(),
            'auditable_id' => $subject?->getKey(),
            'description' => $description !== null ? Str::limit($description, 297) : null,
            'old_values' => $old !== null ? self::clean($old) : null,
            'new_values' => $new !== null ? self::clean($new) : null,
            'context' => $context !== [] ? self::clean($context) : null,
            'ip_address' => Request::ip(),
            'user_agent' => Str::limit((string) Request::userAgent(), 297),
        ]);
    }

    /**
     * Save a model and record what changed, before and after. A new model is
     * recorded as created. Nothing is recorded when nothing changed.
     */
    public static function save(string $module, Model $subject, ?string $description = null): ?AuditLog
    {
        $creating = ! $subject->exists;
        $dirty = Arr::except($subject->getDirty(), self::IGNORED);
        $before = collect($dirty)->mapWithKeys(fn ($value, string $key): array => [$key => $subject->getOriginal($key)])->all();

        $subject->save();

        if ($creating) {
            return self::record('created', $module, $subject, $description, null, $subject->attributesToArray());
        }

        if ($dirty === []) {
            return null;
        }

        $after = collect($dirty)->mapWithKeys(fn ($value, string $key): array => [$key => $subject->getAttribute($key)])->all();

        return self::record('updated', $module, $subject, $description, $before, $after);
    }

    /**
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    public static function clean(array $values): array
    {
        $clean = [];
        foreach (Arr::except($values, self::IGNORED) as $key => $value) {
            if (self::isSensitive((string) $key)) {
                $clean[$key] = self::REDACTED;
            } elseif (is_array($value)) {
                $clean[$key] = self::clean($value);
            } elseif (is_string($value)) {
                $clean[$key] = Str::limit($value, 2000);
            } elseif ($value instanceof \DateTimeInterface) {
                $clean[$key] = $value->format(DATE_ATOM);
            } else {
                $clean[$key] = $value;
            }
        }

        return $clean;
    }

    private static function isSensitive(string $key): bool
    {
        return Str::contains(Str::lower($key), self::SENSITIVE);
    }
}
