@extends('layouts.app')

@section('title', 'Análise de Reclamações')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <div class="mb-4">
        <h1 class="flex items-center gap-2 text-2xl font-bold text-gray-900">
            <i class="fas fa-exclamation-circle text-alert-primary"></i>
            Análise de Reclamações
        </h1>
    </div>

    <div class="mb-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-card>
            <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-alert-primary text-white">
                <i class="fas fa-exclamation-triangle fa-lg"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total de Reclamações</p>
                <p class="text-2xl font-bold text-gray-900">{{ $estatisticas['total_reclamacoes'] }}</p>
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
                <p class="text-2xl font-bold text-gray-900">{{ $estatisticas['reclamacoes_pendentes'] }}</p>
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
                <p class="text-2xl font-bold text-gray-900">{{ $estatisticas['reclamacoes_em_andamento'] }}</p>
            </div>
            </div>
        </x-card>
        <x-card>
            <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-green-600 text-white">
                <i class="fas fa-check-circle fa-lg"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Resolvidas</p>
                <p class="text-2xl font-bold text-gray-900">{{ $estatisticas['reclamacoes_resolvidas'] }}</p>
            </div>
            </div>
        </x-card>
    </div>

    <div class="mb-4 grid grid-cols-1 md:grid-cols-3 gap-4">
        <x-card>
            <x-slot:header>
                <h3 class="text-lg font-semibold text-gray-800">Reclamações por Status</h3>
            </x-slot:header>
            <canvas id="reclamacoesChart" height="200"
                x-data="chartWidget('reclamacoesChart', 'doughnut',
                    @js(['labels' => array_keys($reclamacoesPorStatus), 'datasets' => [['data' => array_values($reclamacoesPorStatus), 'backgroundColor' => ['rgba(255,99,132,0.5)','rgba(54,162,235,0.5)','rgba(255,205,86,0.5)','rgba(75,192,192,0.5)'], 'borderColor' => ['rgba(255,99,132,1)','rgba(54,162,235,1)','rgba(255,205,86,1)','rgba(75,192,192,1)'], 'borderWidth' => 1]]]),
                    { responsive: true }
                )"
            ></canvas>
        </x-card>
        <x-card>
            <x-slot:header>
                <h3 class="text-lg font-semibold text-gray-800">Reclamações por Mês</h3>
            </x-slot:header>
            <canvas id="reclamacoesMesChart" height="200"
                x-data="chartWidget('reclamacoesMesChart', 'line',
                    @js(['labels' => array_keys($reclamacoesPorMes), 'datasets' => [['label' => 'Reclamações', 'data' => array_values($reclamacoesPorMes), 'backgroundColor' => 'rgba(255,99,132,0.2)', 'borderColor' => 'rgba(255,99,132,1)', 'borderWidth' => 2, 'fill' => false]]]),
                    { responsive: true, scales: { y: { beginAtZero: true } } }
                )"
            ></canvas>
        </x-card>
        <x-card>
            <x-slot:header>
                <h3 class="text-lg font-semibold text-gray-800">Reclamações por Bairro</h3>
            </x-slot:header>
            <canvas id="reclamacoesBairroChart" height="200"
                x-data="chartWidget('reclamacoesBairroChart', 'bar',
                    @js(['labels' => array_keys($reclamacoesPorBairro), 'datasets' => [['label' => 'Reclamações', 'data' => array_values($reclamacoesPorBairro), 'backgroundColor' => 'rgba(255,159,64,0.2)', 'borderColor' => 'rgba(255,159,64,1)', 'borderWidth' => 1]]]),
                    { responsive: true, scales: { y: { beginAtZero: true } } }
                )"
            ></canvas>
        </x-card>
    </div>

    <x-alert variant="info">
        <h5 class="mb-2 flex items-center gap-2 font-semibold"><i class="fas fa-info-circle"></i> Funcionalidade em Desenvolvimento</h5>
        <p class="mb-2">Esta página de análise de reclamações está sendo desenvolvida. Em breve você poderá:</p>
        <ul class="list-inside list-disc space-y-1">
            <li>Filtrar reclamações por período</li>
            <li>Exportar relatórios detalhados</li>
            <li>Comparar dados entre períodos</li>
            <li>Visualizar tendências por bairro</li>
        </ul>
    </x-alert>
</div>

@endsection
