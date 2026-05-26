@extends('layouts.app')

@section('title', 'Impedimentos - ALERT')
@section('page-title', 'Impedimentos')

@section('content')
@php
    $badge = fn($color) => in_array($color, ['success','secondary','warning','info','danger','primary']) ? $color : 'secondary';
@endphp
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-exclamation-triangle text-alert-primary"></i>
                Gestão de Impedimentos
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('impedimentos.relatorio') }}" variant="info" size="sm"><i class="fas fa-chart-bar"></i> Relatório</x-button>
            <x-button href="{{ route('impedimentos.create') }}" variant="primary" size="sm"><i class="fas fa-plus"></i> Novo Impedimento</x-button>
        </x-slot:actions>

        @if(session('success'))
            <x-alert variant="success" class="mb-4">{{ session('success') }}</x-alert>
        @endif

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                ['label' => 'Total de Impedimentos', 'value' => $totalImpedimentos, 'bg' => 'bg-blue-50', 'icon' => 'bg-blue-600', 'fa' => 'exclamation-triangle'],
                ['label' => 'Ativos', 'value' => $impedimentosAtivos, 'bg' => 'bg-red-50', 'icon' => 'bg-red-600', 'fa' => 'exclamation-circle'],
                ['label' => 'Pendentes', 'value' => $impedimentosPendentes, 'bg' => 'bg-amber-50', 'icon' => 'bg-amber-500', 'fa' => 'clock'],
                ['label' => 'Resolvidos (Mês)', 'value' => $impedimentosResolvidos, 'bg' => 'bg-green-50', 'icon' => 'bg-green-600', 'fa' => 'check-circle'],
            ] as $stat)
                <div class="flex items-center gap-3 rounded-lg {{ $stat['bg'] }} p-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg {{ $stat['icon'] }} text-white">
                        <i class="fas fa-{{ $stat['fa'] }}"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600">{{ $stat['label'] }}</p>
                        <p class="text-xl font-bold text-gray-900">{{ number_format($stat['value']) }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <x-card title="Impedimentos por Tipo" icon="chart-pie" class="mb-6">
            <div class="grid grid-cols-2 gap-4 text-center md:grid-cols-4">
                <div><p class="text-2xl font-bold text-alert-primary">{{ number_format($impedimentosInfraestrutura) }}</p><p class="text-xs text-gray-500">Infraestrutura</p></div>
                <div><p class="text-2xl font-bold text-amber-600">{{ number_format($impedimentosLicenciamento) }}</p><p class="text-xs text-gray-500">Licenciamento</p></div>
                <div><p class="text-2xl font-bold text-cyan-600">{{ number_format($impedimentosRecursos) }}</p><p class="text-xs text-gray-500">Recursos</p></div>
                <div><p class="text-2xl font-bold text-gray-600">{{ number_format($impedimentosOutros) }}</p><p class="text-xs text-gray-500">Outros</p></div>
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
                            <td class="px-3 py-2">
                                <span class="font-semibold text-gray-900">{{ $impedimento->titulo }}</span>
                                @if($impedimento->observacoes)
                                    <br><span class="text-xs text-gray-500">{{ Str::limit($impedimento->observacoes, 50) }}</span>
                                @endif
                            </td>
                            <td class="px-3 py-2">
                                <a href="{{ route('apoiadores.show', $impedimento->apoiador->id) }}" class="text-alert-primary hover:underline">{{ $impedimento->apoiador->nome }}</a>
                            </td>
                            <td class="px-3 py-2">
                                <x-badge variant="{{ $badge($impedimento->tipo_color) }}">
                                    <i class="{{ $impedimento->tipo_icon }}"></i> {{ $impedimento->tipo_label }}
                                </x-badge>
                            </td>
                            <td class="px-3 py-2"><x-badge variant="{{ $badge($impedimento->prioridade_color) }}">{{ $impedimento->prioridade_label }}</x-badge></td>
                            <td class="px-3 py-2">
                                <x-badge variant="{{ $badge($impedimento->status_color) }}">
                                    <i class="{{ $impedimento->status_icon }}"></i> {{ $impedimento->status_label }}
                                </x-badge>
                            </td>
                            <td class="px-3 py-2"><x-badge variant="{{ $badge($impedimento->impacto_color) }}">{{ $impedimento->impacto_label }}</x-badge></td>
                            <td class="px-3 py-2 text-gray-600">{{ $impedimento->formatted_data_inicio }}</td>
                            <td class="px-3 py-2 text-sm">
                                @if($impedimento->status === 'resolvido')
                                    <span class="text-green-600">{{ $impedimento->dias_aberto }} dias</span>
                                @else
                                    <span class="text-cyan-600">{{ $impedimento->dias_aberto }} dias</span>
                                    @if($impedimento->dias_restantes !== null)
                                        <br><span class="text-xs text-gray-500">{{ $impedimento->dias_restantes }} restantes</span>
                                    @endif
                                @endif
                            </td>
                            <td class="px-3 py-2">
                                <div class="flex items-center gap-1">
                                    <x-button href="{{ route('impedimentos.show', $impedimento->id) }}" variant="info" size="sm" title="Detalhes"><i class="fas fa-eye"></i></x-button>
                                    <x-button href="{{ route('impedimentos.edit', $impedimento->id) }}" variant="warning" size="sm" title="Editar"><i class="fas fa-edit"></i></x-button>
                                    <x-confirm-form action="{{ route('impedimentos.destroy', $impedimento->id) }}" method="DELETE" message="Tem certeza que deseja excluir este impedimento?">
                                        @csrf
                                        @method('DELETE')
                                        <x-button type="submit" variant="danger" size="sm" title="Excluir"><i class="fas fa-trash"></i></x-button>
                                    </x-confirm-form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
                <div class="mt-4 flex justify-center">{{ $impedimentos->links() }}</div>
            @else
                <div class="py-8 text-center">
                    <i class="fas fa-exclamation-triangle mb-3 text-4xl text-gray-300"></i>
                    <h5 class="font-semibold text-gray-700">Nenhum impedimento encontrado</h5>
                    <p class="mb-4 text-gray-500">Clique em "Novo Impedimento" para começar.</p>
                    <x-button href="{{ route('impedimentos.create') }}" variant="primary"><i class="fas fa-plus"></i> Novo Impedimento</x-button>
                </div>
            @endif
        </x-card>
    </x-card>
</div>
@endsection
