<x-guest-layout>
    @section('title', 'Entrar')
    
    <h1 class="mb-4" style="font-weight: 700; font-size: 1.5rem; text-align: center; color: var(--text-main);">Bem-vindo de volta</h1>

    <!-- Sessão Status -->
    @if (session('status'))
        <div class="alert alert-sucesso mb-4">{{ session('status') }}</div>
    @endif

    <!-- Erros de Autenticação (Ex: Password errada) -->
    @if ($errors->any())
        <div class="alert alert-erro mb-4">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus autocomplete="username">
        </div>

        <div class="form-group">
            <label class="form-label">Palavra-passe</label>
            <input type="password" name="password" class="form-control" required autocomplete="current-password">
        </div>

        <div class="flex-between mb-4" style="font-size: 0.85rem;">
            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; color: var(--text-muted);">
                <input type="checkbox" name="remember">
                Lembrar-me
            </label>
            
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" style="font-weight: 600; color: var(--primary);">Esqueceste-te da palavra-passe?</a>
            @endif
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;">Entrar</button>

        <!-- Link para o Registo -->
        <div class="text-center mt-4" style="font-size: 0.9rem; color: var(--text-muted);">
            Ainda não tens conta? <a href="{{ route('register') }}" style="font-weight: 700; color: var(--primary);">Regista-te</a>
        </div>
    </form>
</x-guest-layout>