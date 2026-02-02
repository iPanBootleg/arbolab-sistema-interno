@extends('layouts.app')

@section('title', 'Matrículas')
@section('header', 'Matrículas')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-900">Gestão de Matrículas</h2>
        <a href="{{ route('matriculas.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            + Nova Matrícula
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Aluno</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Curso</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Turma</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Data</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($matriculas as $matricula)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-3 text-sm font-medium text-gray-900">{{ $matricula->aluno->nome }}</td>
                        <td class="px-6 py-3 text-sm text-gray-600">{{ $matricula->curso->nome }}</td>
                        <td class="px-6 py-3 text-sm text-gray-600">{{ $matricula->turma->nome ?? '—' }}</td>
                        <td class="px-6 py-3 text-sm">
                            <span class="px-2 py-1 rounded text-xs font-medium
                                {{ $matricula->situacao_matricula === 'regular' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $matricula->situacao_matricula === 'cancelada' ? 'bg-red-100 text-red-800' : '' }}
                                {{ $matricula->situacao_matricula === 'trancada' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            ">
                                {{ ucfirst($matricula->situacao_matricula) }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-sm text-gray-600">{{ $matricula->data_matricula->format('d/m/Y') }}</td>
                        <td class="px-6 py-3 text-sm space-x-2">
                            <a href="{{ route('matriculas.show', $matricula) }}" class="text-blue-600">Ver</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">Nenhuma matrícula cadastrada</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex justify-center">
        {{ $matriculas->links() }}
    </div>
</div>
@endsection
