<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EscolaAtiva — @yield('title', 'Autenticação')</title>
    
    <!-- PWA Meta Tags -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#2F5BD8">
    
    <!-- Apple iOS Específico -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="EscolaAtiva">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">

    <link rel="stylesheet" href="{{ asset('css/escolaativa.css') }}">
</head>
<body style="display: flex; align-items: center; justify-content: center; min-height: 100vh;">

    <!-- FUNDO ANIMADO (LIQUID GLASS) -->
    <div class="liquid-bg">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <div class="card" style="width: 100%; max-width: 420px; padding: 2.5rem; position: relative; z-index: 10;">
        <div class="text-center mb-4">
            <a href="/" class="logo" style="justify-content: center; font-size: 1.5rem; margin-bottom: 1rem;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                EscolaAtiva
            </a>
        </div>
        {{ $slot }}
    </div>

</body>
</html>