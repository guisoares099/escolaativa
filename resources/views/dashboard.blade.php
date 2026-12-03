@extends('layouts.app')
@section('title', 'Painel')

@section('content')
    <h1 class="mb-4" style="font-weight: 700; letter-spacing: -1px;">Painel de Controlo</h1>

    <!-- Cartões de Estatísticas Rápidas -->
    <div class="grid grid-4 mb-4">
        <div class="card text-center">
            <h2 class="text-muted" style="font-size: 1rem; font-weight: 600;">Total</h2>
            <p style="font-size: 2.5rem; font-weight: 700; color: var(--primary); margin: 0.5rem 0;">{{ $total }}</p>
        </div>
        <div class="card text-center">
            <h2 class="text-muted" style="font-size: 1rem; font-weight: 600;">Pendentes</h2>
            <p style="font-size: 2.5rem; font-weight: 700; color: var(--status-pendente-txt); margin: 0.5rem 0;">{{ $pendentes }}</p>
        </div>
        <div class="card text-center">
            <h2 class="text-muted" style="font-size: 1rem; font-weight: 600;">Concluídas</h2>
            <p style="font-size: 2.5rem; font-weight: 700; color: var(--status-concluida-txt); margin: 0.5rem 0;">{{ $concluidas }}</p>
        </div>
        <div class="card text-center">
            <h2 class="text-muted" style="font-size: 1rem; font-weight: 600;">Progresso</h2>
            <p style="font-size: 2.5rem; font-weight: 700; color: var(--highlight); margin: 0.5rem 0;">{{ $percentagemConcluidas }}%</p>
        </div>
    </div>

    <div class="grid grid-2">
        <!-- Últimas Atividades -->
        <div>
            <h2 class="mb-4" style="font-weight: 600; font-size: 1.3rem;">Últimas Atividades Adicionadas</h2>
            @forelse($ultimas as $activity)
                <div class="card mb-4" style="padding: 1rem 1.5rem;">
                    <div class="flex-between">
                        <strong style="font-size: 1.1rem;">{{ $activity->title }}</strong>
                        <x-status-badge :activity="$activity" />
                    </div>
                    <span class="text-muted" style="font-size: 0.85rem; display: block; margin-top: 0.5rem;">
                        📅 {{ $activity->date->format('d/m/Y') }}
                    </span>
                </div>
            @empty
                <div class="card text-center text-muted">
                    <p>Nenhuma atividade registada ainda.</p>
                </div>
            @endforelse
        </div>

        <!-- Calendário Interativo -->
        <div>
            <div class="flex-between mb-4">
                <a href="{{ route('dashboard', ['mes' => $startOfMonth->copy()->subMonth()->month, 'ano' => $startOfMonth->copy()->subMonth()->year]) }}" class="btn btn-secondary btn-small" style="border-radius: 50%; width: 40px; height: 40px; padding: 0;">←</a>
                <h2 style="font-weight: 600; font-size: 1.3rem; text-transform: capitalize; margin: 0; text-align: center;">{{ $dataReferencia->translatedFormat('F Y') }}</h2>
                <a href="{{ route('dashboard', ['mes' => $startOfMonth->copy()->addMonth()->month, 'ano' => $startOfMonth->copy()->addMonth()->year]) }}" class="btn btn-secondary btn-small" style="border-radius: 50%; width: 40px; height: 40px; padding: 0;">→</a>
            </div>

            <div class="card" style="padding: 1.5rem;">
                <div class="calendar-grid">
                    @foreach(['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom'] as $dia)
                        <div class="calendar-header">{{ $dia }}</div>
                    @endforeach
                    
                    @php $emptyDays = $startDayOfWeek - 1; @endphp
                    @for($i = 0; $i < $emptyDays; $i++)
                        <div class="calendar-day" style="background: transparent; border: none;"></div>
                    @endfor

                    @for($day = 1; $day <= $daysInMonth; $day++)
                        @php
                            $currentDateObj = $startOfMonth->copy()->addDays($day - 1);
                            $currentDate = $currentDateObj->format('Y-m-d');
                            $isToday = $currentDate === now()->format('Y-m-d');
                        @endphp
                        
                        <a href="{{ route('activities.create', ['date' => $currentDate]) }}" class="calendar-day {{ $isToday ? 'today' : '' }}" style="text-decoration: none; display: block; color: inherit;">
                            <span class="text-muted" style="font-weight: 600;">{{ $day }}</span>
                            @if(isset($atividadesPorData[$currentDate]))
                                @foreach($atividadesPorData[$currentDate] as $evento)
                                    <div class="calendar-event" style="background: {{ $evento->category->color ?? 'var(--primary)' }};" title="{{ $evento->title }}">
                                        {{ $evento->title }}
                                    </div>
                                @endforeach
                            @endif
                        </a>
                    @endfor
                </div>
            </div>
        </div>
    </div>

    <!-- As Minhas Inscrições -->
    <div class="mt-4">
        <h2 class="mb-4" style="font-weight: 600; font-size: 1.3rem;">As Minhas Inscrições</h2>
        <div class="grid grid-2">
            @forelse(auth()->user()->activities()->orderBy('date', 'asc')->get() as $minhaAtividade)
                <div class="card" style="padding: 1rem 1.5rem; border-left: 4px solid var(--primary);">
                    <div class="flex-between">
                        <strong style="font-size: 1.1rem;">
                            <a href="{{ route('activities.show', $minhaAtividade) }}" style="color: inherit; text-decoration: none;">{{ $minhaAtividade->title }}</a>
                        </strong>
                        <span class="badge {{ $minhaAtividade->pivot->is_present ? 'badge-concluida' : 'badge-pendente' }}">
                            {{ $minhaAtividade->pivot->is_present ? '✔ Presença Confirmada' : '● Inscrito' }}
                        </span>
                    </div>
                    <p class="text-muted" style="font-size: 0.85rem; margin-top: 0.5rem;">
                        📅 {{ $minhaAtividade->date->format('d/m/Y') }} | 📍 {{ $minhaAtividade->location ?? 'Local a definir' }}
                    </p>
                </div>
            @empty
                <div class="card text-center text-muted" style="grid-column: span 2;">
                    <p>Ainda não estás inscrito em nenhuma atividade.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection