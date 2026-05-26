@extends('layouts.app')

@section('title', 'Apoiadores - ALERT')
@section('page-title', 'Apoiadores')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-users text-alert-primary"></i>
                Lista de Apoiadores
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('apoiadores.create') }}" variant="primary">
                <i class="fas fa-plus"></i> Novo Apoiador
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
                    <th class="px-3 py-2 font-semibold text-gray-700">Email</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Telefone</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Cidade</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Documentos</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                </tr>
            </x-slot:head>
            @forelse($apoiadores as $apoiador)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-alert-primary text-sm font-semibold text-white">
                                {{ strtoupper(substr($apoiador->nome, 0, 1)) }}
                            </div>
                            <div>
                                <strong class="text-gray-900">{{ $apoiador->nome }}</strong>
                                @if($apoiador->data_nascimento)
                                    <br><span class="text-sm text-gray-500">{{ $apoiador->data_nascimento->format('d/m/Y') }}</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-3 py-2 text-gray-600">{{ $apoiador->email }}</td>
                    <td class="px-3 py-2 text-gray-600">{{ $apoiador->telefone }}</td>
                    <td class="px-3 py-2 text-gray-600">
                        @if($apoiador->cidade)
                            {{ $apoiador->cidade }}, {{ $apoiador->estado }}
                        @else
                            <span class="text-gray-400">Não informado</span>
                        @endif
                    </td>
                    <td class="px-3 py-2">
                        @if($apoiador->ativo)
                            <x-badge variant="success">Ativo</x-badge>
                        @else
                            <x-badge variant="secondary">Inativo</x-badge>
                        @endif
                    </td>
                    <td class="px-3 py-2">
                        <x-badge variant="info">{{ $apoiador->documentos->count() }} docs</x-badge>
                    </td>
                    <td class="px-3 py-2">
                        <div class="flex items-center gap-1">
                            <x-button href="{{ route('apoiadores.show', $apoiador) }}" variant="info" size="sm" title="Visualizar">
                                <i class="fas fa-eye"></i>
                            </x-button>
                            <x-button href="{{ route('apoiadores.edit', $apoiador) }}" variant="warning" size="sm" title="Editar">
                                <i class="fas fa-edit"></i>
                            </x-button>
                            <x-confirm-form action="{{ route('apoiadores.destroy', $apoiador) }}" method="DELETE" message="Tem certeza que deseja excluir este apoiador?" class="inline">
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
                        <i class="fas fa-users mb-3 text-4xl text-gray-300"></i>
                        <p class="font-medium text-gray-600">Nenhum apoiador cadastrado</p>
                        <p class="text-sm text-gray-500">Clique em "Novo Apoiador" para começar a cadastrar.</p>
                    </td>
                </tr>
            @endforelse
        </x-table>

        @if(method_exists($apoiadores, 'hasPages') && $apoiadores->hasPages())
            <div class="mt-4 flex justify-center">
                {{ $apoiadores->links() }}
            </div>
        @endif
    </x-card>
</div>
@endsection
