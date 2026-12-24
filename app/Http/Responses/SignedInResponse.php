<?php

declare(strict_types=1);

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Contracts\TwoFactorLoginResponse;
use Laravel\Fortify\Fortify;

/** After signing in, with or without two step sign in: go on, with a welcome toast. */
final class SignedInResponse implements LoginResponse, TwoFactorLoginResponse
{
    /** @param Request $request */
    public function toResponse($request): JsonResponse|RedirectResponse
    {
        if ($request->wantsJson()) {
            return new JsonResponse(['two_factor' => false]);
        }

        $name = (string) $request->user()?->name;
        $role = $request->user()?->getRoleNames()->first();
        // A name that is just the role is used whole; otherwise the first name.
        $greet = $name === $role ? $name : Str::before(trim($name), ' ');

        return redirect()->intended(Fortify::redirects('login'))
            ->with('success', $greet !== '' ? "Welcome back, {$greet}." : 'Welcome back.');
    }
}
