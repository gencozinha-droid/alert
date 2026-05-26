@extends('layouts.app')

@section('title', 'Obras - ALERT')

@section('page-title', 'Gestão de Obras')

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
                    <p class="text-sm opacity-90">Em Andamento</p>
                    <p class="text-2xl font-bold">{{ $obrasEmAndamento }}</p>
                </div>
                <i class="fas fa-play-circle text-3xl opacity-75"></i>
            </div>
        </div>
        <div class="rounded-lg bg-amber-500 p-4 text-white shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Pausadas</p>
                    <p class="text-2xl font-bold">{{ $obrasPausadas }}</p>
                </div>
                <i class="fas fa-pause-circle text-3xl opacity-75"></i>
            </div>
        </div>
        <div class="rounded-lg bg-green-600 p-4 text-white shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Concluídas</p>
                    <p class="text-2xl font-bold">{{ $obrasConcluidas }}</p>
                </div>
                <i class="fas fa-check-circle text-3xl opacity-75"></i>
            </div>
        </div>
        <div class="rounded-lg bg-gray-600 p-4 text-white shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Previstas</p>
                    <p class="text-2xl font-bold">{{ $obrasPrevistas }}</p>
                </div>
                <i class="fas fa-calendar text-3xl opacity-75"></i>
            </div>
        </div>
    </div>

    <x-card title="Obras por Categoria" icon="chart-pie" class="mb-6">
        <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-6">
            <div class="text-center">
                <p class="text-2xl font-bold text-alert-primary">{{ $obrasInfraestrutura }}</p>
                <p class="text-sm text-gray-500">Infraestrutura</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-bold text-green-600">{{ $obrasSaude }}</p>
                <p class="text-sm text-gray-500">Saúde</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-bold text-cyan-600">{{ $obrasEducacao }}</p>
                <p class="text-sm text-gray-500">Educação</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-bold text-amber-500">{{ $obrasTransporte }}</p>
                <p class="text-sm text-gray-500">Transporte</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-bold text-red-600">{{ $obrasSeguranca }}</p>
                <p class="text-sm text-gray-500">Segurança</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-bold text-gray-600">{{ $obrasOutros }}</p>
                <p class="text-sm text-gray-500">Outros</p>
            </div>
        </div>
    </x-card>

    <x-card title="Progresso Geral das Obras" icon="tasks" class="mb-6">
        <div class="h-6 w-full rounded-full bg-gray-200">
            <div class="flex h-6 items-center justify-center rounded-full bg-green-600 text-xs font-semibold text-white" style="width: {{ $progressoObras }}%">
                {{ $progressoObras }}%
            </div>
        </div>
        <p class="mt-2 text-sm text-gray-500">Percentual de obras concluídas</p>
    </x-card>

    <x-card title="Lista de Obras" icon="list">
        <x-slot:actions>
            <x-button href="{{ route('obras.relatorio') }}" variant="info" size="sm">
                <i class="fas fa-chart-bar"></i> Relatório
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
                            <div class="flex items-center gap-1">
                                <x-button href="{{ route('obras.show', $obra) }}" variant="outline-primary" size="sm" title="Ver detalhes">
                                    <i class="fas fa-eye"></i>
                                </x-button>
                                <x-button href="{{ route('obras.edit', $obra) }}" variant="outline-warning" size="sm" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </x-button>
                                <x-confirm-form action="{{ route('obras.destroy', $obra) }}" method="DELETE" message="Tem certeza que deseja excluir esta obra?" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <x-button type="submit" variant="outline-danger" size="sm" title="Excluir">
                                        <i class="fas fa-trash"></i>
                                    </x-button>
                                </x-confirm-form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>
            <div class="mt-4 flex justify-center">{{ $obras->links() }}</div>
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
