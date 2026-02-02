@extends('layouts.app')

@section('title', 'Alunos')
@section('header', 'Alunos')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-900">Gestão de Alunos</h2>
        <a href="{{ route('alunos.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            + Novo Aluno
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Nome</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">CPF</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Empresa</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Matrículas</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($alunos as $aluno)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-3 text-sm font-medium text-gray-900">{{ $aluno->nome }}</td>
                        <td class="px-6 py-3 text-sm text-gray-600">{{ substr($aluno->cpf, 0, 3) }}.***.**-**</td>
                        <td class="px-6 py-3 text-sm text-gray-600">{{ $aluno->email ?? '—' }}</td>
                        <td class="px-6 py-3 text-sm text-gray-600">{{ $aluno->empresa ?? '—' }}</td>
                        <td class="px-6 py-3 text-sm"><span class="bg-blue-100 text-blue-800 px-2 py-1 rounded">{{ $aluno->matriculas_count }}</span></td>
                        <td class="px-6 py-3 text-sm space-x-2">
                            <a href="{{ route('alunos.show', $aluno) }}" class="text-blue-600 hover:text-blue-900">Ver</a>
                            <a href="{{ route('alunos.edit', $aluno) }}" class="text-yellow-600 hover:text-yellow-900">Editar</a>
                            <form method="POST" action="{{ route('alunos.destroy', $aluno) }}" class="inline">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:text-red-900">Remover</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">Nenhum aluno cadastrado</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex justify-center">
        {{ $alunos->links() }}
    </div>
</div>
@endsection
