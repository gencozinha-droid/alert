@extends('layouts.app')

@section('title', 'Agenda Diária - ALERT')
@section('page-title', 'Agenda Diária')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Compromissos do Dia" icon="calendar-day">
        <x-slot:actions>
            <form method="GET" class="flex flex-wrap items-center gap-2">
                <x-input name="data" type="date" :value="$data" class="mb-0" />
                <x-button type="submit" variant="primary" size="sm">
                    <i class="fas fa-search"></i>
                </x-button>
            </form>
            <x-button href="{{ route('agenda.create') }}" variant="success">
                <i class="fas fa-plus"></i> Novo Compromisso
            </x-button>
        </x-slot:actions>

        @if($agendas->count() > 0)
            <x-table>
                <x-slot:head>
                    <tr>
                        <th class="px-3 py-2 font-semibold text-gray-700">Horário</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Nome</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Telefone</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Descrição</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                    </tr>
                </x-slot:head>
                @foreach($agendas as $agenda)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2 font-semibold">{{ \Carbon\Carbon::parse($agenda->horario)->format('H:i') }}</td>
                        <td class="px-3 py-2">{{ $agenda->nome }}</td>
                        <td class="px-3 py-2 text-gray-600">{{ $agenda->telefone ?? '-' }}</td>
                        <td class="max-w-[200px] truncate px-3 py-2 text-gray-600" title="{{ $agenda->descricao }}">{{ $agenda->descricao }}</td>
                        <td class="px-3 py-2">
                            @switch($agenda->status)
                                @case('agendado') <x-badge variant="warning">Agendado</x-badge> @break
                                @case('confirmado') <x-badge variant="info">Confirmado</x-badge> @break
                                @case('realizado') <x-badge variant="success">Realizado</x-badge> @break
                                @case('cancelado') <x-badge variant="danger">Cancelado</x-badge> @break
                            @endswitch
                        </td>
                        <td class="px-3 py-2">
                            <div class="flex items-center gap-1">
                                <x-button href="{{ route('agenda.show', $agenda) }}" variant="outline-primary" size="sm" title="Ver"><i class="fas fa-eye"></i></x-button>
                                <x-button href="{{ route('agenda.edit', $agenda) }}" variant="outline-warning" size="sm" title="Editar"><i class="fas fa-edit"></i></x-button>
                                <x-confirm-form action="{{ route('agenda.destroy', $agenda) }}" method="DELETE" message="Tem certeza que deseja excluir este compromisso?">
                                    @csrf
                                    @method('DELETE')
                                    <x-button type="submit" variant="outline-danger" size="sm" title="Excluir">
                                        <i class="fas fa-trash"></i>
                                    </x-button>
                                </x-confirm-form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>
            <div class="mt-4 flex justify-center">{{ $agendas->links() }}</div>
        @else
            <div class="py-12 text-center text-gray-500">
                <i class="fas fa-calendar-times mb-3 text-4xl"></i>
                <h5 class="font-medium">Nenhum compromisso encontrado para esta data</h5>
                <p class="mt-1 text-sm">Clique em "Novo Compromisso" para adicionar um compromisso.</p>
            </div>
        @endif
    </x-card>

    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-lg bg-alert-primary p-4 text-white shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Total Hoje</p>
                    <p class="text-2xl font-bold">{{ $agendas->total() }}</p>
                </div>
                <i class="fas fa-calendar-check text-3xl opacity-75"></i>
            </div>
        </div>
        <div class="rounded-lg bg-amber-500 p-4 text-white shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Agendados</p>
                    <p class="text-2xl font-bold">{{ $agendas->where('status', 'agendado')->count() }}</p>
                </div>
                <i class="fas fa-clock text-3xl opacity-75"></i>
            </div>
        </div>
        <div class="rounded-lg bg-cyan-600 p-4 text-white shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Confirmados</p>
                    <p class="text-2xl font-bold">{{ $agendas->where('status', 'confirmado')->count() }}</p>
                </div>
                <i class="fas fa-check-circle text-3xl opacity-75"></i>
            </div>
        </div>
        <div class="rounded-lg bg-green-600 p-4 text-white shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Realizados</p>
                    <p class="text-2xl font-bold">{{ $agendas->where('status', 'realizado')->count() }}</p>
                </div>
                <i class="fas fa-check-double text-3xl opacity-75"></i>
            </div>
        </div>
    </div>
</div>
@endsection
