@extends('layouts.app')

@section('title', 'Novo Projeto')

@section('content')
<div
    class="mx-auto max-w-7xl p-4"
    x-data="{
        dataInicio: @js(old('data_inicio', '')),
        dataFim: @js(old('data_fim', '')),
        dataErro: '',
        validarDataFim() {
            this.dataErro = '';
            if (this.dataInicio && this.dataFim && this.dataFim < this.dataInicio) {
                this.dataErro = 'A data de fim não pode ser anterior à data de início';
                this.dataFim = '';
            }
        },
    }"
>
    <x-card title="Novo Projeto" icon="plus">
        <x-slot:actions>
            <x-button href="{{ route('projetos.index') }}" variant="secondary" size="sm">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
        </x-slot:actions>

        <form action="{{ route('projetos.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-select label="Tipo de Projeto" name="tipo"  required>
                        <option value="">Selecione o tipo</option>
                        @foreach($tipos as $value => $label)
                            <option value="{{ $value }}" {{ old('tipo') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-input label="Título" name="titulo" :value="old('titulo')" required />
                </div>
            </div>

            <x-textarea label="Descrição" name="descricao"  rows="4" :value="old('descricao')" required/>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-select label="Status" name="status"  required>
                        <option value="">Selecione o status</option>
                        @foreach($status as $value => $label)
                            <option value="{{ $value }}" {{ old('status') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-input label="Responsável" name="responsavel" :value="old('responsavel')" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-4">
                    <x-select label="Bairro" name="bairro" >
                        <option value="">Selecione o bairro</option>
                        @foreach($bairros as $bairro)
                            <option value="{{ $bairro->nome }}" {{ old('bairro') == $bairro->nome ? 'selected' : '' }}>{{ $bairro->nome }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-4">
                    <x-input label="Endereço" name="endereco" :value="old('endereco')" />
                </div>
                <div class="md:col-span-4">
                    <x-select label="Apoiador" name="apoiador_id" >
                        <option value="">Selecione o apoiador</option>
                        @foreach($apoiadores as $apoiador)
                            <option value="{{ $apoiador->id }}" {{ old('apoiador_id') == $apoiador->id ? 'selected' : '' }}>{{ $apoiador->nome }}</option>
                        @endforeach
                    </x-select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-input label="Latitude" name="latitude" type="number" step="any" :value="old('latitude')" />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Longitude" name="longitude" type="number" step="any" :value="old('longitude')" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-4">
                    <label for="data_inicio" class="mb-1 block text-sm font-medium text-gray-700">Data de Início</label>
                    <input
                        type="date"
                        name="data_inicio"
                        id="data_inicio"
                        x-model="dataInicio"
                        value="{{ old('data_inicio') }}"
                        class="w-full rounded border border-gray-300 p-2 text-sm shadow-sm focus:border-alert-primary focus:outline-none focus:ring-2 focus:ring-alert-primary/20"
                    >
                </div>
                <div class="md:col-span-4">
                    <label for="data_fim" class="mb-1 block text-sm font-medium text-gray-700">Data de Fim</label>
                    <input
                        type="date"
                        name="data_fim"
                        id="data_fim"
                        x-model="dataFim"
                        @change="validarDataFim()"
                        value="{{ old('data_fim') }}"
                        class="w-full rounded border border-gray-300 p-2 text-sm shadow-sm focus:border-alert-primary focus:outline-none focus:ring-2 focus:ring-alert-primary/20"
                    >
                    <p class="mt-1 text-sm text-red-600" x-show="dataErro" x-text="dataErro" x-cloak></p>
                </div>
                <div class="md:col-span-4">
                    <x-input label="Data Agendada" name="data_agendamento" type="date" :value="old('data_agendamento')" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-4">
                    <x-input label="Orçamento (R$)" name="orcamento" type="number" step="0.01" :value="old('orcamento')" />
                </div>
                <div class="md:col-span-4">
                    <x-input label="Percentual de Conclusão (%)" name="percentual_conclusao" type="number" min="0" max="100" :value="old('percentual_conclusao')" />
                </div>
                <div class="md:col-span-4">
                    <x-input label="Pontuação (1-5)" name="pontuacao" type="number" min="1" max="5" :value="old('pontuacao')" />
                </div>
            </div>

            <x-input label="Tags" name="tags" :value="old('tags')" placeholder="educação, mobilidade, saúde (separadas por vírgula)" />
            <p class="-mt-2 mb-4 text-xs text-gray-500">Separe as tags por vírgula</p>

            <x-input label="Anexos" name="anexos[]" type="file" multiple />
            <p class="-mt-2 mb-4 text-xs text-gray-500">Você pode selecionar múltiplos arquivos</p>

            <div class="mt-4 flex flex-wrap justify-end gap-2">
                <x-button href="{{ route('projetos.index') }}" variant="secondary"><i class="fas fa-times"></i> Cancelar</x-button>
                <x-button type="submit" variant="primary"><i class="fas fa-save"></i> Criar Projeto</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
