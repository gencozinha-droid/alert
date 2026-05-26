@extends('layouts.app')

@section('title', 'Base de Dados de Leis')

@section('content')
<div class="mx-auto max-w-7xl p-4" x-data="{ busca: '' }">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-book text-alert-primary"></i>
                Base de Dados de Leis
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('leis.create') }}" variant="primary">
                <i class="fas fa-plus"></i> Nova Lei
            </x-button>
        </x-slot:actions>

        <div class="mb-4 grid grid-cols-1 gap-4 md:grid-cols-12">
            <div class="md:col-span-12">
                <label for="searchInput" class="mb-1 block text-sm font-medium text-gray-700">Buscar leis</label>
                <input
                    type="text"
                    id="searchInput"
                    x-model.debounce.300ms="busca"
                    placeholder="Buscar leis..."
                    class="w-full rounded border border-gray-300 p-2 text-sm shadow-sm focus:border-alert-primary focus:outline-none focus:ring-2 focus:ring-alert-primary/20"
                >
            </div>
        </div>

        <p class="mb-4 text-sm text-gray-500" x-show="busca" x-cloak>
            Buscando por: <span class="font-medium" x-text="busca"></span>
        </p>

        <x-table>
            <x-slot:head>
                <tr>
                    <th class="px-3 py-2 font-semibold text-gray-700">Número</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Título</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Ano</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Data de Publicação</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                </tr>
            </x-slot:head>
            <tr>
                <td colspan="6" class="px-3 py-8 text-center text-gray-500">
                    <x-alert variant="info"><i class="fas fa-info-circle"></i> Nenhuma lei cadastrada ainda.</x-alert>
                </td>
            </tr>
        </x-table>
    </x-card>
</div>
@endsection
