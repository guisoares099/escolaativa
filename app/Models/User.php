<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'role', // Adicionado
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relação: Um utilizador tem muitas atividades (inscrições)
    public function activities()
    {
        return $this->belongsToMany(Activity::class)
                    ->withPivot('is_present')
                    ->withTimestamps();
    }

    // Método auxiliar para verificar se é admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}