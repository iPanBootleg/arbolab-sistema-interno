@extends('layouts.app')

@section('title', 'Nova Matrícula')
@section('header', 'Nova Matrícula')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-8">
    <form method="POST" action="{{ route('matriculas.store') }}" class="space-y-6">
        @csrf

        @if ($aluno)
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <p class="text-sm text-gray-700"><strong>Aluno:</strong> {{ $aluno->nome }}</p>
                <p class="text-sm text-gray-700"><strong>CPF:</strong> {{ $aluno->cpf }}</p>
                <input type="hidden" name="aluno_id" value="{{ $aluno->id }}">
            </div>
        @else
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Aluno *</label>
                <select name="aluno_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                    <option value="">Selecione um aluno</option>
                    @foreach (\App\Models\Aluno::all() as $a)
                        <option value="{{ $a->id }}">{{ $a->nome }} ({{ $a->cpf }})</option>
                    @endforeach
                </select>
                @error('aluno_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        @endif

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Curso *</label>
            <select name="curso_id" id="curso_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                <option value="">Selecione um curso</option>
                @foreach ($cursos as $curso)
                    <option value="{{ $curso->id }}">{{ $curso->nome }}</option>
                @endforeach
            </select>
            @error('curso_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Turma (Opcional)</label>
            <select name="turma_id" id="turma_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                <option value="">Nenhuma turma</option>
            </select>
            @error('turma_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-4 pt-4">
            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg font-medium">
                Registrar Matrícula
            </button>
            <a href="{{ route('matriculas.index') }}" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-900 py-2 rounded-lg font-medium text-center">
                Cancelar
            </a>
        </div>
    </form>
</div>

<script>
document.getElementById('curso_id').addEventListener('change', function() {
    const cursoId = this.value;
    const turmaSelect = document.getElementById('turma_id');
    turmaSelect.innerHTML = '<option value="">Nenhuma turma</option>';
    
    if (cursoId) {
        fetch(`/api/cursos/${cursoId}/turmas`)
            .then(r => r.json())
            .then(data => {
                data.forEach(turma => {
                    const option = document.createElement('option');
                    option.value = turma.id;
                    option.textContent = turma.nome;
                    turmaSelect.appendChild(option);
                });
            })
            .catch(() => {
                // Fallback: load all turmas for this course
                @php
                    $todos_cursos = \App\Models\Curso::with('turmas')->get();
                @endphp
                const curso = {!! json_encode($todos_cursos->keyBy('id')) !!}[cursoId];
                if (curso && curso.turmas) {
                    curso.turmas.forEach(turma => {
                        const option = document.createElement('option');
                        option.value = turma.id;
                        option.textContent = turma.nome;
                        turmaSelect.appendChild(option);
                    });
                }
            });
    }
});
</script>
@endsection
