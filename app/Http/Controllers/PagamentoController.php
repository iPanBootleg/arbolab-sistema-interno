<?php

namespace App\Http\Controllers;

use App\Models\Pagamento;
use App\Models\Matricula;
use App\Http\Requests\StorePagamentoRequest;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class PagamentoController extends Controller
{
    public function index(Request $request)
    {
        $query = Pagamento::with([
            'matricula:id,aluno_id,curso_id',
            'matricula.aluno:id,nome',
            'matricula.curso:id,nome'
        ]);
        
        if ($request->has('status') && $request->status) {
            $query->where('situacao_pagamento', $request->status);
        }
        
        if ($request->has('data_inicio') && $request->data_inicio) {
            $query->where('data_vencimento', '>=', $request->data_inicio);
        }
        if ($request->has('data_fim') && $request->data_fim) {
            $query->where('data_vencimento', '<=', $request->data_fim);
        }
        
        $pagamentos = $query->orderBy('data_vencimento', 'desc')
            ->paginate(15);
        
        return view('pagamentos.index', compact('pagamentos'));
    }

    public function create()
    {
        $matriculas = Matricula::where('situacao_matricula', 'regular')
            ->select('id', 'aluno_id', 'curso_id')
            ->with([
                'aluno:id,nome',
                'curso:id,nome'
            ])
            ->orderBy('id', 'desc')
            ->get();
        
        return view('pagamentos.create', compact('matriculas'));
    }

    public function store(StorePagamentoRequest $request)
    {
        try {
            $pagamento = Pagamento::create($request->validated());
            
            Log::info("Pagamento criado", [
                'pagamento_id' => $pagamento->id,
                'matricula_id' => $pagamento->matricula_id,
                'valor' => $pagamento->valor,
                'user_id' => auth()->id(),
            ]);
            
            return redirect()->route('pagamentos.index')
                ->with('success', 'Pagamento registrado com sucesso!');
        } catch (QueryException $e) {
            Log::error("Erro ao criar pagamento", ['error' => $e->getMessage()]);
            
            return back()
                ->withInput()
                ->with('error', 'Erro ao registrar pagamento. Tente novamente.');
        }
    }

    public function show(Pagamento $pagamento)
    {
        $pagamento->load([
            'matricula:id,aluno_id,curso_id,data_matricula',
            'matricula.aluno:id,nome,cpf',
            'matricula.curso:id,nome'
        ]);
        
        return view('pagamentos.show', compact('pagamento'));
    }

    public function edit(Pagamento $pagamento)
    {
        $pagamento->load(['matricula:id,aluno_id,curso_id', 'matricula.aluno:id,nome', 'matricula.curso:id,nome']);
        
        return view('pagamentos.edit', compact('pagamento'));
    }

    public function update(StorePagamentoRequest $request, Pagamento $pagamento)
    {
        try {
            $pagamento->update($request->validated());
            
            Log::info("Pagamento atualizado", [
                'pagamento_id' => $pagamento->id,
                'situacao_pagamento' => $pagamento->situacao_pagamento,
                'user_id' => auth()->id(),
            ]);
            
            return redirect()->route('pagamentos.show', $pagamento)
                ->with('success', 'Pagamento atualizado com sucesso!');
        } catch (QueryException $e) {
            Log::error("Erro ao atualizar pagamento", ['error' => $e->getMessage()]);
            
            return back()
                ->withInput()
                ->with('error', 'Erro ao atualizar pagamento.');
        }
    }

    public function destroy(Pagamento $pagamento)
    {
        try {
            $pagamento->delete();
            
            Log::info("Pagamento removido", [
                'pagamento_id' => $pagamento->id,
                'user_id' => auth()->id(),
            ]);
            
            return redirect()->route('pagamentos.index')
                ->with('success', 'Pagamento removido com sucesso.');
        } catch (QueryException $e) {
            Log::error("Erro ao remover pagamento", ['error' => $e->getMessage()]);
            
            return back()->with('error', 'Erro ao remover pagamento.');
        }
    }
}
