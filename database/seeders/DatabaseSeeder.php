<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Seeder principal — chamado por `php artisan migrate --seed`.
 *
 * A ORDEM IMPORTA:
 *   1. CategorySeeder  — cria as categorias;
 *   2. ActivitySeeder  — cria as atividades (precisam das categorias).
 *
 * Não criamos utilizadores porque a app não tem autenticação nesta versão.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            ActivitySeeder::class,
        ]);
    }
}