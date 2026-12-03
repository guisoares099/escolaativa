@extends('layouts.app')
@section('title', 'Editar Atividade')

@section('content')
    <h1 class="mb-4">Editar Atividade</h1>
    <div class="card">
        <form action="{{ route('activities.update', $activity) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label class="form-label">Título *</label>
                <input type="text" name="title" class="form-control @error('title') input-error @enderror" value="{{ old('title', $activity->title) }}">
                @error('title') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Descrição *</label>
                <textarea name="description" class="form-control @error('description') input-error @enderror" rows="3">{{ old('description', $activity->description) }}</textarea>
                @error('description') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label">Data *</label>
                    <input type="date" name="date" class="form-control @error('date') input-error @enderror" value="{{ old('date', $activity->date->format('Y-m-d')) }}">
                    @error('date') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Categoria</label>
                    <select name="category_id" class="form-control">
                        <option value="">-- Sem categoria --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $activity->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-3">
                <div class="form-group">
                    <label class="form-label">Estado *</label>
                    <select name="status" class="form-control">
                        <option value="pendente" {{ old('status', $activity->status) == 'pendente' ? 'selected' : '' }}>Pendente</option>
                        <option value="concluida" {{ old('status', $activity->status) == 'concluida' ? 'selected' : '' }}>Concluída</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Prioridade *</label>
                    <select name="priority" class="form-control">
                        <option value="baixa" {{ old('priority', $activity->priority) == 'baixa' ? 'selected' : '' }}>Baixa</option>
                        <option value="media" {{ old('priority', $activity->priority) == 'media' ? 'selected' : '' }}>Média</option>
                        <option value="alta" {{ old('priority', $activity->priority) == 'alta' ? 'selected' : '' }}>Alta</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Responsável</label>
                    <input type="text" name="responsible" class="form-control" value="{{ old('responsible', $activity->responsible) }}">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Localização</label>
                <input type="text" name="location" class="form-control" value="{{ old('location', $activity->location) }}">
            </div>

            <button type="submit" class="btn btn-primary mt-2">Atualizar Atividade</button>
            <a href="{{ route('activities.index') }}" class="btn btn-secondary mt-2">Cancelar</a>
        </form>
    </div>
@endsection