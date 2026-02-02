@extends('layouts.app')

@section('title', 'Detalhes da Matrícula')
@section('header', 'Detalhes da Matrícula')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="grid grid-cols-2 gap-6 mb-6">
            <div>
                <p class="text-sm text-gray-600">Aluno</p>
                <p class="text-lg font-bold text-gray-900">{{ $matricula->aluno->nome }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Curso</p>
                <p class="text-lg font-bold text-gray-900">{{ $matricula->curso->nome }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Turma</p>
                <p class="text-lg font-bold text-gray-900">{{ $matricula->turma->nome ?? '—' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Status</p>
                <p class="text-lg font-bold">
                    <span class="px-3 py-1 rounded
                        {{ $matricula->situacao_matricula === 'regular' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $matricula->situacao_matricula === 'cancelada' ? 'bg-red-100 text-red-800' : '' }}
                        {{ $matricula->situacao_matricula === 'trancada' ? 'bg-yellow-100 text-yellow-800' : '' }}
                    ">
                        {{ ucfirst($matricula->situacao_matricula) }}
                    </span>
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Data de Matrícula</p>
                <p class="text-lg font-bold text-gray-900">{{ $matricula->data_matricula->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        @if ($matricula->situacao_matricula === 'regular')
            <div class="flex gap-2 pt-4 border-t">
                <form method="POST" action="{{ route('matriculas.trancar', $matricula) }}" class="inline">
                    @csrf
                    <button class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded">Trancar</button>
                </form>
                <form method="POST" action="{{ route('matriculas.cancelar', $matricula) }}" class="inline">
                    @csrf
                    <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">Cancelar</button>
                </form>
            </div>
        @else
            <form method="POST" action="{{ route('matriculas.reativar', $matricula) }}" class="pt-4 border-t inline">
                @csrf
                <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Reativar Matrícula</button>
            </form>
        @endif
    </div>

    <div class="grid grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Pagamentos</h3>
            <div class="space-y-2">
                @forelse ($matricula->pagamentos as $pagamento)
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                        <div>
                            <p class="text-sm font-medium">R$ {{ number_format($pagamento->valor, 2, ',', '.') }}</p>
                            <p class="text-xs text-gray-600">Vencimento: {{ $pagamento->data_vencimento->format('d/m/Y') }}</p>
                        </div>
                        <span class="px-2 py-1 rounded text-xs font-medium
                            {{ $pagamento->situacao_pagamento === 'em_dia' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}
                        ">
                            {{ $pagamento->situacao_pagamento === 'em_dia' ? 'Em Dia' : 'Pendente' }}
                        </span>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">Nenhum pagamento registrado</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Certificado</h3>
            @if ($matricula->certificado)
                <div class="space-y-2">
                    <p><strong>Código:</strong> {{ $matricula->certificado->codigo }}</p>
                    <p><strong>Emissão:</strong> {{ $matricula->certificado->data_emissao->format('d/m/Y') }}</p>
                    <p><strong>Vencimento:</strong> {{ $matricula->certificado->data_vencimento->format('d/m/Y') }}</p>
                    <p><strong>Status:</strong> <span class="px-2 py-1 rounded text-xs font-medium
                        {{ $matricula->certificado->status === 'valido' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $matricula->certificado->status === 'vencendo' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $matricula->certificado->status === 'vencido' ? 'bg-red-100 text-red-800' : '' }}
                    ">{{ ucfirst($matricula->certificado->status) }}</span></p>
                </div>
            @else
                <p class="text-gray-500 text-sm">Nenhum certificado emitido</p>
            @endif
        </div>
    </div>

    <a href="{{ route('matriculas.index') }}" class="inline-block bg-gray-300 hover:bg-gray-400 text-gray-900 px-4 py-2 rounded">
        Voltar
    </a>
</div>
@endsection
