@extends('layouts.app')

@section('title', 'Editar Projeto de Lei - ALERT')
@section('page-title', 'Editar Projeto de Lei')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Editar Projeto de Lei" icon="edit">
        <form method="POST" action="{{ route('projetos-lei.update', 1) }}">
            @csrf
            @method('PUT')
            <x-input label="Título do Projeto" name="titulo" :value="old('titulo', 'Projeto de Lei Exemplo')" required />
            <x-textarea label="Descrição" name="descricao"  rows="4" :value="old('descricao', 'Descrição do projeto de lei...')"/>
            <div class="mt-4 flex flex-wrap justify-between gap-2">
                <x-button href="{{ route('projetos-lei.show', 1) }}" variant="secondary"><i class="fas fa-arrow-left"></i> Voltar</x-button>
                <x-button type="submit" variant="primary"><i class="fas fa-save"></i> Atualizar Projeto</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
