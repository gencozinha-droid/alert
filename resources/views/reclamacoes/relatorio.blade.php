@extends('layouts.app')

@section('title', 'Relatório de Reclamações - ALERT')
@section('page-title', 'Relatório de Reclamações')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-chart-bar text-alert-primary"></i>
                Relatório de Reclamações
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('reclamacoes.index') }}" variant="secondary" size="sm">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
        </x-slot:actions>

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-lg bg-blue-600 p-6 text-center text-white">
                <i class="fas fa-exclamation-triangle mb-3 text-3xl"></i>
                <p class="text-3xl font-bold">{{ number_format($estatisticas['total']) }}</p>
                <p class="text-sm opacity-90">Total de Reclamações</p>
            </div>
            <div class="rounded-lg bg-amber-500 p-6 text-center text-white">
                <i class="fas fa-clock mb-3 text-3xl"></i>
                <p class="text-3xl font-bold">{{ number_format($estatisticas['abertas']) }}</p>
                <p class="text-sm opacity-90">Abertas</p>
            </div>
            <div class="rounded-lg bg-cyan-600 p-6 text-center text-white">
                <i class="fas fa-cogs mb-3 text-3xl"></i>
                <p class="text-3xl font-bold">{{ number_format($estatisticas['em_andamento']) }}</p>
                <p class="text-sm opacity-90">Em Andamento</p>
            </div>
            <div class="rounded-lg bg-green-600 p-6 text-center text-white">
                <i class="fas fa-check-circle mb-3 text-3xl"></i>
                <p class="text-3xl font-bold">{{ number_format($estatisticas['feitas']) }}</p>
                <p class="text-sm opacity-90">Resolvidas</p>
            </div>
        </div>

        <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-12">
            <div class="md:col-span-6">
                <x-card title="Reclamações por Status" icon="chart-pie">
                    <canvas id="statusChart" height="200"
                        x-data="chartWidget('statusChart', 'doughnut',
                            @js(['labels' => array_keys($estatisticas['por_status']), 'datasets' => [['data' => array_values($estatisticas['por_status']), 'backgroundColor' => ['#f59e0b', '#0891b2', '#16a34a', '#dc2626', '#6b7280']]]]),
                            { responsive: true, plugins: { legend: { position: 'bottom' } } }
                        )"
                    ></canvas>
                </x-card>
            </div>
            <div class="md:col-span-6">
                <x-card title="Reclamações por Mês" icon="chart-line">
                    <canvas id="monthChart" height="200"
                        x-data="chartWidget('monthChart', 'line',
                            @js(['labels' => array_keys($estatisticas['por_mes']), 'datasets' => [['label' => 'Reclamações', 'data' => array_values($estatisticas['por_mes']), 'borderColor' => '#007bff', 'backgroundColor' => 'rgba(0,123,255,0.1)', 'tension' => 0.1]]]),
                            { responsive: true, scales: { y: { beginAtZero: true } } }
                        )"
                    ></canvas>
                </x-card>
            </div>
        </div>

        <x-card title="Todas as Reclamações" icon="list">
            @if($reclamacoes->count() > 0)
                <x-table>
                    <x-slot:head>
                        <tr>
                            <th class="px-3 py-2 font-semibold text-gray-700">ID</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Apoiador</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Título</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Data</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                        </tr>
                    </x-slot:head>
                    @foreach($reclamacoes as $reclamacao)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-2 text-gray-700">#{{ $reclamacao->id }}</td>
                            <td class="px-3 py-2 text-gray-600">{{ $reclamacao->apoiador->nome ?? 'N/A' }}</td>
                            <td class="px-3 py-2 text-gray-700">{{ Str::limit($reclamacao->titulo, 50) }}</td>
                            <td class="px-3 py-2">
                                <x-badge variant="{{ $reclamacao->status_color }}">{{ $reclamacao->status }}</x-badge>
                            </td>
                            <td class="px-3 py-2 text-gray-600">{{ $reclamacao->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-3 py-2">
                                <x-button href="{{ route('reclamacoes.show', $reclamacao->id) }}" variant="outline-primary" size="sm">
                                    <i class="fas fa-eye"></i>
                                </x-button>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
            @else
                <div class="py-12 text-center">
                    <i class="fas fa-exclamation-triangle mb-3 text-4xl text-gray-300"></i>
                    <p class="font-semibold text-gray-700">Nenhuma reclamação encontrada</p>
                    <p class="text-sm text-gray-500">Não há reclamações registradas no sistema.</p>
                </div>
            @endif
        </x-card>
    </x-card>
</div>
@endsection

