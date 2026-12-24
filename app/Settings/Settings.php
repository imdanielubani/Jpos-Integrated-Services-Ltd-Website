<?php

declare(strict_types=1);

namespace App\Settings;

use App\Models\Setting;
use App\Models\SettingRevision;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;
use Throwable;

/**
 * Website settings saved from the dashboard. On every request the saved
 * values are laid over config('jpos.*'), so every page, email and link that
 * reads a company detail shows the current value.
 */
final class Settings
{
    private const CACHE_KEY = 'settings.v1';

    /** @return array<string, mixed> */
    public function all(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, fn (): array => Setting::query()->pluck('value', 'key')->all());
    }

    /** Apply saved settings to the running configuration. */
    public function apply(): void
    {
        try {
            if (! Schema::hasTable('settings')) {
                return;
            }
            $saved = $this->all();
        } catch (Throwable) {
            // Before the database is ready the built in defaults stay in place.
            return;
        }

        foreach ($saved as $key => $value) {
            // A field left blank in the dashboard keeps the value from .env.
            if (SettingsRegistry::isAllowed($key) && $value !== null && $value !== '') {
                config(["jpos.{$key}" => $value]);
            }
        }
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return config("jpos.{$key}", $default);
    }

    /**
     * Save a group of settings and keep a revision of the result.
     *
     * @param  array<string, mixed>  $values
     */
    public function save(string $group, array $values, ?User $user = null, ?string $label = null): void
    {
        foreach (array_keys($values) as $key) {
            if (! SettingsRegistry::isAllowed($key)) {
                throw new InvalidArgumentException("The setting [{$key}] cannot be changed.");
            }
        }

        DB::transaction(function () use ($group, $values, $user, $label): void {
            foreach ($values as $key => $value) {
                Setting::updateOrCreate(['key' => $key], ['value' => $value === '' ? null : $value]);
            }

            SettingRevision::create(['group' => $group, 'values' => $values, 'label' => $label, 'user_id' => $user?->id]);
        });

        $this->flush();

        // Reload so blank fields fall back to .env, exactly as on the next request.
        $this->apply();
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
