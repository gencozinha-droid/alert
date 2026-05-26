@extends('layouts.app')

@section('title', 'Kanban - Gestão de Tarefas - ALERT')
@section('page-title', 'Kanban - Gestão de Tarefas')

@section('content')
<div class="mx-auto max-w-7xl p-4" x-data="kanbanBoard()" x-init="initDragDrop()">
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach([
            ['totalTarefas', 'Total de Tarefas', 'tasks', 'bg-blue-600'],
            ['tarefasConcluidas', 'Concluídas', 'check-circle', 'bg-green-600'],
            ['tarefasUrgentes', 'Urgentes', 'exclamation-triangle', 'bg-amber-500'],
            ['tarefasAtrasadas', 'Atrasadas', 'clock', 'bg-red-600'],
        ] as [$var, $label, $icon, $bg])
            <div class="flex items-center justify-between rounded-lg {{ $bg }} p-4 text-white shadow">
                <div>
                    <p class="text-2xl font-bold">{{ $$var }}</p>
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

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
            <i class="fas fa-trello text-alert-primary"></i> Quadro Kanban
        </h2>
        <div class="flex gap-2">
            <x-button type="button" variant="primary" size="sm" @click="$dispatch('open-modal', 'nova-tarefa')">
                <i class="fas fa-plus"></i> Nova Tarefa
            </x-button>
            <x-button href="{{ route('kanban.relatorio') }}" variant="info" size="sm">
                <i class="fas fa-chart-bar"></i> Relatório
            </x-button>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
        @foreach($colunas as $coluna)
            <div class="flex flex-col rounded-lg bg-gray-100 shadow min-h-[600px]">
                <div class="rounded-t-lg px-4 py-3 text-white" style="background-color: {{ $coluna->cor }}">
                    <div class="flex items-center justify-between">
                        <h3 class="flex items-center gap-2 text-sm font-semibold">
                            <i class="{{ $coluna->icone }}"></i>
                            {{ $coluna->nome }}
                        </h3>
                        <x-badge variant="secondary">{{ $coluna->tarefas_count }}</x-badge>
                    </div>
                    @if($coluna->limite_tarefas)
                        <div class="mt-2">
                            <div class="h-1 overflow-hidden rounded-full bg-white/30">
                                <div class="h-1 rounded-full bg-white" style="width: {{ $coluna->progresso }}%"></div>
                            </div>
                            <p class="mt-1 text-xs text-white/90">{{ $coluna->tarefas_count }}/{{ $coluna->limite_tarefas }}</p>
                        </div>
                    @endif
                </div>

                <div class="kanban-column flex-1 overflow-y-auto p-3">
                    <div class="kanban-tasks min-h-[100px] space-y-3" data-coluna-id="{{ $coluna->id }}">
                        @foreach($coluna->tarefas as $tarefa)
                            <x-card class="kanban-task cursor-move shadow-sm transition hover:-translate-y-0.5 hover:shadow-md" data-tarefa-id="{{ $tarefa->id }}" draggable="true">
                                <div class="flex items-start justify-between gap-2">
                                    <x-badge variant="{{ $tarefa->prioridade_color }}">
                                        <i class="{{ $tarefa->prioridade_icon }}"></i>
                                        {{ $tarefa->prioridade_label }}
                                    </x-badge>
                                    <x-button type="button" variant="secondary" size="sm" class="!px-2 !py-1" @click="editarTarefa({{ $tarefa->id }})" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </x-button>
                                </div>

                                <div class="my-2">
                                    <x-badge variant="{{ $tarefa->tipo_color }}">
                                        <i class="{{ $tarefa->tipo_icon }}"></i>
                                        {{ $tarefa->tipo_label }}
                                    </x-badge>
                                </div>

                                <h4 class="mb-1 text-sm font-semibold text-gray-900">{{ $tarefa->titulo }}</h4>
                                @if($tarefa->descricao)
                                    <p class="mb-2 text-xs text-gray-500">{{ Str::limit($tarefa->descricao, 100) }}</p>
                                @endif

                                <div class="flex items-center justify-between text-xs text-gray-500">
                                    @if($tarefa->responsavel)
                                        <span><i class="fas fa-user"></i> {{ $tarefa->responsavel->nome }}</span>
                                    @endif
                                    @if($tarefa->data_limite)
                                        <span class="{{ $tarefa->is_atrasada ? 'text-red-600' : '' }}">
                                            <i class="fas fa-calendar"></i>
                                            {{ $tarefa->formatted_data_limite }}
                                            @if($tarefa->is_atrasada)
                                                <i class="fas fa-exclamation-triangle text-red-600"></i>
                                            @endif
                                        </span>
                                    @endif
                                </div>
                            </x-card>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <x-modal name="nova-tarefa" title="Nova Tarefa" maxWidth="2xl">
        <form id="novaTarefaForm" @submit.prevent="criarTarefa($event)">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-8">
                    <x-input label="Título" name="titulo" required />
                </div>
                <div class="md:col-span-4">
                    <x-select label="Coluna" name="coluna_id"  required>
                        @foreach($colunas as $coluna)
                            <option value="{{ $coluna->id }}">{{ $coluna->nome }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-select label="Responsável" name="responsavel_id" >
                        <option value="">Selecione...</option>
                        @foreach($apoiadores as $apoiador)
                            <option value="{{ $apoiador->id }}">{{ $apoiador->nome }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-select label="Prioridade" name="prioridade"  required>
                        <option value="baixa">Baixa</option>
                        <option value="media" selected>Média</option>
                        <option value="alta">Alta</option>
                        <option value="urgente">Urgente</option>
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-select label="Tipo" name="tipo"  required>
                        <option value="tarefa_interna" selected>Tarefa Interna</option>
                        <option value="demanda_apoiador">Demanda de Apoiador</option>
                        <option value="obra">Obra</option>
                        <option value="outro">Outro</option>
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-input label="Data Limite" name="data_limite" type="date" />
                </div>
                <div class="md:col-span-12">
                    <x-textarea label="Descrição" name="descricao"  rows="3"/>
                </div>
                <div class="md:col-span-6">
                    <x-textarea label="Observações" name="observacoes"  rows="2"/>
                </div>
            </div>
            <div class="mt-4 flex justify-end gap-2">
                <x-button type="button" variant="secondary" @click="$dispatch('close-modal', 'nova-tarefa')">Cancelar</x-button>
                <x-button type="submit" variant="primary">Criar Tarefa</x-button>
            </div>
        </form>
    </x-modal>
</div>
@endsection

