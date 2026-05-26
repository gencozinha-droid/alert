@extends('layouts.app')

@section('title', 'Novo Compromisso - ALERT')
@section('page-title', 'Novo Compromisso')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Novo Compromisso" icon="plus">
        <form method="POST" action="{{ route('agenda.store') }}">
            @csrf
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-input label="Data" name="data" type="date" :value="old('data', now()->format('Y-m-d'))" required />
                <x-input label="Horário" name="horario" type="time" :value="old('horario')" required />
                <x-input label="Nome" name="nome" :value="old('nome')" required />
                <x-input label="Telefone" name="telefone" type="tel" :value="old('telefone')" />
            </div>
            <x-textarea label="Descrição do Compromisso" name="descricao"  rows="4" :value="old('descricao')" required/>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-select label="Status" name="status"  required>
                    <option value="">Selecione...</option>
                    <option value="agendado" {{ old('status') == 'agendado' ? 'selected' : '' }}>Agendado</option>
                    <option value="confirmado" {{ old('status') == 'confirmado' ? 'selected' : '' }}>Confirmado</option>
                    <option value="realizado" {{ old('status') == 'realizado' ? 'selected' : '' }}>Realizado</option>
                    <option value="cancelado" {{ old('status') == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                </x-select>
                <x-textarea label="Observações" name="observacoes"  rows="3" :value="old('observacoes')"/>
            </div>
            <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
                <x-button href="{{ route('agenda.index') }}" variant="secondary"><i class="fas fa-arrow-left"></i> Voltar</x-button>
                <x-button type="submit" variant="success"><i class="fas fa-save"></i> Salvar Compromisso</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
