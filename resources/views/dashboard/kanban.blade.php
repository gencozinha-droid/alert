@extends('layouts.app')

@section('title', 'Dashboard Kanban - Sistema ALERT')

@section('page-title', 'Dashboard Kanban')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <div class="mb-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-lg bg-blue-600 p-4 text-white shadow">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="text-2xl font-bold">{{ $totalProcessos ?? 0 }}</h4>
                    <small class="text-white/90">Total de Processos</small>
                </div>
                <i class="fas fa-project-diagram fa-2x"></i>
            </div>
        </div>
        <div class="rounded-lg bg-green-600 p-4 text-white shadow">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="text-2xl font-bold">{{ $processosConcluidos ?? 0 }}</h4>
                    <small class="text-white/90">Concluídos</small>
                </div>
                <i class="fas fa-check-circle fa-2x"></i>
            </div>
        </div>
        <div class="rounded-lg bg-amber-500 p-4 text-white shadow">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="text-2xl font-bold">{{ $processosUrgentes ?? 0 }}</h4>
                    <small class="text-white/90">Urgentes</small>
                </div>
                <i class="fas fa-exclamation-triangle fa-2x"></i>
            </div>
        </div>
        <div class="rounded-lg bg-red-600 p-4 text-white shadow">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="text-2xl font-bold">{{ $processosPendentes ?? 0 }}</h4>
                    <small class="text-white/90">Pendentes</small>
                </div>
                <i class="fas fa-clock fa-2x"></i>
            </div>
        </div>
    </div>

    <x-card class="mb-4">
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-chart-line text-alert-primary"></i>
                Progresso Geral
            </h3>
        </x-slot:header>
        <div class="h-6 w-full overflow-hidden rounded-full bg-gray-200">
            <div class="flex h-full items-center justify-center rounded-full bg-green-600 text-xs font-semibold text-white" style="width: {{ $progressoGeral ?? 0 }}%">
                {{ $progressoGeral ?? 0 }}%
            </div>
        </div>
        <small class="mt-1 block text-gray-500">Percentual de processos concluídos</small>
    </x-card>

    <div class="mb-4 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
            <i class="fas fa-trello text-alert-primary"></i>
            Quadro Kanban
        </h3>
        <div class="flex flex-wrap gap-2">
            <x-button href="{{ route('kanban.index') }}" variant="primary">
                <i class="fas fa-external-link-alt"></i> Ver Kanban Completo
            </x-button>
            <x-button href="{{ route('processos.create') }}" variant="primary">
                <i class="fas fa-plus"></i> Novo Processo
            </x-button>
        </div>
    </div>

    <div class="mb-4 grid grid-cols-1 md:grid-cols-3 gap-4">
        <x-card class="border-l-4 border-blue-600">
            <x-slot:header>
                <h3 class="flex items-center gap-2 text-lg font-semibold text-blue-700">
                    <i class="fas fa-clock"></i> Pendentes
                </h3>
            </x-slot:header>
            <h3 class="text-3xl font-bold text-blue-600">{{ $processosPendentes ?? 0 }}</h3>
            <p class="text-gray-500">Processos aguardando análise</p>
        </x-card>
        <x-card class="border-l-4 border-amber-500">
            <x-slot:header>
                <h3 class="flex items-center gap-2 text-lg font-semibold text-amber-600">
                    <i class="fas fa-play"></i> Em Andamento
                </h3>
            </x-slot:header>
            <h3 class="text-3xl font-bold text-amber-500">{{ $processosEmAndamento ?? 0 }}</h3>
            <p class="text-gray-500">Processos sendo executados</p>
        </x-card>
        <x-card class="border-l-4 border-green-600">
            <x-slot:header>
                <h3 class="flex items-center gap-2 text-lg font-semibold text-green-700">
                    <i class="fas fa-check"></i> Concluídos
                </h3>
            </x-slot:header>
            <h3 class="text-3xl font-bold text-green-600">{{ $processosConcluidos ?? 0 }}</h3>
            <p class="text-gray-500">Processos finalizados</p>
        </x-card>
    </div>

    <div class="mb-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-card class="border-l-4 border-green-600">
            <x-slot:header>
                <h3 class="flex items-center gap-2 text-sm font-semibold text-green-700">
                    <i class="fas fa-arrow-down"></i> Baixa
                </h3>
            </x-slot:header>
            <h4 class="text-2xl font-bold text-green-600">{{ $processosBaixaPrioridade ?? 0 }}</h4>
            <small class="text-gray-500">Prioridade baixa</small>
        </x-card>
        <x-card class="border-l-4 border-cyan-600">
            <x-slot:header>
                <h3 class="flex items-center gap-2 text-sm font-semibold text-cyan-700">
                    <i class="fas fa-minus"></i> Média
                </h3>
            </x-slot:header>
            <h4 class="text-2xl font-bold text-cyan-600">{{ $processosMediaPrioridade ?? 0 }}</h4>
            <small class="text-gray-500">Prioridade média</small>
        </x-card>
        <x-card class="border-l-4 border-amber-500">
            <x-slot:header>
                <h3 class="flex items-center gap-2 text-sm font-semibold text-amber-600">
                    <i class="fas fa-arrow-up"></i> Alta
                </h3>
            </x-slot:header>
            <h4 class="text-2xl font-bold text-amber-500">{{ $processosAltaPrioridade ?? 0 }}</h4>
            <small class="text-gray-500">Prioridade alta</small>
        </x-card>
        <x-card class="border-l-4 border-red-600">
            <x-slot:header>
                <h3 class="flex items-center gap-2 text-sm font-semibold text-red-700">
                    <i class="fas fa-exclamation-triangle"></i> Urgente
                </h3>
            </x-slot:header>
            <h4 class="text-2xl font-bold text-red-600">{{ $processosUrgentes ?? 0 }}</h4>
            <small class="text-gray-500">Prioridade urgente</small>
        </x-card>
    </div>

    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-history text-alert-primary"></i>
                Processos Recentes
            </h3>
        </x-slot:header>

        @if(isset($processosRecentes) && count($processosRecentes) > 0)
            <x-table>
                <x-slot:head>
                    <tr>
                        <th class="px-3 py-2 font-semibold text-gray-700">Título</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Subtipo</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Prioridade</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Data</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                    </tr>
                </x-slot:head>

                @foreach($processosRecentes as $processo)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2">
                            <strong class="text-gray-900">{{ $processo->titulo }}</strong>
                            @if($processo->bairro)
                                <br><small class="text-gray-500">{{ $processo->bairro }}</small>
                            @endif
                        </td>
                        <td class="px-3 py-2">
                            <x-badge variant="{{ $processo->getSubtipoColor() }}">
                                <i class="{{ $processo->getSubtipoIcon() }}"></i>
                                {{ $processo->getSubtipoLabel() }}
                            </x-badge>
                        </td>
                        <td class="px-3 py-2">
                            <x-badge variant="{{ $processo->getStatusColor() }}">
                                {{ $processo->getStatusLabel() }}
                            </x-badge>
                        </td>
                        <td class="px-3 py-2">
                            <x-badge variant="{{ $processo->getPrioridadeColor() }}">
                                <i class="{{ $processo->getPrioridadeIcon() }}"></i>
                                {{ $processo->getPrioridadeLabel() }}
                            </x-badge>
                        </td>
                        <td class="px-3 py-2">
                            <small class="text-gray-600">{{ $processo->created_at->format('d/m/Y H:i') }}</small>
                        </td>
                        <td class="px-3 py-2">
                            <x-button href="{{ route('processos.show', $processo->id) }}" variant="outline-primary" size="sm">
                                <i class="fas fa-eye"></i>
                            </x-button>
                        </td>
                    </tr>
                @endforeach
            </x-table>
        @else
            <div class="py-8 text-center">
                <i class="fas fa-inbox fa-3x mb-3 text-gray-400"></i>
                <p class="text-gray-500">Nenhum processo encontrado</p>
                <x-button href="{{ route('processos.create') }}" variant="primary" class="mt-4">
                    <i class="fas fa-plus"></i> Criar Primeiro Processo
                </x-button>
            </div>
        @endif
    </x-card>
</div>
@endsection
