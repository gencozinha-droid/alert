@extends('layouts.app')

@section('title', 'Nova Solicitação')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Nova Solicitação" icon="plus">
        <form action="{{ route('solicitacoes.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-select label="Apoiador" name="apoiador_id"  required>
                        <option value="">Selecione um apoiador</option>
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
                        @foreach($tipos as $key => $tipo)
                            <option value="{{ $key }}" {{ old('tipo') == $key ? 'selected' : '' }}>
                                {{ $tipo }}
                            </option>
                        @endforeach
                    </x-select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-8">
                    <x-input label="Título" name="titulo" :value="old('titulo')" required />
                </div>
                <div class="md:col-span-4">
                    <x-select label="Prioridade" name="prioridade"  required>
                        <option value="">Selecione a prioridade</option>
                        @foreach($prioridades as $key => $prioridade)
                            <option value="{{ $key }}" {{ old('prioridade') == $key ? 'selected' : '' }}>
                                {{ $prioridade }}
                            </option>
                        @endforeach
                    </x-select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-input label="Data Limite" name="data_limite" type="date" :value="old('data_limite')" />
                </div>
                <div class="md:col-span-6">
                    <x-select label="Status" name="status"  required>
                        <option value="pendente" {{ old('status') == 'pendente' ? 'selected' : '' }}>Pendente</option>
                        <option value="em_andamento" {{ old('status') == 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                        <option value="concluida" {{ old('status') == 'concluida' ? 'selected' : '' }}>Concluída</option>
                        <option value="cancelada" {{ old('status') == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                    </x-select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-textarea label="Descrição" name="descricao"  rows="4" :value="old('descricao')" required/>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-textarea label="Observações" name="observacoes"  rows="3" :value="old('observacoes')"/>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <x-button type="submit" variant="primary">
                    <i class="fas fa-save"></i> Salvar Solicitação
                </x-button>
                <x-button href="{{ route('solicitacoes.index') }}" variant="secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
