@extends('layouts.app')
@section('title', 'Categorias')

@section('content')
    <div class="flex-between mb-4">
        <h1 style="font-weight: 700; letter-spacing: -1px;">Gestão de Categorias</h1>
    </div>

    <div class="grid grid-2">
        <!-- Formulário de Criação -->
        <div class="card">
            <h2 class="card-title mb-4">Nova Categoria</h2>
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Nome da Categoria</label>
                    <input type="text" name="name" class="form-control @error('name') input-error @enderror" value="{{ old('name') }}" placeholder="Ex: Palestra...">
                    @error('name') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Cor (Hexadecimal)</label>
                    <div style="display: flex; gap: 1rem; align-items: center;">
                        <input type="color" name="color" class="form-control" value="{{ old('color', '#2F5BD8') }}" style="width: 60px; height: 45px; padding: 0; cursor: pointer;">
                        <span class="text-muted" style="font-size: 0.85rem;">Escolhe a cor para os gráficos</span>
                    </div>
                    @error('color') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="btn btn-primary mt-2">Adicionar Categoria</button>
            </form>
        </div>

        <!-- Lista de Categorias -->
        <div class="card">
            <h2 class="card-title mb-4">Categorias Existentes</h2>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                @forelse($categories as $cat)
                    <div class="flex-between" style="background: rgba(255,255,255,0.1); padding: 1rem; border-radius: 12px; border: 1px solid var(--glass-border);">
                        <div style="display: flex; align-items: center; gap: 0.8rem;">
                            <span style="display: block; width: 24px; height: 24px; border-radius: 50%; background: {{ $cat->color }}; box-shadow: 0 2px 5px rgba(0,0,0,0.2);"></span>
                            <strong>{{ $cat->name }}</strong>
                            <span class="badge btn-secondary" style="font-size: 0.7rem;">{{ $cat->activities_count }} atividades</span>
                        </div>
                        <form action="{{ route('categories.destroy', $cat) }}" method="POST" class="form-delete">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-small">🗑</button>
                        </form>
                    </div>
                @empty
                    <p class="text-muted">Nenhuma categoria registada.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection