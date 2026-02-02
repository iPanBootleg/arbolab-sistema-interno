<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MatriculaSeeder extends Seeder
{
    public function run(): void
    {
        $alunos = \App\Models\Aluno::all();
        $cursos = \App\Models\Curso::all();
        $turmas = \App\Models\Turma::all();

        foreach ($alunos as $index => $aluno) {
            // Cada aluno terá 1-3 cursos diferentes
            $quantidade_cursos = rand(1, 3);
            $cursos_selecionados = $cursos->random($quantidade_cursos)->unique('id')->values();

            foreach ($cursos_selecionados as $curso) {
                // 60% de chance de ter turma vinculada
                $turma = null;
                if (rand(1, 100) <= 60) {
                    $turma = $turmas->where('curso_id', $curso->id)->random();
                }

                // 70% de chance de estar regular, 20% cancelada, 10% trancada
                $aleatorio = rand(1, 100);
                if ($aleatorio <= 70) {
                    $situacao = 'regular';
                    $cancelada_em = null;
                    $cancelada_por = null;
                } elseif ($aleatorio <= 90) {
                    $situacao = 'cancelada';
                    $cancelada_em = now()->subDays(rand(1, 60));
                    $cancelada_por = 'Administrador';
                } else {
                    $situacao = 'trancada';
                    $cancelada_em = now()->subDays(rand(1, 30));
                    $cancelada_por = 'Aluno';
                }

                \App\Models\Matricula::create([
                    'aluno_id' => $aluno->id,
                    'curso_id' => $curso->id,
                    'turma_id' => $turma?->id,
                    'data_matricula' => now()->subMonths(rand(1, 6)),
                    'situacao_matricula' => $situacao,
                    'cancelada_em' => $cancelada_em,
                    'cancelada_por' => $cancelada_por,
                ]);
            }
        }
    }
}
