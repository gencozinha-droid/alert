@extends('layouts.app')

@section('title', 'Análise Territorial')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-map-marked-alt text-alert-primary"></i>
                Análise Territorial
            </h3>
        </x-slot:header>

        @if(session('success'))
            <x-alert variant="success">{{ session('success') }}</x-alert>
        @endif

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="flex min-h-20 items-center rounded-lg bg-white shadow-sm ring-1 ring-gray-200">
                <div class="flex h-full w-[70px] shrink-0 items-center justify-center rounded-l-lg bg-blue-600 text-3xl text-white">
                    <i class="fas fa-users"></i>
                </div>
                <div class="flex flex-col justify-center px-3 py-2">
                    <span class="text-sm text-gray-500">Total de Apoiadores</span>
                    <span class="text-xl font-bold text-gray-900">{{ number_format($estatisticas['total_apoiadores'] ?? 0) }}</span>
                </div>
            </div>
            <div class="flex min-h-20 items-center rounded-lg bg-white shadow-sm ring-1 ring-gray-200">
                <div class="flex h-full w-[70px] shrink-0 items-center justify-center rounded-l-lg bg-green-600 text-3xl text-white">
                    <i class="fas fa-map"></i>
                </div>
                <div class="flex flex-col justify-center px-3 py-2">
                    <span class="text-sm text-gray-500">Bairros Atendidos</span>
                    <span class="text-xl font-bold text-gray-900">{{ number_format($estatisticas['total_bairros'] ?? 0) }}</span>
                </div>
            </div>
            <div class="flex min-h-20 items-center rounded-lg bg-white shadow-sm ring-1 ring-gray-200">
                <div class="flex h-full w-[70px] shrink-0 items-center justify-center rounded-l-lg bg-amber-500 text-3xl text-white">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="flex flex-col justify-center px-3 py-2">
                    <span class="text-sm text-gray-500">Taxa de Engajamento</span>
                    <span class="text-xl font-bold text-gray-900">{{ number_format($estatisticas['taxa_engajamento'] ?? 0, 1) }}%</span>
                </div>
            </div>
            <div class="flex min-h-20 items-center rounded-lg bg-white shadow-sm ring-1 ring-gray-200">
                <div class="flex h-full w-[70px] shrink-0 items-center justify-center rounded-l-lg bg-cyan-600 text-3xl text-white">
                    <i class="fas fa-bullseye"></i>
                </div>
                <div class="flex flex-col justify-center px-3 py-2">
                    <span class="text-sm text-gray-500">Metas Alcançadas</span>
                    <span class="text-xl font-bold text-gray-900">{{ number_format($estatisticas['metas_alcançadas'] ?? 0) }}</span>
                </div>
            </div>
        </div>

        <x-card title="Filtros de Análise" icon="filter" class="mb-6">
            <form method="GET" action="{{ route('territorio.analise') }}">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                    <div class="md:col-span-3">
                        <x-select label="Bairro" name="bairro" >
                            <option value="">Todos os bairros</option>
                            @foreach($bairros ?? [] as $bairro)
                                <option value="{{ $bairro->id }}" {{ request('bairro') == $bairro->id ? 'selected' : '' }}>
                                    {{ $bairro->nome }}
                                </option>
                            @endforeach
                        </x-select>
                    </div>
                    <div class="md:col-span-3">
                        <x-select label="Status" name="status" >
                            <option value="">Todos os status</option>
                            <option value="ativo" {{ request('status') == 'ativo' ? 'selected' : '' }}>Ativo</option>
                            <option value="inativo" {{ request('status') == 'inativo' ? 'selected' : '' }}>Inativo</option>
                        </x-select>
                    </div>
                    <div class="md:col-span-3">
                        <x-select label="Período" name="periodo" >
                            <option value="30" {{ request('periodo') == '30' ? 'selected' : '' }}>Últimos 30 dias</option>
                            <option value="90" {{ request('periodo') == '90' ? 'selected' : '' }}>Últimos 90 dias</option>
                            <option value="180" {{ request('periodo') == '180' ? 'selected' : '' }}>Últimos 6 meses</option>
                            <option value="365" {{ request('periodo') == '365' ? 'selected' : '' }}>Último ano</option>
                        </x-select>
                    </div>
                    <div class="flex items-end gap-2 md:col-span-3">
                        <x-button type="submit" variant="primary">
                            <i class="fas fa-search"></i> Filtrar
                        </x-button>
                        <x-button href="{{ route('territorio.analise') }}" variant="secondary">
                            <i class="fas fa-times"></i> Limpar
                        </x-button>
                    </div>
                </div>
            </form>
        </x-card>

        <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-12">
            <div class="md:col-span-6">
                <x-card title="Distribuição por Bairro" icon="chart-pie">
                    <canvas id="chartBairros" height="200"
                        x-data="chartWidget('chartBairros', 'pie',
                            @js(['labels' => ['Centro', 'Jardim América', 'Vila Nova', 'Bairro Industrial', 'Outros'], 'datasets' => [['label' => 'Apoiadores por Bairro', 'data' => [120, 85, 65, 45, 30], 'backgroundColor' => ['#2563eb', '#16a34a', '#f59e0b', '#dc2626', '#6b7280']]]]),
                            { responsive: true, plugins: { legend: { position: 'bottom' } } }
                        )"
                    ></canvas>
                </x-card>
            </div>
            <div class="md:col-span-6">
                <x-card title="Engajamento por Período" icon="chart-bar">
                    <canvas id="chartEngajamento" height="200"
                        x-data="chartWidget('chartEngajamento', 'line',
                            @js(['labels' => ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'], 'datasets' => [['label' => 'Interações', 'data' => [65, 78, 90, 81, 56, 55], 'borderColor' => '#2563eb', 'backgroundColor' => 'rgba(37,99,235,0.1)', 'tension' => 0.1]]]),
                            { responsive: true, plugins: { legend: { position: 'top' } }, scales: { y: { beginAtZero: true } } }
                        )"
                    ></canvas>
                </x-card>
            </div>
        </div>

        <x-card title="Dados Territoriais" icon="table">
            <x-table>
                <x-slot:head>
                    <tr>
                        <th class="px-3 py-2 font-semibold text-gray-700">Bairro</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Apoiadores</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Taxa de Engajamento</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Última Interação</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                    </tr>
                </x-slot:head>

                @forelse($dadosTerritoriais ?? [] as $dado)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2 font-semibold text-gray-900">{{ $dado['bairro'] }}</td>
                        <td class="px-3 py-2 text-gray-600">{{ number_format($dado['apoiadores']) }}</td>
                        <td class="px-3 py-2">
                            <div class="h-5 overflow-hidden rounded-full bg-gray-200">
                                <div class="flex h-full items-center justify-center rounded-full bg-green-600 text-xs font-medium text-white" style="width: {{ $dado['taxa_engajamento'] }}%">
                                    {{ number_format($dado['taxa_engajamento'], 1) }}%
                                </div>
                            </div>
                        </td>
                        <td class="px-3 py-2 text-gray-600">{{ $dado['ultima_interacao'] ?? 'N/A' }}</td>
                        <td class="px-3 py-2">
                            @if($dado['status'] == 'ativo')
                                <x-badge variant="success">Ativo</x-badge>
                            @else
                                <x-badge variant="secondary">Inativo</x-badge>
                            @endif
                        </td>
                        <td class="px-3 py-2">
                            <div class="flex items-center gap-1">
                                <x-button href="#" variant="info" size="sm" title="Ver Detalhes">
                                    <i class="fas fa-eye"></i>
                                </x-button>
                                <x-button href="#" variant="warning" size="sm" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </x-button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-3 py-8 text-center">
                            <x-alert variant="info">
                                <i class="fas fa-info-circle"></i>
                                Nenhum dado territorial encontrado.
                            </x-alert>
                        </td>
                    </tr>
                @endforelse
            </x-table>
        </x-card>
    </x-card>
</div>

@endsection
