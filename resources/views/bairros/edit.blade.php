@extends('layouts.app')

@section('title', 'Editar Bairro')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Editar Bairro" icon="edit">
        <form action="{{ route('bairros.update', $bairro) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-textarea label="Nome do Bairro" name="nome" :value="old('nome', $bairro->nome)" required />
                </div>
                <div class="md:col-span-6">
                    <x-select label="Distrito" name="distrito_id"  required>
                        <option value="">Selecione um distrito</option>
                        @foreach($distritos as $distrito)
                            <option value="{{ $distrito->id }}" {{ old('distrito_id', $bairro->distrito_id) == $distrito->id ? 'selected' : '' }}>
                                {{ $distrito->nome }}
                            </option>
                        @endforeach
                    </x-select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-input label="Descrição" name="descricao" rows="3" :value="old('descricao', $bairro->descricao)"/>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-input label="Ativo" name="ativo" type="checkbox" :value="old('ativo', $bairro->ativo)" />
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <x-button type="submit" variant="primary">
                    <i class="fas fa-save"></i> Atualizar
                </x-button>
                <x-button href="{{ route('bairros.show', $bairro) }}" variant="secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
