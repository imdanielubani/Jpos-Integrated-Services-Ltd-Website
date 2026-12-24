<?php

declare(strict_types=1);

namespace App\Providers;

use App\Listeners\NotifyTeamOfEnquiry;
use App\Listeners\RecordAuthenticationActivity;
use App\Listeners\SendEnquiryEmails;
use App\Settings\Settings;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
{
    /** Maximum form submissions per visitor per minute. */
    private const FORM_SUBMISSIONS_PER_MINUTE = 8;

    /** Maximum recorded WhatsApp booking taps per visitor per minute. */
    private const WHATSAPP_TAPS_PER_MINUTE = 20;

    public function register(): void
    {
        $this->app->singleton(Settings::class);
    }

    public function boot(): void
    {
        $this->app->make(Settings::class)->apply();
        Event::subscribe(RecordAuthenticationActivity::class);
        Event::subscribe(NotifyTeamOfEnquiry::class);
        Event::subscribe(SendEnquiryEmails::class);

        RateLimiter::for('forms', fn (Request $request): Limit => Limit::perMinute(self::FORM_SUBMISSIONS_PER_MINUTE)
            ->by($request->ip() ?? 'unknown'));
        RateLimiter::for('whatsapp', fn (Request $request): Limit => Limit::perMinute(self::WHATSAPP_TAPS_PER_MINUTE)
            ->by($request->ip() ?? 'unknown'));
    }
}
