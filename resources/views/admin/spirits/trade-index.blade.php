@php $tz = config('jpos.admin.timezone'); @endphp

<x-admin.layout title="Trade accounts" section="spirits" heading="Trade accounts" subheading="Businesses asking to buy from the spirits portfolio. Check the registration before approving.">
    <x-slot:subnav><x-admin.spirits-nav /></x-slot:subnav>

    <div class="mb-4 flex flex-wrap gap-2">
        @foreach (\App\Models\TradeAccount::STATUSES as $key => $label)
            <a href="{{ route('admin.trade.index', ['status' => $key]) }}" class="subtab-link bg-white" @if ($status === $key) aria-current="page" @endif>{{ $label }} <span class="ml-1.5 text-xs opacity-70">{{ $counts[$key] ?? 0 }}</span></a>
        @endforeach
    </div>

    @if ($accounts->isEmpty())
        <x-admin.empty title="Nothing {{ strtolower(\App\Models\TradeAccount::STATUSES[$status]) }}">Applications from the Open a trade account form appear here.</x-admin.empty>
    @else
        <div class="card overflow-x-auto p-3 sm:p-3">
            <table class="data-table min-w-[44rem]">
                <thead><tr><th scope="col">Business</th><th scope="col">Type</th><th scope="col">City</th><th scope="col">Registration</th><th scope="col">{{ $status === 'pending' ? 'Applied' : 'Decided' }}</th><th></th></tr></thead>
                <tbody>
                    @foreach ($accounts as $account)
                        <tr>
                            <td><span class="font-medium">{{ $account->business_name }}</span><span class="block text-xs text-ink/60">{{ $account->contact_name }}</span></td>
                            <td>{{ \App\Http\Requests\Spirits\TradeFormRequest::BUSINESS_TYPES[$account->business_type] ?? $account->business_type }}</td>
                            <td>{{ $account->city }}</td>
                            <td>{{ $account->registration_number ?: 'Not given' }}</td>
                            <td class="whitespace-nowrap text-ink/70">
                                @if ($status === 'pending')
                                    {{ $account->created_at->timezone($tz)->format('j M Y') }}
                                @else
                                    {{ $account->decided_at?->timezone($tz)->format('j M Y') }}<span class="block text-xs">{{ $account->decider?->name }}</span>
                                @endif
                            </td>
                            <td class="text-right"><a href="{{ route('admin.trade.show', $account) }}" class="btn-light">{{ $status === 'pending' ? 'Review' : 'Open' }}</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-admin.pagination :paginator="$accounts" />
    @endif
</x-admin.layout>
