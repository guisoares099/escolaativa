<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class StatisticsController extends Controller
{
    /**
     * UI04 — Página de estatísticas dedicada.
     * Prepara os dados para os gráficos do Chart.js.
     */
    public function index()
    {
        // 1. Gráfico por Categoria (RF07).
        // Conta quantas atividades existem em cada categoria.
        $dadosCategoria = Category::withCount('activities')->get();
        $labelsCategoria = $dadosCategoria->pluck('name');
        $valoresCategoria = $dadosCategoria->pluck('activities_count');
        $coresCategoria = $dadosCategoria->pluck('color'); // Reaproveita as cores da BD!

        // 2. Gráfico por Estado (Pendente vs Concluída).
        $estados = Activity::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');
        
        $labelsEstado = ['Pendente', 'Concluída'];
        $valoresEstado = [
            $estados->get('pendente', 0),
            $estados->get('concluida', 0),
        ];

        // 3. Gráfico por Mês (atividades agrupadas pelo mês da data).
        // Usa a função MONTH() do MySQL / strftime no SQLite.
        $porMes = Activity::select(
                DB::raw("DATE_FORMAT(date, '%Y-%m') as mes"),
                DB::raw('count(*) as total')
            )
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        $labelsMes = $porMes->pluck('mes');
        $valoresMes = $porMes->pluck('total');

        return view('statistics', compact(
            'labelsCategoria', 'valoresCategoria', 'coresCategoria',
            'labelsEstado', 'valoresEstado',
            'labelsMes', 'valoresMes'
        ));
    }
}