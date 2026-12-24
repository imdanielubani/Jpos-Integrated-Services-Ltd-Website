<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Audit\Audit;
use App\Events\TradeAccountDecided;
use App\Http\Controllers\Controller;
use App\Models\TradeAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Trade account applications. Each decision records who made it, when,
 * and why, and is kept in the audit trail.
 */
final class TradeAccountController extends Controller
{
    public function index(Request $request): View
    {
        $status = array_key_exists((string) $request->query('status'), TradeAccount::STATUSES) ? $request->query('status') : 'pending';

        return view('admin.spirits.trade-index', [
            'accounts' => TradeAccount::with('decider:id,name')->where('status', $status)->latest()->paginate(25)->withQueryString(),
            'status' => $status,
            'counts' => TradeAccount::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function show(TradeAccount $account): View
    {
        return view('admin.spirits.trade-show', ['account' => $account->load('decider:id,name', 'lead')]);
    }

    public function decide(Request $request, TradeAccount $account): RedirectResponse
    {
        $data = $request->validate([
            'decision' => ['required', Rule::in(['approved', 'rejected'])],
            'decision_note' => ['required_if:decision,rejected', 'nullable', 'string', 'max:2000'],
        ], ['decision_note.required_if' => 'Give the reason for rejecting, so the team can explain it to the applicant.']);

        if ($account->status !== 'pending') {
            return back()->with('error', 'This application was already decided. Reopen it first to change the decision.');
        }

        DB::transaction(function () use ($account, $data, $request): void {
            $account->fill([
                'status' => $data['decision'],
                'decision_note' => $data['decision_note'] ?? null,
                'decided_by' => $request->user()->id,
                'decided_at' => now(),
            ]);
            Audit::save('spirits', $account, ucfirst($data['decision'])." the trade account for {$account->business_name}");

            if ($account->lead) {
                $account->lead->update(['status' => $data['decision'] === 'approved' ? 'converted' : 'rejected', 'closed_at' => now()]);
                $account->lead->notes()->create([
                    'user_id' => $request->user()->id,
                    'kind' => 'status',
                    'body' => 'Trade account '.$data['decision'].'.'.(filled($data['decision_note'] ?? null) ? ' '.$data['decision_note'] : ''),
                ]);
            }
        });

        TradeAccountDecided::dispatch($account);

        return back()->with('success', "Trade account {$data['decision']} for {$account->business_name}.");
    }

    public function reopen(Request $request, TradeAccount $account): RedirectResponse
    {
        $account->fill(['status' => 'pending', 'decided_by' => null, 'decided_at' => null]);
        Audit::save('spirits', $account, "Reopened the trade account for {$account->business_name}");
        $account->lead?->update(['status' => 'in_progress', 'closed_at' => null]);

        return back()->with('success', 'Application reopened for a new decision.');
    }
}
