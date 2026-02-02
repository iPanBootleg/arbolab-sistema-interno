@extends('layouts.app')

@section('title', 'Certificados')
@section('header', 'Certificados')

@section('content')
<div class="space-y-6">
    <h2 class="text-2xl font-bold text-gray-900">Gestão de Certificados</h2>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left font-medium text-gray-700 uppercase">Aluno</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-700 uppercase">Curso</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-700 uppercase">Código</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-700 uppercase">Emissão</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-700 uppercase">Vencimento</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-700 uppercase">Status</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-700 uppercase">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($certificados as $cert)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-3 font-medium text-gray-900">{{ $cert->matricula->aluno->nome }}</td>
                        <td class="px-6 py-3 text-gray-600">{{ $cert->matricula->curso->nome }}</td>
                        <td class="px-6 py-3 font-mono text-xs">{{ $cert->codigo }}</td>
                        <td class="px-6 py-3 text-gray-600">{{ $cert->data_emissao->format('d/m/Y') }}</td>
                        <td class="px-6 py-3 text-gray-600">{{ $cert->data_vencimento->format('d/m/Y') }}</td>
                        <td class="px-6 py-3">
                            <span class="px-2 py-1 rounded text-xs font-medium
                                {{ $cert->status === 'valido' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $cert->status === 'vencendo' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $cert->status === 'vencido' ? 'bg-red-100 text-red-800' : '' }}
                            ">
                                {{ ucfirst($cert->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-3">
                            <a href="{{ route('certificados.show', $cert) }}" class="text-blue-600">Ver</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">Nenhum certificado registrado</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex justify-center">
        {{ $certificados->links() }}
    </div>
</div>
@endsection
