@extends('layouts.app')

@section('title', 'Detalhes do Pagamento')
@section('header', 'Detalhes do Pagamento')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-8">
    <div class="space-y-6">
        <div class="bg-gray-50 p-6 rounded-lg">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Informações do Pagamento</h2>
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-gray-600">Aluno</p>
                    <p class="font-bold text-gray-900">{{ $pagamento->matricula->aluno->nome }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Curso</p>
                    <p class="font-bold text-gray-900">{{ $pagamento->matricula->curso->nome }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Valor</p>
                    <p class="text-2xl font-bold text-blue-600">R$ {{ number_format($pagamento->valor, 2, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Situação</p>
                    <span class="inline-block px-3 py-1 rounded font-medium
                        {{ $pagamento->situacao_pagamento === 'em_dia' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}
                    ">
                        {{ $pagamento->situacao_pagamento === 'em_dia' ? 'Em Dia' : 'Pendente' }}
                    </span>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Data de Vencimento</p>
                    <p class="font-bold text-gray-900">{{ $pagamento->data_vencimento->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Data de Pagamento</p>
                    <p class="font-bold text-gray-900">{{ $pagamento->data_pagamento?->format('d/m/Y') ?? '—' }}</p>
                </div>
            </div>
        </div>

        @if ($pagamento->observacoes)
            <div class="bg-blue-50 border border-blue-200 rounded p-6">
                <p class="text-sm text-gray-600 mb-2">Observações</p>
                <p class="text-gray-800">{{ $pagamento->observacoes }}</p>
            </div>
        @endif

        <div class="flex gap-4 pt-4">
            <a href="{{ route('pagamentos.edit', $pagamento) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded font-medium">
                Editar
            </a>
            <a href="{{ route('pagamentos.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-900 px-6 py-2 rounded font-medium">
                Voltar
            </a>
        </div>
    </div>
</div>
@endsection
