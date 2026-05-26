@extends('layouts.app')

@section('title', 'Editar Projeto')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Editar Projeto" icon="edit">
        <x-slot:actions>
            <x-button href="{{ route('projetos.show', $projeto) }}" variant="secondary" size="sm">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
        </x-slot:actions>

        <form action="{{ route('projetos.update', $projeto) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-select label="Tipo de Projeto" name="tipo"  required>
                        <option value="">Selecione o tipo</option>
                        @foreach($tipos as $value => $label)
                            <option value="{{ $value }}" {{ old('tipo', $projeto->tipo) == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-textarea label="Título" name="titulo" :value="old('titulo', $projeto->titulo)" required />
                </div>
            </div>

            <x-input label="Descrição" name="descricao" rows="4" :value="old('descricao', $projeto->descricao)" required/>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-select label="Status" name="status"  required>
                        <option value="">Selecione o status</option>
                        @foreach($status as $value => $label)
                            <option value="{{ $value }}" {{ old('status', $projeto->status) == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-input label="Responsável" name="responsavel" :value="old('responsavel', $projeto->responsavel)" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-4">
                    <x-select label="Bairro" name="bairro" >
                        <option value="">Selecione o bairro</option>
                        @foreach($bairros as $bairro)
                            <option value="{{ $bairro->nome }}" {{ old('bairro', $projeto->bairro) == $bairro->nome ? 'selected' : '' }}>{{ $bairro->nome }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-4">
                    <x-input label="Endereço" name="endereco" :value="old('endereco', $projeto->endereco)" />
                </div>
                <div class="md:col-span-4">
                    <x-select label="Apoiador" name="apoiador_id" >
                        <option value="">Selecione o apoiador</option>
                        @foreach($apoiadores as $apoiador)
                            <option value="{{ $apoiador->id }}" {{ old('apoiador_id', $projeto->apoiador_id) == $apoiador->id ? 'selected' : '' }}>{{ $apoiador->nome }}</option>
                        @endforeach
                    </x-select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-input label="Latitude" name="latitude" type="number" step="any" :value="old('latitude', $projeto->latitude)" />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Longitude" name="longitude" type="number" step="any" :value="old('longitude', $projeto->longitude)" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-4">
                    <x-input label="Data de Início" name="data_inicio" type="date" :value="old('data_inicio', $projeto->data_inicio?->format('Y-m-d'))" />
                </div>
                <div class="md:col-span-4">
                    <x-input label="Data de Fim" name="data_fim" type="date" :value="old('data_fim', $projeto->data_fim?->format('Y-m-d'))" />
                </div>
                <div class="md:col-span-4">
                    <x-input label="Data de Agendamento" name="data_agendamento" type="date" :value="old('data_agendamento', $projeto->data_agendamento?->format('Y-m-d'))" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-4">
                    <x-input label="Orçamento" name="orcamento" type="number" step="0.01" :value="old('orcamento', $projeto->orcamento)" />
                </div>
                <div class="md:col-span-4">
                    <x-input label="Percentual de Conclusão (%)" name="percentual_conclusao" type="number" min="0" max="100" :value="old('percentual_conclusao', $projeto->percentual_conclusao)" />
                </div>
                <div class="md:col-span-4">
                    <x-input label="Pontuação (1-5)" name="pontuacao" type="number" min="1" max="5" :value="old('pontuacao', $projeto->pontuacao)" />
                </div>
            </div>

            <x-input label="Tags (separadas por vírgula)" name="tags" :value="old('tags', $projeto->tags_string)" placeholder="educação, mobilidade, saúde" />

            @if($projeto->anexos && count($projeto->anexos) > 0)
                <div class="mb-4">
                    <p class="mb-2 text-sm font-medium text-gray-700">Anexos Existentes</p>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3">
                        @foreach($projeto->anexos as $anexo)
                            <div class="rounded-lg border border-gray-200 p-4 text-center">
                                <i class="fas fa-file mb-2 text-2xl text-gray-400"></i>
                                <p class="mb-2 text-xs text-gray-600">{{ basename($anexo) }}</p>
                                <x-button href="{{ Storage::url($anexo) }}" variant="primary" size="sm" target="_blank">
                                    <i class="fas fa-download"></i> Download
                                </x-button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <x-input label="Adicionar Novos Anexos" name="anexos[]" type="file" multiple />
            <p class="-mt-2 mb-4 text-xs text-gray-500">Formatos aceitos: PDF, imagens, documentos.</p>

            <div class="mt-4 flex flex-wrap justify-between gap-2">
                <x-button href="{{ route('projetos.show', $projeto) }}" variant="secondary"><i class="fas fa-times"></i> Cancelar</x-button>
                <x-button type="submit" variant="primary"><i class="fas fa-save"></i> Salvar Alterações</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
