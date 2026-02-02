<?php

namespace App\Http\Controllers;

use App\Models\Matricula;
use App\Models\Aluno;
use App\Models\Curso;
use App\Models\Turma;
use App\Http\Requests\StoreMatriculaRequest;
use App\Http\Requests\UpdateMatriculaRequest;
use Illuminate\Database\Eloquent\UniqueConstraintViolationException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class MatriculaController extends Controller
{
    public function index()
    {
        $matriculas = Matricula::with([
            'aluno:id,nome,cpf',
            'curso:id,nome',
            'turma:id,nome,status'
        ])
            ->orderBy('data_matricula', 'desc')
            ->paginate(15);
        
        return view('matriculas.index', compact('matriculas'));
    }

    public function create()
    {
        $aluno_id = request('aluno_id');
        $aluno = $aluno_id ? Aluno::select('id', 'nome', 'cpf', 'email', 'empresa')->find($aluno_id) : null;
        
        $cursos = Curso::select('id', 'nome', 'norma')
            ->comTurmasAtivas()
            ->ordenadosPorNome()
            ->get();
        
        return view('matriculas.create', compact('aluno', 'cursos'));
    }

    public function store(StoreMatriculaRequest $request)
    {
        try {
            $jaMembra = Matricula::where('aluno_id', $request->aluno_id)
                ->where('curso_id', $request->curso_id)
                ->exists();

            if ($jaMembra) {
                return back()
                    ->withInput()
                    ->with('error', 'Este aluno já está matriculado neste curso. Verifique o histórico de matrículas.');
            }

            $matricula = Matricula::create([
                ...$request->validated(),
                'data_matricula' => now(),
                'situacao_matricula' => 'regular',
            ]);

            Log::info("Matrícula criada", [
                'matricula_id' => $matricula->id,
                'aluno_id' => $matricula->aluno_id,
                'curso_id' => $matricula->curso_id,
                'user_id' => auth()->id(),
            ]);

            return redirect()->route('matriculas.show', $matricula)
                ->with('success', 'Matrícula registrada com sucesso!');
        } catch (QueryException $e) {
            Log::error("Erro ao criar matrícula", ['error' => $e->getMessage()]);
            
            return back()
                ->withInput()
                ->with('error', 'Erro ao registrar matrícula. Tente novamente.');
        }
    }

    public function show(Matricula $matricula)
    {
        $matricula->load([
            'aluno:id,nome,cpf,email,empresa',
            'curso:id,nome,descricao,norma',
            'turma:id,nome,data_inicio,data_conclusao,status',
            'pagamentos' => function ($query) {
                $query->select('id', 'matricula_id', 'valor', 'data_vencimento', 'data_pagamento', 'situacao_pagamento')
                      ->orderBy('data_vencimento', 'desc');
            },
            'certificado:id,matricula_id,codigo,data_emissao,data_vencimento,status'
        ]);
        
        return view('matriculas.show', compact('matricula'));
    }

    public function edit(Matricula $matricula)
    {
        $matricula->load('aluno:id,nome', 'curso:id,nome');
        
        $turmas = $matricula->curso->turmas()
            ->select('id', 'nome', 'status', 'data_inicio', 'data_conclusao')
            ->ordenadas()
            ->get();
        
        return view('matriculas.edit', compact('matricula', 'turmas'));
    }

    public function update(UpdateMatriculaRequest $request, Matricula $matricula)
    {
        try {
            $matricula->update($request->validated());
            
            Log::info("Matrícula atualizada", [
                'matricula_id' => $matricula->id,
                'turma_id' => $request->turma_id,
                'user_id' => auth()->id(),
            ]);
            
            return redirect()->route('matriculas.show', $matricula)
                ->with('success', 'Matrícula atualizada com sucesso!');
        } catch (QueryException $e) {
            Log::error("Erro ao atualizar matrícula", ['error' => $e->getMessage()]);
            
            return back()
                ->withInput()
                ->with('error', 'Erro ao atualizar matrícula. Tente novamente.');
        }
    }

    public function destroy(Matricula $matricula)
    {
        try {
            $matricula->delete();
            
            Log::info("Matrícula removida", [
                'matricula_id' => $matricula->id,
                'user_id' => auth()->id(),
            ]);
            
            return redirect()->route('matriculas.index')
                ->with('success', 'Matrícula removida com sucesso.');
        } catch (QueryException $e) {
            Log::error("Erro ao remover matrícula", ['error' => $e->getMessage()]);
            
            return back()->with('error', 'Erro ao remover matrícula.');
        }
    }

    public function cancelar(Matricula $matricula)
    {
        try {
            $matricula->cancelar(auth()->user()->name);
            
            Log::info("Matrícula cancelada", [
                'matricula_id' => $matricula->id,
                'cancelada_por' => auth()->user()->name,
            ]);
            
            return back()->with('success', 'Matrícula cancelada com sucesso!');
        } catch (QueryException $e) {
            Log::error("Erro ao cancelar matrícula", ['error' => $e->getMessage()]);
            return back()->with('error', 'Erro ao cancelar matrícula.');
        }
    }

    public function trancar(Matricula $matricula)
    {
        try {
            $matricula->trancar(auth()->user()->name);
            
            Log::info("Matrícula trancada", [
                'matricula_id' => $matricula->id,
                'trancada_por' => auth()->user()->name,
            ]);
            
            return back()->with('success', 'Matrícula trancada com sucesso!');
        } catch (QueryException $e) {
            Log::error("Erro ao trancar matrícula", ['error' => $e->getMessage()]);
            return back()->with('error', 'Erro ao trancar matrícula.');
        }
    }

    public function reativar(Matricula $matricula)
    {
        try {
            $matricula->reativar();
            
            Log::info("Matrícula reativada", [
                'matricula_id' => $matricula->id,
                'reativada_por' => auth()->user()->name,
            ]);
            
            return back()->with('success', 'Matrícula reativada com sucesso!');
        } catch (QueryException $e) {
            Log::error("Erro ao reativar matrícula", ['error' => $e->getMessage()]);
            return back()->with('error', 'Erro ao reativar matrícula.');
        }
    }
}
