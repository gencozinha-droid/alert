@extends('layouts.app')

@section('title', 'Relatório - Projetos e Ações')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <div>
                <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                    <i class="fas fa-chart-bar text-alert-primary"></i>
                    Relatório - Projetos e Ações
                </h3>
                <p class="mt-1 text-sm text-gray-500">Análise completa dos projetos, obras, impedimentos e ações</p>
            </div>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('projetos.index') }}" variant="secondary"><i class="fas fa-arrow-left"></i> Voltar</x-button>
        </x-slot:actions>

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                ['label' => 'Total de Projetos', 'value' => $estatisticas['total'], 'bg' => 'bg-blue-50', 'icon' => 'bg-blue-600'],
                ['label' => 'Projetos Urgentes', 'value' => $estatisticas['urgentes'], 'bg' => 'bg-amber-50', 'icon' => 'bg-amber-500'],
                ['label' => 'Em Andamento', 'value' => $estatisticas['em_andamento'], 'bg' => 'bg-cyan-50', 'icon' => 'bg-cyan-600'],
                ['label' => 'Concluídos', 'value' => $estatisticas['concluidos'], 'bg' => 'bg-green-50', 'icon' => 'bg-green-600'],
            ] as $stat)
                <div class="rounded-lg {{ $stat['bg'] }} p-4 text-center">
                    <p class="text-3xl font-bold text-gray-900">{{ $stat['value'] }}</p>
                    <p class="text-sm text-gray-600">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
            <x-card title="Projetos por Tipo" icon="chart-pie">
                <canvas id="tipoChart" height="200"
                    x-data="chartWidget('tipoChart', 'doughnut',
                        @js(['labels' => ['Obras', 'Reclamações', 'Impedimentos', 'Solicitações', 'Entregas'], 'datasets' => [['data' => [$estatisticas['por_tipo']['obra'], $estatisticas['por_tipo']['reclamacao'], $estatisticas['por_tipo']['impedimento'], $estatisticas['por_tipo']['solicitacao'], $estatisticas['por_tipo']['entrega']], 'backgroundColor' => ['#0891b2','#dc2626','#f59e0b','#2563eb','#16a34a']]]]),
                        { responsive: true, plugins: { legend: { position: 'bottom' } } }
                    )"
                ></canvas>
            </x-card>
            <x-card title="Projetos por Status" icon="chart-bar">
                <canvas id="statusChart" height="200"
                    x-data="chartWidget('statusChart', 'bar',
                        @js(['labels' => ['Pendente', 'Em Análise', 'Aprovado', 'Em Andamento', 'Resolvido', 'Cancelado'], 'datasets' => [['label' => 'Quantidade', 'data' => [$estatisticas['por_status']['pendente'], $estatisticas['por_status']['em_analise'], $estatisticas['por_status']['aprovado'], $estatisticas['por_status']['em_andamento'], $estatisticas['por_status']['resolvido'], $estatisticas['por_status']['cancelado']], 'backgroundColor' => ['#6b7280','#0891b2','#16a34a','#f59e0b','#16a34a','#dc2626']]]]),
                        { responsive: true, scales: { y: { beginAtZero: true } }, plugins: { legend: { display: false } } }
                    )"
                ></canvas>
            </x-card>
        </div>

        <div class="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <x-card title="Projetos por Bairro" icon="map-marker-alt">
                    @if($projetosPorBairro->count() > 0)
                        <x-table>
                            <x-slot:head>
                                <tr>
                                    <th class="px-3 py-2 font-semibold text-gray-700">Bairro</th>
                                    <th class="px-3 py-2 font-semibold text-gray-700">Total</th>
                                    <th class="px-3 py-2 font-semibold text-gray-700">Obras</th>
                                    <th class="px-3 py-2 font-semibold text-gray-700">Reclamações</th>
                                    <th class="px-3 py-2 font-semibold text-gray-700">Impedimentos</th>
                                    <th class="px-3 py-2 font-semibold text-gray-700">Entregas</th>
                                </tr>
                            </x-slot:head>
                            @foreach($projetosPorBairro as $bairro)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-2 font-semibold">{{ $bairro->bairro }}</td>
                                    <td class="px-3 py-2"><x-badge variant="primary">{{ $bairro->total }}</x-badge></td>
                                    <td class="px-3 py-2"><x-badge variant="info">{{ \App\Models\Projeto::where('bairro', $bairro->bairro)->where('tipo', 'obra')->count() }}</x-badge></td>
                                    <td class="px-3 py-2"><x-badge variant="danger">{{ \App\Models\Projeto::where('bairro', $bairro->bairro)->where('tipo', 'reclamacao')->count() }}</x-badge></td>
                                    <td class="px-3 py-2"><x-badge variant="warning">{{ \App\Models\Projeto::where('bairro', $bairro->bairro)->where('tipo', 'impedimento')->count() }}</x-badge></td>
                                    <td class="px-3 py-2"><x-badge variant="success">{{ \App\Models\Projeto::where('bairro', $bairro->bairro)->where('tipo', 'entrega')->count() }}</x-badge></td>
                                </tr>
                            @endforeach
                        </x-table>
                    @else
                        <p class="py-4 text-center text-gray-500">Nenhum projeto registrado por bairro.</p>
                    @endif
                </x-card>
            </div>
            <div class="lg:col-span-4">
                <x-card title="Projetos Urgentes" icon="exclamation-triangle">
                    @if($projetosUrgentes->count() > 0)
                        <div class="divide-y divide-gray-100">
                            @foreach($projetosUrgentes as $projeto)
                                <div class="py-3">
                                    <div class="flex items-start justify-between gap-2">
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $projeto->titulo }}</p>
                                            <p class="text-xs text-gray-500">{{ $projeto->bairro }}</p>
                                        </div>
                                        <x-badge variant="{{ $projeto->getTipoColor() }}">{{ $projeto->getTipoLabel() }}</x-badge>
                                    </div>
                                    <p class="mt-1 text-xs text-red-600"><i class="fas fa-clock"></i> {{ $projeto->created_at->diffForHumans() }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="py-4 text-center text-gray-500">Nenhum projeto urgente.</p>
                    @endif
                </x-card>
            </div>
        </div>

        <x-card title="Projetos Recentes" icon="clock">
            @if($projetosRecentes->count() > 0)
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($projetosRecentes as $projeto)
                        <div class="rounded-lg border border-gray-200 p-4">
                            <div class="mb-2 flex flex-wrap gap-1">
                                <x-badge variant="{{ $projeto->getTipoColor() }}">{{ $projeto->getTipoLabel() }}</x-badge>
                                <x-badge variant="{{ $projeto->getStatusColor() }}">{{ $projeto->getStatusLabel() }}</x-badge>
                            </div>
                            <h6 class="font-semibold text-gray-900">{{ $projeto->titulo }}</h6>
                            <p class="mb-2 text-sm text-gray-500">{{ Str::limit($projeto->descricao, 100) }}</p>
                            <div class="flex justify-between text-xs text-gray-400">
                                <span>{{ $projeto->bairro }}</span>
                                <span>{{ $projeto->created_at->format('d/m/Y') }}</span>
                            </div>
                            <div class="mt-3">
                                <x-button href="{{ route('projetos.show', $projeto) }}" variant="primary" size="sm">Ver Detalhes</x-button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="py-4 text-center text-gray-500">Nenhum projeto recente.</p>
            @endif
        </x-card>
    </x-card>
</div>
@endsection

