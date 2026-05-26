@extends('layouts.app')

@section('title', 'Nova Ação')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Nova Ação" icon="plus">
        <form
            action="{{ route('grupo-acoes.store') }}"
            method="POST"
            enctype="multipart/form-data"
            x-data="{
                categoria: @js(old('categoria', '')),
                subcategoria: @js(old('subcategoria', '')),
                subcategorias: {
                    saude: { brenda: 'Brenda', roberta: 'Roberta', erika: 'Érika', rosangela: 'Rosângela' },
                    emprego: { pmm: 'PMM', id: 'ID' }
                },
                get subcategoriaOptions() {
                    return this.subcategorias[this.categoria] || {};
                }
            }"
        >
            @csrf

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-input label="Nome" name="nome" :value="old('nome')" required />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Telefone" name="telefone" type="tel" :value="old('telefone')" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <div class="mb-4">
                        <label for="categoria" class="mb-1 block text-sm font-medium text-gray-700">Categoria <span class="text-red-500">*</span></label>
                        <select
                            name="categoria"
                            id="categoria"
                            required
                            x-model="categoria"
                            class="w-full rounded border border-gray-300 p-2 text-sm shadow-sm focus:border-alert-primary focus:outline-none focus:ring-2 focus:ring-alert-primary/20 @error('categoria') border-red-500 @enderror"
                        >
                            <option value="">Selecione a categoria</option>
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
                </div>
                <div class="md:col-span-6">
                    <div class="mb-4">
                        <label for="subcategoria" class="mb-1 block text-sm font-medium text-gray-700">Subcategoria</label>
                        <select
                            name="subcategoria"
                            id="subcategoria"
                            x-model="subcategoria"
                            class="w-full rounded border border-gray-300 p-2 text-sm shadow-sm focus:border-alert-primary focus:outline-none focus:ring-2 focus:ring-alert-primary/20 @error('subcategoria') border-red-500 @enderror"
                        >
                            <option value="">Selecione a subcategoria</option>
                            <template x-for="(label, value) in subcategoriaOptions" :key="value">
                                <option :value="value" x-text="label"></option>
                            </template>
                        </select>
                        @error('subcategoria')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <x-textarea label="Descrição" name="descricao"  rows="3" :value="old('descricao')" required/>

            {{-- SAÚDE --}}
            <div x-show="categoria === 'saude'" x-cloak class="space-y-4">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                    <div class="md:col-span-6">
                        <x-select label="Tipo de Solicitação" name="tipo_solicitacao" >
                            <option value="">Selecione o tipo</option>
                            <option value="consulta" {{ old('tipo_solicitacao') == 'consulta' ? 'selected' : '' }}>Consulta</option>
                            <option value="exame" {{ old('tipo_solicitacao') == 'exame' ? 'selected' : '' }}>Exame</option>
                        </x-select>
                    </div>
                    <div class="md:col-span-6">
                        <x-input label="Nome do Exame" name="nome_exame" :value="old('nome_exame')" />
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                    <div class="md:col-span-4">
                        <x-input label="Data da Solicitação" name="data_solicitacao" type="date" :value="old('data_solicitacao')" />
                    </div>
                    <div class="md:col-span-4">
                        <x-input label="Data de Encaminhamento" name="data_encaminhamento" type="date" :value="old('data_encaminhamento')" />
                    </div>
                    <div class="md:col-span-4">
                        <x-input label="Data de Finalização" name="data_finalizacao" type="date" :value="old('data_finalizacao')" />
                    </div>
                </div>
            </div>

            {{-- BEM-ESTAR ANIMAL --}}
            <div x-show="categoria === 'bem_estar_animal'" x-cloak class="space-y-4">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                    <div class="md:col-span-6">
                        <x-select label="Tipo da Solicitação" name="tipo_bem_estar" >
                            <option value="">Selecione o tipo</option>
                            <option value="racao" {{ old('tipo_bem_estar') == 'racao' ? 'selected' : '' }}>Ração</option>
                            <option value="adocao" {{ old('tipo_bem_estar') == 'adocao' ? 'selected' : '' }}>Adoção</option>
                            <option value="castracao" {{ old('tipo_bem_estar') == 'castracao' ? 'selected' : '' }}>Castração</option>
                            <option value="denuncia" {{ old('tipo_bem_estar') == 'denuncia' ? 'selected' : '' }}>Denúncias de Maus-Tratos</option>
                        </x-select>
                    </div>
                    <div class="md:col-span-6">
                        <div class="mb-4">
                            <label for="arquivos" class="mb-1 block text-sm font-medium text-gray-700">Upload de Arquivos</label>
                            <input type="file" name="arquivos[]" id="arquivos" multiple accept="image/*" class="w-full rounded border border-gray-300 p-2 text-sm shadow-sm focus:border-alert-primary focus:outline-none focus:ring-2 focus:ring-alert-primary/20">
                            <p class="mt-1 text-xs text-gray-500">Imagens de animais feridos ou abandonados</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ASSISTÊNCIA SOCIAL --}}
            <div x-show="categoria === 'assistencia_social'" x-cloak class="space-y-4">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                    <div class="md:col-span-6">
                        <x-select label="Tipo da Solicitação" name="tipo_assistencia" >
                            <option value="">Selecione o tipo</option>
                            <option value="cesta_basica" {{ old('tipo_assistencia') == 'cesta_basica' ? 'selected' : '' }}>Pedido de Cesta Básica</option>
                            <option value="aluguel_social" {{ old('tipo_assistencia') == 'aluguel_social' ? 'selected' : '' }}>Aluguel Social</option>
                            <option value="mumbuca" {{ old('tipo_assistencia') == 'mumbuca' ? 'selected' : '' }}>Inclusão no Mumbuca</option>
                            <option value="abrigo" {{ old('tipo_assistencia') == 'abrigo' ? 'selected' : '' }}>Pedido de Abrigo</option>
                        </x-select>
                    </div>
                    <div class="md:col-span-6">
                        <x-input label="Endereço" name="endereco" :value="old('endereco')" />
                    </div>
                </div>
                <x-textarea label="Situação Atual" name="situacao_atual"  rows="3" :value="old('situacao_atual')"/>
            </div>

            {{-- EMPREGO --}}
            <div x-show="categoria === 'emprego'" x-cloak class="space-y-4">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                    <div class="md:col-span-6">
                        <x-select label="Tipo" name="tipo_emprego" >
                            <option value="">Selecione o tipo</option>
                            <option value="pedido_emprego" {{ old('tipo_emprego') == 'pedido_emprego' ? 'selected' : '' }}>Pedidos de Emprego</option>
                            <option value="ja_empregado" {{ old('tipo_emprego') == 'ja_empregado' ? 'selected' : '' }}>Já Empregados</option>
                        </x-select>
                    </div>
                    <div class="md:col-span-6">
                        <x-input label="Função Desejada" name="funcao_desejada" :value="old('funcao_desejada')" />
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                    <div class="md:col-span-4">
                        <x-input label="Empresa Contratante" name="empresa_contratante" :value="old('empresa_contratante')" />
                    </div>
                    <div class="md:col-span-4">
                        <x-input label="Local de Trabalho" name="local_trabalho" :value="old('local_trabalho')" />
                    </div>
                    <div class="md:col-span-4">
                        <x-input label="Função" name="funcao" :value="old('funcao')" />
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                    <div class="md:col-span-3">
                        <x-input label="Setor" name="setor" :value="old('setor')" />
                    </div>
                    <div class="md:col-span-3">
                        <x-input label="Data de Admissão" name="data_admissao" type="date" :value="old('data_admissao')" />
                    </div>
                    <div class="md:col-span-3">
                        <x-input label="Salário" name="salario" type="number" step="0.01" :value="old('salario')" />
                    </div>
                    <div class="md:col-span-3">
                        <x-input label="Regime de Contratação" name="regime_contratacao" :value="old('regime_contratacao')" />
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                    <div class="md:col-span-4">
                        <x-input label="Facebook" name="facebook" :value="old('facebook')" />
                    </div>
                    <div class="md:col-span-4">
                        <x-input label="Instagram" name="instagram" :value="old('instagram')" />
                    </div>
                    <div class="md:col-span-4">
                        <x-input label="Indicado por" name="indicado_por" :value="old('indicado_por')" />
                    </div>
                </div>
                <div class="mb-4">
                    <label for="curriculo" class="mb-1 block text-sm font-medium text-gray-700">Upload de Currículo</label>
                    <input type="file" name="arquivos[]" id="curriculo" accept=".pdf,.doc,.docx" class="w-full rounded border border-gray-300 p-2 text-sm shadow-sm focus:border-alert-primary focus:outline-none focus:ring-2 focus:ring-alert-primary/20">
                    <p class="mt-1 text-xs text-gray-500">PDF ou DOC</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-select label="Status" name="status"  required>
                        <option value="pendente" {{ old('status') == 'pendente' ? 'selected' : '' }}>Pendente</option>
                        <option value="em_andamento" {{ old('status') == 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                        <option value="concluido" {{ old('status') == 'concluido' ? 'selected' : '' }}>Concluído</option>
                        <option value="cancelado" {{ old('status') == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-textarea label="Observações" name="observacoes"  rows="3" :value="old('observacoes')"/>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <x-button type="submit" variant="primary"><i class="fas fa-save"></i> Criar Ação</x-button>
                <x-button href="{{ route('grupo-acoes.index') }}" variant="secondary"><i class="fas fa-arrow-left"></i> Voltar</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
