@extends('layouts.app')

@section('title', 'Relatório de Interações - ALERT')
@section('page-title', 'Relatório de Interações')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-chart-bar text-alert-primary"></i>
                Relatório de Interações - CRM Político
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('interacoes.index') }}" variant="outline-primary" size="sm">
                <i class="fas fa-users"></i> CRM Político
            </x-button>
            <x-button href="{{ route('interacoes.timeline') }}" variant="info" size="sm">
                <i class="fas fa-clock"></i> Timeline
            </x-button>
        </x-slot:actions>

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                ['label' => 'Total Apoiadores', 'value' => $estatisticas['total_apoiadores'], 'bg' => 'bg-blue-50', 'icon' => 'bg-blue-600', 'fa' => 'users'],
                ['label' => 'Total Interações', 'value' => $estatisticas['total_interacoes'], 'bg' => 'bg-green-50', 'icon' => 'bg-green-600', 'fa' => 'comments'],
                ['label' => 'Média por Apoiador', 'value' => number_format($estatisticas['media_interacoes_por_apoiador'], 1), 'bg' => 'bg-cyan-50', 'icon' => 'bg-cyan-600', 'fa' => 'chart-line'],
                ['label' => 'Apoiadores Ativos', 'value' => $estatisticas['apoiadores_mais_ativos']->count(), 'bg' => 'bg-amber-50', 'icon' => 'bg-amber-500', 'fa' => 'star'],
            ] as $stat)
                <div class="flex items-center gap-3 rounded-lg {{ $stat['bg'] }} p-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg {{ $stat['icon'] }} text-white">
                        <i class="fas fa-{{ $stat['fa'] }}"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600">{{ $stat['label'] }}</p>
                        <p class="text-xl font-bold text-gray-900">{{ is_numeric($stat['value']) ? number_format($stat['value']) : $stat['value'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        @php
            $topApoiadores = $estatisticas['apoiadores_mais_ativos']->take(10);
            $topNomes = $topApoiadores->pluck('nome')->values()->all();
            $topTotais = $topApoiadores->map(fn($ap) =>
                $ap->engajamentos->count() + $ap->registros->count() + $ap->reclamacoes->count() + $ap->tarefas->count() + $ap->obras->count()
            )->values()->all();
        @endphp
        <div class="mb-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
            <x-card title="Tipos de Interação" icon="chart-pie">
                <canvas id="tiposInteracaoChart" height="200"
                    x-data="chartWidget('tiposInteracaoChart', 'doughnut',
                        @js(['labels' => ['Engajamentos', 'Atividades', 'Reclamações', 'Tarefas', 'Obras'], 'datasets' => [['data' => [$estatisticas['tipos_interacao']['engajamentos'], $estatisticas['tipos_interacao']['registros'], $estatisticas['tipos_interacao']['reclamacoes'], $estatisticas['tipos_interacao']['tarefas'], $estatisticas['tipos_interacao']['obras']], 'backgroundColor' => ['#2563eb','#16a34a','#dc2626','#f59e0b','#0891b2']]]]),
                        { responsive: true, plugins: { legend: { position: 'bottom' } } }
                    )"
                ></canvas>
            </x-card>
            <x-card title="Apoiadores Mais Ativos" icon="chart-bar">
                <canvas id="apoiadoresAtivosChart" height="200"
                    x-data="chartWidget('apoiadoresAtivosChart', 'bar',
                        @js(['labels' => $topNomes, 'datasets' => [['label' => 'Total de Interações', 'data' => $topTotais, 'backgroundColor' => '#2563eb']]]),
                        { responsive: true, scales: { y: { beginAtZero: true } }, plugins: { legend: { display: false } } }
                    )"
                ></canvas>
            </x-card>
        </div>

        <x-card title="Ranking de Apoiadores por Interações" icon="list" class="mb-6">
            <x-table>
                <x-slot:head>
                    <tr>
                        <th class="px-3 py-2 font-semibold text-gray-700">#</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Apoiador</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Bairro</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Engajamentos</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Atividades</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Reclamações</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Tarefas</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Obras</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Total</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                    </tr>
                </x-slot:head>
                @foreach($estatisticas['apoiadores_mais_ativos'] as $index => $apoiador)
                    @php
                        $totalInteracoes = $apoiador->engajamentos->count()
                            + $apoiador->registros->count()
                            + $apoiador->reclamacoes->count()
                            + $apoiador->tarefas->count()
                            + $apoiador->obras->count();
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2"><x-badge variant="primary">{{ $index + 1 }}</x-badge></td>
                        <td class="px-3 py-2">
                            <div class="flex items-center gap-3">
                                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-alert-primary">
                                    <i class="fas fa-user-circle"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $apoiador->nome }}</p>
                                    <p class="text-xs text-gray-500">{{ $apoiador->telefone }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-3 py-2"><x-badge variant="info">{{ $apoiador->bairro->nome ?? 'N/A' }}</x-badge></td>
                        <td class="px-3 py-2"><x-badge variant="primary">{{ $apoiador->engajamentos->count() }}</x-badge></td>
                        <td class="px-3 py-2"><x-badge variant="success">{{ $apoiador->registros->count() }}</x-badge></td>
                        <td class="px-3 py-2"><x-badge variant="danger">{{ $apoiador->reclamacoes->count() }}</x-badge></td>
                        <td class="px-3 py-2"><x-badge variant="warning">{{ $apoiador->tarefas->count() }}</x-badge></td>
                        <td class="px-3 py-2"><x-badge variant="info">{{ $apoiador->obras->count() }}</x-badge></td>
                        <td class="px-3 py-2 font-bold text-alert-primary">{{ $totalInteracoes }}</td>
                        <td class="px-3 py-2">
                            <x-badge variant="{{ $apoiador->ativo ? 'success' : 'danger' }}">{{ $apoiador->ativo ? 'Ativo' : 'Inativo' }}</x-badge>
                        </td>
                        <td class="px-3 py-2">
                            <div class="flex items-center gap-1">
                                <x-button href="{{ route('interacoes.show', $apoiador->id) }}" variant="primary" size="sm" title="Ver Timeline">
                                    <i class="fas fa-clock"></i>
                                </x-button>
                                <x-button href="{{ route('apoiadores.show', $apoiador->id) }}" variant="info" size="sm" title="Ver Detalhes">
                                    <i class="fas fa-eye"></i>
                                </x-button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>
        </x-card>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <x-card title="Análise por Tipo de Interação" icon="chart-line">
                <div class="grid grid-cols-2 gap-4 text-center">
                    <div><p class="text-2xl font-bold text-alert-primary">{{ number_format($estatisticas['tipos_interacao']['engajamentos']) }}</p><p class="text-xs text-gray-500">Engajamentos</p></div>
                    <div><p class="text-2xl font-bold text-green-600">{{ number_format($estatisticas['tipos_interacao']['registros']) }}</p><p class="text-xs text-gray-500">Atividades</p></div>
                    <div><p class="text-2xl font-bold text-red-600">{{ number_format($estatisticas['tipos_interacao']['reclamacoes']) }}</p><p class="text-xs text-gray-500">Reclamações</p></div>
                    <div><p class="text-2xl font-bold text-amber-600">{{ number_format($estatisticas['tipos_interacao']['tarefas']) }}</p><p class="text-xs text-gray-500">Tarefas</p></div>
                    <div><p class="text-2xl font-bold text-cyan-600">{{ number_format($estatisticas['tipos_interacao']['obras']) }}</p><p class="text-xs text-gray-500">Obras</p></div>
                </div>
            </x-card>

            <x-card title="Insights do CRM" icon="trophy">
                <div class="space-y-3">
                    <x-alert variant="info">
                        <i class="fas fa-lightbulb"></i>
                        <strong>Dica:</strong> Foque nos apoiadores com mais interações para maximizar o engajamento político.
                    </x-alert>
                    <x-alert variant="success">
                        <i class="fas fa-chart-line"></i>
                        <strong>Métrica:</strong> Média de {{ number_format($estatisticas['media_interacoes_por_apoiador'], 1) }} interações por apoiador.
                    </x-alert>
                    <x-alert variant="warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Ação:</strong> Identifique apoiadores inativos para reativar o relacionamento.
                    </x-alert>
                </div>
            </x-card>
        </div>
    </x-card>
</div>
@endsection

