@extends('layouts.app')

@section('title', 'Novo Contato de Entidade')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Novo Contato de Entidade" icon="plus">
        <form action="{{ route('contatos-entidades.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-select label="Entidade" name="entidade_id"  required>
                        <option value="">Selecione uma entidade</option>
                        @foreach($entidades as $entidade)
                            <option value="{{ $entidade->id }}" {{ old('entidade_id') == $entidade->id ? 'selected' : '' }}>
                                {{ $entidade->nome }}
                            </option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-input label="Nome" name="nome" :value="old('nome')" required />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Cargo" name="cargo" :value="old('cargo')" />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Departamento" name="departamento" :value="old('departamento')" />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Telefone" name="telefone" :value="old('telefone')" />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Celular" name="celular" :value="old('celular')" />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Email" name="email" type="email" :value="old('email')" />
                </div>
                <div class="md:col-span-6">
                    <x-input label="WhatsApp" name="whatsapp" :value="old('whatsapp')" />
                </div>
                <div class="col-span-12">
                    <x-input label="LinkedIn" name="linkedin" type="url" :value="old('linkedin')" />
                </div>
                <div class="col-span-12">
                    <x-textarea label="Observações" name="observacoes"  rows="3" :value="old('observacoes')"/>
                </div>
                <div class="md:col-span-6">
                    <x-input label="Contato Principal" name="contato_principal" type="checkbox" :value="old('contato_principal')" />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Ativo" name="ativo" type="checkbox" :value="old('ativo', true)" />
                </div>
            </div>

            <div class="mt-4 flex flex-wrap gap-2">
                <x-button type="submit" variant="primary"><i class="fas fa-save"></i> Salvar</x-button>
                <x-button href="{{ route('contatos-entidades.index') }}" variant="secondary"><i class="fas fa-arrow-left"></i> Voltar</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
