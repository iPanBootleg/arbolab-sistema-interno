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
        Schema::create('turmas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curso_id')->constrained('cursos')->onDelete('cascade')->comment('Referência ao curso');
            $table->string('nome', 255)->comment('Nome da turma');
            $table->dateTime('data_inicio')->comment('Data/hora de início');
            $table->dateTime('data_conclusao')->comment('Data/hora de conclusão');
            $table->enum('status', ['aberta', 'encerrada', 'cancelada'])->default('aberta')->comment('Status da turma');
            $table->softDeletes();
            $table->timestamps();
            
            // Índices
            $table->index('curso_id');
            $table->index('status');
            $table->index('data_inicio');
            $table->index('data_conclusao');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('turmas');
    }
};
