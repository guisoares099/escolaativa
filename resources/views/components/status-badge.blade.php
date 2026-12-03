@props(['activity'])
@php
    $visualStatus = $activity->estado_visual; // pendente, concluida, em_atraso
    $classMap = [
        'pendente' => 'badge-pendente',
        'concluida' => 'badge-concluida',
        'em_atraso' => 'badge-atraso',
    ];
@endphp
<span class="badge {{ $classMap[$visualStatus] }}" title="{{ $activity->estado_texto }}">
    {{ $activity->estado_texto }}
</span>
