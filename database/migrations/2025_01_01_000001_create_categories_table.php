<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration da tabela «categories».
 *
 * Uma categoria representa o tipo de atividade (Workshop, Visita de estudo,
 * Concurso, Evento...). É criada ANTES da tabela «activities» porque as
 * atividades vão referenciar estas categorias (chave estrangeira).
 */
return new class extends Migration
{
    /**
     * Cria a tabela.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();

            // Nome da categoria (ex.: "Workshop"). Único — não pode repetir.
            $table->string('name', 50)->unique();

            // Cor associada à categoria em hexadecimal (ex.: "#2F5BD8").
            // Usada nas etiquetas e nos gráficos Chart.js.
            $table->string('color', 7);

            $table->timestamps();
        });
    }

    /**
     * Remove a tabela (rollback).
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};