<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

/**
 * Seeder das categorias iniciais (RF07) — cores da paleta oficial.
 */
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Usar firstOrCreate para que o seeder seja idempotente (pode correr 2x sem duplicar).
        $categorias = [
            ['name' => 'Workshop',         'color' => '#2F5BD8'], // azul
            ['name' => 'Visita de estudo', 'color' => '#1F9D6B'], // verde
            ['name' => 'Concurso',         'color' => '#E08A00'], // laranja
            ['name' => 'Evento',           'color' => '#8E44AD'], // roxo
        ];

        foreach ($categorias as $cat) {
            Category::firstOrCreate(['name' => $cat['name']], $cat);
        }
    }
}