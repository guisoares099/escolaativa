@extends('layouts.app')
@section('title', 'Nova Atividade')

@section('content')
    <h1 class="mb-4" style="font-weight: 700; letter-spacing: -1px;">Nova Atividade</h1>
    
    <div class="card">
        <form action="{{ route('activities.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Título *</label>
                <input type="text" name="title" class="form-control @error('title') input-error @enderror" value="{{ old('title') }}" placeholder="Ex: Workshop de Laravel">
                @error('title') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Descrição *</label>
                <textarea name="description" class="form-control @error('description') input-error @enderror" rows="3" placeholder="Descreve a atividade...">{{ old('description') }}</textarea>
                @error('description') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-2">
                <div class="form-group">
                    <label class="form-label">Data *</label>
                    <!-- O request('date') vai buscar a data enviada pelo calendário -->
                    <input type="date" name="date" class="form-control @error('date') input-error @enderror" value="{{ old('date', request('date')) }}">
                    @error('date') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Categoria</label>
                    <select name="category_id" class="form-control">
                        <option value="">-- Sem categoria --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-3">
                <div class="form-group">
                    <label class="form-label">Estado *</label>
                    <select name="status" class="form-control">
                        <option value="pendente" {{ old('status') == 'pendente' ? 'selected' : '' }}>Pendente</option>
                        <option value="concluida" {{ old('status') == 'concluida' ? 'selected' : '' }}>Concluída</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Prioridade *</label>
                    <select name="priority" class="form-control">
                        <option value="baixa" {{ old('priority') == 'baixa' ? 'selected' : '' }}>Baixa</option>
                        <option value="media" {{ old('priority') == 'media' ? 'selected' : '' }}>Média</option>
                        <option value="alta" {{ old('priority') == 'alta' ? 'selected' : '' }}>Alta</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Responsável</label>
                    <input type="text" name="responsible" class="form-control" value="{{ old('responsible') }}" placeholder="Nome do professor">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Localização</label>
                <input type="text" name="location" class="form-control" value="{{ old('location') }}" placeholder="Ex: Laboratório 2">
            </div>

            <button type="submit" class="btn btn-primary mt-2">Guardar Atividade</button>
            <a href="{{ route('activities.index') }}" class="btn btn-secondary mt-2">Cancelar</a>
        </form>
    </div>
@endsection