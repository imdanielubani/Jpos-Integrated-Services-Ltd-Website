{{--
    Shared email layout: logo, picture banner with an accent stripe, the message,
    a coloured footer with the company details, then small print. Styles are
    inline because most mail apps ignore stylesheets. Colours come from
    Settings → Email delivery.
--}}
@php
    $theme = new \App\Mail\EmailTheme($message ?? null);
    $page = $theme->background();
    $accent = $theme->accent();
    $footerBg = $theme->footer();
    $onAccent = \App\Mail\EmailTheme::textOn($accent);
    $onFooter = \App\Mail\EmailTheme::textOn($footerBg);
    $mutedFooter = \App\Mail\EmailTheme::mutedOn($footerBg);
    $mutedPage = \App\Mail\EmailTheme::mutedOn($page);
    $banner = $theme->banner($email->template);
    $company = config('jpos.name');
    $contact = config('jpos.contact');
    $social = array_filter((array) config('jpos.social'));
    $serif = "Georgia,'Times New Roman',serif";
    $sans = 'Helvetica,Arial,sans-serif';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>{{ $email->subject() }}</title>
    <style>
        .msg a { color: {{ $accent }}; }
        @media (max-width: 620px) {
            .pad { padding-left: 24px !important; padding-right: 24px !important; }
            .h1 { font-size: 26px !important; }
            .stack { display: block !important; width: 100% !important; text-align: left !important; padding-top: 14px !important; }
        }
    </style>
</head>
<body style="margin:0;padding:0;background:{{ $page }};font-family:{{ $sans }};color:#12171c;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:{{ $page }};">
        <tr><td align="center" style="padding:32px 12px;">
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%;max-width:600px;">

                {{-- Logo --}}
                <tr><td style="padding:0 0 22px;">
                    <a href="{{ url('/') }}" style="text-decoration:none;"><img src="{{ $theme->logo() }}" width="{{ $theme->logoOnCard() ? 176 : 140 }}" alt="{{ $company }}" style="display:block;width:{{ $theme->logoOnCard() ? 176 : 140 }}px;height:auto;border:0;"></a>
                </td></tr>

                {{-- Banner and accent stripe --}}
                @if ($banner)
                    <tr><td style="line-height:0;font-size:0;"><img src="{{ $banner }}" width="600" alt="{{ $theme->bannerAlt($email->template) }}" style="display:block;width:100%;max-width:600px;height:auto;border:0;"></td></tr>
                @endif
                <tr><td style="height:6px;line-height:6px;font-size:0;background:{{ $accent }};">&nbsp;</td></tr>

                {{-- Message --}}
                <tr><td class="pad msg" style="background:#ffffff;padding:44px 48px 40px;">
                    <h1 class="h1" style="margin:0 0 20px;font-family:{{ $serif }};font-size:30px;line-height:1.25;font-weight:normal;color:#12171c;">{{ $email->heading() }}</h1>
                    @if ($email->intro() !== '')<p style="margin:0 0 16px;font-size:16px;line-height:1.6;">{{ $email->intro() }}</p>@endif
                    @foreach ($email->blocks() as $block)
                        @if ($block['type'] === 'list')
                            <ul style="margin:0 0 16px;padding-left:20px;font-size:16px;line-height:1.6;">@foreach ($block['html'] as $item)<li style="margin:0 0 4px;">{{ $item }}</li>@endforeach</ul>
                        @elseif ($block['type'] === 'h2')
                            <h2 style="margin:24px 0 8px;font-family:{{ $serif }};font-size:19px;font-weight:normal;">{{ $block['html'] }}</h2>
                        @else
                            <p style="margin:0 0 16px;font-size:16px;line-height:1.6;">{{ $block['html'] }}</p>
                        @endif
                    @endforeach
                    @if ($email->buttonUrl())
                        <table role="presentation" cellpadding="0" cellspacing="0" style="margin:26px 0 6px;"><tr>
                            <td style="border-radius:999px;background:{{ $accent }};">
                                <a href="{{ $email->buttonUrl() }}" style="display:inline-block;padding:13px 26px;font-size:15px;font-weight:bold;color:{{ $onAccent }};text-decoration:none;border-radius:999px;">{{ $email->template->button_label }}</a>
                            </td>
                        </tr></table>
                    @endif
                    @if ($email->template->audience !== 'team')
                        <p style="margin:26px 0 0;font-size:16px;line-height:1.6;color:#5b6168;">The {{ config('jpos.short_name') ?: $company }} team</p>
                    @endif
                </td></tr>

                {{-- Company details --}}
                <tr><td class="pad" style="background:{{ $footerBg }};padding:30px 48px;">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>
                        <td class="stack" valign="top" style="font-size:13px;line-height:1.6;color:{{ $onFooter }};">
                            <strong style="font-size:14px;">{{ $company }}</strong><br>
                            {{ $contact['address'] ?: $contact['city'] }}<br>
                            @if ($contact['phone_primary']){{ $contact['phone_primary'] }}<br>@endif
                            @if ($contact['email'])<a href="mailto:{{ $contact['email'] }}" style="color:{{ $onFooter }};text-decoration:none;">{{ $contact['email'] }}</a>@endif
                        </td>
                        <td class="stack" valign="top" align="right" style="font-size:13px;line-height:1.8;">
                            <a href="{{ url('/') }}" style="color:{{ $onFooter }};text-decoration:underline;">{{ parse_url(url('/'), PHP_URL_HOST) }}</a><br>
                            @foreach ($social as $network => $link)
                                <a href="{{ $link }}" style="color:{{ $mutedFooter }};text-decoration:none;">{{ ucfirst($network) }}</a>@if (! $loop->last) <span style="color:{{ $mutedFooter }};">&middot;</span> @endif
                            @endforeach
                        </td>
                    </tr></table>
                </td></tr>

                {{-- Small print --}}
                <tr><td align="center" style="padding:22px 24px 0;font-size:12px;line-height:1.6;color:{{ $mutedPage }};">
                    @if (! empty($recipient))This email was sent to {{ $recipient }}.<br>@endif
                    @if ($email->footer() !== ''){{ $email->footer() }}<br>@endif
                    &copy; {{ now()->year }} {{ $company }}
                </td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
