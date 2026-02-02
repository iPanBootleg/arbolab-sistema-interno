@extends('layouts.app')

@section('title', 'Editar Aluno')
@section('header', 'Editar Aluno')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-8">
    <form method="POST" action="{{ route('alunos.update', $aluno) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Nome *</label>
            <input type="text" name="nome" value="{{ $aluno->nome }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
            @error('nome') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">CPF (11 dígitos) *</label>
            <input type="text" name="cpf" placeholder="00000000000" value="{{ $aluno->cpf }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
            @error('cpf') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
            <input type="email" name="email" value="{{ $aluno->email }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
            @error('email') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Empresa</label>
            <input type="text" name="empresa" value="{{ $aluno->empresa }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
            @error('empresa') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-4 pt-4">
            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg font-medium">
                Atualizar Aluno
            </button>
            <a href="{{ route('alunos.show', $aluno) }}" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-900 py-2 rounded-lg font-medium text-center">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
