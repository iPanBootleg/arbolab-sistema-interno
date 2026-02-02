@extends('layouts.app')

@section('title', 'Editar Matrícula')
@section('header', 'Editar Matrícula')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-8">
    <form method="POST" action="{{ route('matriculas.update', $matricula) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-gray-50 p-4 rounded">
            <p class="text-sm text-gray-700"><strong>Aluno:</strong> {{ $matricula->aluno->nome }}</p>
            <p class="text-sm text-gray-700"><strong>Curso:</strong> {{ $matricula->curso->nome }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Turma</label>
            <select name="turma_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                <option value="">Nenhuma turma</option>
                @foreach ($turmas as $turma)
                    <option value="{{ $turma->id }}" {{ $matricula->turma_id === $turma->id ? 'selected' : '' }}>
                        {{ $turma->nome }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-4 pt-4">
            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg font-medium">
                Atualizar
            </button>
            <a href="{{ route('matriculas.show', $matricula) }}" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-900 py-2 rounded-lg font-medium text-center">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
