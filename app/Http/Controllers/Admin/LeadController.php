<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Audit\Audit;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLeadNoteRequest;
use App\Http\Requests\Admin\UpdateLeadRequest;
use App\Leads\LeadAccess;
use App\Mail\EmailTemplates;
use App\Mail\Mailer;
use App\Models\AuditLog;
use App\Models\EmailTemplate;
use App\Models\Lead;
use App\Models\User;
use App\Notifications\TeamAlert;
use App\Support\CsvExport;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * The unified inbox for every website form, scoped to the divisions the
 * signed in administrator handles.
 */
final class LeadController extends Controller
{
    private const PER_PAGE = 25;

    private const REPLY_TEMPLATE = 'customer_reply';

    public function index(Request $request): View
    {
        $user = $request->user();
        $leads = $this->filtered($request)->with('assignee:id,name')->latest()->paginate(self::PER_PAGE)->withQueryString();

        return view('admin.leads.index', [
            'leads' => $leads,
            'filters' => $request->only(['q', 'division', 'category', 'status', 'assigned', 'from', 'to']),
            'divisions' => collect(Lead::DIVISIONS)->only(LeadAccess::divisions($user))->all(),
            'counts' => LeadAccess::scope(Lead::query(), $user)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'team' => $this->team(),
        ]);
    }

    public function show(Request $request, Lead $lead): View
    {
        abort_unless(LeadAccess::canSee($request->user(), $lead), 404);

        return view('admin.leads.show', [
            'lead' => $lead->load(['notes.author:id,name', 'assignee:id,name', 'subjectRecord']),
            'team' => $this->team(),
            'history' => AuditLog::where('auditable_type', $lead->getMorphClass())->where('auditable_id', $lead->id)->latest('created_at')->limit(20)->get(),
        ]);
    }

    public function update(UpdateLeadRequest $request, Lead $lead): RedirectResponse
    {
        abort_unless(LeadAccess::canSee($request->user(), $lead), 404);
        $data = $request->validated();

        $previousAssignee = $lead->assigned_to ? (int) $lead->assigned_to : null;

        DB::transaction(function () use ($lead, $data, $request): void {
            $from = $lead->status;
            $lead->fill(['status' => $data['status'], 'assigned_to' => $data['assigned_to'] ?? null]);
            if ($from === 'new' && $data['status'] !== 'new') {
                $lead->first_contacted_at ??= now();
            }
            $lead->closed_at = in_array($data['status'], ['converted', 'rejected', 'closed'], true) ? ($lead->closed_at ?? now()) : null;

            Audit::save('leads', $lead, "Updated {$lead->reference}");

            if ($from !== $data['status'] || filled($data['note'] ?? null)) {
                $lead->notes()->create([
                    'user_id' => $request->user()->id,
                    'kind' => 'status',
                    'body' => trim(($from !== $data['status'] ? 'Status changed from '.Lead::STATUSES[$from].' to '.Lead::STATUSES[$data['status']].'. ' : '').($data['note'] ?? '')),
                ]);
            }
        });

        $this->tellNewAssignee($request->user(), $lead, $previousAssignee);

        return back()->with('success', "{$lead->reference} updated.");
    }

    public function storeNote(StoreLeadNoteRequest $request, Lead $lead): RedirectResponse
    {
        abort_unless(LeadAccess::canSee($request->user(), $lead), 404);

        $note = $lead->notes()->create([...$request->validated(), 'user_id' => $request->user()->id]);
        Audit::record('noted', 'leads', $lead, "Added a note to {$lead->reference}", new: ['kind' => $note->kind]);

        return back()->with('success', 'Note added.');
    }

    /** Lets someone know in the dashboard when a colleague hands them an enquiry. */
    private function tellNewAssignee(User $by, Lead $lead, ?int $previous): void
    {
        $now = (int) $lead->assigned_to;
        $assignee = $now && $now !== (int) $previous && $now !== $by->id
            ? User::where('is_active', true)->find($now)
            : null;

        $assignee?->notify(new TeamAlert(
            title: 'Assigned to you',
            body: "{$lead->reference}: {$by->name} passed this enquiry to you.",
            route: 'admin.leads.show',
            recordId: $lead->id,
            kind: 'lead_assigned',
        ));
    }

    /** Takes an enquiry on, so the team can see who is handling it. */
    public function assignToMe(Request $request, Lead $lead): RedirectResponse
    {
        abort_unless(LeadAccess::canSee($request->user(), $lead), 404);
        if ($lead->assigned_to === $request->user()->id) {
            return back()->with('status', "{$lead->reference} is already assigned to you.");
        }

        $lead->assigned_to = $request->user()->id;
        Audit::save('leads', $lead, "Took on {$lead->reference}");

        return back()->with('success', "{$lead->reference} is now assigned to you.");
    }

    /**
     * Emails the customer from the no reply address, with replies going to
     * the support inbox. The email is kept in the enquiry history.
     */
    public function reply(Request $request, Mailer $mailer, Lead $lead): RedirectResponse
    {
        abort_unless(LeadAccess::canSee($request->user(), $lead), 404);
        abort_unless(filter_var($lead->email, FILTER_VALIDATE_EMAIL), 422, 'This enquiry has no email address.');
        $data = $request->validate([
            'reply_subject' => ['required', 'string', 'max:200'],
            'reply' => ['required', 'string', 'max:5000'],
        ], [], ['reply_subject' => 'subject', 'reply' => 'message']);

        if (! EmailTemplate::where('key', self::REPLY_TEMPLATE)->exists()) {
            EmailTemplates::sync();
        }
        $log = $mailer->send(self::REPLY_TEMPLATE, $lead->email, [
            'reference' => $lead->reference, 'name' => $lead->name,
            'reply_subject' => trim($data['reply_subject']), 'reply' => trim($data['reply']),
        ]);
        if (! $log || $log->status === 'failed') {
            return back()->withInput()->with('error', $log
                ? 'The email could not be sent. Check the email settings, then try again.'
                : 'The reply email is switched off. Turn on "Reply to an enquiry" under Emails, Templates.');
        }

        DB::transaction(function () use ($lead, $data, $request): void {
            $lead->notes()->create([
                'user_id' => $request->user()->id,
                'kind' => 'email',
                'body' => "Emailed {$lead->email}: ".trim($data['reply_subject'])."\n\n".trim($data['reply']),
            ]);
            if ($lead->status === 'new') {
                $lead->status = 'contacted';
                $lead->first_contacted_at ??= now();
            }
            $lead->assigned_to ??= $request->user()->id;
            Audit::save('leads', $lead, "Emailed the customer about {$lead->reference}");
        });

        return back()->with('success', "Reply sent to {$lead->email}.");
    }

    public function export(Request $request): StreamedResponse
    {
        abort_unless($request->user()->can('leads.export'), 403);
        Audit::record('exported', 'leads', null, 'Exported enquiries', context: $request->only(['q', 'division', 'category', 'status', 'from', 'to']));

        $tz = config('jpos.admin.timezone');
        $rows = $this->filtered($request)->with('assignee:id,name')->latest()->lazy(500)
            ->map(fn (Lead $lead): array => [
                $lead->reference, $lead->created_at->timezone($tz)->format('Y-m-d H:i'), $lead->divisionLabel(), $lead->categoryLabel(),
                Lead::STATUSES[$lead->status] ?? $lead->status, $lead->name, $lead->company, $lead->email, $lead->phone,
                $lead->subject, $lead->message, $lead->assignee?->name, $lead->source_page,
            ]);

        return CsvExport::download('jpos-enquiries-'.now($tz)->format('Y-m-d').'.csv', [
            'Reference', 'Received', 'Division', 'Type', 'Status', 'Name', 'Company', 'Email', 'Phone', 'Subject', 'Message', 'Assigned to', 'Page',
        ], $rows);
    }

    private function filtered(Request $request): Builder
    {
        $query = LeadAccess::scope(Lead::query(), $request->user());
        $tz = config('jpos.admin.timezone');

        if (filled($search = trim((string) $request->query('q')))) {
            $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $search).'%';
            $query->where(fn (Builder $q) => $q->where('reference', 'like', $like)->orWhere('name', 'like', $like)
                ->orWhere('email', 'like', $like)->orWhere('phone', 'like', $like)->orWhere('company', 'like', $like)->orWhere('subject', 'like', $like));
        }
        foreach (['division' => Lead::DIVISIONS, 'category' => Lead::CATEGORIES, 'status' => Lead::STATUSES] as $field => $allowed) {
            if (array_key_exists((string) $request->query($field), $allowed)) {
                $query->where($field, $request->query($field));
            }
        }
        if ($request->query('assigned') === 'me') {
            $query->where('assigned_to', $request->user()->id);
        } elseif ($request->query('assigned') === 'none') {
            $query->whereNull('assigned_to');
        }
        foreach (['from' => '>=', 'to' => '<='] as $field => $operator) {
            $value = (string) $request->query($field);
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                $date = CarbonImmutable::createFromFormat('Y-m-d', $value, $tz);
                $query->where('created_at', $operator, ($field === 'from' ? $date->startOfDay() : $date->endOfDay())->utc());
            }
        }

        return $query;
    }

    /** @return array<int, string> */
    private function team(): array
    {
        return User::where('is_active', true)->orderBy('name')->pluck('name', 'id')->all();
    }
}
