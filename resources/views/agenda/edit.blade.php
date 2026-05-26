@extends('layouts.app')

@section('title', 'Editar Compromisso - ALERT')
@section('page-title', 'Editar Compromisso')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Editar Compromisso" icon="edit">
        <form method="POST" action="{{ route('agenda.update', $agenda) }}">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-textarea label="Data" name="data" type="date" :value="old('data', $agenda->data->format('Y-m-d'))" required />
                <x-input label="Horário" name="horario" type="time" :value="old('horario', $agenda->horario->format('H:i'))" required />
                <x-input label="Nome" name="nome" :value="old('nome', $agenda->nome)" required />
                <x-input label="Telefone" name="telefone" type="tel" :value="old('telefone', $agenda->telefone)" />
            </div>
            <x-input label="Descrição do Compromisso" name="descricao" rows="4" :value="old('descricao', $agenda->descricao)" required/>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-select label="Status" name="status"  required>
                    <option value="">Selecione...</option>
                    <option value="agendado" {{ old('status', $agenda->status) == 'agendado' ? 'selected' : '' }}>Agendado</option>
                    <option value="confirmado" {{ old('status', $agenda->status) == 'confirmado' ? 'selected' : '' }}>Confirmado</option>
                    <option value="realizado" {{ old('status', $agenda->status) == 'realizado' ? 'selected' : '' }}>Realizado</option>
                    <option value="cancelado" {{ old('status', $agenda->status) == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                </x-select>
                <x-textarea label="Observações" name="observacoes" rows="3" :value="old('observacoes', $agenda->observacoes)"/>
            </div>
            <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
                <x-button href="{{ route('agenda.show', $agenda) }}" variant="secondary"><i class="fas fa-arrow-left"></i> Voltar</x-button>
                <x-button type="submit" variant="success"><i class="fas fa-save"></i> Atualizar Compromisso</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
