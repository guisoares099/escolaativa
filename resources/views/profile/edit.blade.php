@extends('layouts.app')
@section('title', 'O Meu Perfil')

@section('content')
    <h1 class="mb-4" style="font-weight: 700; letter-spacing: -1px;">O Meu Perfil</h1>

    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('patch')

            <!-- Avatar -->
            <div class="form-group text-center mb-4">
                @if($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid var(--glass-border); margin-bottom: 1rem; box-shadow: var(--glass-shadow);">
                @else
                    <div style="width: 120px; height: 120px; border-radius: 50%; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-size: 3.5rem; font-weight: bold; margin: 0 auto 1rem auto; border: 4px solid var(--glass-border); box-shadow: var(--glass-shadow);">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                @endif
                
                <label class="form-label" style="text-align: left;">Mudar Foto de Perfil</label>
                <input type="file" name="avatar" class="form-control" accept="image/*" style="padding-top: 0.4rem;">
                @error('avatar') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <!-- Nome -->
            <div class="form-group">
                <label class="form-label">Nome</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                @error('name') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <!-- Email -->
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                @error('email') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn btn-primary mt-2" style="width: 100%;">Guardar Alterações</button>

            @if (session('status') === 'profile-updated')
                <div class="alert alert-sucesso mt-4 text-center">Perfil atualizado com sucesso! ✔</div>
            @endif
        </form>
    </div>
@endsection