<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMatriculaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'aluno_id' => 'required|exists:alunos,id',
            'curso_id' => 'required|exists:cursos,id',
            'turma_id' => 'nullable|exists:turmas,id',
        ];
    }

    public function messages(): array
    {
        return [
            'aluno_id.required' => 'O aluno é obrigatório.',
            'aluno_id.exists' => 'Aluno inválido.',
            'curso_id.required' => 'O curso é obrigatório.',
            'curso_id.exists' => 'Curso inválido.',
            'turma_id.exists' => 'Turma inválida.',
        ];
    }
}
