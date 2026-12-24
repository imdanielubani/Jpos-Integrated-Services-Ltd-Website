<?php

declare(strict_types=1);

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\LogoutResponse;

/** After signing out: back to the dashboard sign in page, not the public website. */
final class SignedOutResponse implements LogoutResponse
{
    /** @param Request $request */
    public function toResponse($request): JsonResponse|RedirectResponse
    {
        if ($request->wantsJson()) {
            return new JsonResponse('', 204);
        }

        return redirect()->route('login')->with('status', 'You have signed out.');
    }
}
