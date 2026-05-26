@extends('layouts.app')

@section('title', 'Detalhes da Tarefa - ALERT')
@section('page-title', 'Detalhes da Tarefa')

@section('content')
<div class="mx-auto max-w-7xl p-4" x-data="kanbanTarefa({
    updateUrl: @js(route('kanban.update', $tarefa)),
    destroyUrl: @js(route('kanban.destroy', $tarefa)),
    statusUrl: @js(route('kanban.update-status', $tarefa)),
    indexUrl: @js(route('kanban.index')),
})">
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <x-card>
                <x-slot:header>
                    <div class="flex w-full items-center justify-between gap-4">
                        <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                            <i class="fas fa-tasks text-alert-primary"></i>
                            {{ $tarefa->titulo }}
                        </h3>
                        <x-button href="{{ route('kanban.index') }}" variant="secondary" size="sm">
                            <i class="fas fa-arrow-left"></i> Voltar
                        </x-button>
                    </div>
                </x-slot:header>

                <form id="editarTarefaForm" @submit.prevent="submitEdit($event)">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                        <div class="md:col-span-8">
                            <x-textarea label="Título" name="titulo" :value="$tarefa->titulo" required />
                        </div>
                        <div class="md:col-span-4">
                            <x-select label="Coluna" name="coluna_id"  required>
                                @foreach($colunas as $coluna)
                                    <option value="{{ $coluna->id }}" {{ $tarefa->coluna_id == $coluna->id ? 'selected' : '' }}>
                                        {{ $coluna->nome }}
                                    </option>
                                @endforeach
                            </x-select>
                        </div>
                        <div class="md:col-span-6">
                            <x-select label="Responsável" name="responsavel_id" >
                                <option value="">Selecione...</option>
                                @foreach($apoiadores as $apoiador)
                                    <option value="{{ $apoiador->id }}" {{ $tarefa->responsavel_id == $apoiador->id ? 'selected' : '' }}>
                                        {{ $apoiador->nome }}
                                    </option>
                                @endforeach
                            </x-select>
                        </div>
                        <div class="md:col-span-6">
                            <x-select label="Tipo" name="tipo"  required>
                                <option value="tarefa_interna" {{ $tarefa->tipo == 'tarefa_interna' ? 'selected' : '' }}>Tarefa Interna</option>
                                <option value="demanda_apoiador" {{ $tarefa->tipo == 'demanda_apoiador' ? 'selected' : '' }}>Demanda de Apoiador</option>
                                <option value="obra" {{ $tarefa->tipo == 'obra' ? 'selected' : '' }}>Obra</option>
                                <option value="outro" {{ $tarefa->tipo == 'outro' ? 'selected' : '' }}>Outro</option>
                            </x-select>
                        </div>
                        <div class="md:col-span-6">
                            <x-select label="Status" name="status"  required>
                                <option value="a_fazer" {{ $tarefa->status == 'a_fazer' ? 'selected' : '' }}>A Fazer</option>
                                <option value="em_andamento" {{ $tarefa->status == 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                                <option value="revisao" {{ $tarefa->status == 'revisao' ? 'selected' : '' }}>Em Revisão</option>
                                <option value="concluida" {{ $tarefa->status == 'concluida' ? 'selected' : '' }}>Concluída</option>
                            </x-select>
                        </div>
                        <div class="md:col-span-6">
                            <x-select label="Prioridade" name="prioridade"  required>
                                <option value="baixa" {{ $tarefa->prioridade == 'baixa' ? 'selected' : '' }}>Baixa</option>
                                <option value="media" {{ $tarefa->prioridade == 'media' ? 'selected' : '' }}>Média</option>
                                <option value="alta" {{ $tarefa->prioridade == 'alta' ? 'selected' : '' }}>Alta</option>
                                <option value="urgente" {{ $tarefa->prioridade == 'urgente' ? 'selected' : '' }}>Urgente</option>
                            </x-select>
                        </div>
                        <div class="md:col-span-6">
                            <x-input label="Data Limite" name="data_limite" type="date"
                                :value="$tarefa->data_limite ? $tarefa->data_limite->format('Y-m-d') : ''" />
                        </div>
                        <div class="md:col-span-12">
                            <x-input label="Descrição" name="descricao" rows="4" :value="$tarefa->descricao"/>
                        </div>
                        <div class="md:col-span-12">
                            <x-textarea label="Observações" name="observacoes" rows="3" :value="$tarefa->observacoes"/>
                        </div>
                    </div>

                    <div class="mt-4 flex justify-between gap-2">
                        <x-button type="submit" variant="primary"><i class="fas fa-save"></i> Salvar Alterações</x-button>
                        <x-button type="button" variant="danger" @click="$dispatch('open-modal', 'excluir-tarefa')">
                            <i class="fas fa-trash"></i> Excluir Tarefa
                        </x-button>
                    </div>
                </form>
            </x-card>
        </div>

        <div class="space-y-4 lg:col-span-4">
            <x-card title="Informações" icon="info-circle">
                <div class="mb-4 grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-500">Status</p>
                        <x-badge variant="{{ $tarefa->status_color }}" class="mt-1">
                            <i class="{{ $tarefa->status_icon }}"></i> {{ $tarefa->status_label }}
                        </x-badge>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Prioridade</p>
                        <x-badge variant="{{ $tarefa->prioridade_color }}" class="mt-1">
                            <i class="{{ $tarefa->prioridade_icon }}"></i> {{ $tarefa->prioridade_label }}
                        </x-badge>
                    </div>
                </div>

                @if($tarefa->responsavel)
                    <div class="mb-3">
                        <p class="text-xs text-gray-500">Responsável</p>
                        <p class="text-sm text-gray-800">{{ $tarefa->responsavel->nome }}</p>
                    </div>
                @endif

                @if($tarefa->data_limite)
                    <div class="mb-3">
                        <p class="text-xs text-gray-500">Data Limite</p>
                        <p class="text-sm {{ $tarefa->is_atrasada ? 'text-red-600' : 'text-gray-800' }}">
                            {{ $tarefa->formatted_data_limite }}
                            @if($tarefa->is_atrasada)
                                <i class="fas fa-exclamation-triangle"></i>
                                <span class="text-xs">(Atrasada {{ $tarefa->dias_atraso }} dias)</span>
                            @elseif($tarefa->dias_restantes)
                                <span class="text-xs text-cyan-600">(Restam {{ $tarefa->dias_restantes }} dias)</span>
                            @endif
                        </p>
                    </div>
                @endif

                @if($tarefa->data_conclusao)
                    <div class="mb-3">
                        <p class="text-xs text-gray-500">Data Conclusão</p>
                        <p class="text-sm text-gray-800">{{ $tarefa->formatted_data_conclusao }}</p>
                    </div>
                @endif

                <div class="mb-3">
                    <p class="text-xs text-gray-500">Criado por</p>
                    <p class="text-sm text-gray-800">{{ $tarefa->criadoPor->nome }}</p>
                </div>
                <div class="mb-3">
                    <p class="text-xs text-gray-500">Criado em</p>
                    <p class="text-sm text-gray-800">{{ $tarefa->created_at->format('d/m/Y H:i') }}</p>
                </div>
                @if($tarefa->updated_at != $tarefa->created_at)
                    <div>
                        <p class="text-xs text-gray-500">Última atualização</p>
                        <p class="text-sm text-gray-800">{{ $tarefa->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                @endif
            </x-card>

            <x-card title="Ações Rápidas" icon="bolt">
                <div class="flex flex-col gap-2">
                    @if($tarefa->status != 'concluida')
                        <x-button type="button" variant="primary" size="sm" class="bg-green-600 hover:bg-green-700 focus:ring-green-600" @click="marcarConcluida()">
                            <i class="fas fa-check"></i> Marcar como Concluída
                        </x-button>
                    @endif
                    @if($tarefa->status == 'a_fazer')
                        <x-button type="button" variant="primary" size="sm" @click="iniciarTarefa()">
                            <i class="fas fa-play"></i> Iniciar Tarefa
                        </x-button>
                    @endif
                    @if($tarefa->status == 'em_andamento')
                        <x-button type="button" variant="warning" size="sm" @click="enviarRevisao()">
                            <i class="fas fa-eye"></i> Enviar para Revisão
                        </x-button>
                    @endif
                </div>
            </x-card>
        </div>
    </div>

    <x-modal name="excluir-tarefa" title="Excluir Tarefa">
        <p class="text-sm text-gray-600">Tem certeza que deseja excluir esta tarefa? Esta ação não pode ser desfeita.</p>
        <div class="mt-4 flex justify-end gap-2">
            <x-button type="button" variant="secondary" @click="$dispatch('close-modal', 'excluir-tarefa')">Cancelar</x-button>
            <x-button type="button" variant="danger" @click="excluirTarefa()">Excluir</x-button>
        </div>
    </x-modal>
</div>
@endsection
