@extends('layouts.app')

@section('title', 'Detalhes do Certificado')
@section('header', 'Detalhes do Certificado')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-8">
    <div class="border-4 border-blue-600 rounded p-8 bg-gradient-to-br from-blue-50 to-white">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-blue-900">CERTIFICADO</h1>
            <p class="text-gray-700 mt-2">de conclusão de treinamento</p>
        </div>

        <div class="my-8 text-center space-y-4">
            <p class="text-gray-700">Certificamos que:</p>
            <p class="text-2xl font-bold text-gray-900">{{ $certificado->matricula->aluno->nome }}</p>
            <p class="text-gray-700">CPF: {{ $certificado->matricula->aluno->cpf }}</p>
        </div>

        <div class="my-8 text-center space-y-4">
            <p class="text-gray-700">Completou com êxito o curso:</p>
            <p class="text-xl font-bold text-blue-900">{{ $certificado->matricula->curso->nome }}</p>
            @if ($certificado->matricula->turma)
                <p class="text-gray-700">Turma: {{ $certificado->matricula->turma->nome }}</p>
            @endif
        </div>

        <div class="grid grid-cols-2 gap-8 my-8 text-center text-sm">
            <div>
                <p class="text-gray-700">Data de Emissão</p>
                <p class="text-lg font-bold">{{ $certificado->data_emissao->format('d \\d\\e F \\d\\e Y') }}</p>
            </div>
            <div>
                <p class="text-gray-700">Data de Vencimento</p>
                <p class="text-lg font-bold">{{ $certificado->data_vencimento->format('d \\d\\e F \\d\\e Y') }}</p>
            </div>
        </div>

        <div class="my-8 p-4 bg-blue-50 rounded border border-blue-200">
            <p class="text-center text-sm text-gray-700"><strong>Código do Certificado:</strong></p>
            <p class="text-center font-mono font-bold text-blue-900">{{ $certificado->codigo }}</p>
        </div>

        <div class="mt-8 pt-8 border-t-2 border-gray-300 flex justify-between">
            <div class="text-center text-xs">
                <div class="h-12 mb-2"></div>
                <p>_______________________</p>
                <p class="mt-1">Assinatura Responsável</p>
            </div>
            <div class="text-center">
                <p class="text-sm font-bold text-blue-900">Status: <span class="px-3 py-1 rounded
                    {{ $certificado->status === 'valido' ? 'bg-green-100 text-green-800' : '' }}
                    {{ $certificado->status === 'vencendo' ? 'bg-yellow-100 text-yellow-800' : '' }}
                    {{ $certificado->status === 'vencido' ? 'bg-red-100 text-red-800' : '' }}
                ">{{ ucfirst($certificado->status) }}</span></p>
            </div>
        </div>
    </div>

    <div class="mt-8 flex gap-4 justify-center">
        <a href="{{ route('certificados.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-900 px-6 py-2 rounded font-medium">
            Voltar
        </a>
        <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded font-medium">
            Imprimir
        </button>
    </div>
</div>
@endsection
