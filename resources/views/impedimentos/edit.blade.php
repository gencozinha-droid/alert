@extends('layouts.app')

@section('title', 'Editar Impedimento - ALERT')
@section('page-title', 'Editar Impedimento')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Editar Impedimento: {{ $impedimento->titulo }}" icon="edit">
        <form action="{{ route('impedimentos.update', $impedimento->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-8">
                    <x-textarea label="Título" name="titulo" :value="old('titulo', $impedimento->titulo)" required />
                </div>
                <div class="md:col-span-4">
                    <x-select label="Apoiador" name="apoiador_id"  required>
                        <option value="">Selecione o apoiador...</option>
                        @foreach($apoiadores as $apoiador)
                            <option value="{{ $apoiador->id }}" {{ old('apoiador_id', $impedimento->apoiador_id) == $apoiador->id ? 'selected' : '' }}>{{ $apoiador->nome }}</option>
                        @endforeach
                    </x-select>
                </div>
            </div>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-4">
                    <x-select label="Tipo" name="tipo"  required>
                        <option value="">Selecione o tipo...</option>
                        @foreach(['infraestrutura'=>'Infraestrutura','licenciamento'=>'Licenciamento','recursos'=>'Recursos','outros'=>'Outros'] as $v => $l)
                            <option value="{{ $v }}" {{ old('tipo', $impedimento->tipo) == $v ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-4">
                    <x-select label="Prioridade" name="prioridade"  required>
                        <option value="">Selecione a prioridade...</option>
                        @foreach(['baixa'=>'Baixa','media'=>'Média','alta'=>'Alta','urgente'=>'Urgente'] as $v => $l)
                            <option value="{{ $v }}" {{ old('prioridade', $impedimento->prioridade) == $v ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-4">
                    <x-select label="Status" name="status"  required>
                        <option value="">Selecione o status...</option>
                        @foreach(['ativo'=>'Ativo','pendente'=>'Pendente','resolvido'=>'Resolvido'] as $v => $l)
                            <option value="{{ $v }}" {{ old('status', $impedimento->status) == $v ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </x-select>
                </div>
            </div>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-4">
                    <x-input label="Data de Início" name="data_inicio" type="date" :value="old('data_inicio', $impedimento->data_inicio->format('Y-m-d'))" required />
                </div>
                <div class="md:col-span-4">
                    <x-input label="Data Prevista de Resolução" name="data_prevista_resolucao" type="date" :value="old('data_prevista_resolucao', $impedimento->data_prevista_resolucao ? $impedimento->data_prevista_resolucao->format('Y-m-d') : '')" />
                </div>
                <div class="md:col-span-4">
                    <x-select label="Impacto" name="impacto"  required>
                        <option value="">Selecione o impacto...</option>
                        @foreach(['baixo'=>'Baixo','medio'=>'Médio','alto'=>'Alto','muito_alto'=>'Muito Alto'] as $v => $l)
                            <option value="{{ $v }}" {{ old('impacto', $impedimento->impacto) == $v ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </x-select>
                </div>
            </div>
            <x-input label="Descrição" name="descricao" rows="4" :value="old('descricao', $impedimento->descricao)" required/>
            <x-textarea label="Observações" name="observacoes" rows="3" :value="old('observacoes', $impedimento->observacoes)"/>
            <div class="mt-4 flex flex-wrap justify-between gap-2">
                <x-button href="{{ route('impedimentos.show', $impedimento->id) }}" variant="secondary"><i class="fas fa-arrow-left"></i> Voltar</x-button>
                <x-button type="submit" variant="primary"><i class="fas fa-save"></i> Atualizar Impedimento</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
