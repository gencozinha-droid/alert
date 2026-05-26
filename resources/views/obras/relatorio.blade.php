@extends('layouts.app')

@section('title', 'Relatório de Obras - ALERT')

@section('page-title', 'Relatório de Obras')

@section('content')
@php
    $progressBg = fn($color) => match($color) {
        'info' => 'bg-cyan-600',
        'warning' => 'bg-amber-500',
        'danger' => 'bg-red-600',
        'success' => 'bg-green-600',
        'primary' => 'bg-alert-primary',
        default => 'bg-gray-500',
    };
@endphp
<div class="mx-auto max-w-7xl p-4">
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-lg bg-alert-primary p-4 text-white shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Total de Obras</p>
                    <p class="text-2xl font-bold">{{ $estatisticas['total'] }}</p>
                </div>
                <i class="fas fa-tools text-3xl opacity-75"></i>
            </div>
        </div>
        <div class="rounded-lg bg-green-600 p-4 text-white shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Concluídas</p>
                    <p class="text-2xl font-bold">{{ $estatisticas['concluidas'] }}</p>
                </div>
                <i class="fas fa-check-circle text-3xl opacity-75"></i>
            </div>
        </div>
        <div class="rounded-lg bg-amber-500 p-4 text-white shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Em Andamento</p>
                    <p class="text-2xl font-bold">{{ $estatisticas['em_andamento'] }}</p>
                </div>
                <i class="fas fa-play-circle text-3xl opacity-75"></i>
            </div>
        </div>
        <div class="rounded-lg bg-cyan-600 p-4 text-white shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Progresso Médio</p>
                    <p class="text-2xl font-bold">{{ number_format($estatisticas['progresso_medio'], 1) }}%</p>
                </div>
                <i class="fas fa-chart-line text-3xl opacity-75"></i>
            </div>
        </div>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-2">
        <x-card title="Obras por Status" icon="chart-pie">
            <div class="grid grid-cols-2 gap-4 text-center">
                <div>
                    <p class="text-2xl font-bold text-green-600">{{ $estatisticas['concluidas'] }}</p>
                    <p class="text-sm text-gray-500">Concluídas</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-alert-primary">{{ $estatisticas['em_andamento'] }}</p>
                    <p class="text-sm text-gray-500">Em Andamento</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-amber-500">{{ $estatisticas['pausadas'] }}</p>
                    <p class="text-sm text-gray-500">Pausadas</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-600">{{ $estatisticas['previstas'] }}</p>
                    <p class="text-sm text-gray-500">Previstas</p>
                </div>
            </div>
        </x-card>

        <x-card title="Obras por Categoria" icon="chart-bar">
            @foreach($estatisticas['por_categoria'] as $categoria => $quantidade)
                <div class="mb-2 flex items-center justify-between">
                    <span class="capitalize text-gray-700">{{ $categoria }}</span>
                    <x-badge variant="primary">{{ $quantidade }}</x-badge>
                </div>
            @endforeach
        </x-card>
    </div>

    @if($estatisticas['orcamento_total'] > 0)
        <x-card title="Informações Financeiras" icon="dollar-sign" class="mb-6">
            <div class="grid grid-cols-1 gap-4 text-center md:grid-cols-3">
                <div>
                    <p class="text-2xl font-bold text-green-600">R$ {{ number_format($estatisticas['orcamento_total'], 2, ',', '.') }}</p>
                    <p class="text-sm text-gray-500">Orçamento Total</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-cyan-600">R$ {{ number_format($estatisticas['orcamento_total'] * ($estatisticas['progresso_medio'] / 100), 2, ',', '.') }}</p>
                    <p class="text-sm text-gray-500">Valor Executado</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-amber-500">R$ {{ number_format($estatisticas['orcamento_total'] * (1 - $estatisticas['progresso_medio'] / 100), 2, ',', '.') }}</p>
                    <p class="text-sm text-gray-500">Valor Restante</p>
                </div>
            </div>
        </x-card>
    @endif

    <x-card title="Lista Completa de Obras" icon="list">
        <x-slot:actions>
            <x-button href="{{ route('obras.index') }}" variant="secondary" size="sm">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
            <x-button href="{{ route('obras.create') }}" variant="primary" size="sm">
                <i class="fas fa-plus"></i> Nova Obra
            </x-button>
        </x-slot:actions>

        @if($obras->count() > 0)
            <x-table>
                <x-slot:head>
                    <tr>
                        <th class="px-3 py-2 font-semibold text-gray-700">Título</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Apoiador</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Categoria</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Progresso</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Data Início</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Previsão</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Orçamento</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                    </tr>
                </x-slot:head>
                @foreach($obras as $obra)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2">
                            <strong>{{ $obra->titulo }}</strong>
                            @if($obra->local)
                                <br><span class="text-sm text-gray-500">{{ $obra->local }}</span>
                            @endif
                        </td>
                        <td class="px-3 py-2">
                            @if($obra->apoiador)
                                <x-badge variant="info">{{ $obra->apoiador->nome }}</x-badge>
                            @else
                                <span class="text-gray-500">N/A</span>
                            @endif
                        </td>
                        <td class="px-3 py-2">
                            <x-badge variant="{{ $obra->categoria_color }}">
                                <i class="{{ $obra->categoria_icon }}"></i>
                                {{ $obra->categoria_label }}
                            </x-badge>
                        </td>
                        <td class="px-3 py-2">
                            <x-badge variant="{{ $obra->status_color }}">
                                <i class="{{ $obra->status_icon }}"></i>
                                {{ $obra->status_label }}
                            </x-badge>
                        </td>
                        <td class="px-3 py-2">
                            <div class="h-5 w-full min-w-[100px] rounded-full bg-gray-200">
                                <div class="flex h-5 items-center justify-center rounded-full text-xs text-white {{ $progressBg($obra->progresso_color) }}" style="width: {{ $obra->percentual_conclusao }}%">
                                    {{ $obra->formatted_percentual }}
                                </div>
                            </div>
                        </td>
                        <td class="px-3 py-2">{{ $obra->formatted_data_inicio }}</td>
                        <td class="px-3 py-2">
                            @if($obra->data_prevista_conclusao)
                                {{ $obra->formatted_data_prevista }}
                                @if($obra->dias_atraso > 0)
                                    <br><span class="text-sm text-red-600">Atraso: {{ $obra->dias_atraso }} dias</span>
                                @elseif($obra->dias_restantes)
                                    <br><span class="text-sm text-cyan-600">Restam: {{ $obra->dias_restantes }} dias</span>
                                @endif
                            @else
                                <span class="text-gray-500">Não definida</span>
                            @endif
                        </td>
                        <td class="px-3 py-2">
                            @if($obra->orcamento)
                                {{ $obra->formatted_orcamento }}
                            @else
                                <span class="text-gray-500">Não informado</span>
                            @endif
                        </td>
                        <td class="px-3 py-2">
                            <div class="flex items-center gap-1">
                                <x-button href="{{ route('obras.show', $obra) }}" variant="outline-primary" size="sm" title="Ver detalhes">
                                    <i class="fas fa-eye"></i>
                                </x-button>
                                <x-button href="{{ route('obras.edit', $obra) }}" variant="outline-warning" size="sm" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </x-button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>
        @else
            <div class="py-12 text-center text-gray-500">
                <i class="fas fa-tools mb-3 text-4xl"></i>
                <h5 class="font-medium">Nenhuma obra registrada</h5>
                <p class="mt-1 text-sm">Comece registrando a primeira obra do município.</p>
                <div class="mt-4">
                    <x-button href="{{ route('obras.create') }}" variant="primary">
                        <i class="fas fa-plus"></i> Registrar Primeira Obra
                    </x-button>
                </div>
            </div>
        @endif
    </x-card>
</div>
@endsection
