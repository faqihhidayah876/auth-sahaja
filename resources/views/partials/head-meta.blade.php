<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="description" content="SAHAJA ID — Identity Provider & OAuth2/SSO Server terpusat untuk seluruh ekosistem SAHAJA Suite.">
<meta property="og:site_name" content="SAHAJA ID">
<meta property="og:type" content="website">
<meta property="og:title" content="@yield('title', 'SAHAJA ID — Precision Identity Console')">
<meta property="og:description" content="Satu identitas permanen username@sahaja-ai.my.id untuk seluruh ekosistem SAHAJA Suite via OAuth2 + PKCE.">
<meta property="og:image" content="{{ asset('images/sahaja-id-logo.png') }}">
<meta name="twitter:card" content="summary">
<meta name="twitter:image" content="{{ asset('images/sahaja-id-logo.png') }}">
<link rel="icon" type="image/png" href="{{ asset('images/sahaja-id-logo.png') }}">
<link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
<script>
    (function () {
        var stored = localStorage.getItem('sahaja_id_dark');
        if (stored === null || stored === 'true') {
            document.documentElement.classList.add('dark');
        }
    })();
</script>
@vite(['resources/css/app.css', 'resources/js/app.js'])

