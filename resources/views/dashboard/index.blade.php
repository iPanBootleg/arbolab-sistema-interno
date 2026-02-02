@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
<div class="space-y-8">
    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Total de Alunos</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $total_alunos }}</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0zM6 20a9 9 0 0118 0v2h2v-2a11 11 0 00-20 0v2h2v-2z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Matrículas Ativas</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $matriculas_ativas }}</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Pagamentos Pendentes</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $pagamentos_pendentes }}</p>
                </div>
                <div class="bg-red-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Receita (Mês)</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">R$ {{ number_format($receita_mes_atual, 2, ',', '.') }}</p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Receita por Mês -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Receita por Mês</h3>
            <canvas id="receita-chart"></canvas>
        </div>

        <!-- Matrículas por Curso -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Matrículas por Curso</h3>
            <canvas id="matriculas-chart"></canvas>
        </div>

        <!-- Origem de Alunos -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Origem de Alunos</h3>
            <canvas id="origem-chart"></canvas>
        </div>

        <!-- Certificados por Status -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Certificados por Status</h3>
            <canvas id="certificados-chart"></canvas>
        </div>

        <!-- Pagamentos Status -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Pagamentos: Em Dia vs Pendentes</h3>
            <canvas id="pagamentos-chart"></canvas>
        </div>
    </div>

    <!-- Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Próximos Vencimentos -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Próximos Vencimentos (7 dias)</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">Aluno</th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">Data</th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">Valor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($pagamentos_proximos_vencimento as $pagamento)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2">{{ $pagamento->matricula->aluno->nome }}</td>
                                <td class="px-4 py-2">{{ $pagamento->data_vencimento->format('d/m/Y') }}</td>
                                <td class="px-4 py-2">R$ {{ number_format($pagamento->valor, 2, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-2 text-center text-gray-500">Nenhum pagamento próximo</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Certificados Vencendo -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Certificados Vencendo (30 dias)</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">Aluno</th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">Vencimento</th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">Código</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($certificados_vencendo as $certificado)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2">{{ $certificado->matricula->aluno->nome }}</td>
                                <td class="px-4 py-2">{{ $certificado->data_vencimento->format('d/m/Y') }}</td>
                                <td class="px-4 py-2 font-mono text-xs">{{ substr($certificado->codigo, 0, 12) }}...</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-2 text-center text-gray-500">Nenhum certificado vencendo</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Cursos e Turmas -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Cursos, Turmas e Matrículas Ativas</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left font-semibold text-gray-700">Curso</th>
                        <th class="px-4 py-2 text-left font-semibold text-gray-700">Turma</th>
                        <th class="px-4 py-2 text-left font-semibold text-gray-700">Matrículas Ativas</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($cursos_turmas_matriculas as $curso)
                        @forelse ($curso['turmas'] as $index => $turma)
                            <tr class="hover:bg-gray-50">
                                @if ($index === 0)
                                    <td class="px-4 py-2 font-semibold text-gray-900" rowspan="{{ count($curso['turmas']) }}">{{ $curso['nome'] }}</td>
                                @endif
                                <td class="px-4 py-2">{{ $turma['nome'] }}</td>
                                <td class="px-4 py-2">
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-medium">{{ $turma['matriculas_ativas'] }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-4 py-2 font-semibold">{{ $curso['nome'] }}</td>
                                <td colspan="2" class="px-4 py-2 text-gray-500">Nenhuma turma</td>
                            </tr>
                        @endforelse
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-2 text-center text-gray-500">Nenhum curso cadastrado</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Receita por Mês
    new Chart(document.getElementById('receita-chart'), {
        type: 'line',
        data: {
            labels: {!! json_encode(array_column($receita_por_mes, 'mes')) !!},
            datasets: [{
                label: 'Receita (R$)',
                data: {!! json_encode(array_column($receita_por_mes, 'total')) !!},
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // Matrículas por Curso
    new Chart(document.getElementById('matriculas-chart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($matriculas_por_curso)) !!},
            datasets: [{
                label: 'Matrículas',
                data: {!! json_encode(array_values($matriculas_por_curso)) !!},
                backgroundColor: '#10B981'
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true } }
        }
    });

    // Origem de Alunos
    new Chart(document.getElementById('origem-chart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys($origem_alunos)) !!},
            datasets: [{
                data: {!! json_encode(array_values($origem_alunos)) !!},
                backgroundColor: ['#F59E0B', '#EF4444', '#8B5CF6', '#EC4899', '#14B8A6', '#F97316', '#06B6D4', '#84CC16', '#6366F1']
            }]
        },
        options: { responsive: true }
    });

    // Certificados por Status
    new Chart(document.getElementById('certificados-chart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($certificados_por_status)) !!},
            datasets: [{
                label: 'Certificados',
                data: {!! json_encode(array_values($certificados_por_status)) !!},
                backgroundColor: ['#10B981', '#F59E0B', '#EF4444']
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true } }
        }
    });

    // Pagamentos Status
    new Chart(document.getElementById('pagamentos-chart'), {
        type: 'doughnut',
        data: {
            labels: ['Em Dia', 'Pendente'],
            datasets: [{
                data: [{{ $pagamentos_status['em_dia'] ?? 0 }}, {{ $pagamentos_status['pendente'] ?? 0 }}],
                backgroundColor: ['#10B981', '#EF4444']
            }]
        },
        options: { responsive: true }
    });
</script>
@endsection
