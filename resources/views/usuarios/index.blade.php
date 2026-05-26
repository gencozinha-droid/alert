@extends('layouts.app')

@section('title', 'Usuários')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-page-header title="Usuários" subtitle="Gerencie contas, funções e acesso ao sistema" icon="users">
        <x-slot:actions>
            <x-button href="{{ route('usuarios.create') }}" variant="primary">
                <i class="fas fa-plus"></i> Novo Usuário
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <x-card>

        @if(session('success'))
            <x-alert variant="success">{{ session('success') }}</x-alert>
        @endif

        <x-table>
            <x-slot:head>
                <tr>
                    <th class="px-3 py-2 font-semibold text-gray-700">Nome</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Email</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Função</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Último Acesso</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                </tr>
            </x-slot:head>

            @forelse($usuarios as $usuario)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2">
                        <div class="flex items-center gap-3">
                            <img src="{{ $usuario->avatar ?? asset('img/default-avatar.png') }}"
                                 class="h-10 w-10 rounded-full object-cover" alt="{{ $usuario->name }}">
                            <div>
                                <strong class="text-gray-900">{{ $usuario->name }}</strong>
                                @if($usuario->is_admin)
                                    <x-badge variant="primary" class="ml-1">Admin</x-badge>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-3 py-2 text-gray-600">{{ $usuario->email }}</td>
                    <td class="px-3 py-2 text-gray-600">{{ $usuario->funcao ?? 'N/A' }}</td>
                    <td class="px-3 py-2">
                        @if($usuario->ativo)
                            <x-badge variant="success">Ativo</x-badge>
                        @else
                            <x-badge variant="secondary">Inativo</x-badge>
                        @endif
                    </td>
                    <td class="px-3 py-2 text-gray-600">
                        @if($usuario->last_login_at)
                            {{ $usuario->last_login_at->format('d/m/Y H:i') }}
                        @else
                            <span class="text-gray-400">Nunca</span>
                        @endif
                    </td>
                    <td class="px-3 py-2">
                        <div class="flex items-center gap-1">
                            <x-button href="{{ route('usuarios.show', $usuario) }}" variant="info" size="sm" title="Ver">
                                <i class="fas fa-eye"></i>
                            </x-button>
                            <x-button href="{{ route('usuarios.edit', $usuario) }}" variant="warning" size="sm" title="Editar">
                                <i class="fas fa-edit"></i>
                            </x-button>
                            @if($usuario->id !== auth()->id())
                                <x-confirm-form action="{{ route('usuarios.destroy', $usuario) }}" method="DELETE" message="Tem certeza que deseja excluir este usuário?">
                                    @csrf
                                    @method('DELETE')
                                    <x-button type="submit" variant="danger" size="sm" title="Excluir">
                                        <i class="fas fa-trash"></i>
                                    </x-button>
                                </x-confirm-form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-3 py-8 text-center">
                        <x-alert variant="info">
                            <i class="fas fa-info-circle"></i>
                            Nenhum usuário encontrado.
                        </x-alert>
                    </td>
                </tr>
            @endforelse
        </x-table>

        <div class="mt-4 flex justify-center">
            {{ $usuarios->links() }}
        </div>
    </x-card>
</div>
@endsection
