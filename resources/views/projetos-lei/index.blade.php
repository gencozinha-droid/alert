@extends('layouts.app')

@section('title', 'Projetos de Lei - ALERT')
@section('page-title', 'Projetos de Lei')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-file-alt text-alert-primary"></i>
                Projetos de Lei
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('projetos-lei.create') }}" variant="primary">
                <i class="fas fa-plus"></i> Novo Projeto
            </x-button>
        </x-slot:actions>

        <div class="py-12 text-center">
            <i class="fas fa-file-alt mb-3 text-5xl text-gray-300"></i>
            <h5 class="font-semibold text-gray-700">Módulo de Projetos de Lei</h5>
            <p class="mb-4 text-gray-500">Este módulo está em desenvolvimento.</p>
            <x-button href="{{ route('projetos-lei.create') }}" variant="primary">
                <i class="fas fa-plus"></i> Criar Primeiro Projeto
            </x-button>
        </div>
    </x-card>
</div>
@endsection
