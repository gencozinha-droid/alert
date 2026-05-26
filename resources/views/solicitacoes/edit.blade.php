@extends('layouts.app')

@section('title', 'Editar Solicitação')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Editar Solicitação" icon="edit">
        <form action="{{ route('solicitacoes.update', $solicitacao) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-select label="Apoiador" name="apoiador_id"  required>
                        <option value="">Selecione um apoiador</option>
                        @foreach($apoiadores as $apoiador)
                            <option value="{{ $apoiador->id }}" {{ old('apoiador_id', $solicitacao->apoiador_id) == $apoiador->id ? 'selected' : '' }}>
                                {{ $apoiador->nome }}
                            </option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-select label="Tipo" name="tipo"  required>
                        <option value="">Selecione o tipo</option>
                        @foreach($tipos as $key => $tipo)
                            <option value="{{ $key }}" {{ old('tipo', $solicitacao->tipo) == $key ? 'selected' : '' }}>
                                {{ $tipo }}
                            </option>
                        @endforeach
                    </x-select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-8">
                    <x-textarea label="Título" name="titulo" :value="old('titulo', $solicitacao->titulo)" required />
                </div>
                <div class="md:col-span-4">
                    <x-select label="Prioridade" name="prioridade"  required>
                        <option value="">Selecione a prioridade</option>
                        @foreach($prioridades as $key => $prioridade)
                            <option value="{{ $key }}" {{ old('prioridade', $solicitacao->prioridade) == $key ? 'selected' : '' }}>
                                {{ $prioridade }}
                            </option>
                        @endforeach
                    </x-select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-input label="Data Limite" name="data_limite" type="date" :value="old('data_limite', $solicitacao->data_limite ? $solicitacao->data_limite->format('Y-m-d') : '')" />
                </div>
                <div class="md:col-span-6">
                    <x-select label="Status" name="status"  required>
                        <option value="pendente" {{ old('status', $solicitacao->status) == 'pendente' ? 'selected' : '' }}>Pendente</option>
                        <option value="em_andamento" {{ old('status', $solicitacao->status) == 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                        <option value="concluida" {{ old('status', $solicitacao->status) == 'concluida' ? 'selected' : '' }}>Concluída</option>
                        <option value="cancelada" {{ old('status', $solicitacao->status) == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                    </x-select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-input label="Descrição" name="descricao" rows="4" :value="old('descricao', $solicitacao->descricao)" required/>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-textarea label="Observações" name="observacoes" rows="3" :value="old('observacoes', $solicitacao->observacoes)"/>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <x-button type="submit" variant="primary">
                    <i class="fas fa-save"></i> Atualizar Solicitação
                </x-button>
                <x-button href="{{ route('solicitacoes.show', $solicitacao) }}" variant="secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
