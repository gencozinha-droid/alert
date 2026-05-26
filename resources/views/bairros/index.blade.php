@extends('layouts.app')

@section('title', 'Bairros')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-map-marker-alt text-alert-primary"></i>
                Bairros
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('bairros.create') }}" variant="primary">
                <i class="fas fa-plus"></i> Novo Bairro
            </x-button>
        </x-slot:actions>

        @if(session('success'))
            <x-alert variant="success">{{ session('success') }}</x-alert>
        @endif

        @if(session('error'))
            <x-alert variant="danger">{{ session('error') }}</x-alert>
        @endif

        <x-table>
            <x-slot:head>
                <tr>
                    <th class="px-3 py-2 font-semibold text-gray-700">Nome</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Distrito</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Descrição</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                </tr>
            </x-slot:head>

            @forelse($bairros as $bairro)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2 font-semibold text-gray-900">{{ $bairro->nome }}</td>
                    <td class="px-3 py-2 text-gray-600">{{ $bairro->distrito->nome ?? 'N/A' }}</td>
                    <td class="px-3 py-2 text-gray-600">{{ $bairro->descricao ?? 'Sem descrição' }}</td>
                    <td class="px-3 py-2">
                        @if($bairro->ativo)
                            <x-badge variant="success">Ativo</x-badge>
                        @else
                            <x-badge variant="secondary">Inativo</x-badge>
                        @endif
                    </td>
                    <td class="px-3 py-2">
                        <div class="flex items-center gap-1">
                            <x-button href="{{ route('bairros.show', $bairro) }}" variant="info" size="sm" title="Ver">
                                <i class="fas fa-eye"></i>
                            </x-button>
                            <x-button href="{{ route('bairros.edit', $bairro) }}" variant="warning" size="sm" title="Editar">
                                <i class="fas fa-edit"></i>
                            </x-button>
                            <x-confirm-form action="{{ route('bairros.destroy', $bairro) }}" method="DELETE" message="Tem certeza que deseja excluir este bairro?">
                                @csrf
                                @method('DELETE')
                                <x-button type="submit" variant="danger" size="sm" title="Excluir">
                                    <i class="fas fa-trash"></i>
                                </x-button>
                            </x-confirm-form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-3 py-8 text-center">
                        <x-alert variant="info">
                            <i class="fas fa-info-circle"></i>
                            Nenhum bairro encontrado.
                        </x-alert>
                    </td>
                </tr>
            @endforelse
        </x-table>

        <div class="mt-4 flex justify-center">
            {{ $bairros->links() }}
        </div>
    </x-card>
</div>
@endsection
