@extends('layouts.app')

@section('title', 'Editar Ação')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Editar Ação" icon="edit">
        <x-slot:actions>
            <x-button href="{{ route('grupo-acoes.index') }}" variant="secondary" size="sm">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
        </x-slot:actions>

        <form
            action="{{ route('grupo-acoes.update', $grupoAcao) }}"
            method="POST"
            enctype="multipart/form-data"
            x-data="{
                categoria: @js(old('categoria', $grupoAcao->categoria)),
                subcategoria: @js(old('subcategoria', $grupoAcao->subcategoria ?? '')),
                arquivosRemovidos: [],
                subcategorias: {
                    saude: [
                        { value: 'brenda', label: 'Brenda' },
                        { value: 'roberta', label: 'Roberta' },
                        { value: 'erika', label: 'Érika' },
                        { value: 'rosangela', label: 'Rosângela' }
                    ],
                    emprego: [
                        { value: 'pmm', label: 'PMM' },
                        { value: 'id', label: 'ID' }
                    ]
                },
                get subcategoriaLista() {
                    return this.subcategorias[this.categoria] || [];
                },
                get mostrarSubcategoria() {
                    return this.subcategoriaLista.length > 0;
                },
                removerArquivo(index) {
                    $dispatch('confirm-request', {
                        message: 'Tem certeza que deseja remover este arquivo?',
                        callback: () => this.arquivosRemovidos.push(index)
                    });
                }
            }"
        >
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6 md:grid-cols-12">
                <div class="md:col-span-6">
                    <h6 class="mb-4 text-sm font-semibold uppercase tracking-wide text-gray-500">Informações Básicas</h6>

                    <x-textarea label="Nome" name="nome" :value="old('nome', $grupoAcao->nome)" required />

                    <div class="mb-4">
                        <label for="categoria" class="mb-1 block text-sm font-medium text-gray-700">Categoria <span class="text-red-500">*</span></label>
                        <select
                            name="categoria"
                            id="categoria"
                            required
                            x-model="categoria"
                            class="w-full rounded border border-gray-300 p-2 text-sm shadow-sm focus:border-alert-primary focus:outline-none focus:ring-2 focus:ring-alert-primary/20 @error('categoria') border-red-500 @enderror"
                        >
                            <option value="">Selecione uma categoria</option>
                            <option value="saude">Saúde</option>
                            <option value="educacao">Educação</option>
                            <option value="somar">SOMAR</option>
                            <option value="sanemar">SANEMAR</option>
                            <option value="bem_estar_animal">Bem-Estar Animal</option>
                            <option value="assistencia_social">Assistência Social</option>
                            <option value="emprego">Emprego</option>
                        </select>
                        @error('categoria')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div x-show="mostrarSubcategoria" x-cloak class="mb-4">
                        <label for="subcategoria" class="mb-1 block text-sm font-medium text-gray-700">Subcategoria</label>
                        <select
                            name="subcategoria"
                            id="subcategoria"
                            x-model="subcategoria"
                            class="w-full rounded border border-gray-300 p-2 text-sm shadow-sm focus:border-alert-primary focus:outline-none focus:ring-2 focus:ring-alert-primary/20 @error('subcategoria') border-red-500 @enderror"
                        >
                            <option value="">Selecione uma subcategoria</option>
                            <template x-for="sub in subcategoriaLista" :key="sub.value">
                                <option :value="sub.value" x-text="sub.label"></option>
                            </template>
                        </select>
                        @error('subcategoria')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <x-select label="Status" name="status"  required>
                        <option value="pendente" {{ old('status', $grupoAcao->status) == 'pendente' ? 'selected' : '' }}>Pendente</option>
                        <option value="em_andamento" {{ old('status', $grupoAcao->status) == 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                        <option value="concluida" {{ old('status', $grupoAcao->status) == 'concluida' ? 'selected' : '' }}>Concluída</option>
                        <option value="cancelada" {{ old('status', $grupoAcao->status) == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                    </x-select>
                </div>

                <div class="md:col-span-6">
                    <h6 class="mb-4 text-sm font-semibold uppercase tracking-wide text-gray-500">Datas</h6>

                    <x-input label="Data da Solicitação" name="data_solicitacao" type="date" :value="old('data_solicitacao', $grupoAcao->data_solicitacao?->format('Y-m-d'))" />
                    <x-input label="Data de Encaminhamento" name="data_encaminhamento" type="date" :value="old('data_encaminhamento', $grupoAcao->data_encaminhamento?->format('Y-m-d'))" />
                    <x-input label="Data de Finalização" name="data_finalizacao" type="date" :value="old('data_finalizacao', $grupoAcao->data_finalizacao?->format('Y-m-d'))" />
                </div>
            </div>

            <div class="mt-6">
                <h6 class="mb-4 text-sm font-semibold uppercase tracking-wide text-gray-500">Detalhes</h6>

                <x-input label="Descrição" name="descricao" rows="4" :value="old('descricao', $grupoAcao->descricao)"/>
                <x-textarea label="Observações" name="observacoes" rows="3" :value="old('observacoes', $grupoAcao->observacoes)"/>

                <div class="mb-4">
                    <label for="arquivos" class="mb-1 block text-sm font-medium text-gray-700">Arquivos</label>
                    <input type="file" name="arquivos[]" id="arquivos" multiple class="w-full rounded border border-gray-300 p-2 text-sm shadow-sm focus:border-alert-primary focus:outline-none focus:ring-2 focus:ring-alert-primary/20 @error('arquivos') border-red-500 @enderror">
                    <p class="mt-1 text-xs text-gray-500">Você pode selecionar múltiplos arquivos</p>
                    @error('arquivos')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                @if($grupoAcao->arquivos && count($grupoAcao->arquivos) > 0)
                    <div class="mb-4">
                        <label class="mb-2 block text-sm font-medium text-gray-700">Arquivos Atuais</label>
                        <div class="grid grid-cols-1 gap-2 md:grid-cols-3">
                            @foreach($grupoAcao->arquivos as $index => $arquivo)
                                <div
                                    x-show="!arquivosRemovidos.includes({{ $index }})"
                                    class="flex items-center gap-2 rounded-lg border border-gray-200 p-2"
                                >
                                    <i class="fas fa-file text-alert-primary"></i>
                                    <span class="flex-1 truncate text-sm text-gray-700">{{ basename($arquivo) }}</span>
                                    <x-button type="button" variant="danger" size="sm" @click="removerArquivo({{ $index }})">
                                        <i class="fas fa-trash"></i>
                                    </x-button>
                                    <input type="hidden" name="arquivos_atuais[]" value="{{ $arquivo }}" :disabled="arquivosRemovidos.includes({{ $index }})">
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="mt-6 flex flex-wrap justify-end gap-2">
                <x-button href="{{ route('grupo-acoes.show', $grupoAcao) }}" variant="secondary">Cancelar</x-button>
                <x-button type="submit" variant="primary"><i class="fas fa-save"></i> Salvar Alterações</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
