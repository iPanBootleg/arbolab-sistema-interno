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
        Schema::create('pagamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('matricula_id')->constrained('matriculas')->onDelete('cascade')->comment('Referência à matrícula');
            $table->decimal('valor', 10, 2)->comment('Valor do pagamento');
            $table->dateTime('data_vencimento')->comment('Data de vencimento');
            $table->dateTime('data_pagamento')->nullable()->comment('Data que foi pago');
            $table->enum('situacao_pagamento', ['em_dia', 'pendente'])->default('pendente')->comment('Situação do pagamento');
            $table->text('observacoes')->nullable()->comment('Observações adicionais');
            $table->softDeletes();
            $table->timestamps();
            
            // Índices
            $table->index('matricula_id');
            $table->index('situacao_pagamento');
            $table->index('data_vencimento');
            $table->index('data_pagamento');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagamentos');
    }
};
