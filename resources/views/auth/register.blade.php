<x-guest-layout>
    @section('title', 'Registar')

    <h1 class="mb-4" style="font-weight: 700; font-size: 1.5rem; text-align: center; color: var(--text-main);">Criar Conta</h1>

    <!-- Erros de Validação -->
    @if ($errors->any())
        <div class="alert alert-erro mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label class="form-label">Nome</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus autocomplete="name">
        </div>

        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autocomplete="username">
        </div>

        <div class="form-group">
            <label class="form-label">Palavra-passe</label>
            <input type="password" name="password" class="form-control" required autocomplete="new-password">
        </div>

        <div class="form-group">
            <label class="form-label">Confirmar Palavra-passe</label>
            <input type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;">Registar</button>

        <!-- Link para o Login -->
        <div class="text-center mt-4" style="font-size: 0.9rem; color: var(--text-muted);">
            Já tens conta? <a href="{{ route('login') }}" style="font-weight: 700; color: var(--primary);">Entra aqui</a>
        </div>
    </form>
</x-guest-layout>