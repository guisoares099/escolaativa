@extends('layouts.app')
@section('title', 'Detalhes da Atividade')

@section('content')
    <div class="flex-between mb-4">
        <h1 style="font-weight: 700; letter-spacing: -1px;">{{ $activity->title }}</h1>
        <a href="{{ route('activities.index') }}" class="btn btn-secondary">← Voltar</a>
    </div>

    <div class="grid grid-2">
        <div class="card">
            <h2 class="card-title mb-4">Informações</h2>
            <p class="mb-4" style="font-size: 1.05rem;">{{ $activity->description }}</p>
            <p style="margin-bottom: 0.5rem;"><strong>📅 Data:</strong> {{ $activity->date->format('d/m/Y') }}</p>
            <p style="margin-bottom: 0.5rem;"><strong>📍 Local:</strong> {{ $activity->location ?? 'Não definido' }}</p>
            <p style="margin-bottom: 0.5rem;"><strong>👤 Responsável:</strong> {{ $activity->responsible ?? 'Não definido' }}</p>
            <p style="margin-bottom: 0.5rem;"><strong>🏷 Categoria:</strong> {{ $activity->category->name ?? 'Sem categoria' }}</p>
            <div class="mt-4"><x-status-badge :activity="$activity" /></div>
        </div>

        <div class="card">
            <div class="flex-between mb-4">
                <h2 class="card-title">Lista de Inscritos ({{ $activity->users->count() }})</h2>
                @if(auth()->user()->isAdmin())
                    <span class="badge badge-baixa">Gestão de Presenças</span>
                @endif
            </div>

            @if($activity->users->isEmpty())
                <p class="text-muted text-center mt-4" style="padding: 2rem;">Ainda não há inscrições para esta atividade.</p>
            @else
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    @foreach($activity->users as $user)
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.8rem; background: rgba(255,255,255,0.2); border-radius: 12px; border: 1px solid var(--glass-border);">
                            <div style="display: flex; align-items: center; gap: 0.8rem;">
                                @if($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover;">
                                @else
                                    <div style="width: 36px; height: 36px; border-radius: 50%; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.9rem;">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                @endif
                                <strong>{{ $user->name }}</strong>
                            </div>

                            @if(auth()->user()->isAdmin())
                                <form action="{{ route('activities.presence', [$activity, $user]) }}" method="POST">
                                    @csrf
                                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; font-size: 0.85rem; font-weight: 600; color: {{ $user->pivot->is_present ? 'var(--status-concluida-txt)' : 'var(--text-muted)' }};">
                                        <input type="checkbox" name="is_present" onchange="this.form.submit()" {{ $user->pivot->is_present ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: var(--primary); cursor: pointer;">
                                        {{ $user->pivot->is_present ? 'Presente ✔' : 'Marcar Falta' }}
                                    </label>
                                </form>
                            @else
                                <span style="font-size: 0.85rem; font-weight: 600; color: {{ $user->pivot->is_present ? 'var(--status-concluida-txt)' : 'var(--text-muted)' }};">
                                    {{ $user->pivot->is_present ? '✔ Presente' : 'Falta' }}
                                </span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection