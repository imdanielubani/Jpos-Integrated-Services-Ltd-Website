<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Support\CsvExport;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Read only view of the audit trail. Entries cannot be edited or deleted. */
final class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.audit.index', [
            'logs' => $this->query($request)->with('user:id,name')->latest('id')->paginate(40)->withQueryString(),
            'modules' => AuditLog::distinct()->orderBy('module')->pluck('module'),
            'actions' => AuditLog::distinct()->orderBy('action')->pluck('action'),
            'filters' => $request->only(['module', 'action', 'q', 'from', 'to']),
        ]);
    }

    public function show(AuditLog $log): View
    {
        return view('admin.audit.show', ['log' => $log->load('user:id,name')]);
    }

    public function export(Request $request): StreamedResponse
    {
        $tz = config('jpos.admin.timezone');
        $rows = $this->query($request)->latest('id')->limit(10000)->cursor()->map(fn (AuditLog $log): array => [
            $log->created_at->timezone($tz)->format('Y-m-d H:i:s'), $log->user_name ?? 'System', $log->module, $log->action,
            $log->description, $log->ip_address, json_encode($log->old_values), json_encode($log->new_values),
        ]);

        return CsvExport::download('audit-log-'.now()->format('Y-m-d').'.csv', ['When', 'Who', 'Module', 'Action', 'Description', 'IP address', 'Before', 'After'], $rows);
    }

    private function query(Request $request): Builder
    {
        $data = $request->validate([
            'module' => ['nullable', 'string', 'max:40'],
            'action' => ['nullable', 'string', 'max:60'],
            'q' => ['nullable', 'string', 'max:100'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $tz = config('jpos.admin.timezone');

        return AuditLog::query()
            ->when($data['module'] ?? null, fn (Builder $q, string $m) => $q->where('module', $m))
            ->when($data['action'] ?? null, fn (Builder $q, string $a) => $q->where('action', $a))
            ->when($data['q'] ?? null, fn (Builder $q, string $term) => $q->where(fn (Builder $w) => $w
                ->where('description', 'like', '%'.addcslashes($term, '%_\\').'%')
                ->orWhere('user_name', 'like', '%'.addcslashes($term, '%_\\').'%')))
            ->when($data['from'] ?? null, fn (Builder $q, string $d) => $q->where('created_at', '>=', CarbonImmutable::parse($d, $tz)->startOfDay()->utc()))
            ->when($data['to'] ?? null, fn (Builder $q, string $d) => $q->where('created_at', '<=', CarbonImmutable::parse($d, $tz)->endOfDay()->utc()));
    }
}
