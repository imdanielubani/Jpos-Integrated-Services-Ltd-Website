<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * When JPOS_REQUIRE_TWO_FACTOR is on, administrators without two step
 * sign in can only reach their account page until they turn it on.
 */
final class RequireTwoFactor
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (config('jpos.admin.require_two_factor') && $user && ! $user->two_factor_confirmed_at
            && ! $request->routeIs('admin.account.*')) {
            return redirect()->route('admin.account.edit')
                ->with('error', 'Turn on two step sign in to keep using the dashboard.');
        }

        return $next($request);
    }
}
