<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TurmaSeeder extends Seeder
{
    public function run(): void
    {
        $turmas = [
            // NR 12
            ['curso_id' => 1, 'nome' => 'NR 12 - Turma A (Jan/2026)', 'data_inicio' => '2026-01-15 08:00:00', 'data_conclusao' => '2026-01-17 17:00:00', 'status' => 'encerrada'],
            ['curso_id' => 1, 'nome' => 'NR 12 - Turma B (Fev/2026)', 'data_inicio' => '2026-02-10 08:00:00', 'data_conclusao' => '2026-02-12 17:00:00', 'status' => 'aberta'],
            ['curso_id' => 1, 'nome' => 'NR 12 - Turma C (Mar/2026)', 'data_inicio' => '2026-03-15 08:00:00', 'data_conclusao' => '2026-03-17 17:00:00', 'status' => 'aberta'],
            
            // NR 35
            ['curso_id' => 2, 'nome' => 'NR 35 - Turma A (Jan/2026)', 'data_inicio' => '2026-01-20 08:00:00', 'data_conclusao' => '2026-01-22 17:00:00', 'status' => 'encerrada'],
            ['curso_id' => 2, 'nome' => 'NR 35 - Turma B (Mar/2026)', 'data_inicio' => '2026-03-10 08:00:00', 'data_conclusao' => '2026-03-12 17:00:00', 'status' => 'aberta'],
            
            // NR 10
            ['curso_id' => 3, 'nome' => 'NR 10 - Turma A (Fev/2026)', 'data_inicio' => '2026-02-05 08:00:00', 'data_conclusao' => '2026-02-07 17:00:00', 'status' => 'aberta'],
            ['curso_id' => 3, 'nome' => 'NR 10 - Turma B (Abr/2026)', 'data_inicio' => '2026-04-01 08:00:00', 'data_conclusao' => '2026-04-03 17:00:00', 'status' => 'aberta'],
            
            // NR 33
            ['curso_id' => 4, 'nome' => 'NR 33 - Turma Única (Mar/2026)', 'data_inicio' => '2026-03-20 08:00:00', 'data_conclusao' => '2026-03-21 17:00:00', 'status' => 'aberta'],
            
            // Operador de Empilhadeira
            ['curso_id' => 5, 'nome' => 'Empilhadeira - Turma A (Fev/2026)', 'data_inicio' => '2026-02-15 08:00:00', 'data_conclusao' => '2026-02-20 17:00:00', 'status' => 'aberta'],
            ['curso_id' => 5, 'nome' => 'Empilhadeira - Turma B (Abr/2026)', 'data_inicio' => '2026-04-10 08:00:00', 'data_conclusao' => '2026-04-15 17:00:00', 'status' => 'aberta'],
            
            // Primeiros Socorros
            ['curso_id' => 6, 'nome' => 'Primeiros Socorros - Turma A (Jan/2026)', 'data_inicio' => '2026-01-25 09:00:00', 'data_conclusao' => '2026-01-25 12:00:00', 'status' => 'encerrada'],
            ['curso_id' => 6, 'nome' => 'Primeiros Socorros - Turma B (Mar/2026)', 'data_inicio' => '2026-03-05 09:00:00', 'data_conclusao' => '2026-03-05 12:00:00', 'status' => 'aberta'],
            
            // GHS
            ['curso_id' => 7, 'nome' => 'GHS - Turma Única (Fev/2026)', 'data_inicio' => '2026-02-20 08:00:00', 'data_conclusao' => '2026-02-20 17:00:00', 'status' => 'aberta'],
            
            // NR 6
            ['curso_id' => 8, 'nome' => 'NR 6 - Turma A (Jan/2026)', 'data_inicio' => '2026-01-10 08:00:00', 'data_conclusao' => '2026-01-10 17:00:00', 'status' => 'encerrada'],
            ['curso_id' => 8, 'nome' => 'NR 6 - Turma B (Mar/2026)', 'data_inicio' => '2026-03-25 08:00:00', 'data_conclusao' => '2026-03-25 17:00:00', 'status' => 'aberta'],
            
            // Inspetor de Segurança
            ['curso_id' => 9, 'nome' => 'Inspetor - Turma A (Jan-Fev/2026)', 'data_inicio' => '2026-01-05 08:00:00', 'data_conclusao' => '2026-02-28 17:00:00', 'status' => 'encerrada'],
            ['curso_id' => 9, 'nome' => 'Inspetor - Turma B (Abr-Mai/2026)', 'data_inicio' => '2026-04-05 08:00:00', 'data_conclusao' => '2026-05-30 17:00:00', 'status' => 'aberta'],
            
            // NR 23
            ['curso_id' => 10, 'nome' => 'NR 23 - Turma A (Fev/2026)', 'data_inicio' => '2026-02-25 08:00:00', 'data_conclusao' => '2026-02-27 17:00:00', 'status' => 'aberta'],
        ];

        foreach ($turmas as $turma) {
            \App\Models\Turma::create($turma);
        }
    }
}
