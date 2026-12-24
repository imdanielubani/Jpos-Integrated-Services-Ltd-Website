<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Audit\Audit;
use App\Http\Controllers\Controller;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * The signed in administrator's own details, password, two step sign in
 * and devices. The page asks for the password again before showing them.
 */
final class AccountController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        return view('admin.account.edit', [
            'user' => $user,
            'sessions' => $this->sessions($request),
            'pendingTwoFactor' => $user->two_factor_secret && ! $user->two_factor_confirmed_at,
            'recoveryCodes' => $user->two_factor_secret ? $user->recoveryCodes() : [],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'job_title' => ['nullable', 'string', 'max:120'],
        ]);
        $user = $request->user()->fill($data);
        Audit::save('users', $user, 'Updated their own profile');

        return back()->with('success', 'Profile saved.');
    }

    /** Ends every other session of this administrator. */
    public function signOutOthers(Request $request): RedirectResponse
    {
        if (config('session.driver') !== 'database') {
            return back()->with('error', 'Signing out other devices needs the database session driver.');
        }
        $count = DB::table(config('session.table', 'sessions'))
            ->where('user_id', $request->user()->id)
            ->where('id', '!=', $request->session()->getId())
            ->delete();
        $request->user()->forceFill(['remember_token' => null])->save();
        Audit::record('signed_out_others', 'users', $request->user(), "Signed out {$count} other ".str('device')->plural($count));

        return back()->with('success', $count ? "Signed out of {$count} other ".str('device')->plural($count).'.' : 'There were no other devices signed in.');
    }

    /** @return list<array{agent: string, ip: ?string, last_active: CarbonImmutable, current: bool}> */
    private function sessions(Request $request): array
    {
        if (config('session.driver') !== 'database') {
            return [];
        }

        return DB::table(config('session.table', 'sessions'))
            ->where('user_id', $request->user()->id)->orderByDesc('last_activity')->limit(20)->get()
            ->map(fn (object $s): array => [
                'agent' => self::describe((string) $s->user_agent),
                'ip' => $s->ip_address,
                'last_active' => CarbonImmutable::createFromTimestamp($s->last_activity),
                'current' => $s->id === $request->session()->getId(),
            ])->all();
    }

    /** A short readable name for a browser, without storing anything new. */
    private static function describe(string $agent): string
    {
        $browser = match (true) {
            str_contains($agent, 'Edg/') => 'Edge',
            str_contains($agent, 'Chrome/') => 'Chrome',
            str_contains($agent, 'Firefox/') => 'Firefox',
            str_contains($agent, 'Safari/') => 'Safari',
            default => 'Browser',
        };
        $system = match (true) {
            str_contains($agent, 'Windows') => 'Windows',
            str_contains($agent, 'iPhone') || str_contains($agent, 'iPad') => 'iOS',
            str_contains($agent, 'Android') => 'Android',
            str_contains($agent, 'Mac OS') => 'macOS',
            str_contains($agent, 'Linux') => 'Linux',
            default => 'unknown system',
        };

        return "{$browser} on {$system}";
    }
}
