<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Audit\Audit;
use App\Console\Commands\EmailBannersCommand;
use App\Http\Controllers\Controller;
use App\Mail\EmailTemplates;
use App\Mail\Mailer;
use App\Mail\RenderedEmail;
use App\Models\EmailTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

final class EmailTemplateController extends Controller
{
    public function home(Request $request): RedirectResponse
    {
        return to_route($request->user()->can('emails.manage') ? 'admin.emails.templates' : 'admin.emails.logs');
    }

    public function index(): View
    {
        EmailTemplates::sync();

        return view('admin.emails.templates', [
            'groups' => EmailTemplate::orderBy('name')->get()->groupBy('audience'),
        ]);
    }

    public function edit(EmailTemplate $template): View
    {
        return view('admin.emails.edit', ['template' => $template, 'editor' => $template->editor]);
    }

    public function update(Request $request, EmailTemplate $template): RedirectResponse
    {
        $request->merge(['is_enabled' => $request->boolean('is_enabled')]);
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:200'],
            'heading' => ['required', 'string', 'max:200'],
            'intro' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string', 'max:6000'],
            'button_label' => ['nullable', 'string', 'max:60'],
            'footer' => ['nullable', 'string', 'max:500'],
            'banner' => ['nullable', Rule::in(EmailBannersCommand::keys())],
            'is_enabled' => ['boolean'],
        ]);
        // Leaving the banner out keeps the one already chosen.
        $data['banner'] ??= $template->banner ?: $template->key;
        // Invitations must always go out, or nobody new could ever sign in.
        if ($template->audience === 'account') {
            $data['is_enabled'] = true;
        }
        $unknown = $this->unknownPlaceholders($template, $data);
        if ($unknown) {
            return back()->withInput()->withErrors(['body' => 'These placeholders are not available in this email: '.implode(', ', $unknown).'.']);
        }

        $template->fill([...$data, 'updated_by' => $request->user()->id]);
        Audit::save('emails', $template, "Edited the email {$template->name}");

        return back()->with('success', 'Email saved.');
    }

    /** The email as it will look, with sample values. Shown inside the editor. */
    public function preview(EmailTemplate $template): Response
    {
        return response()->view('emails.templated', ['email' => RenderedEmail::sample($template)])
            ->header('Content-Security-Policy', "default-src 'none'; img-src 'self' data:; style-src 'unsafe-inline'; frame-ancestors 'self'")
            ->header('X-Frame-Options', 'SAMEORIGIN');
    }

    public function test(Request $request, EmailTemplate $template, Mailer $mailer): RedirectResponse
    {
        $log = $mailer->send($template->key, $request->user()->email, RenderedEmail::sample($template)->values(), test: true);
        Audit::record('test_sent', 'emails', $template, "Sent a test of {$template->name} to themselves");

        return back()->with($log?->status === 'failed' ? 'error' : 'success', match ($log?->status) {
            'failed' => 'The test could not be sent: '.$log->error,
            'sent' => "Test sent to {$request->user()->email}.",
            default => "Test queued for {$request->user()->email}. It is sent when the queue worker runs.",
        });
    }

    public function restore(Request $request, EmailTemplate $template): RedirectResponse
    {
        $default = EmailTemplates::default($template->key) ?? abort(404);
        $template->fill([
            ...collect($default)->only(['subject', 'heading', 'intro', 'body', 'button_label', 'button_url', 'footer'])->all(),
            'banner' => $template->key,
            'updated_by' => $request->user()->id,
        ]);
        Audit::save('emails', $template, "Restored the standard wording of {$template->name}");

        return back()->with('success', 'Standard wording restored.');
    }

    /** @return list<string> */
    private function unknownPlaceholders(EmailTemplate $template, array $data): array
    {
        preg_match_all('/\{([a-z_]+)\}/', implode(' ', array_filter($data, 'is_string')), $found);
        $allowed = [...($template->variables ?? []), 'company', 'company_email', 'company_phone'];

        return collect($found[1])->unique()->reject(fn (string $v): bool => in_array($v, $allowed, true))
            ->map(fn (string $v): string => '{'.$v.'}')->values()->all();
    }
}
