@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <div class="mb-4 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="flex items-center gap-2 text-2xl font-bold text-gray-900">
                <i class="fas fa-user-graduate text-green-600"></i>
                Dashboard Operacional - Assessor
            </h1>
            <p class="text-gray-500">Gestão de tarefas e comunicação estratégica</p>
        </div>
        <div class="flex items-center gap-3">
            <x-badge variant="success">
                <i class="fas fa-user-graduate mr-1"></i>
                {{ optional(auth()->user())->getRoleLabel() ?? 'Visitante' }}
            </x-badge>
            <small class="text-gray-500">{{ now()->format('d/m/Y H:i') }}</small>
        </div>
    </div>

    <div class="mb-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-lg bg-amber-500 p-4 text-center text-white shadow">
            <i class="fas fa-tasks fa-2x mb-2"></i>
            <h4 class="text-2xl font-bold">{{ number_format($estatisticas['total_tarefas']) }}</h4>
            <small class="text-white/90">Total Tarefas</small>
        </div>
        <div class="rounded-lg bg-red-600 p-4 text-center text-white shadow">
            <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
            <h4 class="text-2xl font-bold">{{ number_format($estatisticas['tarefas_urgentes']) }}</h4>
            <small class="text-white/90">Urgentes</small>
        </div>
        <div class="rounded-lg bg-cyan-600 p-4 text-center text-white shadow">
            <i class="fas fa-comments fa-2x mb-2"></i>
            <h4 class="text-2xl font-bold">{{ number_format($estatisticas['total_interacoes']) }}</h4>
            <small class="text-white/90">Interações</small>
        </div>
        <div class="rounded-lg bg-green-600 p-4 text-center text-white shadow">
            <i class="fas fa-users fa-2x mb-2"></i>
            <h4 class="text-2xl font-bold">{{ number_format($estatisticas['total_apoiadores']) }}</h4>
            <small class="text-white/90">Apoiadores</small>
        </div>
    </div>

    @php
        $tarefasPorPrioridadeChartData = [
            'labels' => ['Urgente', 'Alta', 'Média', 'Baixa'],
            'datasets' => [[
                'data' => [
                    $tarefasPorPrioridade['urgente'] ?? 0,
                    $tarefasPorPrioridade['alta'] ?? 0,
                    $tarefasPorPrioridade['media'] ?? 0,
                    $tarefasPorPrioridade['baixa'] ?? 0,
                ],
                'backgroundColor' => ['#dc3545', '#ffc107', '#17a2b8', '#6c757d'],
            ]],
        ];
        $tarefasPorTipoChartData = [
            'labels' => ['Tarefa Interna', 'Demanda Apoiador', 'Obra', 'Outro'],
            'datasets' => [[
                'label' => 'Quantidade',
                'data' => [
                    $tarefasPorTipo['tarefa_interna'] ?? 0,
                    $tarefasPorTipo['demanda_apoiador'] ?? 0,
                    $tarefasPorTipo['obra'] ?? 0,
                    $tarefasPorTipo['outro'] ?? 0,
                ],
                'backgroundColor' => ['#007bff', '#28a745', '#ffc107', '#6c757d'],
            ]],
        ];
        $interacoesPorTipoChartData = [
            'labels' => ['Engajamentos', 'Atividades', 'Reclamações'],
            'datasets' => [[
                'data' => [
                    $interacoesPorTipo['engajamentos'],
                    $interacoesPorTipo['atividades'],
                    $interacoesPorTipo['reclamacoes'],
                ],
                'backgroundColor' => ['#007bff', '#28a745', '#dc3545'],
            ]],
        ];
    @endphp

    <div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
        <x-card>
            <x-slot:header>
                <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                    <i class="fas fa-chart-pie text-alert-primary"></i>
                    Tarefas por Prioridade
                </h3>
            </x-slot:header>
            <x-chart id="tarefasPorPrioridadeChart" type="doughnut" :data="$tarefasPorPrioridadeChartData" :options="['responsive' => true, 'plugins' => ['legend' => ['position' => 'bottom']]]" />
        </x-card>
        <x-card>
            <x-slot:header>
                <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                    <i class="fas fa-chart-bar text-alert-primary"></i>
                    Tarefas por Tipo
                </h3>
            </x-slot:header>
            <x-chart id="tarefasPorTipoChart" type="bar" :data="$tarefasPorTipoChartData" :options="['responsive' => true, 'scales' => ['y' => ['beginAtZero' => true]]]" />
        </x-card>
    </div>

    <div class="mb-4 grid grid-cols-1 md:grid-cols-12 gap-4">
        <div class="md:col-span-8">
            <x-card>
                <x-slot:header>
                    <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                        <i class="fas fa-tasks text-alert-primary"></i>
                        Status das Tarefas
                    </h3>
                </x-slot:header>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-center">
                    <div>
                        <h3 class="text-3xl font-bold text-amber-500">{{ number_format($estatisticas['tarefas_em_andamento']) }}</h3>
                        <p class="text-gray-500">Em Andamento</p>
                    </div>
                    <div>
                        <h3 class="text-3xl font-bold text-green-600">{{ number_format($estatisticas['tarefas_concluidas']) }}</h3>
                        <p class="text-gray-500">Concluídas</p>
                    </div>
                    <div>
                        <h3 class="text-3xl font-bold text-cyan-600">{{ number_format($estatisticas['total_tarefas']) }}</h3>
                        <p class="text-gray-500">Total</p>
                    </div>
                </div>
            </x-card>
        </div>
        <div class="md:col-span-4">
            <x-card>
                <x-slot:header>
                    <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                        <i class="fas fa-clock text-alert-primary"></i>
                        Interações Hoje
                    </h3>
                </x-slot:header>
                <div class="text-center">
                    <h3 class="text-3xl font-bold text-alert-primary">{{ number_format($estatisticas['interacoes_hoje']) }}</h3>
                    <p class="text-gray-500">Interações</p>
                    @php
                        $percentual = $estatisticas['total_interacoes'] > 0
                            ? ($estatisticas['interacoes_hoje'] / $estatisticas['total_interacoes']) * 100
                            : 0;
                    @endphp
                    <div class="mb-2 mt-3 h-2 w-full overflow-hidden rounded-full bg-gray-200">
                        <div class="h-full rounded-full bg-alert-primary" style="width: {{ $percentual }}%"></div>
                    </div>
                    <small class="text-gray-500">do total de {{ number_format($estatisticas['total_interacoes']) }}</small>
                </div>
            </x-card>
        </div>
    </div>

    <div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
        <x-card>
            <x-slot:header>
                <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                    <i class="fas fa-chart-pie text-alert-primary"></i>
                    Interações por Tipo
                </h3>
            </x-slot:header>
            <x-chart id="interacoesPorTipoChart" type="pie" :data="$interacoesPorTipoChartData" :options="['responsive' => true, 'plugins' => ['legend' => ['position' => 'bottom']]]" />
        </x-card>
        <x-card>
            <x-slot:header>
                <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                    <i class="fas fa-lightbulb text-alert-primary"></i>
                    Insights Operacionais
                </h3>
            </x-slot:header>
            <div class="space-y-3">
                <x-alert variant="warning">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <strong>Atenção:</strong> {{ number_format($estatisticas['tarefas_urgentes']) }} tarefas urgentes
                </x-alert>
                <x-alert variant="info">
                    <i class="fas fa-comments mr-2"></i>
                    <strong>Comunicação:</strong> {{ number_format($estatisticas['interacoes_hoje']) }} interações hoje
                </x-alert>
                <x-alert variant="success">
                    <i class="fas fa-check-circle mr-2"></i>
                    <strong>Progresso:</strong> {{ number_format($estatisticas['tarefas_concluidas']) }} tarefas concluídas
                </x-alert>
            </div>
        </x-card>
    </div>

    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-bolt text-alert-primary"></i>
                Ações Rápidas
            </h3>
        </x-slot:header>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-button href="{{ route('kanban.index') }}" variant="outline-primary" class="w-full">
                <i class="fas fa-trello"></i>
                Gerenciar Tarefas
            </x-button>
            <x-button href="{{ route('interacoes.index') }}" variant="primary" class="w-full">
                <i class="fas fa-users-cog"></i>
                CRM Político
            </x-button>
            <x-button href="{{ route('apoiadores.create') }}" variant="info" class="w-full">
                <i class="fas fa-user-plus"></i>
                Novo Apoiador
            </x-button>
            <x-button href="{{ route('reclamacoes.create') }}" variant="warning" class="w-full">
                <i class="fas fa-exclamation-triangle"></i>
                Nova Reclamação
            </x-button>
        </div>
    </x-card>
</div>
@endsection
