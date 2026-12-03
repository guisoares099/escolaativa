<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $total       = Activity::count();
        $pendentes   = Activity::where('status', 'pendente')->count();
        $concluidas  = Activity::where('status', 'concluida')->count();
        $proximas    = Activity::proximas()->count();
        $percentagemConcluidas = $total > 0 ? round(($concluidas / $total) * 100) : 0;
        $ultimas = Activity::with('category')->latest('created_at')->take(5)->get();

        // Calendário
        $mes = (int) $request->query('mes', now()->month);
        $ano = (int) $request->query('ano', now()->year);
        $dataReferencia = Carbon::createFromDate($ano, $mes, 1);
        $startOfMonth = $dataReferencia->copy()->startOfMonth();
        $daysInMonth  = $dataReferencia->daysInMonth;
        $startDayOfWeek = $startOfMonth->dayOfWeekIso; 

        $atividadesPorData = Activity::with('category')
            ->whereYear('date', $ano)
            ->whereMonth('date', $mes)
            ->orderBy('date')
            ->get()
            ->groupBy(fn ($a) => $a->date->format('Y-m-d'));

        return view('dashboard', compact(
            'total', 'pendentes', 'concluidas', 'proximas',
            'percentagemConcluidas', 'ultimas', 'atividadesPorData', 
            'dataReferencia', 'startOfMonth', 'daysInMonth', 'startDayOfWeek'
        ));
    }
}