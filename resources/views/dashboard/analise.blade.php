@extends('layouts.app')

@section('title', 'Análise de Dados')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <div class="mb-4">
        <h1 class="flex items-center gap-2 text-2xl font-bold text-gray-900">
            <i class="fas fa-chart-area text-alert-primary"></i>
            Análise de Dados
        </h1>
    </div>

    <div class="mb-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-card>
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-alert-primary text-white">
                    <i class="fas fa-users fa-lg"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total de Apoiadores</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $estatisticas['total_apoiadores'] }}</p>
                </div>
            </div>
        </x-card>
        <x-card>
            <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-amber-500 text-white">
                <i class="fas fa-exclamation-circle fa-lg"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Reclamações Pendentes</p>
                <p class="text-2xl font-bold text-gray-900">{{ $estatisticas['reclamacoes_pendentes'] }}</p>
            </div>
            </div>
        </x-card>
        <x-card>
            <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-red-600 text-white">
                <i class="fas fa-tasks fa-lg"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Tarefas Urgentes</p>
                <p class="text-2xl font-bold text-gray-900">{{ $estatisticas['tarefas_urgentes'] }}</p>
            </div>
            </div>
        </x-card>
        <x-card>
            <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-cyan-600 text-white">
                <i class="fas fa-hammer fa-lg"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500">Obras em Andamento</p>
                <p class="text-2xl font-bold text-gray-900">{{ $estatisticas['obras_em_andamento'] }}</p>
            </div>
            </div>
        </x-card>
    </div>

    @php
        $apoiadoresChartData = [
            'labels' => array_keys($apoiadoresPorBairro),
            'datasets' => [[
                'label' => 'Apoiadores',
                'data' => array_values($apoiadoresPorBairro),
                'backgroundColor' => 'rgba(54, 162, 235, 0.2)',
                'borderColor' => 'rgba(54, 162, 235, 1)',
                'borderWidth' => 1,
            ]],
        ];
        $reclamacoesChartData = [
            'labels' => array_keys($reclamacoesPorStatus),
            'datasets' => [[
                'data' => array_values($reclamacoesPorStatus),
                'backgroundColor' => [
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(255, 205, 86, 0.2)',
                    'rgba(75, 192, 192, 0.2)',
                ],
                'borderColor' => [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 205, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                ],
                'borderWidth' => 1,
            ]],
        ];
    @endphp

    <div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
        <x-card>
            <x-slot:header>
                <h3 class="text-lg font-semibold text-gray-800">Apoiadores por Bairro</h3>
            </x-slot:header>
            <x-chart id="apoiadoresChart" type="bar" :data="$apoiadoresChartData" :options="['responsive' => true, 'scales' => ['y' => ['beginAtZero' => true]]]" />
        </x-card>
        <x-card>
            <x-slot:header>
                <h3 class="text-lg font-semibold text-gray-800">Reclamações por Status</h3>
            </x-slot:header>
            <x-chart id="reclamacoesChart" type="doughnut" :data="$reclamacoesChartData" :options="['responsive' => true]" />
        </x-card>
    </div>

    <x-alert variant="info">
        <h5 class="mb-2 flex items-center gap-2 font-semibold"><i class="fas fa-info-circle"></i> Funcionalidade em Desenvolvimento</h5>
        <p class="mb-2">Esta página de análise de dados está sendo desenvolvida. Em breve você poderá:</p>
        <ul class="list-inside list-disc space-y-1">
            <li>Visualizar gráficos interativos</li>
            <li>Filtrar dados por período</li>
            <li>Exportar relatórios</li>
            <li>Comparar dados entre períodos</li>
        </ul>
    </x-alert>
</div>

@endsection
