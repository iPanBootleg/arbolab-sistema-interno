@extends('layouts.app')

@section('title', 'Pagamentos')
@section('header', 'Pagamentos')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-900">Gestão de Pagamentos</h2>
        <a href="{{ route('pagamentos.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            + Novo Pagamento
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left font-medium text-gray-700 uppercase">Aluno</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-700 uppercase">Curso</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-700 uppercase">Valor</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-700 uppercase">Vencimento</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-700 uppercase">Status</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-700 uppercase">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($pagamentos as $pagamento)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-3 font-medium text-gray-900">{{ $pagamento->matricula->aluno->nome }}</td>
                        <td class="px-6 py-3 text-gray-600">{{ $pagamento->matricula->curso->nome }}</td>
                        <td class="px-6 py-3">R$ {{ number_format($pagamento->valor, 2, ',', '.') }}</td>
                        <td class="px-6 py-3 text-gray-600">{{ $pagamento->data_vencimento->format('d/m/Y') }}</td>
                        <td class="px-6 py-3">
                            <span class="px-2 py-1 rounded text-xs font-medium
                                {{ $pagamento->situacao_pagamento === 'em_dia' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}
                            ">
                                {{ $pagamento->situacao_pagamento === 'em_dia' ? 'Em Dia' : 'Pendente' }}
                            </span>
                        </td>
                        <td class="px-6 py-3 space-x-2">
                            <a href="{{ route('pagamentos.edit', $pagamento) }}" class="text-blue-600">Editar</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">Nenhum pagamento registrado</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex justify-center">
        {{ $pagamentos->links() }}
    </div>
</div>
@endsection
