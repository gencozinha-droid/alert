@extends('layouts.app')

@section('title', 'Novo Processo')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Novo Processo" icon="plus">
        <x-slot:actions>
            <x-button href="{{ route('processos.index') }}" variant="secondary" size="sm"><i class="fas fa-arrow-left"></i> Voltar</x-button>
        </x-slot:actions>

        <form action="{{ route('processos.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-select label="Subtipo do Processo" name="subtipo"  required>
                        <option value="">Selecione o subtipo</option>
                        @foreach($subtipos as $value => $label)
                            <option value="{{ $value }}" {{ old('subtipo') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-input label="Título" name="titulo" :value="old('titulo')" required />
                </div>
            </div>
            <x-textarea label="Descrição" name="descricao"  rows="4" :value="old('descricao')" required/>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-4">
                    <x-select label="Status" name="status"  required>
                        <option value="">Selecione o status</option>
                        @foreach($status as $value => $label)
                            <option value="{{ $value }}" {{ old('status') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-4">
                    <x-select label="Fase" name="fase"  required>
                        <option value="">Selecione a fase</option>
                        @foreach($fases as $value => $label)
                            <option value="{{ $value }}" {{ old('fase') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-4">
                    <x-input label="Responsável" name="responsavel" :value="old('responsavel')" />
                </div>
            </div>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-select label="Bairro" name="bairro" >
                        <option value="">Selecione o bairro</option>
                        @foreach($bairros as $bairro)
                            <option value="{{ $bairro->nome }}" {{ old('bairro') == $bairro->nome ? 'selected' : '' }}>{{ $bairro->nome }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-select label="Apoiador" name="apoiador_id" >
                        <option value="">Selecione o apoiador</option>
                        @foreach($apoiadores as $apoiador)
                            <option value="{{ $apoiador->id }}" {{ old('apoiador_id') == $apoiador->id ? 'selected' : '' }}>{{ $apoiador->nome }}</option>
                        @endforeach
                    </x-select>
                </div>
            </div>
            <x-input label="Tags (separadas por vírgula)" name="tags" :value="old('tags')" placeholder="educação, mobilidade, saúde" />
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-input label="Latitude" name="latitude" type="number" step="any" :value="old('latitude')" />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Longitude" name="longitude" type="number" step="any" :value="old('longitude')" />
                </div>
            </div>
            <x-textarea label="Comentário Inicial" name="comentario_inicial"  rows="3" :value="old('comentario_inicial')" placeholder="Descreva o contexto inicial do processo..."/>
            <x-input label="Anexos" name="anexos[]" type="file" multiple />
            <p class="-mt-2 mb-4 text-xs text-gray-500">Formatos aceitos: PDF, imagens, documentos.</p>
            <div class="mt-4 flex flex-wrap justify-between gap-2">
                <x-button href="{{ route('processos.index') }}" variant="secondary"><i class="fas fa-times"></i> Cancelar</x-button>
                <x-button type="submit" variant="primary"><i class="fas fa-save"></i> Criar Processo</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
