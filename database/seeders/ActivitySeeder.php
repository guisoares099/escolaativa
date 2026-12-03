<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Seeder de 10 atividades de exemplo (variadas).
 *
 * O objetivo é ter dados realistas para testar:
 *  - estados diferentes (pendente, concluída, em atraso),
 *  - prioridades diferentes (baixa, média, alta),
 *  - datas passadas, de hoje e futuras,
 *  - todas as categorias representadas.
 */
class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        // Mapa nome -> id, para não depender de IDs fixos.
        $ids = Category::query()->pluck('id', 'name');

        // helper: cria ou atualiza (evita duplicar ao correr o seeder duas vezes).
        $criar = function (array $dados) use ($ids) {
            Activity::updateOrCreate(
                ['title' => $dados['title'], 'date' => $dados['date']],
                array_merge($dados, ['category_id' => $ids[$dados['category']] ?? null])
            );
        };

        // -------- Datas de referência (relativas a "hoje") --------
        $hoje     = Carbon::today();
        $passado  = fn (int $dias) => $hoje->copy()->subDays($dias)->toDateString();
        $futuro   = fn (int $dias) => $hoje->copy()->addDays($dias)->toDateString();

        // -------- 10 atividades variadas --------

        $criar([
            'title'       => 'Workshop de Introdução ao Laravel',
            'description' => 'Sessão prática sobre rotas, controladores e Blade. Trazer portátil.',
            'date'        => $futuro(10),
            'status'      => 'pendente',
            'priority'    => 'alta',
            'location'    => 'Laboratório de Informática 2',
            'responsible' => 'Prof.ª Ana Silva',
            'category'    => 'Workshop',
        ]);

        $criar([
            'title'       => 'Workshop de CSS Moderno',
            'description' => 'Variáveis CSS, Grid, Flexbox e modo escuro com prefers-color-scheme.',
            'date'        => $futuro(20),
            'status'      => 'pendente',
            'priority'    => 'media',
            'location'    => 'Sala B12',
            'responsible' => 'Prof. Rui Costa',
            'category'    => 'Workshop',
        ]);

        $criar([
            'title'       => 'Visita de estudo ao Museu da Ciência',
            'description' => 'Visita guiada com atividade prática de robótica no final.',
            'date'        => $futuro(35),
            'status'      => 'pendente',
            'priority'    => 'media',
            'location'    => 'Museu da Ciência, Coimbra',
            'responsible' => 'Prof.ª Marta Lopes',
            'category'    => 'Visita de estudo',
        ]);

        $criar([
            'title'       => 'Concurso Nacional de Programação',
            'description' => 'Fase escolar do concurso. Equipas de 2 alunos, 2 horas de prova.',
            'date'        => $futuro(50),
            'status'      => 'pendente',
            'priority'    => 'alta',
            'location'    => 'Auditório',
            'responsible' => 'Prof. Pedro Nunes',
            'category'    => 'Concurso',
        ]);

        $criar([
            'title'       => 'Evento de encerramento do período',
            'description' => 'Apresentação de projetos de CPW aos pais e à comunidade escolar.',
            'date'        => $futuro(70),
            'status'      => 'pendente',
            'priority'    => 'media',
            'location'    => 'Pavilhão gimnodesportivo',
            'responsible' => 'Direção',
            'category'    => 'Evento',
        ]);

        // Duas concluídas (passadas).
        $criar([
            'title'       => 'Workshop de HTML Semântico',
            'description' => 'Boas práticas de acessibilidade e estrutura HTML5.',
            'date'        => $passado(40),
            'status'      => 'concluida',
            'priority'    => 'media',
            'location'    => 'Laboratório 2',
            'responsible' => 'Prof.ª Ana Silva',
            'category'    => 'Workshop',
        ]);

        $criar([
            'title'       => 'Concurso de cartazes digitais',
            'description' => 'Votação dos melhores cartazes sobre poupança de água.',
            'date'        => $passado(15),
            'status'      => 'concluida',
            'priority'    => 'baixa',
            'location'    => 'Biblioteca',
            'responsible' => 'Prof. Rui Costa',
            'category'    => 'Concurso',
        ]);

        // Duas em atraso (passadas e ainda pendentes).
        $criar([
            'title'       => 'Visita de estudo ao Oceanário',
            'description' => 'Visita cancelada e a reagendar com a nova data.',
            'date'        => $passado(20),
            'status'      => 'pendente',
            'priority'    => 'alta',
            'location'    => 'Oceanário de Lisboa',
            'responsible' => 'Prof.ª Marta Lopes',
            'category'    => 'Visita de estudo',
        ]);

        $criar([
            'title'       => 'Workshop de Git e GitHub',
            'description' => 'Controlo de versões com branches e pull requests.',
            'date'        => $passado(5),
            'status'      => 'pendente',
            'priority'    => 'baixa',
            'location'    => 'Sala B12',
            'responsible' => 'Prof. Pedro Nunes',
            'category'    => 'Workshop',
        ]);

        // Um evento de hoje (para destacar no calendário).
        $criar([
            'title'       => 'Dia Aberto da Escola',
            'description' => 'Receção aos alunos do 9.º ano. Stands das disciplinas técnicas.',
            'date'        => $hoje->toDateString(),
            'status'      => 'pendente',
            'priority'    => 'media',
            'location'    => 'Átrio principal',
            'responsible' => 'Direção',
            'category'    => 'Evento',
        ]);
    }
}