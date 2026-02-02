<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('alunos', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 255)->comment('Nome completo do aluno');
            $table->string('cpf', 11)->unique()->comment('CPF (11 dígitos)');
            $table->string('email', 255)->nullable()->unique()->comment('Email do aluno');
            $table->string('empresa', 255)->nullable()->comment('Empresa do aluno');
            $table->softDeletes();
            $table->timestamps();
            
            // Índices para performance
            $table->index('nome');
            $table->index('cpf');
            $table->index('email');
            $table->index('empresa');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alunos');
    }
};
