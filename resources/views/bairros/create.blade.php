@extends('layouts.app')

@section('title', 'Novo Bairro')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Novo Bairro" icon="plus">
        <form action="{{ route('bairros.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-input label="Nome do Bairro" name="nome" :value="old('nome')" required />
                </div>
                <div class="md:col-span-6">
                    <x-select label="Distrito" name="distrito_id"  required>
                        <option value="">Selecione um distrito</option>
                        @foreach(\App\Models\Distrito::orderBy('nome')->get() as $distrito)
                            <option value="{{ $distrito->id }}" {{ old('distrito_id') == $distrito->id ? 'selected' : '' }}>
                                {{ $distrito->nome }}
                            </option>
                        @endforeach
                    </x-select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-textarea label="Descrição" name="descricao"  rows="3" :value="old('descricao')"/>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-input label="Ativo" name="ativo" type="checkbox" :value="old('ativo', true)" />
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <x-button type="submit" variant="primary">
                    <i class="fas fa-save"></i> Salvar
                </x-button>
                <x-button href="{{ route('bairros.index') }}" variant="secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
