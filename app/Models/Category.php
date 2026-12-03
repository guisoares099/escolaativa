<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modelo Category — representa uma categoria de atividade (RF07).
 */
class Category extends Model
{
    use HasFactory;

    /**
     * Campos que podem ser preenchidos em massa.
     */
    protected $fillable = [
        'name',
        'color',
    ];

    /**
     * Relação 1:N — uma categoria tem muitas atividades.
     */
    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }
}