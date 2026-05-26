@extends('layouts.app')

@section('title', 'Relatórios')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-chart-bar text-alert-primary"></i>
                Relatórios e Estatísticas
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('relatorios.dashboard') }}" variant="info">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </x-button>
        </x-slot:actions>

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                ['label' => 'Total de Apoiadores', 'value' => $estatisticas['total_apoiadores'], 'bg' => 'bg-blue-600', 'icon' => 'users'],
                ['label' => 'Apoiadores Ativos', 'value' => $estatisticas['apoiadores_ativos'], 'bg' => 'bg-green-600', 'icon' => 'user-check'],
                ['label' => 'Total de Reclamações', 'value' => $estatisticas['total_reclamacoes'], 'bg' => 'bg-amber-500', 'icon' => 'exclamation-triangle'],
                ['label' => 'Total de Tarefas', 'value' => $estatisticas['total_tarefas'], 'bg' => 'bg-cyan-600', 'icon' => 'tasks'],
            ] as $stat)
                <div class="flex items-center justify-between rounded-lg {{ $stat['bg'] }} p-4 text-white shadow">
                    <div>
                        <p class="text-2xl font-bold">{{ $stat['value'] }}</p>
                        <p class="text-sm opacity-90">{{ $stat['label'] }}</p>
                    </div>
                    <i class="fas fa-{{ $stat['icon'] }} text-3xl opacity-80"></i>
                </div>
            @endforeach
        </div>

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-card class="flex h-full flex-col text-center shadow-sm">
                <i class="fas fa-users mb-3 text-4xl text-alert-primary"></i>
                <h5 class="mb-2 font-semibold text-gray-900">Relatório de Apoiadores</h5>
                <p class="mb-4 flex-1 text-sm text-gray-500">Análise detalhada da base de apoiadores, incluindo cadastros, documentos e histórico de interações.</p>
                <div class="flex flex-col gap-2">
                    <x-button href="{{ route('relatorios.apoiadores') }}" variant="primary">
                        <i class="fas fa-eye"></i> Visualizar
                    </x-button>
                    <x-button href="{{ route('relatorios.exportar-pdf', 'apoiadores') }}" variant="secondary" size="sm">
                        <i class="fas fa-file-pdf"></i> Exportar PDF
                    </x-button>
                </div>
            </x-card>

            <x-card class="flex h-full flex-col text-center shadow-sm">
                <i class="fas fa-exclamation-triangle mb-3 text-4xl text-amber-500"></i>
                <h5 class="mb-2 font-semibold text-gray-900">Relatório de Reclamações</h5>
                <p class="mb-4 flex-1 text-sm text-gray-500">Status das reclamações, tempo de resolução, pontuação e análise de eficiência no atendimento.</p>
                <div class="flex flex-col gap-2">
                    <x-button href="{{ route('relatorios.reclamacoes') }}" variant="warning">
                        <i class="fas fa-eye"></i> Visualizar
                    </x-button>
                    <x-button href="{{ route('relatorios.exportar-pdf', 'reclamacoes') }}" variant="secondary" size="sm">
                        <i class="fas fa-file-pdf"></i> Exportar PDF
                    </x-button>
                </div>
            </x-card>

            <x-card class="flex h-full flex-col shadow-sm">
                <h5 class="mb-2 font-semibold text-gray-900">Relatório de Tarefas</h5>
                <p class="mb-4 flex-1 text-sm text-gray-500">Controle de prioridades, prazos, responsáveis e status das tarefas em andamento.</p>
                <div class="flex flex-wrap gap-2">
                    <x-button href="{{ route('kanban.relatorio') }}" variant="info">
                        <i class="fas fa-chart-bar"></i> Ver Relatório
                    </x-button>
                    <x-button href="{{ route('relatorios.exportar-pdf', 'tarefas') }}" variant="secondary" size="sm">
                        <i class="fas fa-download"></i> PDF
                    </x-button>
                </div>
            </x-card>

            <x-card class="flex h-full flex-col text-center shadow-sm">
                <i class="fas fa-share-alt mb-3 text-4xl text-green-600"></i>
                <h5 class="mb-2 font-semibold text-gray-900">Relatório de Engajamento</h5>
                <p class="mb-4 flex-1 text-sm text-gray-500">Análise de interações nas redes sociais, tempo de resposta e sentimento dos apoiadores.</p>
                <div class="flex flex-col gap-2">
                    <x-button href="{{ route('relatorios.engajamento') }}" variant="success">
                        <i class="fas fa-eye"></i> Visualizar
                    </x-button>
                    <x-button href="{{ route('relatorios.exportar-pdf', 'engajamento') }}" variant="secondary" size="sm">
                        <i class="fas fa-file-pdf"></i> Exportar PDF
                    </x-button>
                </div>
            </x-card>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <x-card title="Status das Reclamações" icon="chart-pie">
                <canvas id="reclamacoesChart" height="200"
                    x-data="chartWidget('reclamacoesChart', 'doughnut',
                        @js(['labels' => ['Abertas', 'Em Andamento', 'Feitas', 'Impossível', 'Canceladas'], 'datasets' => [['data' => [$estatisticas['reclamacoes_pendentes'] ?? 0, $estatisticas['reclamacoes_em_andamento'] ?? 0, $estatisticas['reclamacoes_resolvidas'] ?? 0, $estatisticas['reclamacoes_impossivel'] ?? 0, $estatisticas['reclamacoes_canceladas'] ?? 0], 'backgroundColor' => ['#ffc107', '#17a2b8', '#28a745', '#6c757d', '#dc3545']]]]),
                        { responsive: true, plugins: { legend: { position: 'bottom' } } }
                    )"
                ></canvas>
            </x-card>
            <x-card title="Prioridades das Tarefas" icon="chart-bar">
                <canvas id="tarefasChart" height="200"
                    x-data="chartWidget('tarefasChart', 'bar',
                        @js(['labels' => ['Baixa', 'Média', 'Alta', 'Urgente'], 'datasets' => [['label' => 'Quantidade', 'data' => [0, 0, 0, $estatisticas['tarefas_urgentes'] ?? 0], 'backgroundColor' => ['#28a745', '#17a2b8', '#ffc107', '#dc3545']]]]),
                        { responsive: true, scales: { y: { beginAtZero: true } } }
                    )"
                ></canvas>
            </x-card>
        </div>
    </x-card>
</div>
@endsection
