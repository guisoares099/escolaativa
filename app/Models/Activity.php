<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'date',
        'status',
        'priority',
        'location',
        'responsible',
        'category_id',
        'user_id',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Relação: o professor (administrador) que criou a atividade
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relação: Uma atividade tem muitos utilizadores (inscritos)
    public function users()
    {
        return $this->belongsToMany(User::class)
                    ->withPivot('is_present')
                    ->withTimestamps();
    }

    public function scopePesquisar(Builder $query, ?string $termo): Builder
    {
        $termo = trim((string) $termo);
        return $termo === '' ? $query : $query->where('title', 'like', '%' . $termo . '%');
    }

    public function scopeEstado(Builder $query, ?string $estado): Builder
    {
        return in_array($estado, ['pendente', 'concluida'], true)
            ? $query->where('status', $estado) : $query;
    }

    public function scopeCategoria(Builder $query, $categoriaId): Builder
    {
        return $categoriaId ? $query->where('category_id', $categoriaId) : $query;
    }

    public function scopeProximas(Builder $query): Builder
    {
        return $query->whereDate('date', '>=', now()->toDateString());
    }

    public function scopeAnteriores(Builder $query): Builder
    {
        return $query->whereDate('date', '<', now()->toDateString());
    }

    public function scopeOrdenarData(Builder $query, string $sentido = 'asc'): Builder
    {
        return $query->orderBy('date', $sentido === 'desc' ? 'desc' : 'asc');
    }

    public function scopeOrdenarTitulo(Builder $query, string $sentido = 'asc'): Builder
    {
        return $query->orderBy('title', $sentido === 'desc' ? 'desc' : 'asc');
    }

    public function getEstadoVisualAttribute(): string
    {
        if ($this->status === 'concluida') return 'concluida';
        return $this->date && $this->date->isPast() ? 'em_atraso' : 'pendente';
    }

    public function getEstadoTextoAttribute(): string
    {
        return match ($this->getEstadoVisualAttribute()) {
            'concluida' => '✔ Concluída',
            'em_atraso' => '⚠ Em atraso',
            default     => '● Pendente',
        };
    }

    public function getPrioridadeTextoAttribute(): string
    {
        return match ($this->priority) {
            'alta'  => 'Alta',
            'baixa' => 'Baixa',
            default => 'Média',
        };
    }
}