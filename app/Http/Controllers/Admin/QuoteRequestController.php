<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Audit\Audit;
use App\Http\Controllers\Controller;
use App\Models\QuoteRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

final class QuoteRequestController extends Controller
{
    public function index(Request $request): View
    {
        $status = array_key_exists((string) $request->query('status'), QuoteRequest::STATUSES) ? $request->query('status') : null;

        return view('admin.spirits.quotes-index', [
            'quotes' => QuoteRequest::with(['items', 'handler:id,name'])->when($status, fn ($q) => $q->where('status', $status))->latest()->paginate(25)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function show(QuoteRequest $quote): View
    {
        return view('admin.spirits.quotes-show', [
            'quote' => $quote->load(['items.brand', 'handler', 'lead']),
            'team' => User::where('is_active', true)->orderBy('name')->pluck('name', 'id')->all(),
        ]);
    }

    public function update(Request $request, QuoteRequest $quote): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(QuoteRequest::STATUSES))],
            'handled_by' => ['nullable', 'integer', Rule::exists(User::class, 'id')->where('is_active', true)],
            'cases' => ['nullable', 'array'],
            'cases.*' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ]);

        $quote->fill(['status' => $data['status'], 'handled_by' => $data['handled_by'] ?? null]);
        Audit::save('spirits', $quote, "Updated quote request {$quote->reference}");
        foreach ($quote->items as $item) {
            if (array_key_exists($item->id, $data['cases'] ?? [])) {
                $item->update(['cases' => $data['cases'][$item->id]]);
            }
        }

        $leadStatus = match ($data['status']) {
            'won' => 'converted', 'lost' => 'rejected', 'closed' => 'closed', 'new' => null, default => 'in_progress',
        };
        if ($leadStatus && $quote->lead && $quote->lead->status !== $leadStatus) {
            $quote->lead->update(['status' => $leadStatus]);
        }

        return back()->with('success', "{$quote->reference} updated.");
    }
}
