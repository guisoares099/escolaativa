<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreActivityRequest;
use App\Http\Requests\UpdateActivityRequest;
use App\Models\Activity;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::with('category');
        $query->pesquisar($request->query('pesquisar'));
        $query->estado($request->query('estado'));
        $query->categoria($request->query('categoria'));

        if ($request->query('tempo') === 'proximas') {
            $query->proximas();
        } elseif ($request->query('tempo') === 'anteriores') {
            $query->anteriores();
        }

        $ordenar = $request->query('ordenar', 'data_asc');
        match ($ordenar) {
            'data_desc'  => $query->ordenarData('desc'),
            'titulo_asc' => $query->ordenarTitulo('asc'),
            'titulo_desc'=> $query->ordenarTitulo('desc'),
            default      => $query->ordenarData('asc'),
        };

        $activities = $query->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('activities.index', compact('activities', 'categories'));
    }

    public function create()
    {
        abort_if(!auth()->user()->isAdmin(), 403, 'Apenas administradores podem criar atividades.');
        $categories = Category::orderBy('name')->get();
        return view('activities.create', compact('categories'));
    }

    public function store(StoreActivityRequest $request)
    {
        abort_if(!auth()->user()->isAdmin(), 403);
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        Activity::create($data);
        return redirect()->route('activities.index')->with('sucesso', 'Atividade criada com sucesso!');
    }

    public function show(Activity $activity)
    {
        $activity->load('users');
        return view('activities.show', compact('activity'));
    }

    public function edit(Activity $activity)
    {
        Gate::authorize('update', $activity);
        $categories = Category::orderBy('name')->get();
        return view('activities.edit', compact('activity', 'categories'));
    }

    public function update(UpdateActivityRequest $request, Activity $activity)
    {
        Gate::authorize('update', $activity);
        $activity->update($request->validated());
        return redirect()->route('activities.index')->with('sucesso', 'Atividade atualizada com sucesso!');
    }

    public function destroy(Activity $activity)
    {
        Gate::authorize('update', $activity);
        $activity->delete();
        return redirect()->route('activities.index')->with('sucesso', 'Atividade eliminada com sucesso!');
    }

    public function concluir(Activity $activity)
    {
        Gate::authorize('update', $activity);
        $activity->update(['status' => 'concluida']);
        return back()->with('sucesso', 'Atividade marcada como concluída! ✔');
    }

    public function reabrir(Activity $activity)
    {
        Gate::authorize('update', $activity);
        $activity->update(['status' => 'pendente']);
        return back()->with('sucesso', 'Atividade reaberta (pendente).');
    }

    public function export()
    {
        abort_if(!auth()->user()->isAdmin(), 403, 'Apenas administradores podem exportar dados.');
        $activities = Activity::with('category')->orderBy('date', 'asc')->get();
        $filename = "atividades_escolaativa_" . date('Y-m-d') . ".csv";

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['ID', 'Título', 'Descrição', 'Data', 'Estado', 'Prioridade', 'Categoria', 'Localização', 'Responsável'];

        $callback = function() use($activities, $columns) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, $columns, ';');

            foreach ($activities as $act) {
                fputcsv($file, [
                    $act->id, $act->title, $act->description, $act->date->format('d/m/Y'),
                    ucfirst($act->status), ucfirst($act->priority),
                    $act->category ? $act->category->name : 'Sem categoria',
                    $act->location, $act->responsible
                ], ';');
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function enroll(Activity $activity)
    {
        auth()->user()->activities()->syncWithoutDetaching([$activity->id]);
        return back()->with('sucesso', 'Inscrição realizada com sucesso! 🎉');
    }

    public function unenroll(Activity $activity)
    {
        auth()->user()->activities()->detach($activity->id);
        return back()->with('sucesso', 'Inscrição cancelada.');
    }

    public function togglePresence(Request $request, Activity $activity, User $user)
    {
        Gate::authorize('update', $activity);
        $activity->users()->updateExistingPivot($user->id, [
            'is_present' => $request->has('is_present')
        ]);

        return back()->with('sucesso', 'Presença de ' . $user->name . ' atualizada!');
    }

    // NOVO: Página para consultar as próprias faltas/presenças
    public function myAttendance()
    {
        // Vai buscar as atividades em que o utilizador se inscreveu
        $activities = auth()->user()->activities()->with('category')->orderBy('date', 'desc')->get();
        return view('attendance.index', compact('activities'));
    }
}