@extends('layouts.app')

@section('title', 'Relatório de Ações')

@section('content')
@php
    $badge = fn($color) => in_array($color, ['success','secondary','warning','info','danger','primary']) ? $color : 'secondary';
    $statusColors = [
        'pendente' => 'warning',
        'em_andamento' => 'info',
        'concluida' => 'success',
        'concluido' => 'success',
        'cancelada' => 'danger',
        'cancelado' => 'danger',
    ];
    $statusLabels = [
        'pendente' => 'Pendente',
        'em_andamento' => 'Em Andamento',
        'concluida' => 'Concluída',
        'concluido' => 'Concluído',
        'cancelada' => 'Cancelada',
        'cancelado' => 'Cancelado',
    ];
    $chartCategoriasLabels = array_values($categorias);
    $chartCategoriasData = array_map(fn($key) => $grupoAcoes->where('categoria', $key)->count(), array_keys($categorias));
    $chartStatusLabels = ['Pendente', 'Em Andamento', 'Concluídos', 'Cancelados'];
    $chartStatusData = [
        $estatisticas['pendentes'] ?? 0,
        $estatisticas['em_andamento'] ?? 0,
        $estatisticas['concluidos'] ?? 0,
        $estatisticas['cancelados'] ?? 0,
    ];
@endphp
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-chart-bar text-alert-primary"></i>
                Relatório de Ações
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('grupo-acoes.index') }}" variant="secondary" size="sm"><i class="fas fa-arrow-left"></i> Voltar</x-button>
            <x-button type="button" variant="primary" size="sm" @click="print()"><i class="fas fa-print"></i> Imprimir</x-button>
        </x-slot:actions>

        <x-card title="Filtros" icon="filter" class="mb-6 print:hidden">
            <form method="GET" action="{{ route('grupo-acoes.relatorio') }}">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                    <div class="md:col-span-3">
                        <x-select label="Categoria" name="categoria" >
                            <option value="">Todas as categorias</option>
                            <option value="saude" {{ request('categoria') == 'saude' ? 'selected' : '' }}>Saúde</option>
                            <option value="educacao" {{ request('categoria') == 'educacao' ? 'selected' : '' }}>Educação</option>
                            <option value="somar" {{ request('categoria') == 'somar' ? 'selected' : '' }}>SOMAR</option>
                            <option value="sanemar" {{ request('categoria') == 'sanemar' ? 'selected' : '' }}>SANEMAR</option>
                            <option value="bem_estar_animal" {{ request('categoria') == 'bem_estar_animal' ? 'selected' : '' }}>Bem-Estar Animal</option>
                            <option value="assistencia_social" {{ request('categoria') == 'assistencia_social' ? 'selected' : '' }}>Assistência Social</option>
                            <option value="emprego" {{ request('categoria') == 'emprego' ? 'selected' : '' }}>Emprego</option>
                        </x-select>
                    </div>
                    <div class="md:col-span-3">
                        <x-select label="Status" name="status" >
                            <option value="">Todos os status</option>
                            <option value="pendente" {{ request('status') == 'pendente' ? 'selected' : '' }}>Pendente</option>
                            <option value="em_andamento" {{ request('status') == 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                            <option value="concluida" {{ request('status') == 'concluida' ? 'selected' : '' }}>Concluída</option>
                            <option value="cancelada" {{ request('status') == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                        </x-select>
                    </div>
                    <div class="md:col-span-3">
                        <x-input label="Data Início" name="data_inicio" type="date" :value="request('data_inicio', $dataInicio)" />
                    </div>
                    <div class="md:col-span-3">
                        <x-input label="Data Fim" name="data_fim" type="date" :value="request('data_fim', $dataFim)" />
                    </div>
                </div>
                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <x-button type="submit" variant="primary" size="sm"><i class="fas fa-search"></i> Filtrar</x-button>
                    <x-button href="{{ route('grupo-acoes.relatorio') }}" variant="secondary" size="sm"><i class="fas fa-times"></i> Limpar</x-button>
                </div>
            </form>
        </x-card>

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                ['label' => 'Total de Ações', 'value' => $estatisticas['total'] ?? 0, 'bg' => 'bg-blue-50', 'icon' => 'bg-blue-600', 'fa' => 'tasks'],
                ['label' => 'Pendentes', 'value' => $estatisticas['pendentes'] ?? 0, 'bg' => 'bg-amber-50', 'icon' => 'bg-amber-500', 'fa' => 'clock'],
                ['label' => 'Em Andamento', 'value' => $estatisticas['em_andamento'] ?? 0, 'bg' => 'bg-cyan-50', 'icon' => 'bg-cyan-600', 'fa' => 'spinner'],
                ['label' => 'Concluídos', 'value' => $estatisticas['concluidos'] ?? 0, 'bg' => 'bg-green-50', 'icon' => 'bg-green-600', 'fa' => 'check-circle'],
            ] as $stat)
                <div class="flex items-center gap-3 rounded-lg {{ $stat['bg'] }} p-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg {{ $stat['icon'] }} text-white">
                        <i class="fas fa-{{ $stat['fa'] }}"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600">{{ $stat['label'] }}</p>
                        <p class="text-xl font-bold text-gray-900">{{ number_format($stat['value']) }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-2">
            <x-card title="Ações por Categoria" icon="chart-pie">
                <canvas id="chartCategorias" height="200"
                    x-data="chartWidget('chartCategorias', 'pie',
                        @js(['labels' => $chartCategoriasLabels, 'datasets' => [['data' => $chartCategoriasData, 'backgroundColor' => ['#EF4444','#22C55E','#F59E0B','#06B6D4','#8B5CF6','#F97316','#3B82F6']]]]),
                        { responsive: true, plugins: { legend: { position: 'bottom' } } }
                    )"
                ></canvas>
            </x-card>
            <x-card title="Ações por Status" icon="chart-bar">
                <canvas id="chartStatus" height="200"
                    x-data="chartWidget('chartStatus', 'bar',
                        @js(['labels' => $chartStatusLabels, 'datasets' => [['label' => 'Quantidade', 'data' => $chartStatusData, 'backgroundColor' => ['#F59E0B','#06B6D4','#22C55E','#EF4444']]]]),
                        { responsive: true, scales: { y: { beginAtZero: true } } }
                    )"
                ></canvas>
            </x-card>
        </div>

        <x-card title="Lista de Ações" icon="table">
            @if($grupoAcoes->count() > 0)
                <x-table>
                    <x-slot:head>
                        <tr>
                            <th class="px-3 py-2 font-semibold text-gray-700">Nome</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Categoria</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Data Solicitação</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Data Finalização</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                        </tr>
                    </x-slot:head>
                    @foreach($grupoAcoes as $acao)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-2 font-semibold text-gray-900">{{ $acao->nome }}</td>
                            <td class="px-3 py-2">
                                <x-badge variant="primary">{{ $acao->categoria_label }}</x-badge>
                                @if($acao->subcategoria)
                                    <br><span class="text-xs text-gray-500">{{ $acao->subcategoria_label }}</span>
                                @endif
                            </td>
                            <td class="px-3 py-2">
                                <x-badge variant="{{ $badge($statusColors[$acao->status] ?? 'secondary') }}">
                                    {{ $statusLabels[$acao->status] ?? $acao->status }}
                                </x-badge>
                            </td>
                            <td class="px-3 py-2 text-gray-600">
                                {{ $acao->data_solicitacao ? $acao->data_solicitacao->format('d/m/Y') : '-' }}
                            </td>
                            <td class="px-3 py-2 text-gray-600">
                                {{ $acao->data_finalizacao ? $acao->data_finalizacao->format('d/m/Y') : '-' }}
                            </td>
                            <td class="px-3 py-2">
                                <div class="flex items-center gap-1">
                                    <x-button href="{{ route('grupo-acoes.show', $acao) }}" variant="info" size="sm"><i class="fas fa-eye"></i></x-button>
                                    @if($acao && $acao->id)
                                        <x-button href="{{ route('grupo-acoes.edit', $acao) }}" variant="warning" size="sm"><i class="fas fa-edit"></i></x-button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
            @else
                <p class="py-8 text-center text-gray-500">Nenhuma ação encontrada</p>
            @endif
        </x-card>
    </x-card>
</div>

@endsection
