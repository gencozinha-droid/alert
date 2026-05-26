@extends('layouts.app')

@section('title', 'Contatos de Entidades')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-address-book text-alert-primary"></i>
                Contatos de Entidades
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('contatos-entidades.create') }}" variant="primary">
                <i class="fas fa-plus"></i> Novo Contato
            </x-button>
        </x-slot:actions>

        @if(session('success'))
            <x-alert variant="success">{{ session('success') }}</x-alert>
        @endif

        <x-table>
            <x-slot:head>
                <tr>
                    <th class="px-3 py-2 font-semibold text-gray-700">Nome</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Entidade</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Cargo</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Telefone</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Email</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                </tr>
            </x-slot:head>
            @forelse($contatos as $contato)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2">
                        <strong class="text-gray-900">{{ $contato->nome }}</strong>
                        @if($contato->contato_principal)
                            <x-badge variant="primary" class="ml-1">Principal</x-badge>
                        @endif
                    </td>
                    <td class="px-3 py-2 text-gray-600">{{ $contato->entidade->nome ?? 'N/A' }}</td>
                    <td class="px-3 py-2 text-gray-600">{{ $contato->cargo ?? 'N/A' }}</td>
                    <td class="px-3 py-2 text-sm text-gray-600">
                        @if($contato->telefone)
                            <i class="fas fa-phone"></i> {{ $contato->telefone }}
                        @endif
                        @if($contato->celular)
                            <br><i class="fas fa-mobile-alt"></i> {{ $contato->celular }}
                        @endif
                    </td>
                    <td class="px-3 py-2 text-gray-600">
                        @if($contato->email)
                            <i class="fas fa-envelope"></i> {{ $contato->email }}
                        @endif
                    </td>
                    <td class="px-3 py-2">
                        @if($contato->ativo)
                            <x-badge variant="success">Ativo</x-badge>
                        @else
                            <x-badge variant="secondary">Inativo</x-badge>
                        @endif
                    </td>
                    <td class="px-3 py-2">
                        <div class="flex items-center gap-1">
                            <x-button href="{{ route('contatos-entidades.show', $contato) }}" variant="info" size="sm" title="Ver">
                                <i class="fas fa-eye"></i>
                            </x-button>
                            <x-button href="{{ route('contatos-entidades.edit', $contato) }}" variant="warning" size="sm" title="Editar">
                                <i class="fas fa-edit"></i>
                            </x-button>
                            <x-confirm-form action="{{ route('contatos-entidades.destroy', $contato) }}" method="DELETE" message="Tem certeza que deseja excluir este contato?" class="inline">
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
                    <td colspan="7" class="px-3 py-8 text-center">
                        <x-alert variant="info">
                            <i class="fas fa-info-circle"></i>
                            Nenhum contato encontrado.
                        </x-alert>
                    </td>
                </tr>
            @endforelse
        </x-table>

        <div class="mt-4 flex justify-center">
            {{ $contatos->links() }}
        </div>
    </x-card>
</div>
@endsection
