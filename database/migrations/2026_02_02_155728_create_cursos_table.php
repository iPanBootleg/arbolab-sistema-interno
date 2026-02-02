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
        Schema::create('cursos', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 255)->unique()->comment('Nome do curso');
            $table->text('descricao')->nullable()->comment('Descrição detalhada do curso');
            $table->string('thumbnail_path', 500)->nullable()->comment('Caminho da imagem (thumbnail)');
            $table->unsignedInteger('validade_certificado_meses')->default(12)->comment('Validade do certificado em meses');
            $table->string('norma', 100)->nullable()->comment('Norma reguladora (NR, ABNT, etc)');
            $table->softDeletes();
            $table->timestamps();
            
            // Índices
            $table->index('nome');
            $table->index('norma');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cursos');
    }
};
