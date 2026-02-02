<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aluno;
use App\Models\Matricula;
use App\Models\Pagamento;
use App\Models\Certificado;
use App\Models\Curso;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $total_alunos = Aluno::count();
        $matriculas_ativas = Matricula::ativa()->count();
        $pagamentos_pendentes = Pagamento::pendente()->count();
        $receita_mes_atual = Pagamento::emDia()
            ->whereMonth('data_pagamento', now()->month)
            ->whereYear('data_pagamento', now()->year)
            ->sum('valor');

        $receita_por_mes = Pagamento::selectRaw("
            DATE_TRUNC('month', data_pagamento)::date as mes_data,
            SUM(valor) as total
        ")
            ->where('situacao_pagamento', 'em_dia')
            ->whereBetween('data_pagamento', [now()->subMonths(12), now()])
            ->whereNotNull('data_pagamento')
            ->groupByRaw("DATE_TRUNC('month', data_pagamento)")
            ->orderByRaw("DATE_TRUNC('month', data_pagamento)")
            ->get()
            ->map(function($item) {
                return [
                    'mes' => Carbon::parse($item->mes_data)->format('M/Y'),
                    'total' => (float) $item->total
                ];
            })
            ->toArray();

        $matriculas_por_curso = Matricula::where('situacao_matricula', 'regular')
            ->select('curso_id')
            ->with('curso:id,nome')
            ->get()
            ->groupBy('curso.nome')
            ->map->count()
            ->toArray();

        $certificados_por_status = Certificado::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status')
            ->toArray();

        $certificados_por_status = array_replace(
            ['valido' => 0, 'vencendo' => 0, 'vencido' => 0],
            $certificados_por_status
        );

        $pagamentos_status = Pagamento::selectRaw('situacao_pagamento, COUNT(*) as total')
            ->groupBy('situacao_pagamento')
            ->get()
            ->pluck('total', 'situacao_pagamento')
            ->toArray();

        $pagamentos_status = array_replace(
            ['em_dia' => 0, 'pendente' => 0],
            $pagamentos_status
        );

        $origem_alunos = Aluno::whereNotNull('empresa')
            ->where('empresa', '!=', '')
            ->selectRaw('empresa, COUNT(*) as total')
            ->groupBy('empresa')
            ->orderBy('total', 'DESC')
            ->limit(10)
            ->get()
            ->pluck('total', 'empresa')
            ->toArray();

        $pagamentos_proximos_vencimento = Pagamento::where('situacao_pagamento', 'pendente')
            ->whereBetween('data_vencimento', [now(), now()->addDays(7)])
            ->with(['matricula:id,aluno_id,curso_id', 'matricula.aluno:id,nome', 'matricula.curso:id,nome'])
            ->orderBy('data_vencimento')
            ->take(5)
            ->get();

        $certificados_vencendo = Certificado::whereIn('status', ['vencendo', 'valido'])
            ->whereBetween('data_vencimento', [now(), now()->addDays(30)])
            ->with(['matricula:id,aluno_id,curso_id', 'matricula.aluno:id,nome', 'matricula.curso:id,nome'])
            ->orderBy('data_vencimento')
            ->take(5)
            ->get();

        $cursos_turmas_matriculas = Curso::with([
            'turmas' => function($query) {
                $query->with([
                    'matriculas' => function($q) {
                        $q->where('situacao_matricula', 'regular')->select('id', 'turma_id');
                    }
                ])->select('id', 'curso_id', 'nome', 'status');
            }
        ])
            ->select('id', 'nome', 'norma')
            ->get()
            ->map(function($curso) {
                return [
                    'nome' => $curso->nome,
                    'norma' => $curso->norma,
                    'turmas' => $curso->turmas->map(function($turma) {
                        return [
                            'nome' => $turma->nome,
                            'status' => $turma->status,
                            'matriculas_ativas' => $turma->matriculas->count()
                        ];
                    })->toArray()
                ];
            })
            ->toArray();

        return view('dashboard.index', compact(
            'total_alunos',
            'matriculas_ativas',
            'pagamentos_pendentes',
            'receita_mes_atual',
            'receita_por_mes',
            'matriculas_por_curso',
            'certificados_por_status',
            'pagamentos_status',
            'origem_alunos',
            'pagamentos_proximos_vencimento',
            'certificados_vencendo',
            'cursos_turmas_matriculas'
        ));
    }
}
