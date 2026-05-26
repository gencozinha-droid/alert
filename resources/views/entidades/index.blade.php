@extends('layouts.app')

@section('title', 'Entidades e Associações')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <div>
                <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                    <i class="fas fa-building text-alert-primary"></i>
                    Entidades e Associações
                </h3>
                <p class="mt-1 text-sm text-gray-500">Gestão de entidades, associações e parceiros estratégicos</p>
            </div>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('entidades.create') }}" variant="primary">
                <i class="fas fa-plus"></i> Nova Entidade
            </x-button>
        </x-slot:actions>

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-lg bg-alert-primary p-4 text-white shadow">
                <p class="text-2xl font-bold">{{ $estatisticas['total'] }}</p>
                <p class="text-sm opacity-90">Total de Entidades</p>
            </div>
            <div class="rounded-lg bg-green-600 p-4 text-white shadow">
                <p class="text-2xl font-bold">{{ $estatisticas['ativas'] }}</p>
                <p class="text-sm opacity-90">Entidades Ativas</p>
            </div>
            <div class="rounded-lg bg-amber-500 p-4 text-white shadow">
                <p class="text-2xl font-bold">{{ $estatisticas['parceiros'] }}</p>
                <p class="text-sm opacity-90">Parceiros Estratégicos</p>
            </div>
        </div>

        <h4 class="mb-3 font-semibold text-gray-800">Entidades Cadastradas</h4>

        @if($entidades->count() > 0)
            <x-table>
                <x-slot:head>
                    <tr>
                        <th class="px-3 py-2 font-semibold text-gray-700">Nome</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Tipo</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">CNPJ</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Cidade/Estado</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                    </tr>
                </x-slot:head>
                @foreach($entidades as $entidade)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2">
                            <strong class="text-gray-900">{{ $entidade->nome }}</strong>
                            @if($entidade->website)
                                <br><a href="{{ $entidade->website }}" target="_blank" class="text-sm text-alert-primary hover:underline">Website</a>
                            @endif
                        </td>
                        <td class="px-3 py-2"><x-badge variant="secondary">{{ $entidade->tipo_label }}</x-badge></td>
                        <td class="px-3 py-2 text-gray-600">{{ $entidade->cnpj ?? 'N/A' }}</td>
                        <td class="px-3 py-2 text-gray-600">{{ $entidade->cidade }}/{{ $entidade->estado }}</td>
                        <td class="px-3 py-2">
                            <x-badge variant="{{ $entidade->status_color }}">{{ ucfirst($entidade->status) }}</x-badge>
                        </td>
                        <td class="px-3 py-2">
                            <div class="flex items-center gap-1">
                                <x-button href="{{ route('entidades.show', $entidade) }}" variant="info" size="sm"><i class="fas fa-eye"></i></x-button>
                                <x-button href="{{ route('entidades.edit', $entidade) }}" variant="warning" size="sm"><i class="fas fa-edit"></i></x-button>
                                <x-confirm-form action="{{ route('entidades.destroy', $entidade) }}" method="DELETE" message="Tem certeza?" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <x-button type="submit" variant="danger" size="sm"><i class="fas fa-trash"></i></x-button>
                                </x-confirm-form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>
            <div class="mt-4 flex justify-center">{{ $entidades->links() }}</div>
        @else
            <div class="py-8 text-center">
                <p class="mb-4 text-gray-500">Nenhuma entidade encontrada</p>
                <x-button href="{{ route('entidades.create') }}" variant="primary">
                    <i class="fas fa-plus"></i> Cadastrar Entidade
                </x-button>
            </div>
        @endif
    </x-card>
</div>
@endsection
