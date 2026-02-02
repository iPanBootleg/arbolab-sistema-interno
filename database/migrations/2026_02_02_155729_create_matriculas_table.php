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
        Schema::create('matriculas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aluno_id')->constrained('alunos')->onDelete('cascade')->comment('Referência ao aluno');
            $table->foreignId('curso_id')->constrained('cursos')->onDelete('cascade')->comment('Referência ao curso');
            $table->foreignId('turma_id')->nullable()->constrained('turmas')->onDelete('set null')->comment('Referência à turma');
            $table->dateTime('data_matricula')->comment('Data da matrícula');
            $table->enum('situacao_matricula', ['regular', 'cancelada', 'trancada'])->default('regular')->comment('Status da matrícula');
            $table->dateTime('cancelada_em')->nullable()->comment('Data do cancelamento/trancamento');
            $table->string('cancelada_por', 255)->nullable()->comment('Quem cancelou/trancou');
            $table->softDeletes();
            $table->timestamps();

            // Constraint: um aluno não pode ter mais de uma matrícula no mesmo curso
            $table->unique(['aluno_id', 'curso_id']);
            
            // Índices para performance
            $table->index('aluno_id');
            $table->index('curso_id');
            $table->index('turma_id');
            $table->index('situacao_matricula');
            $table->index('data_matricula');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matriculas');
    }
};
