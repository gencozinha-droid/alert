@extends('layouts.app')

@section('title', 'Criar Usuário')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-page-header title="Criar Usuário" subtitle="Adicione um novo usuário ao sistema" icon="user-plus" class="mb-6" />
    <x-card>
        <form action="{{ route('usuarios.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-input label="Nome" name="name" :value="old('name')" required />
                </div>
                <div class="md:col-span-6">
                    <x-input label="E-mail" name="email" type="email" :value="old('email')" required />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-input label="Senha" name="password" type="password" required />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Confirmar Senha" name="password_confirmation" type="password" required />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-select label="Função" name="role"  required>
                        <option value="">Selecione uma função</option>
                        <option value="vereador" {{ old('role') == 'vereador' ? 'selected' : '' }}>Vereador</option>
                        <option value="assessor" {{ old('role') == 'assessor' ? 'selected' : '' }}>Assessor</option>
                        <option value="coordenador" {{ old('role') == 'coordenador' ? 'selected' : '' }}>Coordenador</option>
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-input label="Cargo/Função Específica" name="cargo" :value="old('cargo')" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-input label="Usuário Ativo" name="ativo" type="checkbox" :value="old('ativo', true)" />
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
                <x-button href="{{ route('usuarios.index') }}" variant="secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </x-button>
                <x-button type="submit" variant="primary">
                    <i class="fas fa-save"></i> Criar Usuário
                </x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
