<?php

namespace App\Http\Controllers;

use App\Models\Certificado;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class CertificadoController extends Controller
{
    public function index(Request $request)
    {
        $query = Certificado::with([
            'matricula:id,aluno_id,curso_id',
            'matricula.aluno:id,nome,cpf',
            'matricula.curso:id,nome'
        ]);

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('data_inicio') && $request->data_inicio) {
            $query->where('data_vencimento', '>=', $request->data_inicio);
        }
        if ($request->has('data_fim') && $request->data_fim) {
            $query->where('data_vencimento', '<=', $request->data_fim);
        }

        $certificados = $query->orderBy('data_vencimento', 'desc')
            ->paginate(15);
        
        return view('certificados.index', compact('certificados'));
    }

    public function show(Certificado $certificado)
    {
        $certificado->load([
            'matricula:id,aluno_id,curso_id,turma_id',
            'matricula.aluno:id,nome,cpf,email,empresa',
            'matricula.curso:id,nome,norma',
            'matricula.turma:id,nome'
        ]);

        Log::info("Certificado visualizado", [
            'certificado_id' => $certificado->id,
            'aluno_id' => $certificado->matricula->aluno_id,
            'user_id' => auth()->id(),
        ]);
        
        return view('certificados.show', compact('certificado'));
    }
}
