<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EscolaAtiva — @yield('title', 'Painel')</title>
    
    <!-- PWA Meta Tags -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#2F5BD8">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">

    <!-- O TEU CSS PERSONALIZADO -->
    <link rel="stylesheet" href="{{ asset('css/escolaativa.css') }}">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <input type="hidden" id="flash-sucesso" value="{{ session('sucesso') }}">
    <input type="hidden" id="flash-erro" value="{{ session('erro') }}">

    <div id="skeleton-overlay" class="skeleton-overlay">
        <div class="skeleton-card"></div>
        <div class="skeleton-card" style="height: 300px;"></div>
        <div class="skeleton-card"></div>
    </div>

    <div class="liquid-bg">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>

    <!-- UI01: Menu de Navegação -->
    <header>
        <div class="nav-container">
            <a href="{{ route('dashboard') }}" class="logo">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                EscolaAtiva
            </a>
            <nav class="nav-links">
                <a href="{{ route('dashboard') }}">Painel</a>
                <a href="{{ route('activities.index') }}">Atividades</a>
                <a href="{{ route('attendance.index') }}">As Minhas Presenças</a>
                
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('categories.index') }}">Categorias</a>
                @endif
                
                <a href="{{ route('statistics.index') }}">Estatísticas</a>
                
                <!-- Área do Utilizador -->
                <div style="display: flex; align-items: center; gap: 1rem; margin-left: 0.5rem; border-left: 1px solid var(--glass-border); padding-left: 1rem;">
                    <a href="{{ route('profile.edit') }}" title="O Meu Perfil" style="display: flex; align-items: center; gap: 0.5rem;">
                        @if(Auth::user()->avatar)
                            <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Avatar" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover; border: 2px solid var(--glass-border);">
                        @else
                            <div style="width: 36px; height: 36px; border-radius: 50%; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1rem;">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                        @endif
                    </a>

                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-small" style="border: none; background: transparent; color: var(--text-main); font-weight: 600; cursor: pointer;" title="Sair">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle;"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                        </button>
                    </form>
                </div>

                <button id="theme-toggle" class="btn btn-secondary btn-small" aria-label="Alternar modo escuro" style="margin-left: 0.5rem;">🌙 Modo Escuro</button>
            </nav>
        </div>
    </header>

    <main class="container mt-4">
        @yield('content')
    </main>

    <button id="back-to-top" class="back-to-top" aria-label="Voltar ao topo">↑</button>
    <div id="toast-container" class="toast-container"></div>

    <script src="{{ asset('js/escolaativa.js') }}"></script>
    @stack('scripts')
</body>
</html>