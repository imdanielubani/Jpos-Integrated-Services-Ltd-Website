@php $tz = config('jpos.admin.timezone'); @endphp

<x-admin.layout :title="$account->business_name" section="spirits" :heading="$account->business_name" subheading="Trade account application">
    <x-slot:subnav><x-admin.spirits-nav /></x-slot:subnav>
    <a href="{{ route('admin.trade.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm text-ink/70 hover:text-ink"><x-ui.icon name="arrow-left" :size="14" /> Trade accounts</a>

    <div class="grid gap-4 lg:grid-cols-3">
        <section class="card lg:col-span-2">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <h3 class="text-lg">Application</h3>
                <x-admin.status :status="$account->status" :label="\App\Models\TradeAccount::STATUSES[$account->status]" />
            </div>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                <div><dt class="text-xs text-ink/60">Contact</dt><dd>{{ $account->contact_name }}@if ($account->details['role'] ?? null), {{ $account->details['role'] }}@endif</dd></div>
                <div><dt class="text-xs text-ink/60">Business type</dt><dd>{{ \App\Http\Requests\Spirits\TradeFormRequest::BUSINESS_TYPES[$account->business_type] ?? $account->business_type }}</dd></div>
                <div><dt class="text-xs text-ink/60">Email</dt><dd><a href="mailto:{{ $account->email }}" class="break-all underline">{{ $account->email }}</a></dd></div>
                <div><dt class="text-xs text-ink/60">Phone</dt><dd><a href="tel:{{ preg_replace('/[^\d+]/', '', $account->phone) }}" class="underline">{{ $account->phone }}</a></dd></div>
                <div><dt class="text-xs text-ink/60">City</dt><dd>{{ $account->city }}</dd></div>
                <div><dt class="text-xs text-ink/60">Registration number</dt><dd>{{ $account->registration_number ?: 'Not given' }}</dd></div>
                @if ($account->details['monthly_volume'] ?? null)<div><dt class="text-xs text-ink/60">Expected monthly volume</dt><dd>{{ $account->details['monthly_volume'] }}</dd></div>@endif
                <div><dt class="text-xs text-ink/60">Applied</dt><dd>{{ $account->created_at->timezone($tz)->format('j F Y, H:i') }}</dd></div>
            </dl>
            @if ($account->details['message'] ?? null)
                <p class="mt-5 rounded-xl bg-cream px-4 py-3 whitespace-pre-line">{{ $account->details['message'] }}</p>
            @endif
            @if ($account->lead)
                <a href="{{ route('admin.leads.show', $account->lead) }}" class="btn-light mt-5">Open the enquiry {{ $account->lead->reference }}</a>
            @endif
        </section>

        <section class="card">
            <h3 class="text-lg">Decision</h3>
            @if ($account->status === 'pending')
                <form method="POST" action="{{ route('admin.trade.decide', $account) }}" class="mt-4 space-y-4">
                    @csrf
                    <x-admin.field name="decision_note" label="Note" type="textarea" rows="3" help="Required when rejecting. Recorded with your name." />
                    <div class="grid grid-cols-2 gap-2">
                        <button type="submit" name="decision" value="approved" class="btn-primary"><x-ui.icon name="check" :size="16" /> Approve</button>
                        <button type="submit" name="decision" value="rejected" class="btn-danger">Reject</button>
                    </div>
                </form>
            @else
                <p class="mt-3">{{ \App\Models\TradeAccount::STATUSES[$account->status] }} by <span class="font-medium">{{ $account->decider?->name ?? 'a former administrator' }}</span> on {{ $account->decided_at?->timezone($tz)->format('j F Y, H:i') }}.</p>
                @if ($account->decision_note)<p class="mt-3 rounded-xl bg-cream px-4 py-3 text-sm whitespace-pre-line">{{ $account->decision_note }}</p>@endif
                <form method="POST" action="{{ route('admin.trade.reopen', $account) }}" class="mt-4">
                    @csrf
                    <button type="submit" class="btn-light w-full"><x-ui.icon name="refresh" :size="16" /> Reopen for a new decision</button>
                </form>
            @endif
        </section>
    </div>
</x-admin.layout>
