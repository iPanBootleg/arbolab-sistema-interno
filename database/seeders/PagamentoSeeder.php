<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PagamentoSeeder extends Seeder
{
    public function run(): void
    {
        $matriculas = \App\Models\Matricula::all();

        foreach ($matriculas as $matricula) {
            // Criar 1-3 pagamentos por matrícula
            $quantidade_pagamentos = rand(1, 3);

            for ($i = 1; $i <= $quantidade_pagamentos; $i++) {
                $valor = rand(100, 500) + (rand(0, 99) / 100);
                
                // Datas de vencimento escalonadas
                $data_vencimento = now()->addMonths($i)->startOfMonth();

                // 60% em dia (pagamento realizado), 40% pendente
                $aleatorio = rand(1, 100);
                if ($aleatorio <= 60) {
                    $situacao = 'em_dia';
                    $data_pagamento = $data_vencimento->copy()->subDays(rand(0, 15));
                } else {
                    $situacao = 'pendente';
                    $data_pagamento = null;
                }

                \App\Models\Pagamento::create([
                    'matricula_id' => $matricula->id,
                    'valor' => $valor,
                    'data_vencimento' => $data_vencimento,
                    'data_pagamento' => $data_pagamento,
                    'situacao_pagamento' => $situacao,
                    'observacoes' => $aleatorio > 80 ? 'Pagamento com atraso de ' . rand(1, 30) . ' dias' : null,
                ]);
            }
        }
    }
}
