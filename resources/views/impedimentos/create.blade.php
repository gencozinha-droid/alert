@extends('layouts.app')

@section('title', 'Novo Impedimento - ALERT')
@section('page-title', 'Novo Impedimento')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Registrar Novo Impedimento" icon="plus">
        <form action="{{ route('impedimentos.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-8">
                    <x-input label="Título" name="titulo" :value="old('titulo')" required />
                </div>
                <div class="md:col-span-4">
                    <x-select label="Apoiador" name="apoiador_id"  required>
                        <option value="">Selecione o apoiador...</option>
                        @foreach($apoiadores as $apoiador)
                            <option value="{{ $apoiador->id }}" {{ old('apoiador_id') == $apoiador->id ? 'selected' : '' }}>{{ $apoiador->nome }}</option>
                        @endforeach
                    </x-select>
                </div>
            </div>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-4">
                    <x-select label="Tipo" name="tipo"  required>
                        <option value="">Selecione o tipo...</option>
                        <option value="infraestrutura" {{ old('tipo') == 'infraestrutura' ? 'selected' : '' }}>Infraestrutura</option>
                        <option value="licenciamento" {{ old('tipo') == 'licenciamento' ? 'selected' : '' }}>Licenciamento</option>
                        <option value="recursos" {{ old('tipo') == 'recursos' ? 'selected' : '' }}>Recursos</option>
                        <option value="outros" {{ old('tipo') == 'outros' ? 'selected' : '' }}>Outros</option>
                    </x-select>
                </div>
                <div class="md:col-span-4">
                    <x-select label="Prioridade" name="prioridade"  required>
                        <option value="">Selecione a prioridade...</option>
                        <option value="baixa" {{ old('prioridade') == 'baixa' ? 'selected' : '' }}>Baixa</option>
                        <option value="media" {{ old('prioridade') == 'media' ? 'selected' : '' }}>Média</option>
                        <option value="alta" {{ old('prioridade') == 'alta' ? 'selected' : '' }}>Alta</option>
                        <option value="urgente" {{ old('prioridade') == 'urgente' ? 'selected' : '' }}>Urgente</option>
                    </x-select>
                </div>
                <div class="md:col-span-4">
                    <x-select label="Status" name="status"  required>
                        <option value="">Selecione o status...</option>
                        <option value="ativo" {{ old('status') == 'ativo' ? 'selected' : '' }}>Ativo</option>
                        <option value="pendente" {{ old('status') == 'pendente' ? 'selected' : '' }}>Pendente</option>
                        <option value="resolvido" {{ old('status') == 'resolvido' ? 'selected' : '' }}>Resolvido</option>
                    </x-select>
                </div>
            </div>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-4">
                    <x-input label="Data de Início" name="data_inicio" type="date" :value="old('data_inicio', date('Y-m-d'))" required />
                </div>
                <div class="md:col-span-4">
                    <x-input label="Data Prevista de Resolução" name="data_prevista_resolucao" type="date" :value="old('data_prevista_resolucao')" />
                </div>
                <div class="md:col-span-4">
                    <x-select label="Impacto" name="impacto"  required>
                        <option value="">Selecione o impacto...</option>
                        <option value="baixo" {{ old('impacto') == 'baixo' ? 'selected' : '' }}>Baixo</option>
                        <option value="medio" {{ old('impacto') == 'medio' ? 'selected' : '' }}>Médio</option>
                        <option value="alto" {{ old('impacto') == 'alto' ? 'selected' : '' }}>Alto</option>
                        <option value="muito_alto" {{ old('impacto') == 'muito_alto' ? 'selected' : '' }}>Muito Alto</option>
                    </x-select>
                </div>
            </div>
            <x-textarea label="Descrição" name="descricao"  rows="4" :value="old('descricao')" required/>
            <x-textarea label="Observações" name="observacoes"  rows="3" :value="old('observacoes')"/>
            <div class="mt-4 flex flex-wrap justify-between gap-2">
                <x-button href="{{ route('impedimentos.index') }}" variant="secondary"><i class="fas fa-arrow-left"></i> Voltar</x-button>
                <x-button type="submit" variant="primary"><i class="fas fa-save"></i> Salvar Impedimento</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
