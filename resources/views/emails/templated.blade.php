{{-- Shared email layout. Colours are inline because most mail apps ignore stylesheets. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>{{ $email->subject() }}</title>
</head>
<body style="margin:0;padding:0;background:#f6f2ea;font-family:Helvetica,Arial,sans-serif;color:#12171c;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f6f2ea;padding:24px 12px;">
        <tr><td align="center">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:16px;overflow:hidden;">
                <tr><td style="background:#12171c;padding:22px 28px;color:#c9a25a;font-family:Georgia,serif;font-size:20px;letter-spacing:2px;">{{ config('jpos.short_name') ?: config('jpos.name') }}</td></tr>
                <tr><td style="padding:28px;">
                    <h1 style="margin:0 0 16px;font-family:Georgia,serif;font-size:24px;line-height:1.25;font-weight:500;">{{ $email->heading() }}</h1>
                    @if ($email->intro() !== '')<p style="margin:0 0 14px;font-size:15px;line-height:1.6;">{{ $email->intro() }}</p>@endif
                    @foreach ($email->blocks() as $block)
                        @if ($block['type'] === 'list')
                            <ul style="margin:0 0 14px;padding-left:20px;font-size:15px;line-height:1.6;">@foreach ($block['html'] as $item)<li>{{ $item }}</li>@endforeach</ul>
                        @elseif ($block['type'] === 'h2')
                            <h2 style="margin:20px 0 8px;font-size:16px;">{{ $block['html'] }}</h2>
                        @else
                            <p style="margin:0 0 14px;font-size:15px;line-height:1.6;">{{ $block['html'] }}</p>
                        @endif
                    @endforeach
                    @if ($email->buttonUrl())
                        <p style="margin:24px 0 8px;"><a href="{{ $email->buttonUrl() }}" style="display:inline-block;background:#12171c;color:#f6f2ea;text-decoration:none;padding:12px 22px;border-radius:999px;font-size:14px;font-weight:600;">{{ $email->template->button_label }}</a></p>
                    @endif
                </td></tr>
                @if ($email->footer() !== '')
                    <tr><td style="padding:18px 28px;border-top:1px solid #ebe7de;font-size:12px;line-height:1.5;color:#5b6168;">{{ $email->footer() }}</td></tr>
                @endif
            </table>
            <p style="margin:16px 0 0;font-size:12px;color:#5b6168;">{{ config('jpos.name') }}@if (config('jpos.contact.city')) · {{ config('jpos.contact.city') }}@endif</p>
        </td></tr>
    </table>
</body>
</html>
