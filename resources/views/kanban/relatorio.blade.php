@extends('layouts.app')

@section('title', 'Relatório Kanban - ALERT')

@section('page-title', 'Relatório Kanban')

@section('content')
@php $badge = fn($color) => in_array($color, ['success', 'secondary', 'warning', 'info', 'danger', 'primary']) ? $color : 'secondary'; @endphp
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-chart-bar text-alert-primary"></i>
                Relatório Kanban
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('kanban.index') }}" variant="secondary" size="sm">
                <i class="fas fa-arrow-left"></i> Voltar ao Kanban
            </x-button>
        </x-slot:actions>

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                [$totalTarefas, 'Total de Tarefas', 'tasks', 'bg-blue-600'],
                [$tarefasConcluidas, 'Concluídas', 'check-circle', 'bg-green-600'],
                [$tarefasUrgentes, 'Urgentes', 'exclamation-triangle', 'bg-amber-500'],
                [$tarefasAtrasadas, 'Atrasadas', 'clock', 'bg-red-600'],
            ] as [$value, $label, $icon, $bg])
                <div class="flex items-center justify-between rounded-lg {{ $bg }} p-4 text-white shadow">
                    <div>
                        <p class="text-2xl font-bold">{{ $value }}</p>
                        <p class="text-sm opacity-90">{{ $label }}</p>
                    </div>
                    <i class="fas fa-{{ $icon }} text-3xl opacity-80"></i>
                </div>
            @endforeach
        </div>

        <x-card title="Progresso Geral" icon="chart-line" class="mb-6">
            <div class="h-6 w-full overflow-hidden rounded-full bg-gray-200">
                <div class="flex h-6 items-center justify-center rounded-full bg-green-600 text-xs font-semibold text-white" style="width: {{ $progressoGeral }}%">
                    {{ $progressoGeral }}%
                </div>
            </div>
            <p class="mt-2 text-xs text-gray-500">Percentual de tarefas concluídas</p>
        </x-card>

        <div class="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
            <x-card title="Estatísticas por Coluna" icon="columns">
                @foreach($estatisticasColunas as $estatistica)
                    <div class="mb-4 border-b border-gray-100 pb-4 last:mb-0 last:border-0 last:pb-0">
                        <div class="mb-2 flex items-start justify-between gap-4">
                            <div>
                                <h6 class="font-semibold text-gray-900">{{ $estatistica['nome'] }}</h6>
                                <p class="text-xs text-gray-500">
                                    {{ $estatistica['tarefas_concluidas'] }} de {{ $estatistica['total_tarefas'] }} concluídas
                                </p>
                            </div>
                            <div class="w-32 shrink-0">
                                <div class="h-5 w-full overflow-hidden rounded-full bg-gray-200">
                                    <div class="flex h-5 items-center justify-center rounded-full bg-green-600 text-xs font-semibold text-white" style="width: {{ $estatistica['progresso'] }}%">
                                        {{ $estatistica['progresso'] }}%
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if($estatistica['tarefas_urgentes'] > 0)
                            <p class="text-xs text-amber-600">
                                <i class="fas fa-exclamation-triangle"></i>
                                {{ $estatistica['tarefas_urgentes'] }} urgentes
                            </p>
                        @endif
                        @if($estatistica['tarefas_atrasadas'] > 0)
                            <p class="text-xs text-red-600">
                                <i class="fas fa-clock"></i>
                                {{ $estatistica['tarefas_atrasadas'] }} atrasadas
                            </p>
                        @endif
                    </div>
                @endforeach
            </x-card>

            <x-card title="Estatísticas por Responsável" icon="users">
                @foreach($estatisticasResponsaveis as $estatistica)
                    <div class="mb-4 border-b border-gray-100 pb-4 last:mb-0 last:border-0 last:pb-0">
                        <div class="mb-2 flex items-start justify-between gap-4">
                            <div>
                                <h6 class="font-semibold text-gray-900">{{ $estatistica['nome'] }}</h6>
                                <p class="text-xs text-gray-500">
                                    {{ $estatistica['tarefas_concluidas'] }} de {{ $estatistica['total_tarefas'] }} concluídas
                                </p>
                            </div>
                            <div class="w-32 shrink-0">
                                <div class="h-5 w-full overflow-hidden rounded-full bg-gray-200">
                                    <div class="flex h-5 items-center justify-center rounded-full bg-cyan-600 text-xs font-semibold text-white" style="width: {{ $estatistica['progresso'] }}%">
                                        {{ $estatistica['progresso'] }}%
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if($estatistica['tarefas_urgentes'] > 0)
                            <p class="text-xs text-amber-600">
                                <i class="fas fa-exclamation-triangle"></i>
                                {{ $estatistica['tarefas_urgentes'] }} urgentes
                            </p>
                        @endif
                        @if($estatistica['tarefas_atrasadas'] > 0)
                            <p class="text-xs text-red-600">
                                <i class="fas fa-clock"></i>
                                {{ $estatistica['tarefas_atrasadas'] }} atrasadas
                            </p>
                        @endif
                    </div>
                @endforeach
            </x-card>
        </div>

        <x-card title="Estatísticas por Tipo" icon="tags" class="mb-6">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                @foreach($estatisticasTipos as $estatistica)
                    <div class="rounded-lg border border-gray-100 p-4">
                        <div class="mb-2 flex items-start justify-between gap-4">
                            <div>
                                <h6 class="font-semibold text-gray-900">{{ $estatistica['nome'] }}</h6>
                                <p class="text-xs text-gray-500">
                                    {{ $estatistica['tarefas_concluidas'] }} de {{ $estatistica['total_tarefas'] }} concluídas
                                </p>
                            </div>
                            <div class="w-32 shrink-0">
                                <div class="h-5 w-full overflow-hidden rounded-full bg-gray-200">
                                    <div class="flex h-5 items-center justify-center rounded-full bg-amber-500 text-xs font-semibold text-white" style="width: {{ $estatistica['progresso'] }}%">
                                        {{ $estatistica['progresso'] }}%
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if($estatistica['tarefas_urgentes'] > 0)
                            <p class="text-xs text-amber-600">
                                <i class="fas fa-exclamation-triangle"></i>
                                {{ $estatistica['tarefas_urgentes'] }} urgentes
                            </p>
                        @endif
                        @if($estatistica['tarefas_atrasadas'] > 0)
                            <p class="text-xs text-red-600">
                                <i class="fas fa-clock"></i>
                                {{ $estatistica['tarefas_atrasadas'] }} atrasadas
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>
        </x-card>

        <div class="mb-4">
            <h5 class="flex items-center gap-2 text-base font-semibold text-gray-800">
                <i class="fas fa-list text-alert-primary"></i>
                Lista Completa de Tarefas
            </h5>
        </div>

        @if($colunas->sum('tarefas_count') > 0)
            <x-table>
                <x-slot:head>
                    <tr>
                        <th class="px-3 py-2 font-semibold text-gray-700">Título</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Tipo</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Coluna</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Responsável</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Prioridade</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Data Limite</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Criado por</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                    </tr>
                </x-slot:head>
                @foreach($colunas as $coluna)
                    @foreach($coluna->tarefas as $tarefa)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-2">
                                <strong class="text-gray-900">{{ $tarefa->titulo }}</strong>
                                @if($tarefa->descricao)
                                    <br><span class="text-xs text-gray-500">{{ Str::limit($tarefa->descricao, 50) }}</span>
                                @endif
                            </td>
                            <td class="px-3 py-2">
                                <x-badge variant="{{ $badge($tarefa->tipo_color) }}">
                                    <i class="{{ $tarefa->tipo_icon }}"></i>
                                    {{ $tarefa->tipo_label }}
                                </x-badge>
                            </td>
                            <td class="px-3 py-2">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold text-white" style="background-color: {{ $coluna->cor }};">
                                    {{ $coluna->nome }}
                                </span>
                            </td>
                            <td class="px-3 py-2">
                                @if($tarefa->responsavel)
                                    <x-badge variant="info">{{ $tarefa->responsavel->nome }}</x-badge>
                                @else
                                    <span class="text-sm text-gray-400">Não atribuído</span>
                                @endif
                            </td>
                            <td class="px-3 py-2">
                                <x-badge variant="{{ $badge($tarefa->status_color) }}">
                                    <i class="{{ $tarefa->status_icon }}"></i>
                                    {{ $tarefa->status_label }}
                                </x-badge>
                            </td>
                            <td class="px-3 py-2">
                                <x-badge variant="{{ $badge($tarefa->prioridade_color) }}">
                                    <i class="{{ $tarefa->prioridade_icon }}"></i>
                                    {{ $tarefa->prioridade_label }}
                                </x-badge>
                            </td>
                            <td class="px-3 py-2">
                                @if($tarefa->data_limite)
                                    <span class="{{ $tarefa->is_atrasada ? 'text-red-600' : 'text-gray-900' }}">
                                        {{ $tarefa->formatted_data_limite }}
                                        @if($tarefa->is_atrasada)
                                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                                        @endif
                                    </span>
                                @else
                                    <span class="text-sm text-gray-400">Não definida</span>
                                @endif
                            </td>
                            <td class="px-3 py-2 text-sm text-gray-500">{{ $tarefa->criadoPor->nome }}</td>
                            <td class="px-3 py-2">
                                <x-button href="{{ route('kanban.show', $tarefa) }}" variant="info" size="sm" title="Ver detalhes">
                                    <i class="fas fa-eye"></i>
                                </x-button>
                            </td>
                        </tr>
                    @endforeach
                @endforeach
            </x-table>
        @else
            <div class="py-12 text-center">
                <i class="fas fa-tasks mb-3 text-5xl text-gray-300"></i>
                <h5 class="text-lg font-medium text-gray-500">Nenhuma tarefa registrada</h5>
                <p class="mt-1 text-sm text-gray-400">Comece criando a primeira tarefa no quadro Kanban.</p>
                <div class="mt-4">
                    <x-button href="{{ route('kanban.index') }}" variant="primary">
                        <i class="fas fa-plus"></i> Criar Primeira Tarefa
                    </x-button>
                </div>
            </div>
        @endif
    </x-card>
</div>
@endsection
