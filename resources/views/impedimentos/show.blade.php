@extends('layouts.app')

@section('title', $impedimento->titulo . ' - ALERT')
@section('page-title', 'Detalhes do Impedimento')

@section('content')
@php $badge = fn($color) => in_array($color, ['success','secondary','warning','info','danger','primary']) ? $color : 'secondary'; @endphp
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-exclamation-triangle text-alert-primary"></i>
                {{ $impedimento->titulo }}
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('impedimentos.index') }}" variant="secondary" size="sm"><i class="fas fa-arrow-left"></i> Voltar</x-button>
            <x-button href="{{ route('impedimentos.edit', $impedimento->id) }}" variant="warning" size="sm"><i class="fas fa-edit"></i> Editar</x-button>
            <x-confirm-form action="{{ route('impedimentos.destroy', $impedimento->id) }}" method="DELETE" message="Tem certeza que deseja excluir este impedimento?">
                @csrf
                @method('DELETE')
                <x-button type="submit" variant="danger" size="sm"><i class="fas fa-trash"></i> Excluir</x-button>
            </x-confirm-form>
        </x-slot:actions>

        <div class="mb-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <h6 class="mb-3 text-sm font-semibold text-gray-500">Informações do Impedimento</h6>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 text-sm">
                    <div>
                        <p><strong>Título:</strong> {{ $impedimento->titulo }}</p>
                        <p class="mt-2"><strong>Descrição:</strong> {{ $impedimento->descricao }}</p>
                        @if($impedimento->observacoes)<p class="mt-2"><strong>Observações:</strong> {{ $impedimento->observacoes }}</p>@endif
                    </div>
                    <div>
                        <p><strong>Data de Início:</strong> {{ $impedimento->formatted_data_inicio }}</p>
                        @if($impedimento->formatted_data_prevista)<p class="mt-2"><strong>Data Prevista:</strong> {{ $impedimento->formatted_data_prevista }}</p>@endif
                        @if($impedimento->formatted_data_resolucao)<p class="mt-2"><strong>Data de Resolução:</strong> {{ $impedimento->formatted_data_resolucao }}</p>@endif
                        <p class="mt-2"><strong>Dias Aberto:</strong> {{ $impedimento->dias_aberto }} dias</p>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-4">
                <h6 class="mb-3 text-sm font-semibold text-gray-500">Status e Classificação</h6>
                <div class="flex flex-col gap-2">
                    <x-badge variant="{{ $badge($impedimento->tipo_color) }}"><i class="{{ $impedimento->tipo_icon }}"></i> {{ $impedimento->tipo_label }}</x-badge>
                    <x-badge variant="{{ $badge($impedimento->prioridade_color) }}">{{ $impedimento->prioridade_label }}</x-badge>
                    <x-badge variant="{{ $badge($impedimento->status_color) }}"><i class="{{ $impedimento->status_icon }}"></i> {{ $impedimento->status_label }}</x-badge>
                    <x-badge variant="{{ $badge($impedimento->impacto_color) }}">{{ $impedimento->impacto_label }}</x-badge>
                </div>
            </div>
        </div>

        <x-card title="Informações do Apoiador" icon="user" class="mb-6">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 text-sm">
                <div>
                    <p><strong>Nome:</strong> <a href="{{ route('apoiadores.show', $impedimento->apoiador->id) }}" class="text-alert-primary hover:underline">{{ $impedimento->apoiador->nome }}</a></p>
                    <p class="mt-1"><strong>Email:</strong> {{ $impedimento->apoiador->email }}</p>
                    <p class="mt-1"><strong>Telefone:</strong> {{ $impedimento->apoiador->telefone }}</p>
                </div>
                <div>
                    <p><strong>Endereço:</strong> {{ $impedimento->apoiador->endereco }}</p>
                    <p class="mt-1"><strong>Cidade:</strong> {{ $impedimento->apoiador->cidade }}</p>
                    <p class="mt-1"><strong>Estado:</strong> {{ $impedimento->apoiador->estado }}</p>
                </div>
            </div>
        </x-card>

        <x-card title="Estatísticas do Apoiador" icon="chart-bar" class="mb-6">
            <div class="grid grid-cols-3 gap-4 text-center">
                <div><p class="text-2xl font-bold text-alert-primary">{{ number_format($mediaPontuacao, 1) }}</p><p class="text-xs text-gray-500">Média de Impacto</p></div>
                <div><p class="text-2xl font-bold text-green-600">{{ number_format($impedimentosResolvidos) }}</p><p class="text-xs text-gray-500">Impedimentos Resolvidos</p></div>
                <div><p class="text-2xl font-bold text-cyan-600">{{ $impedimentosRelacionados->count() }}</p><p class="text-xs text-gray-500">Outros Impedimentos</p></div>
            </div>
        </x-card>

        @if($impedimentosRelacionados->count() > 0)
            <x-card title="Outros Impedimentos do Apoiador" icon="link">
                <x-table>
                    <x-slot:head>
                        <tr>
                            <th class="px-3 py-2 font-semibold text-gray-700">Título</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Tipo</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Prioridade</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Data Início</th>
                            <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                        </tr>
                    </x-slot:head>
                    @foreach($impedimentosRelacionados as $relacionado)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-2 font-semibold">{{ $relacionado->titulo }}</td>
                            <td class="px-3 py-2"><x-badge variant="{{ $badge($relacionado->tipo_color) }}">{{ $relacionado->tipo_label }}</x-badge></td>
                            <td class="px-3 py-2"><x-badge variant="{{ $badge($relacionado->status_color) }}">{{ $relacionado->status_label }}</x-badge></td>
                            <td class="px-3 py-2"><x-badge variant="{{ $badge($relacionado->prioridade_color) }}">{{ $relacionado->prioridade_label }}</x-badge></td>
                            <td class="px-3 py-2 text-gray-600">{{ $relacionado->formatted_data_inicio }}</td>
                            <td class="px-3 py-2">
                                <x-button href="{{ route('impedimentos.show', $relacionado->id) }}" variant="info" size="sm"><i class="fas fa-eye"></i></x-button>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
            </x-card>
        @endif
    </x-card>
</div>
@endsection
