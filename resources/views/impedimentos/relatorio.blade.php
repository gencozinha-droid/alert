@extends('layouts.app')

@section('title', 'Relatório de Impedimentos - ALERT')
@section('page-title', 'Relatório de Impedimentos')

@section('content')
@php $badge = fn($color) => in_array($color, ['success','secondary','warning','info','danger','primary']) ? $color : 'secondary'; @endphp
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-chart-bar text-alert-primary"></i>
                Relatório de Impedimentos
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('impedimentos.index') }}" variant="secondary" size="sm"><i class="fas fa-arrow-left"></i> Voltar</x-button>
        </x-slot:actions>

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                ['label' => 'Total', 'value' => $estatisticas['total'], 'bg' => 'bg-blue-50', 'icon' => 'bg-blue-600'],
                ['label' => 'Ativos', 'value' => $estatisticas['ativos'], 'bg' => 'bg-red-50', 'icon' => 'bg-red-600'],
                ['label' => 'Pendentes', 'value' => $estatisticas['pendentes'], 'bg' => 'bg-amber-50', 'icon' => 'bg-amber-500'],
                ['label' => 'Resolvidos', 'value' => $estatisticas['resolvidos'], 'bg' => 'bg-green-50', 'icon' => 'bg-green-600'],
            ] as $stat)
                <div class="rounded-lg {{ $stat['bg'] }} p-4 text-center">
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($stat['value']) }}</p>
                    <p class="text-sm text-gray-600">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>

        <x-card title="Impedimentos por Tipo" icon="chart-pie" class="mb-6">
            <div class="grid grid-cols-2 gap-4 text-center md:grid-cols-4">
                @foreach(['infraestrutura'=>'Infraestrutura','licenciamento'=>'Licenciamento','recursos'=>'Recursos','outros'=>'Outros'] as $key => $label)
                    <div><p class="text-2xl font-bold text-gray-900">{{ number_format($estatisticas['por_tipo'][$key] ?? 0) }}</p><p class="text-xs text-gray-500">{{ $label }}</p></div>
                @endforeach
            </div>
        </x-card>

        <x-card title="Impedimentos por Prioridade" icon="flag" class="mb-6">
            <div class="grid grid-cols-2 gap-4 text-center md:grid-cols-4">
                @foreach(['baixa'=>'Baixa','media'=>'Média','alta'=>'Alta','urgente'=>'Urgente'] as $key => $label)
                    <div><p class="text-2xl font-bold text-gray-900">{{ number_format($estatisticas['por_prioridade'][$key] ?? 0) }}</p><p class="text-xs text-gray-500">{{ $label }}</p></div>
                @endforeach
            </div>
        </x-card>

        <x-card title="Impedimentos por Impacto" icon="chart-line" class="mb-6">
            <div class="grid grid-cols-2 gap-4 text-center md:grid-cols-4">
                @foreach(['baixo'=>'Baixo','medio'=>'Médio','alto'=>'Alto','muito_alto'=>'Muito Alto'] as $key => $label)
                    <div><p class="text-2xl font-bold text-gray-900">{{ number_format($estatisticas['por_impacto'][$key] ?? 0) }}</p><p class="text-xs text-gray-500">{{ $label }}</p></div>
                @endforeach
            </div>
        </x-card>

        <x-card title="Todos os Impedimentos" icon="list">
            @if($impedimentos->count() > 0)
                <x-table>
                    <x-slot:head>
                        <tr>
                            <th class="px-3 py-2 font-semibold text-gray-700">Título</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Apoiador</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Tipo</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Prioridade</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Impacto</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Data Início</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Dias</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                        </tr>
                    </x-slot:head>
                    @foreach($impedimentos as $impedimento)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-2 font-semibold">{{ $impedimento->titulo }}</td>
                            <td class="px-3 py-2"><a href="{{ route('apoiadores.show', $impedimento->apoiador->id) }}" class="text-alert-primary hover:underline">{{ $impedimento->apoiador->nome }}</a></td>
                            <td class="px-3 py-2"><x-badge variant="{{ $badge($impedimento->tipo_color) }}">{{ $impedimento->tipo_label }}</x-badge></td>
                            <td class="px-3 py-2"><x-badge variant="{{ $badge($impedimento->prioridade_color) }}">{{ $impedimento->prioridade_label }}</x-badge></td>
                            <td class="px-3 py-2"><x-badge variant="{{ $badge($impedimento->status_color) }}">{{ $impedimento->status_label }}</x-badge></td>
                            <td class="px-3 py-2"><x-badge variant="{{ $badge($impedimento->impacto_color) }}">{{ $impedimento->impacto_label }}</x-badge></td>
                            <td class="px-3 py-2 text-gray-600">{{ $impedimento->formatted_data_inicio }}</td>
                            <td class="px-3 py-2 text-sm">{{ $impedimento->dias_aberto }} dias</td>
                            <td class="px-3 py-2">
                                <x-button href="{{ route('impedimentos.show', $impedimento->id) }}" variant="info" size="sm"><i class="fas fa-eye"></i></x-button>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
            @else
                <p class="py-8 text-center text-gray-500">Nenhum impedimento encontrado.</p>
            @endif
        </x-card>
    </x-card>
</div>
@endsection
