@extends('layouts.app')
@section('title', 'Atividades')

@section('content')
    <div class="flex-between mb-4">
        <h1 style="font-weight: 700; letter-spacing: -1px;">Atividades</h1>
        
        <div style="display: flex; gap: 1rem;">
            <!-- SÓ O ADMIN VÊ ESTES BOTÕES -->
            @if(auth()->user()->isAdmin())
                <a href="{{ route('activities.export') }}" class="btn btn-secondary">⬇ Exportar CSV</a>
                <a href="{{ route('activities.create') }}" class="btn btn-primary">+ Nova Atividade</a>
            @endif
        </div>
    </div>

    <!-- Formulário de Filtros (RF11-RF18) -->
    <div class="card mb-4">
        <form action="{{ route('activities.index') }}" method="GET" class="grid grid-4" style="align-items: end;">
            <div>
                <label class="form-label">Pesquisar Título</label>
                <input type="text" name="pesquisar" class="form-control" value="{{ request('pesquisar') }}" placeholder="Ex: Workshop...">
            </div>
            <div>
                <label class="form-label">Estado</label>
                <select name="estado" class="form-control">
                    <option value="">Todos</option>
                    <option value="pendente" {{ request('estado') == 'pendente' ? 'selected' : '' }}>Pendente</option>
                    <option value="concluida" {{ request('estado') == 'concluida' ? 'selected' : '' }}>Concluída</option>
                </select>
            </div>
            <div>
                <label class="form-label">Categoria</label>
                <select name="categoria" class="form-control">
                    <option value="">Todas</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('categoria') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">Filtrar</button>
                <a href="{{ route('activities.index') }}" class="btn btn-secondary" title="Limpar Filtros">Limpar</a>
            </div>
        </form>
    </div>

    <!-- Lista de Atividades -->
    @forelse($activities as $activity)
        <x-activity-card :activity="$activity" />
    @empty
        <div class="card text-center text-muted">
            <p>Nenhuma atividade encontrada com os filtros selecionados.</p>
        </div>
    @endforelse

    <!-- Paginação -->
    <div class="mt-4">
        {{ $activities->links() }}
    </div>
@endsection