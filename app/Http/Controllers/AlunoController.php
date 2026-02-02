<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Http\Requests\StoreAlunoRequest;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class AlunoController extends Controller
{
    public function index(Request $request)
    {
        $query = Aluno::select('id', 'nome', 'cpf', 'email', 'empresa');
        
        if ($request->has('busca') && $request->busca) {
            $query->busca($request->busca);
        }
        
        $alunos = $query->withCount('matriculas')
            ->orderBy('nome')
            ->paginate(15);
        
        return view('alunos.index', compact('alunos'));
    }

    public function create()
    {
        return view('alunos.create');
    }

    public function store(StoreAlunoRequest $request)
    {
        try {
            $aluno = Aluno::create($request->validated());
            
            Log::info("Aluno criado", [
                'aluno_id' => $aluno->id,
                'nome' => $aluno->nome,
                'user_id' => auth()->id(),
            ]);
            
            return redirect()->route('matriculas.create', ['aluno_id' => $aluno->id])
                ->with('success', 'Aluno registrado com sucesso! Agora registre uma matrícula.');
        } catch (QueryException $e) {
            Log::error("Erro ao criar aluno", ['error' => $e->getMessage()]);
            
            return back()
                ->withInput()
                ->with('error', 'Erro ao registrar aluno. Verifique se o CPF já não está registrado.');
        }
    }

    public function show(Aluno $aluno)
    {
        $aluno->load([
            'matriculas' => function ($query) {
                $query->select('id', 'aluno_id', 'curso_id', 'turma_id', 'data_matricula', 'situacao_matricula')
                      ->with([
                          'curso:id,nome',
                          'turma:id,nome,data_inicio,data_conclusao',
                          'pagamentos:id,matricula_id,valor,situacao_pagamento',
                          'certificado:id,matricula_id,codigo,status'
                      ])
                      ->orderBy('data_matricula', 'desc');
            }
        ]);
        
        return view('alunos.show', compact('aluno'));
    }

    public function edit(Aluno $aluno)
    {
        return view('alunos.edit', compact('aluno'));
    }

    public function update(StoreAlunoRequest $request, Aluno $aluno)
    {
        try {
            $aluno->update($request->validated());
            
            Log::info("Aluno atualizado", [
                'aluno_id' => $aluno->id,
                'user_id' => auth()->id(),
            ]);
            
            return redirect()->route('alunos.show', $aluno)
                ->with('success', 'Aluno atualizado com sucesso!');
        } catch (QueryException $e) {
            Log::error("Erro ao atualizar aluno", ['error' => $e->getMessage()]);
            
            return back()
                ->withInput()
                ->with('error', 'Erro ao atualizar aluno.');
        }
    }

    public function destroy(Aluno $aluno)
    {
        try {
            $aluno->delete();
            
            Log::info("Aluno removido", [
                'aluno_id' => $aluno->id,
                'user_id' => auth()->id(),
            ]);
            
            return redirect()->route('alunos.index')
                ->with('success', 'Aluno removido com sucesso.');
        } catch (QueryException $e) {
            Log::error("Erro ao remover aluno", ['error' => $e->getMessage()]);
            
            return back()->with('error', 'Erro ao remover aluno.');
        }
    }
}
