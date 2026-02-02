<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePagamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'matricula_id' => 'required|exists:matriculas,id',
            'valor' => 'required|numeric|min:0.01',
            'data_vencimento' => 'required|date',
            'data_pagamento' => 'nullable|date',
            'situacao_pagamento' => 'required|in:em_dia,pendente',
            'observacoes' => 'nullable|string|max:500',
        ];
    }
}
