<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Support\AgeGate;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sends visitors to the age check before any spirits page is shown.
 */
final class EnsureAgeVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        if (AgeGate::passed($request)) {
            return $next($request);
        }

        return redirect()->route('spirits.age', ['redirect' => $request->getRequestUri()]);
    }
}
