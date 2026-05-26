@extends('layouts.app')

@section('title', 'Relatório de Agenda - ALERT')
@section('page-title', 'Relatório de Agenda')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Relatório de Agenda" icon="chart-line">
        <form method="GET" class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-4 md:items-end">
            <x-input label="Data Início" name="data_inicio" type="date" :value="$dataInicio" class="mb-0" />
            <x-input label="Data Fim" name="data_fim" type="date" :value="$dataFim" class="mb-0" />
            <div class="md:col-span-2">
                <x-button type="submit" variant="primary"><i class="fas fa-search"></i> Filtrar</x-button>
            </div>
        </form>

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-lg bg-alert-primary p-4 text-center text-white"><h3 class="text-2xl font-bold">{{ $estatisticas['total'] }}</h3><p class="text-sm opacity-90">Total de Compromissos</p></div>
            <div class="rounded-lg bg-amber-500 p-4 text-center text-white"><h3 class="text-2xl font-bold">{{ $estatisticas['agendados'] }}</h3><p class="text-sm opacity-90">Agendados</p></div>
            <div class="rounded-lg bg-cyan-600 p-4 text-center text-white"><h3 class="text-2xl font-bold">{{ $estatisticas['confirmados'] }}</h3><p class="text-sm opacity-90">Confirmados</p></div>
            <div class="rounded-lg bg-green-600 p-4 text-center text-white"><h3 class="text-2xl font-bold">{{ $estatisticas['realizados'] }}</h3><p class="text-sm opacity-90">Realizados</p></div>
        </div>

        @if($agendas->count() > 0)
            <x-table>
                <x-slot:head>
                    <tr>
                        <th class="px-3 py-2 font-semibold text-gray-700">Data</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Horário</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Nome</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Telefone</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Descrição</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                    </tr>
                </x-slot:head>
                @foreach($agendas as $agenda)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2">{{ \Carbon\Carbon::parse($agenda->data)->format('d/m/Y') }}</td>
                        <td class="px-3 py-2">{{ \Carbon\Carbon::parse($agenda->horario)->format('H:i') }}</td>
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
                    </tr>
                @endforeach
            </x-table>
        @else
            <div class="py-12 text-center text-gray-500">
                <i class="fas fa-calendar-times mb-3 text-4xl"></i>
                <h5 class="font-medium">Nenhum compromisso encontrado no período selecionado</h5>
            </div>
        @endif
    </x-card>
</div>
@endsection
