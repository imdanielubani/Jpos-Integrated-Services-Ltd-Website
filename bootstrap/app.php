<?php

use App\Http\Middleware\AdminHeaders;
use App\Http\Middleware\EnsureAdminIsActive;
use App\Http\Middleware\RequireTwoFactor;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function (): void {
            $path = config('jpos.admin.path');
            if (blank($path)) {
                return;
            }

            Route::prefix($path)
                ->name('admin.')
                ->middleware(['web', 'admin.headers', 'auth', 'admin.active', 'verified', 'admin.two_factor'])
                ->group(base_path('routes/admin.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Preference cookies read by the browser; they hold no personal data.
        $middleware->encryptCookies(except: ['jpos_age_verified', 'jpos_cookie_consent']);
        $middleware->append(SecurityHeaders::class);
        $middleware->alias([
            'admin.headers' => AdminHeaders::class,
            'admin.active' => EnsureAdminIsActive::class,
            'admin.two_factor' => RequireTwoFactor::class,
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
        ]);
        // Signed out visitors who reach a protected page go to the private sign in page.
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
