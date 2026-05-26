@extends('layouts.app')

@section('title', 'Novo Apoiador - ALERT')
@section('page-title', 'Novo Apoiador')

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
    <x-card title="Cadastrar Novo Apoiador" icon="user-plus">
        <form action="{{ route('apoiadores.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-input label="Nome Completo" name="nome" :value="old('nome')" required />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Email" name="email" type="email" :value="old('email')" required />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Telefone" name="telefone" :value="old('telefone')" required />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Data de Nascimento" name="data_nascimento" type="date" :value="old('data_nascimento')" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-textarea label="Endereço" name="endereco"  rows="2" :value="old('endereco')"/>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-3">
                    <x-input label="Bairro" name="bairro" :value="old('bairro')" />
                </div>
                <div class="md:col-span-3">
                    <x-input label="Cidade" name="cidade" :value="old('cidade')" />
                </div>
                <div class="md:col-span-3">
                    <x-select label="Estado" name="estado" >
                        <option value="">Selecione...</option>
                        @foreach($estados as $uf => $nome)
                            <option value="{{ $uf }}" {{ old('estado') == $uf ? 'selected' : '' }}>{{ $nome }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-3">
                    <x-input label="CEP" name="cep" :value="old('cep')" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-textarea label="Observações" name="observacoes"  rows="3" :value="old('observacoes')"/>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-input label="Documentos" name="documentos[]" type="file" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" />
                    <p class="-mt-2 mb-4 text-xs text-gray-500">Formatos aceitos: PDF, DOC, DOCX, JPG, JPEG, PNG (máx. 2MB cada)</p>
                    @error('documentos.*')
                        <p class="mb-4 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
                <x-button href="{{ route('apoiadores.index') }}" variant="secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </x-button>
                <x-button type="submit" variant="primary">
                    <i class="fas fa-save"></i> Salvar Apoiador
                </x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
