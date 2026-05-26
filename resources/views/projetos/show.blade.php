@extends('layouts.app')

@section('title', $projeto->titulo)

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <div class="mb-4 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <nav class="mb-2 text-sm text-gray-500">
                <a href="{{ route('projetos.index') }}" class="hover:text-alert-primary">Projetos e Ações</a>
                <span class="mx-1">/</span>
                <span class="text-gray-700">{{ $projeto->titulo }}</span>
            </nav>
            <h1 class="flex items-center gap-2 text-xl font-semibold text-gray-900">
                <i class="{{ $projeto->getTipoIcon() }} text-alert-primary"></i>
                {{ $projeto->titulo }}
            </h1>
            <p class="text-sm text-gray-500">{{ $projeto->getTipoLabel() }} • {{ $projeto->bairro ?? 'Local não informado' }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-button href="{{ route('projetos.edit', $projeto) }}" variant="primary"><i class="fas fa-edit"></i> Editar</x-button>
            <x-button href="{{ route('projetos.index') }}" variant="secondary"><i class="fas fa-arrow-left"></i> Voltar</x-button>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
        <div class="lg:col-span-8 space-y-4">
            <x-card title="Detalhes do Projeto" icon="info-circle">
                <div class="mb-4 flex flex-wrap gap-2">
                    <x-badge variant="{{ $projeto->getStatusColor() }}">
                        <i class="{{ $projeto->getStatusIcon() }}"></i> {{ $projeto->getStatusLabel() }}
                    </x-badge>
                    @if($projeto->isUrgente())
                        <x-badge variant="danger"><i class="fas fa-exclamation-triangle"></i> Urgente</x-badge>
                    @endif
                </div>

                <div class="mb-4">
                    <h6 class="mb-1 text-sm font-semibold text-gray-700">Descrição</h6>
                    <p class="text-gray-600">{{ $projeto->descricao }}</p>
                </div>

                @if($projeto->bairro || $projeto->endereco)
                    <div class="mb-4">
                        <h6 class="mb-2 text-sm font-semibold text-gray-700">Localização</h6>
                        <div class="grid grid-cols-1 gap-2 md:grid-cols-2 text-sm">
                            @if($projeto->bairro)<p><strong>Bairro:</strong> {{ $projeto->bairro }}</p>@endif
                            @if($projeto->endereco)<p><strong>Endereço:</strong> {{ $projeto->endereco }}</p>@endif
                        </div>
                        @if($projeto->latitude && $projeto->longitude)
                            <p class="mt-2 text-xs text-gray-500"><i class="fas fa-map-marker-alt"></i> {{ $projeto->latitude }}, {{ $projeto->longitude }}</p>
                        @endif
                    </div>
                @endif

                <div class="mb-4">
                    <h6 class="mb-2 text-sm font-semibold text-gray-700">Datas</h6>
                    <div class="grid grid-cols-1 gap-2 md:grid-cols-3 text-sm">
                        @if($projeto->data_inicio)<p><strong>Início:</strong> {{ $projeto->formatted_data_inicio }}</p>@endif
                        @if($projeto->data_fim)<p><strong>Fim:</strong> {{ $projeto->formatted_data_fim }}</p>@endif
                        @if($projeto->data_agendamento)<p><strong>Agendamento:</strong> {{ $projeto->formatted_data_agendamento }}</p>@endif
                    </div>
                </div>

                @if($projeto->percentual_conclusao > 0)
                    @php $progressBg = match($projeto->getStatusColor()) { 'info'=>'bg-cyan-600','warning'=>'bg-amber-500','danger'=>'bg-red-600','success'=>'bg-green-600',default=>'bg-gray-500' }; @endphp
                    <div class="mb-4">
                        <h6 class="mb-2 text-sm font-semibold text-gray-700">Progresso</h6>
                        <div class="h-3 w-full rounded-full bg-gray-200">
                            <div class="flex h-3 items-center justify-center rounded-full text-xs text-white {{ $progressBg }}" style="width: {{ $projeto->percentual_conclusao }}%">{{ $projeto->percentual_conclusao }}%</div>
                        </div>
                    </div>
                @endif

                @if($projeto->orcamento)
                    <div class="mb-4">
                        <h6 class="mb-1 text-sm font-semibold text-gray-700">Orçamento</h6>
                        <p class="text-xl font-bold text-alert-primary">{{ $projeto->formatted_orcamento }}</p>
                    </div>
                @endif

                @if($projeto->tags && count($projeto->tags) > 0)
                    <div class="flex flex-wrap gap-1">
                        @foreach($projeto->tags as $tag)
                            <x-badge variant="secondary">{{ $tag }}</x-badge>
                        @endforeach
                    </div>
                @endif
            </x-card>

            @if($projeto->anexos && count($projeto->anexos) > 0)
                <x-card title="Anexos ({{ $projeto->anexos_count }})" icon="paperclip">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3">
                        @foreach($projeto->anexos as $anexo)
                            <div class="rounded-lg border border-gray-200 p-4 text-center">
                                <i class="fas fa-file mb-2 text-2xl text-gray-400"></i>
                                <p class="mb-2 text-sm text-gray-600">{{ basename($anexo) }}</p>
                                <x-button href="{{ Storage::url($anexo) }}" variant="primary" size="sm" target="_blank">
                                    <i class="fas fa-download"></i> Download
                                </x-button>
                            </div>
                        @endforeach
                    </div>
                </x-card>
            @endif
        </div>

        <div class="lg:col-span-4 space-y-4">
            <x-card title="Responsável" icon="user">
                @if($projeto->responsavel)
                    <p class="font-semibold text-gray-900">{{ $projeto->responsavel }}</p>
                @else
                    <p class="text-gray-500">Não atribuído</p>
                @endif
                @if($projeto->user)
                    <p class="mt-1 text-xs text-gray-500">Criado por: {{ $projeto->user->name }}</p>
                @endif
            </x-card>

            @if($projeto->apoiador)
                <x-card title="Apoiador" icon="handshake">
                    <p class="font-semibold text-gray-900">{{ $projeto->apoiador->nome }}</p>
                    <p class="text-sm text-gray-500">{{ $projeto->apoiador->telefone }}</p>
                </x-card>
            @endif

            <x-card title="Estatísticas" icon="chart-bar">
                <div class="grid grid-cols-2 gap-4 text-center">
                    <div>
                        <p class="text-2xl font-bold text-alert-primary">{{ $projeto->getDuracaoDias() }}</p>
                        <p class="text-xs text-gray-500">Dias</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-green-600">{{ $projeto->pontuacao ?? 'N/A' }}</p>
                        <p class="text-xs text-gray-500">Pontuação</p>
                    </div>
                </div>
            </x-card>

            <x-card title="Ações Rápidas" icon="bolt">
                <div class="flex flex-col gap-2">
                    <x-button type="button" variant="secondary" size="sm" @click="$dispatch('open-modal', 'alterar-status')">
                        <i class="fas fa-edit"></i> Alterar Status
                    </x-button>
                    <x-button href="{{ route('projetos.edit', $projeto) }}" variant="secondary" size="sm">
                        <i class="fas fa-edit"></i> Editar Projeto
                    </x-button>
                    <x-button type="button" variant="danger" size="sm" @click="$dispatch('open-modal', 'excluir-projeto')">
                        <i class="fas fa-trash"></i> Excluir
                    </x-button>
                </div>
            </x-card>
        </div>
    </div>

    @if($projetosRelacionados->count() > 0)
        <x-card title="Projetos Relacionados" icon="link" class="mt-4">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach($projetosRelacionados as $projetoRel)
                    <div class="rounded-lg border border-gray-200 p-4">
                        <div class="mb-2 flex flex-wrap gap-1">
                            <x-badge variant="{{ $projetoRel->getTipoColor() }}">{{ $projetoRel->getTipoLabel() }}</x-badge>
                            <x-badge variant="{{ $projetoRel->getStatusColor() }}">{{ $projetoRel->getStatusLabel() }}</x-badge>
                        </div>
                        <h6 class="font-semibold text-gray-900">{{ $projetoRel->titulo }}</h6>
                        <p class="mb-2 text-sm text-gray-500">{{ Str::limit($projetoRel->descricao, 100) }}</p>
                        <p class="mb-3 text-xs text-gray-400">{{ $projetoRel->bairro }}</p>
                        <x-button href="{{ route('projetos.show', $projetoRel) }}" variant="primary" size="sm">Ver Detalhes</x-button>
                    </div>
                @endforeach
            </div>
        </x-card>
    @endif

    <x-modal name="alterar-status" title="Alterar Status">
        <form id="statusForm" @submit.prevent="
            const fd = new FormData($event.target);
            $store.api.patch(@js(route('projetos.update-status', $projeto)), {
                status: fd.get('status'),
                percentual_conclusao: fd.get('percentual_conclusao'),
            }).then(data => {
                if (data.success) location.reload();
                else $store.toast.show('Erro ao atualizar status', 'error');
            }).catch(() => $store.toast.show('Erro ao atualizar status', 'error'))
        ">
                    <x-select label="Novo Status" name="status"  required>
                        <option value="pendente">Pendente</option>
                        <option value="em_analise">Em Análise</option>
                        <option value="aprovado">Aprovado</option>
                        <option value="recusado">Recusado</option>
                        <option value="em_andamento">Em Andamento</option>
                        <option value="resolvido">Resolvido</option>
                        <option value="cancelado">Cancelado</option>
                    </x-select>
                    <x-input label="Percentual de Conclusão (%)" name="percentual_conclusao" type="number" min="0" max="100" :value="$projeto->percentual_conclusao" />
            <div class="mt-4 flex justify-end gap-2">
                <x-button type="button" variant="secondary" @click="$dispatch('close-modal', 'alterar-status')">Cancelar</x-button>
                <x-button type="submit" variant="primary">Salvar</x-button>
            </div>
        </form>
    </x-modal>

    <x-modal name="excluir-projeto" title="Excluir Projeto">
        <p class="text-sm text-gray-600">Tem certeza que deseja excluir este projeto? Esta ação não pode ser desfeita.</p>
        <form x-ref="deleteForm" action="{{ route('projetos.destroy', $projeto) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
        <div class="mt-4 flex justify-end gap-2">
            <x-button type="button" variant="secondary" @click="$dispatch('close-modal', 'excluir-projeto')">Cancelar</x-button>
            <x-button type="button" variant="danger" @click="$refs.deleteForm.submit()">Excluir</x-button>
        </div>
    </x-modal>
</div>
@endsection
