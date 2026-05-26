@extends('layouts.app')

@section('title', 'Editar Apoiador - ALERT')
@section('page-title', 'Editar Apoiador')

@section('content')
@php
    $estados = [
        'AC' => 'Acre', 'AL' => 'Alagoas', 'AP' => 'Amapá', 'AM' => 'Amazonas', 'BA' => 'Bahia',
        'CE' => 'Ceará', 'DF' => 'Distrito Federal', 'ES' => 'Espírito Santo', 'GO' => 'Goiás',
        'MA' => 'Maranhão', 'MT' => 'Mato Grosso', 'MS' => 'Mato Grosso do Sul', 'MG' => 'Minas Gerais',
        'PA' => 'Pará', 'PB' => 'Paraíba', 'PR' => 'Paraná', 'PE' => 'Pernambuco', 'PI' => 'Piauí',
        'RJ' => 'Rio de Janeiro', 'RN' => 'Rio Grande do Norte', 'RS' => 'Rio Grande do Sul',
        'RO' => 'Rondônia', 'RR' => 'Roraima', 'SC' => 'Santa Catarina', 'SP' => 'São Paulo',
        'SE' => 'Sergipe', 'TO' => 'Tocantins',
    ];
@endphp
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Editar Apoiador: {{ $apoiador->nome }}" icon="user-edit">
        <form action="{{ route('apoiadores.update', $apoiador) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-textarea label="Nome Completo" name="nome" :value="old('nome', $apoiador->nome)" required />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Email" name="email" type="email" :value="old('email', $apoiador->email)" required />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Telefone" name="telefone" :value="old('telefone', $apoiador->telefone)" required />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Data de Nascimento" name="data_nascimento" type="date"
                        :value="old('data_nascimento', $apoiador->data_nascimento ? $apoiador->data_nascimento->format('Y-m-d') : '')" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-input label="Endereço" name="endereco" rows="2" :value="old('endereco', $apoiador->endereco)"/>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-3">
                    <x-textarea label="Bairro" name="bairro" :value="old('bairro', $apoiador->bairro)" />
                </div>
                <div class="md:col-span-3">
                    <x-input label="Cidade" name="cidade" :value="old('cidade', $apoiador->cidade)" />
                </div>
                <div class="md:col-span-3">
                    <x-select label="Estado" name="estado" >
                        <option value="">Selecione...</option>
                        @foreach($estados as $uf => $nome)
                            <option value="{{ $uf }}" {{ old('estado', $apoiador->estado) == $uf ? 'selected' : '' }}>{{ $nome }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-3">
                    <x-input label="CEP" name="cep" :value="old('cep', $apoiador->cep)" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-input label="Observações" name="observacoes" rows="3" :value="old('observacoes', $apoiador->observacoes)"/>
                </div>
                <div class="md:col-span-6">
                    <x-input label="Apoiador Ativo" name="ativo" type="checkbox" :value="old('ativo', $apoiador->ativo)" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-input label="Adicionar Documentos" name="documentos[]" type="file" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" />
                    <p class="-mt-2 mb-4 text-xs text-gray-500">Formatos aceitos: PDF, DOC, DOCX, JPG, JPEG, PNG (máx. 2MB cada)</p>
                    @error('documentos.*')
                        <p class="mb-4 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            @if($apoiador->documentos->count() > 0)
            <div class="mb-4">
                <p class="mb-2 text-sm font-medium text-gray-700">Documentos Existentes</p>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 md:grid-cols-3">
                    @foreach($apoiador->documentos as $documento)
                    <div class="flex items-center gap-2 rounded-lg border border-gray-200 p-3">
                        <i class="fas fa-file-pdf text-red-500"></i>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-gray-900">{{ $documento->nome_original }}</p>
                            <p class="text-xs text-gray-500">{{ $documento->tamanho_formatado }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
                <x-button href="{{ route('apoiadores.show', $apoiador) }}" variant="secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </x-button>
                <x-button type="submit" variant="primary">
                    <i class="fas fa-save"></i> Atualizar Apoiador
                </x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
