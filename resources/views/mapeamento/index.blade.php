@extends('layouts.app')

@section('title', 'Mapeamento Eleitoral - ALERT')
@section('page-title', 'Mapeamento Eleitoral')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-map-marked-alt text-alert-primary"></i>
                Mapeamento Eleitoral - Maricá
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('mapeamento.mapa') }}" variant="info" size="sm">
                <i class="fas fa-map"></i> Mapa Interativo
            </x-button>
            <x-button href="{{ route('mapeamento.metas') }}" variant="warning" size="sm">
                <i class="fas fa-target"></i> Metas
            </x-button>
            <x-button href="{{ route('mapeamento.relatorio') }}" variant="primary" size="sm">
                <i class="fas fa-chart-bar"></i> Relatório
            </x-button>
        </x-slot:actions>

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-lg bg-blue-600 p-4 text-center text-white shadow">
                <i class="fas fa-users fa-3x mb-3"></i>
                <h3 class="text-2xl font-bold">{{ number_format($totalHabitantes) }}</h3>
                <p class="mb-0 text-sm text-white/90">Total de Habitantes</p>
            </div>
            <div class="rounded-lg bg-green-600 p-4 text-center text-white shadow">
                <i class="fas fa-handshake fa-3x mb-3"></i>
                <h3 class="text-2xl font-bold">{{ number_format($totalApoiadores) }}</h3>
                <p class="mb-0 text-sm text-white/90">Total de Apoiadores</p>
            </div>
            <div class="rounded-lg bg-cyan-600 p-4 text-center text-white shadow">
                <i class="fas fa-percentage fa-3x mb-3"></i>
                <h3 class="text-2xl font-bold">{{ number_format($densidadeEleitoral, 1) }}%</h3>
                <p class="mb-0 text-sm text-white/90">Densidade Eleitoral</p>
            </div>
            <div class="rounded-lg bg-amber-500 p-4 text-center text-white shadow">
                <i class="fas fa-target fa-3x mb-3"></i>
                <h3 class="text-2xl font-bold">{{ number_format($totalMetas) }}</h3>
                <p class="mb-0 text-sm text-white/90">Meta Total</p>
            </div>
        </div>

        <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-12">
            <div class="md:col-span-6">
                <x-card title="Bairros com Maior Potencial" icon="arrow-up">
                    @forelse($bairrosComPotencial as $bairro)
                        <div class="mb-3 flex items-center justify-between">
                            <div>
                                <strong class="text-gray-900">{{ $bairro->nome }}</strong>
                                <p class="text-sm text-gray-500">{{ number_format($bairro->habitantes) }} habitantes</p>
                            </div>
                            <div class="text-right">
                                <x-badge variant="danger">{{ $bairro->apoiadores->count() }} apoiadores</x-badge>
                                <p class="text-sm text-gray-500">{{ number_format($bairro->densidade_apoiadores, 1) }}% densidade</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-500">Todos os bairros têm boa densidade de apoiadores!</p>
                    @endforelse
                </x-card>
            </div>

            <div class="md:col-span-6">
                <x-card title="Bairros com Maior Densidade" icon="trophy">
                    @forelse($bairrosComMaiorDensidade as $bairro)
                        <div class="mb-3 flex items-center justify-between">
                            <div>
                                <strong class="text-gray-900">{{ $bairro->nome }}</strong>
                                <p class="text-sm text-gray-500">{{ number_format($bairro->habitantes) }} habitantes</p>
                            </div>
                            <div class="text-right">
                                <x-badge variant="success">{{ $bairro->apoiadores->count() }} apoiadores</x-badge>
                                <p class="text-sm text-gray-500">{{ number_format($bairro->densidade_apoiadores, 1) }}% densidade</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-500">Nenhum bairro atingiu alta densidade ainda.</p>
                    @endforelse
                </x-card>
            </div>
        </div>

        <x-card title="Todos os Bairros" icon="list">
            <x-table>
                <x-slot:head>
                    <tr>
                        <th class="px-3 py-2 font-semibold text-gray-700">Bairro</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Habitantes</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Apoiadores</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Densidade</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Meta</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Progresso</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                    </tr>
                </x-slot:head>

                @foreach($bairros as $bairro)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2">
                            <strong class="text-gray-900">{{ $bairro->nome }}</strong>
                            @if($bairro->regiao)
                                <p class="text-sm text-gray-500">{{ $bairro->regiao }}</p>
                            @endif
                        </td>
                        <td class="px-3 py-2 text-gray-600">{{ number_format($bairro->habitantes) }}</td>
                        <td class="px-3 py-2">
                            <x-badge variant="primary">{{ $bairro->apoiadores->count() }}</x-badge>
                            @if($bairro->apoiadores_ativos > 0)
                                <p class="text-xs text-green-600">{{ $bairro->apoiadores_ativos }} ativos</p>
                            @endif
                        </td>
                        <td class="px-3 py-2">
                            <div class="flex items-center gap-2">
                                <div class="h-1.5 w-16 overflow-hidden rounded-full bg-gray-200">
                                    <div class="h-full rounded-full" style="width: {{ min(100, $bairro->densidade_apoiadores) }}%; background-color: {{ $bairro->cor_densidade }};"></div>
                                </div>
                                <span class="text-xs text-gray-600">{{ number_format($bairro->densidade_apoiadores, 1) }}%</span>
                            </div>
                        </td>
                        <td class="px-3 py-2 text-gray-600">
                            @if($bairro->metaEleitoral)
                                {{ number_format($bairro->metaEleitoral->meta_apoiadores) }}
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-3 py-2">
                            @if($bairro->metaEleitoral)
                                <div class="flex items-center gap-2">
                                    <div class="h-1.5 w-16 overflow-hidden rounded-full bg-gray-200">
                                        <div class="h-full rounded-full bg-green-600" style="width: {{ min(100, $bairro->progresso_meta) }}%;"></div>
                                    </div>
                                    <span class="text-xs text-gray-600">{{ number_format($bairro->progresso_meta, 1) }}%</span>
                                </div>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-3 py-2">
                            @if($bairro->densidade_apoiadores >= 10)
                                <x-badge variant="success">Alta</x-badge>
                            @elseif($bairro->densidade_apoiadores >= 5)
                                <x-badge variant="warning">Média</x-badge>
                            @elseif($bairro->densidade_apoiadores >= 1)
                                <x-badge variant="danger">Baixa</x-badge>
                            @else
                                <x-badge variant="secondary">Sem apoiadores</x-badge>
                            @endif
                        </td>
                        <td class="px-3 py-2">
                            <div class="flex items-center gap-1">
                                <x-button href="{{ route('mapeamento.bairro', $bairro->id) }}" variant="outline-primary" size="sm" title="Detalhes">
                                    <i class="fas fa-eye"></i>
                                </x-button>
                                @if($bairro->coordenadas)
                                    <x-button href="{{ route('mapeamento.mapa') }}?bairro={{ $bairro->id }}" variant="info" size="sm" title="Ver no mapa">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </x-button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>
        </x-card>
    </x-card>
</div>
@endsection

