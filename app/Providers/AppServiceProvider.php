<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
{
    /** Maximum form submissions per visitor per minute. */
    private const FORM_SUBMISSIONS_PER_MINUTE = 8;

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('forms', fn (Request $request): Limit => Limit::perMinute(self::FORM_SUBMISSIONS_PER_MINUTE)
            ->by($request->ip() ?? 'unknown'));
    }
}
