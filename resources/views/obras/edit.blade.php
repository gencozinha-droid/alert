@extends('layouts.app')

@section('title', 'Editar Obra - ALERT')

@section('page-title', 'Editar Obra')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Editar Obra: {{ $obra->titulo }}" icon="edit">
        <form action="{{ route('obras.update', $obra) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-textarea label="Título da Obra" name="titulo" :value="old('titulo', $obra->titulo)" required />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-select label="Apoiador Responsável" name="apoiador_id"  required>
                    <option value="">Selecione um apoiador</option>
                    @foreach($apoiadores as $apoiador)
                        <option value="{{ $apoiador->id }}" {{ old('apoiador_id', $obra->apoiador_id) == $apoiador->id ? 'selected' : '' }}>
                            {{ $apoiador->nome }}
                        </option>
                    @endforeach
                </x-select>

                <x-select label="Categoria" name="categoria"  required>
                    <option value="">Selecione uma categoria</option>
                    <option value="infraestrutura" {{ old('categoria', $obra->categoria) == 'infraestrutura' ? 'selected' : '' }}>Infraestrutura</option>
                    <option value="saude" {{ old('categoria', $obra->categoria) == 'saude' ? 'selected' : '' }}>Saúde</option>
                    <option value="educacao" {{ old('categoria', $obra->categoria) == 'educacao' ? 'selected' : '' }}>Educação</option>
                    <option value="transporte" {{ old('categoria', $obra->categoria) == 'transporte' ? 'selected' : '' }}>Transporte</option>
                    <option value="seguranca" {{ old('categoria', $obra->categoria) == 'seguranca' ? 'selected' : '' }}>Segurança</option>
                    <option value="outros" {{ old('categoria', $obra->categoria) == 'outros' ? 'selected' : '' }}>Outros</option>
                </x-select>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-select label="Status" name="status"  required>
                    <option value="">Selecione um status</option>
                    <option value="prevista" {{ old('status', $obra->status) == 'prevista' ? 'selected' : '' }}>Prevista</option>
                    <option value="em_andamento" {{ old('status', $obra->status) == 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                    <option value="pausada" {{ old('status', $obra->status) == 'pausada' ? 'selected' : '' }}>Pausada</option>
                    <option value="concluida" {{ old('status', $obra->status) == 'concluida' ? 'selected' : '' }}>Concluída</option>
                </x-select>

                <x-input label="Percentual de Conclusão (%)" name="percentual_conclusao" type="number" min="0" max="100" step="0.1" :value="old('percentual_conclusao', $obra->percentual_conclusao)" required />
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-input label="Data de Início" name="data_inicio" type="date" :value="old('data_inicio', $obra->data_inicio->format('Y-m-d'))" required />
                <x-input label="Data Prevista de Conclusão" name="data_prevista_conclusao" type="date" :value="old('data_prevista_conclusao', $obra->data_prevista_conclusao ? $obra->data_prevista_conclusao->format('Y-m-d') : '')" />
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-input label="Data de Conclusão" name="data_conclusao" type="date" :value="old('data_conclusao', $obra->data_conclusao ? $obra->data_conclusao->format('Y-m-d') : '')" />
                <x-input label="Orçamento (R$)" name="orcamento" type="number" min="0" step="0.01" :value="old('orcamento', $obra->orcamento)" />
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-input label="Local da Obra" name="local" :value="old('local', $obra->local)" placeholder="Endereço ou localização da obra" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-input label="Descrição da Obra" name="descricao" rows="4" :value="old('descricao', $obra->descricao)" required/>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-textarea label="Observações" name="observacoes" rows="3" :value="old('observacoes', $obra->observacoes)"/>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
                <x-button href="{{ route('obras.show', $obra) }}" variant="secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </x-button>
                <x-button type="submit" variant="primary">
                    <i class="fas fa-save"></i> Atualizar Obra
                </x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
