@extends('layouts.app')

@section('title', 'Tarefas')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-tasks text-alert-primary"></i>
                Tarefas
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('tarefas.create') }}" variant="primary">
                <i class="fas fa-plus"></i> Nova Tarefa
            </x-button>
        </x-slot:actions>

        @if(session('success'))
            <x-alert variant="success">{{ session('success') }}</x-alert>
        @endif

        <x-table>
            <x-slot:head>
                <tr>
                    <th class="px-3 py-2 font-semibold text-gray-700">Título</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Responsável</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Prioridade</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Data</th>
                    <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                </tr>
            </x-slot:head>

            @forelse($tarefas as $tarefa)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2 font-semibold text-gray-900">{{ $tarefa->titulo }}</td>
                    <td class="px-3 py-2 text-gray-600">{{ $tarefa->responsavel->nome ?? $tarefa->responsavel ?? 'N/A' }}</td>
                    <td class="px-3 py-2">
                        <x-badge variant="{{ $tarefa->prioridade_color }}">{{ $tarefa->prioridade_label }}</x-badge>
                    </td>
                    <td class="px-3 py-2">
                        <x-badge variant="{{ $tarefa->status_color }}">{{ $tarefa->status_label }}</x-badge>
                    </td>
                    <td class="px-3 py-2 text-gray-600">{{ $tarefa->created_at->format('d/m/Y') }}</td>
                    <td class="px-3 py-2">
                        <div class="flex items-center gap-1">
                            <x-button href="{{ route('tarefas.show', $tarefa) }}" variant="info" size="sm" title="Ver">
                                <i class="fas fa-eye"></i>
                            </x-button>
                            <x-button href="{{ route('tarefas.edit', $tarefa) }}" variant="warning" size="sm" title="Editar">
                                <i class="fas fa-edit"></i>
                            </x-button>
                            <x-confirm-form action="{{ route('tarefas.destroy', $tarefa) }}" method="DELETE" message="Tem certeza que deseja excluir esta tarefa?">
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
                    <td colspan="6" class="px-3 py-8 text-center">
                        <x-alert variant="info">
                            <i class="fas fa-info-circle"></i>
                            Nenhuma tarefa encontrada.
                        </x-alert>
                    </td>
                </tr>
            @endforelse
        </x-table>

        <div class="mt-4 flex justify-center">
            {{ $tarefas->links() }}
        </div>
    </x-card>
</div>
@endsection
