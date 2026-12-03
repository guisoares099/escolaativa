@extends('layouts.app')
@section('title', 'Estatísticas')

@section('content')
    <h1 class="mb-4">Estatísticas</h1>

    <div class="grid grid-2">
        <div class="card">
            <h2 class="card-title text-center">Atividades por Categoria</h2>
            <canvas id="chartCategorias"></canvas>
        </div>
        <div class="card">
            <h2 class="card-title text-center">Estado das Atividades</h2>
            <canvas id="chartEstados"></canvas>
        </div>
        <div class="card grid-2" style="grid-column: span 2;">
            <div>
                <h2 class="card-title text-center">Atividades por Mês</h2>
                <canvas id="chartMeses"></canvas>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Cores dinâmicas que se adaptam ao modo escuro/claro
    const textColor = getComputedStyle(document.documentElement).getPropertyValue('--text-main').trim();

    // 1. Gráfico Categorias
    new Chart(document.getElementById('chartCategorias'), {
        type: 'doughnut',
        data: {
            labels: @json($labelsCategoria),
            datasets: [{
                data: @json($valoresCategoria),
                backgroundColor: @json($coresCategoria),
            }]
        },
        options: { plugins: { legend: { labels: { color: textColor } } } }
    });

    // 2. Gráfico Estados
    new Chart(document.getElementById('chartEstados'), {
        type: 'pie',
        data: {
            labels: @json($labelsEstado),
            datasets: [{
                data: @json($valoresEstado),
                backgroundColor: ['#FFD45E', '#1F9D6B'], // Amarelo (Pendente) e Verde (Concluída)
            }]
        },
        options: { plugins: { legend: { labels: { color: textColor } } } }
    });

    // 3. Gráfico Meses
    new Chart(document.getElementById('chartMeses'), {
        type: 'bar',
        data: {
            labels: @json($labelsMes),
            datasets: [{
                label: 'Número de Atividades',
                data: @json($valoresMes),
                backgroundColor: '#2F5BD8',
                borderRadius: 6
            }]
        },
        options: {
            scales: {
                y: { ticks: { color: textColor }, beginAtZero: true },
                x: { ticks: { color: textColor } }
            },
            plugins: { legend: { display: false } }
        }
    });
</script>
@endpush