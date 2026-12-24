{{-- Standalone so it still renders when the application itself has failed. --}}
<!DOCTYPE html>
<html lang="en-NG">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Something went wrong on our side. | Jpos Integrated</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #12171C; color: #F6F2EA; font-family: Georgia, 'Times New Roman', serif; padding: 24px; }
        main { max-width: 560px; }
        p.k { font: 600 12px/1.4 system-ui, sans-serif; letter-spacing: .16em; text-transform: uppercase; color: #C9A25A; }
        h1 { font-size: clamp(32px, 6vw, 52px); line-height: 1.1; margin: 16px 0; font-weight: 500; }
        p { font: 18px/1.6 system-ui, sans-serif; color: rgba(246, 242, 234, .8); }
        a { display: inline-block; margin: 16px 12px 0 0; padding: 14px 22px; background: #C9A25A; color: #12171C; font: 600 14px system-ui, sans-serif; text-decoration: none; border-radius: 4px; }
        a.o { background: transparent; color: #F6F2EA; box-shadow: inset 0 0 0 1px rgba(246, 242, 234, .3); }
    </style>
</head>
<body>
<main>
    <p class="k">Jpos Integrated Services · Error 500</p>
    <h1>Something went wrong on our side.</h1>
    <p>Please try again in a moment. If it keeps happening, reach us on WhatsApp or by phone.</p>
    <a href="https://wa.me/{{ preg_replace('/\D+/', '', (string) config('jpos.whatsapp.number', '2347078865198')) }}">WhatsApp us</a>
    <a class="o" href="tel:{{ preg_replace('/[^\d+]/', '', (string) config('jpos.contact.phone_primary', '+2347078865198')) }}">Call us</a>
</main>
</body>
</html>
