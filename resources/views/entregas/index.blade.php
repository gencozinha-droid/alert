@extends('layouts.app')

@section('title', 'Entregas')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-truck text-alert-primary"></i>
                Entregas
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('entregas.create') }}" variant="primary">
                <i class="fas fa-plus"></i> Nova Entrega
            </x-button>
        </x-slot:actions>

        @if(session('success'))
            <x-alert variant="success">{{ session('success') }}</x-alert>
        @endif

        <x-table>
            <x-slot:head>
                <tr>
                    <th class="px-3 py-2 font-semibold text-gray-700">Descrição</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Destinatário</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Data</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                </tr>
            </x-slot:head>

            @forelse($entregas as $entrega)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2 font-semibold text-gray-900">{{ $entrega->descricao ?? $entrega->titulo }}</td>
                    <td class="px-3 py-2 text-gray-600">{{ $entrega->destinatario ?? $entrega->apoiador->nome ?? 'N/A' }}</td>
                    <td class="px-3 py-2">
                        <x-badge variant="{{ $entrega->status_color }}">{{ $entrega->status_text }}</x-badge>
                    </td>
                    <td class="px-3 py-2 text-gray-600">{{ $entrega->created_at->format('d/m/Y') }}</td>
                    <td class="px-3 py-2">
                        <div class="flex items-center gap-1">
                            <x-button href="{{ route('entregas.show', $entrega) }}" variant="info" size="sm" title="Ver">
                                <i class="fas fa-eye"></i>
                            </x-button>
                            <x-button href="{{ route('entregas.edit', $entrega) }}" variant="warning" size="sm" title="Editar">
                                <i class="fas fa-edit"></i>
                            </x-button>
                            <x-confirm-form action="{{ route('entregas.destroy', $entrega) }}" method="DELETE" message="Tem certeza que deseja excluir esta entrega?">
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
                            Nenhuma entrega encontrada.
                        </x-alert>
                    </td>
                </tr>
            @endforelse
        </x-table>

        <div class="mt-4 flex justify-center">
            {{ $entregas->links() }}
        </div>
    </x-card>
</div>
@endsection
