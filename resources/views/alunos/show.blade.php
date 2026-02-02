@extends('layouts.app')

@section('title', 'Detalhes do Aluno')
@section('header', 'Detalhes do Aluno')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">{{ $aluno->nome }}</h2>
        <div class="grid grid-cols-2 gap-6 mb-6">
            <div>
                <p class="text-sm text-gray-600">CPF</p>
                <p class="text-lg font-bold text-gray-900">{{ $aluno->cpf }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Email</p>
                <p class="text-lg font-bold text-gray-900">{{ $aluno->email ?? '—' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Empresa</p>
                <p class="text-lg font-bold text-gray-900">{{ $aluno->empresa ?? '—' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Data de Cadastro</p>
                <p class="text-lg font-bold text-gray-900">{{ $aluno->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <div class="flex gap-2 pt-4 border-t">
            <a href="{{ route('alunos.edit', $aluno) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Editar</a>
            <a href="{{ route('matriculas.create', ['aluno_id' => $aluno->id]) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Nova Matrícula</a>
            <form method="POST" action="{{ route('alunos.destroy', $aluno) }}" class="inline">
                @csrf @method('DELETE')
                <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">Remover</button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Matrículas</h3>
        <div class="space-y-3">
            @forelse ($aluno->matriculas as $matricula)
                <a href="{{ route('matriculas.show', $matricula) }}" class="block p-4 bg-gray-50 rounded hover:bg-gray-100 border border-gray-200">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-medium text-gray-900">{{ $matricula->curso->nome }}</p>
                            <p class="text-sm text-gray-600">Turma: {{ $matricula->turma->nome ?? '—' }}</p>
                        </div>
                        <span class="px-2 py-1 rounded text-xs font-medium
                            {{ $matricula->situacao_matricula === 'regular' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $matricula->situacao_matricula === 'cancelada' ? 'bg-red-100 text-red-800' : '' }}
                            {{ $matricula->situacao_matricula === 'trancada' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        ">
                            {{ ucfirst($matricula->situacao_matricula) }}
                        </span>
                    </div>
                </a>
            @empty
                <p class="text-gray-500">Nenhuma matrícula registrada</p>
            @endforelse
        </div>
    </div>

    <a href="{{ route('alunos.index') }}" class="inline-block bg-gray-300 hover:bg-gray-400 text-gray-900 px-4 py-2 rounded">
        Voltar
    </a>
</div>
@endsection
