<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

Route::get('/', [DashboardController::class, 'index'])->middleware(['auth'])->name('dashboard');
Route::get('/dashboard', function () { return redirect('/'); })->middleware(['auth']);

// ==========================================
// ROTAS PARA TODOS OS UTILIZADORES (Alunos e Admins)
// ==========================================
Route::middleware(['auth'])->group(function () {
    
    Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');
    
    // Inscrições e Faltas
    Route::post('/activities/{activity}/enroll', [ActivityController::class, 'enroll'])->name('activities.enroll');
    Route::delete('/activities/{activity}/unenroll', [ActivityController::class, 'unenroll'])->name('activities.unenroll');
    Route::get('/as-minhas-presencas', [ActivityController::class, 'myAttendance'])->name('attendance.index');
    
    Route::get('/estatisticas', [StatisticsController::class, 'index'])->name('statistics.index');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// ==========================================
// ROTAS EXCLUSIVAS DO ADMINISTRADOR
// ==========================================
Route::middleware(['auth', 'admin'])->group(function () {
    
    // ROTAS ESTÁTICAS (Têm de vir primeiro!)
    Route::get('/activities/export', [ActivityController::class, 'export'])->name('activities.export');
    Route::get('/activities/create', [ActivityController::class, 'create'])->name('activities.create');
    Route::post('/activities', [ActivityController::class, 'store'])->name('activities.store');
    
    // Ações de estado
    Route::patch('/activities/{activity}/concluir', [ActivityController::class, 'concluir'])->name('activities.concluir');
    Route::patch('/activities/{activity}/reabrir', [ActivityController::class, 'reabrir'])->name('activities.reabrir');
    
    // Gestão de presenças
    Route::post('/activities/{activity}/presence/{user}', [ActivityController::class, 'togglePresence'])->name('activities.presence');
    
    // Categorias
    Route::resource('categories', CategoryController::class)->only(['index', 'store', 'destroy']);
    
    // ROTAS DINÂMICAS (Têm de vir no fim!)
    Route::get('/activities/{activity}/edit', [ActivityController::class, 'edit'])->name('activities.edit');
    Route::put('/activities/{activity}', [ActivityController::class, 'update'])->name('activities.update');
    Route::delete('/activities/{activity}', [ActivityController::class, 'destroy'])->name('activities.destroy');
});

// ==========================================
// ROTA DE DETALHES (Fica no fundo de tudo para não haver conflitos)
// ==========================================
Route::middleware(['auth'])->group(function () {
    Route::get('/activities/{activity}', [ActivityController::class, 'show'])->name('activities.show');
});