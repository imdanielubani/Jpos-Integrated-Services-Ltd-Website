<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Audit\Audit;
use App\Http\Controllers\Controller;
use App\Models\EmailLog;
use App\Models\EmailTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Delivery log and queue health. Email bodies are never stored, only who, what and when. */
final class EmailLogController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'status' => ['nullable', Rule::in(array_keys(EmailLog::STATUSES))],
            'template' => ['nullable', 'string', 'max:60'],
            'q' => ['nullable', 'string', 'max:190'],
        ]);

        return view('admin.emails.logs', [
            'logs' => EmailLog::query()
                ->when($data['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
                ->when($data['template'] ?? null, fn ($q, $t) => $q->where('template_key', $t))
                ->when($data['q'] ?? null, fn ($q, $term) => $q->where('recipient', 'like', '%'.addcslashes($term, '%_\\').'%'))
                ->latest('id')->paginate(40)->withQueryString(),
            'templates' => EmailTemplate::orderBy('name')->pluck('name', 'key'),
            'filters' => $data,
            'queue' => [
                'driver' => config('queue.default'),
                'waiting' => config('queue.default') === 'database' ? DB::table('jobs')->count() : null,
                'failed' => DB::table('failed_jobs')->count(),
                'oldest' => config('queue.default') === 'database' ? DB::table('jobs')->min('created_at') : null,
            ],
        ]);
    }

    public function retry(Request $request): RedirectResponse
    {
        abort_unless($request->user()->can('emails.manage'), 403);
        Artisan::call('queue:retry', ['id' => ['all']]);
        Audit::record('retried', 'emails', null, 'Retried every failed queued job');

        return back()->with('success', 'Failed emails are queued again.');
    }
}
