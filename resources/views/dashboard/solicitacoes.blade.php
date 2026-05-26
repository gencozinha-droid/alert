@extends('layouts.app')

@section('title', 'Análise de Solicitações')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <div class="mb-4">
        <h1 class="flex items-center gap-2 text-2xl font-bold text-gray-900">
            <i class="fas fa-chart-bar text-alert-primary"></i>
            Análise de Solicitações
        </h1>
    </div>

    <div class="mb-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-card>
            <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-alert-primary text-white">
                <i class="fas fa-clipboard-list fa-lg"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total de Solicitações</p>
                <p class="text-2xl font-bold text-gray-900">{{ $estatisticas['total_solicitacoes'] }}</p>
            </div>
            </div>
        </x-card>
        <x-card>
            <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-amber-500 text-white">
                <i class="fas fa-clock fa-lg"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Pendentes</p>
                <p class="text-2xl font-bold text-gray-900">{{ $estatisticas['solicitacoes_pendentes'] }}</p>
            </div>
            </div>
        </x-card>
        <x-card>
            <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-cyan-600 text-white">
                <i class="fas fa-cogs fa-lg"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Em Andamento</p>
                <p class="text-2xl font-bold text-gray-900">{{ $estatisticas['solicitacoes_em_andamento'] }}</p>
            </div>
            </div>
        </x-card>
        <x-card>
            <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-green-600 text-white">
                <i class="fas fa-check-circle fa-lg"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Concluídas</p>
                <p class="text-2xl font-bold text-gray-900">{{ $estatisticas['solicitacoes_concluidas'] }}</p>
            </div>
            </div>
        </x-card>
    </div>

    <div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
        <x-card>
            <x-slot:header>
                <h3 class="text-lg font-semibold text-gray-800">Solicitações por Status</h3>
            </x-slot:header>
            <canvas id="solicitacoesChart" height="200"
                x-data="chartWidget('solicitacoesChart', 'doughnut',
                    @js(['labels' => array_keys($solicitacoesPorStatus), 'datasets' => [['data' => array_values($solicitacoesPorStatus), 'backgroundColor' => ['rgba(255,99,132,0.5)','rgba(54,162,235,0.5)','rgba(255,205,86,0.5)','rgba(75,192,192,0.5)'], 'borderColor' => ['rgba(255,99,132,1)','rgba(54,162,235,1)','rgba(255,205,86,1)','rgba(75,192,192,1)'], 'borderWidth' => 1]]]),
                    { responsive: true }
                )"
            ></canvas>
        </x-card>
        <x-card>
            <x-slot:header>
                <h3 class="text-lg font-semibold text-gray-800">Solicitações por Mês</h3>
            </x-slot:header>
            <canvas id="solicitacoesMesChart" height="200"
                x-data="chartWidget('solicitacoesMesChart', 'line',
                    @js(['labels' => array_keys($solicitacoesPorMes), 'datasets' => [['label' => 'Solicitações', 'data' => array_values($solicitacoesPorMes), 'backgroundColor' => 'rgba(54,162,235,0.2)', 'borderColor' => 'rgba(54,162,235,1)', 'borderWidth' => 2, 'fill' => false]]]),
                    { responsive: true, scales: { y: { beginAtZero: true } } }
                )"
            ></canvas>
        </x-card>
    </div>

    <x-alert variant="info">
        <h5 class="mb-2 flex items-center gap-2 font-semibold"><i class="fas fa-info-circle"></i> Funcionalidade em Desenvolvimento</h5>
        <p class="mb-2">Esta página de análise de solicitações está sendo desenvolvida. Em breve você poderá:</p>
        <ul class="list-inside list-disc space-y-1">
            <li>Filtrar solicitações por período</li>
            <li>Exportar relatórios detalhados</li>
            <li>Comparar dados entre períodos</li>
            <li>Visualizar tendências</li>
        </ul>
    </x-alert>
</div>

@endsection
