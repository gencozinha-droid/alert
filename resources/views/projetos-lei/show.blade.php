@extends('layouts.app')

@section('title', 'Detalhes do Projeto de Lei - ALERT')
@section('page-title', 'Detalhes do Projeto de Lei')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-file-alt text-alert-primary"></i>
                Detalhes do Projeto de Lei
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('projetos-lei.edit', 1) }}" variant="warning" size="sm"><i class="fas fa-edit"></i> Editar</x-button>
            <x-button href="{{ route('projetos-lei.index') }}" variant="secondary" size="sm"><i class="fas fa-arrow-left"></i> Voltar</x-button>
        </x-slot:actions>

        <div class="py-12 text-center">
            <i class="fas fa-file-alt mb-3 text-5xl text-gray-300"></i>
            <h5 class="font-semibold text-gray-700">Detalhes do Projeto de Lei</h5>
            <p class="text-gray-500">Esta funcionalidade está em desenvolvimento.</p>
        </div>
    </x-card>
</div>
@endsection
