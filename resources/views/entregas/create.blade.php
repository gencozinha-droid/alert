@extends('layouts.app')

@section('title', 'Nova Entrega')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Nova Entrega" icon="plus">
        <form action="{{ route('entregas.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-select label="Apoiador" name="apoiador_id"  required>
                        <option value="">Selecione o apoiador</option>
                        @foreach($apoiadores as $apoiador)
                            <option value="{{ $apoiador->id }}" {{ old('apoiador_id') == $apoiador->id ? 'selected' : '' }}>
                                {{ $apoiador->nome }}
                            </option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-select label="Tipo" name="tipo"  required>
                        <option value="">Selecione o tipo</option>
                        @foreach($tipos as $key => $label)
                            <option value="{{ $key }}" {{ old('tipo') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </x-select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-input label="Título" name="titulo" :value="old('titulo')" required />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-textarea label="Descrição" name="descricao"  rows="3" :value="old('descricao')" required/>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-input label="Data de Entrega" name="data_entrega" type="date" :value="old('data_entrega', date('Y-m-d'))" required />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Local" name="local" :value="old('local')" required />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-select label="Status" name="status"  required>
                        @foreach($status as $key => $label)
                            <option value="{{ $key }}" {{ old('status', 'pendente') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-select label="Impacto" name="impacto" >
                        <option value="">Selecione o impacto</option>
                        <option value="baixo" {{ old('impacto') == 'baixo' ? 'selected' : '' }}>Baixo</option>
                        <option value="medio" {{ old('impacto') == 'medio' ? 'selected' : '' }}>Médio</option>
                        <option value="alto" {{ old('impacto') == 'alto' ? 'selected' : '' }}>Alto</option>
                    </x-select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-textarea label="Observações" name="observacoes"  rows="3" :value="old('observacoes')"/>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <x-button type="submit" variant="primary">
                    <i class="fas fa-save"></i> Salvar Entrega
                </x-button>
                <x-button href="{{ route('entregas.index') }}" variant="secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
