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
        Schema::create('certificados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('matricula_id')->constrained('matriculas')->onDelete('cascade')->comment('Referência à matrícula');
            $table->string('codigo', 100)->unique()->comment('Código único do certificado');
            $table->dateTime('data_emissao')->comment('Data de emissão');
            $table->dateTime('data_vencimento')->comment('Data de vencimento');
            $table->enum('status', ['valido', 'vencendo', 'vencido'])->default('valido')->comment('Status do certificado');
            $table->softDeletes();
            $table->timestamps();
            
            // Índices
            $table->index('matricula_id');
            $table->index('codigo');
            $table->index('status');
            $table->index('data_vencimento');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificados');
    }
};
