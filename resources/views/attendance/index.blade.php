@extends('layouts.app')
@section('title', 'As Minhas Presenças')

@section('content')
    <h1 class="mb-4" style="font-weight: 700; letter-spacing: -1px;">As Minhas Presenças e Faltas</h1>

    <div class="card">
        @if($activities->isEmpty())
            <p class="text-muted text-center" style="padding: 2rem;">Ainda não te inscreveste em nenhuma atividade.</p>
        @else
            <div class="table-responsive">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--glass-border);">
                            <th style="text-align: left; padding: 1rem;">Atividade</th>
                            <th style="text-align: left; padding: 1rem;">Data</th>
                            <th style="text-align: center; padding: 1rem;">Presença</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activities as $activity)
                            <tr style="border-bottom: 1px solid var(--glass-border);">
                                <td style="padding: 1rem;">
                                    <strong><a href="{{ route('activities.show', $activity) }}" style="color: inherit; text-decoration: none;">{{ $activity->title }}</a></strong>
                                </td>
                                <td style="padding: 1rem;">{{ $activity->date->format('d/m/Y') }}</td>
                                <td style="padding: 1rem; text-align: center;">
                                    @if($activity->date->isFuture())
                                        <span class="badge badge-baixa">Futuro</span>
                                    @elseif($activity->pivot->is_present)
                                        <span class="badge badge-concluida">✔ Presente</span>
                                    @else
                                        <span class="badge badge-atraso">⚠ Falta</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection