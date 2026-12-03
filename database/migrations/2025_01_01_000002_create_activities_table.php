<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration da tabela «activities».
 *
 * Guarda cada atividade escolar (RF01–RF10).
 * Depende da tabela «categories» (correr depois dela!).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();

            // RF01 — campos principais. Limites coerentes com validação.
            $table->string('title', 80);
            $table->text('description');
            $table->date('date');

            // Estado: 'pendente' ou 'concluida'. Default 'pendente' (RF05/RF06).
            $table->string('status', 20)->default('pendente');

            // Prioridade: 'baixa', 'media' ou 'alta'. Default 'media' (RF08).
            $table->string('priority', 10)->default('media');

            // RF09 e RF10 — opcionais (nullable).
            $table->string('location', 100)->nullable();
            $table->string('responsible', 100)->nullable();

            // Chave estrangeira para a categoria. Se a categoria for eliminada,
            // as atividades ficam sem categoria (nullOnDelete) em vez de falhar.
            $table->foreignId('category_id')
                  ->nullable()
                  ->constrained('categories')
                  ->nullOnDelete();

            $table->timestamps();

            // Índices para acelerar filtros e ordenações (RF12, RF13, RF14, RF16, RF17).
            $table->index('date');
            $table->index('status');

            // Índice único composto (título + data) — suporte à regra anti-duplicados (RV05).
            // Nota: a mensagem amigável é dada pelo Form Request; este índice é a
            // "rede de segurança" ao nível da base de dados.
            $table->unique(['title', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};