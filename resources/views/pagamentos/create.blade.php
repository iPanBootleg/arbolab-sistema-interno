@extends('layouts.app')

@section('title', 'Novo Pagamento')
@section('header', 'Novo Pagamento')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-8">
    <form method="POST" action="{{ route('pagamentos.store') }}" class="space-y-6">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Matrícula *</label>
            <select name="matricula_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                <option value="">Selecione uma matrícula</option>
                @foreach ($matriculas as $m)
                    <option value="{{ $m->id }}">{{ $m->aluno->nome }} - {{ $m->curso->nome }}</option>
                @endforeach
            </select>
            @error('matricula_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Valor (R$) *</label>
            <input type="number" step="0.01" name="valor" value="{{ old('valor') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
            @error('valor') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Data de Vencimento *</label>
            <input type="date" name="data_vencimento" value="{{ old('data_vencimento') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
            @error('data_vencimento') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Data de Pagamento</label>
            <input type="date" name="data_pagamento" value="{{ old('data_pagamento') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
            @error('data_pagamento') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Situação *</label>
            <select name="situacao_pagamento" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                <option value="pendente">Pendente</option>
                <option value="em_dia">Em Dia</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Observações</label>
            <textarea name="observacoes" class="w-full px-4 py-2 border border-gray-300 rounded-lg" rows="3"></textarea>
        </div>

        <div class="flex gap-4 pt-4">
            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg font-medium">
                Registrar Pagamento
            </button>
            <a href="{{ route('pagamentos.index') }}" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-900 py-2 rounded-lg font-medium text-center">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
