@extends('layouts.app')

@section('title', 'Novo Projeto de Lei - ALERT')
@section('page-title', 'Novo Projeto de Lei')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Novo Projeto de Lei" icon="plus">
        <form method="POST" action="{{ route('projetos-lei.store') }}">
            @csrf
            <x-input label="Título do Projeto" name="titulo" :value="old('titulo')" required />
            <x-textarea label="Descrição" name="descricao"  rows="4" :value="old('descricao')"/>
            <div class="mt-4 flex flex-wrap justify-between gap-2">
                <x-button href="{{ route('projetos-lei.index') }}" variant="secondary"><i class="fas fa-arrow-left"></i> Voltar</x-button>
                <x-button type="submit" variant="primary"><i class="fas fa-save"></i> Salvar Projeto</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
