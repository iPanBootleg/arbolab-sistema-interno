<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CertificadoSeeder extends Seeder
{
    public function run(): void
    {
        $matriculas = \App\Models\Matricula::where('situacao_matricula', 'regular')->get();

        foreach ($matriculas as $matricula) {
            // Apenas 70% das matrículas regulares têm certificado
            if (rand(1, 100) > 70) {
                continue;
            }

            $curso = $matricula->curso;
            $validade_meses = $curso->validade_certificado_meses;

            // Data de emissão: data da matrícula + 1-3 meses
            $data_emissao = $matricula->data_matricula->addMonths(rand(1, 3));
            
            // Data de vencimento baseada em validade
            $data_vencimento = $data_emissao->copy()->addMonths($validade_meses);

            // Definir status baseado no vencimento
            $dias_para_vencer = now()->diffInDays($data_vencimento);
            if ($dias_para_vencer < 0) {
                $status = 'vencido';
            } elseif ($dias_para_vencer <= 30) {
                $status = 'vencendo';
            } else {
                $status = 'valido';
            }

            \App\Models\Certificado::create([
                'matricula_id' => $matricula->id,
                'codigo' => 'CERT-' . date('YmdHis') . '-' . str_pad($matricula->id, 5, '0', STR_PAD_LEFT),
                'data_emissao' => $data_emissao,
                'data_vencimento' => $data_vencimento,
                'status' => $status,
            ]);
        }
    }
}
