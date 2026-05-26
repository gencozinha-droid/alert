@extends('layouts.app')

@section('title', $obra->titulo . ' - ALERT')

@section('page-title', 'Detalhes da Obra')

@section('content')
@php
    $progressBg = fn($color) => match($color) {
        'info' => 'bg-cyan-600',
        'warning' => 'bg-amber-500',
        'danger' => 'bg-red-600',
        'success' => 'bg-green-600',
        'primary' => 'bg-alert-primary',
        default => 'bg-gray-500',
    };
@endphp
<div class="mx-auto max-w-7xl p-4">
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <x-card title="{{ $obra->titulo }}" icon="tools">
                <x-slot:actions>
                    <x-button href="{{ route('obras.edit', $obra) }}" variant="warning" size="sm">
                        <i class="fas fa-edit"></i> Editar
                    </x-button>
                    <x-button href="{{ route('obras.index') }}" variant="secondary" size="sm">
                        <i class="fas fa-arrow-left"></i> Voltar
                    </x-button>
                </x-slot:actions>

                <div class="mb-4 flex flex-wrap gap-2">
                    <x-badge variant="{{ $obra->categoria_color }}">
                        <i class="{{ $obra->categoria_icon }}"></i>
                        {{ $obra->categoria_label }}
                    </x-badge>
                    <x-badge variant="{{ $obra->status_color }}">
                        <i class="{{ $obra->status_icon }}"></i>
                        {{ $obra->status_label }}
                    </x-badge>
                </div>

                <div class="mb-4">
                    <h6 class="mb-2 text-sm font-semibold text-gray-700">Progresso</h6>
                    <div class="h-6 w-full rounded-full bg-gray-200">
                        <div class="flex h-6 items-center justify-center rounded-full text-xs font-semibold text-white {{ $progressBg($obra->progresso_color) }}" style="width: {{ $obra->percentual_conclusao }}%">
                            {{ $obra->formatted_percentual }}
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 text-sm md:grid-cols-2">
                    <div class="space-y-2">
                        @if($obra->local)
                            <p><strong>Local:</strong> {{ $obra->local }}</p>
                        @endif
                    </div>
                    <div class="space-y-2">
                        <p><strong>Data de Início:</strong> {{ $obra->formatted_data_inicio }}</p>
                        @if($obra->data_prevista_conclusao)
                            <p><strong>Previsão de Conclusão:</strong> {{ $obra->formatted_data_prevista }}</p>
                            @if($obra->dias_atraso > 0)
                                <p><strong class="text-red-600">Atraso:</strong> {{ $obra->dias_atraso }} dias</p>
                            @elseif($obra->dias_restantes)
                                <p><strong class="text-cyan-600">Dias Restantes:</strong> {{ $obra->dias_restantes }} dias</p>
                            @endif
                        @endif
                        @if($obra->data_conclusao)
                            <p><strong>Data de Conclusão:</strong> {{ $obra->formatted_data_conclusao }}</p>
                        @endif
                        @if($obra->orcamento)
                            <p><strong>Orçamento:</strong> {{ $obra->formatted_orcamento }}</p>
                            <p><strong>Valor Executado:</strong> {{ $obra->formatted_valor_executado }}</p>
                            <p><strong>Valor Restante:</strong> {{ $obra->formatted_valor_restante }}</p>
                        @endif
                    </div>
                </div>

                <div class="mt-4">
                    <h6 class="mb-1 text-sm font-semibold text-gray-700"><i class="fas fa-info-circle"></i> Descrição</h6>
                    <p class="text-gray-600">{{ $obra->descricao }}</p>
                </div>

                @if($obra->observacoes)
                    <div class="mt-4">
                        <h6 class="mb-1 text-sm font-semibold text-gray-700"><i class="fas fa-sticky-note"></i> Observações</h6>
                        <p class="text-gray-600">{{ $obra->observacoes }}</p>
                    </div>
                @endif
            </x-card>
        </div>

        <div class="space-y-4 lg:col-span-4">
            <x-card title="Apoiador Responsável" icon="user">
                @if($obra->apoiador)
                    <div class="text-center">
                        <i class="fas fa-user-circle mb-3 text-5xl text-alert-primary"></i>
                        <h6 class="font-semibold text-gray-800">{{ $obra->apoiador->nome }}</h6>
                        @if($obra->apoiador->telefone)
                            <p class="mt-2 text-sm text-gray-500"><i class="fas fa-phone"></i> {{ $obra->apoiador->telefone }}</p>
                        @endif
                        @if($obra->apoiador->email)
                            <p class="text-sm text-gray-500"><i class="fas fa-envelope"></i> {{ $obra->apoiador->email }}</p>
                        @endif
                        @if($obra->apoiador->bairro)
                            <p class="text-sm text-gray-500"><i class="fas fa-map-marker-alt"></i> {{ $obra->apoiador->bairro }}</p>
                        @endif
                    </div>
                @else
                    <p class="text-center text-gray-500">Nenhum apoiador associado</p>
                @endif
            </x-card>

            <x-card title="Estatísticas" icon="chart-bar">
                <div class="grid grid-cols-2 gap-4 text-center">
                    <div>
                        <p class="text-2xl font-bold text-alert-primary">{{ $obra->dias_duracao }}</p>
                        <p class="text-sm text-gray-500">Dias de Duração</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-cyan-600">{{ $obra->formatted_percentual }}</p>
                        <p class="text-sm text-gray-500">Concluído</p>
                    </div>
                </div>
            </x-card>

            <x-card title="Ações" icon="cogs">
                <div class="flex flex-col gap-2">
                    <x-button href="{{ route('obras.edit', $obra) }}" variant="warning" size="sm">
                        <i class="fas fa-edit"></i> Editar Obra
                    </x-button>
                    <x-confirm-form action="{{ route('obras.destroy', $obra) }}" method="DELETE" message="Tem certeza que deseja excluir esta obra?">
                        @csrf
                        @method('DELETE')
                        <x-button type="submit" variant="danger" size="sm" class="w-full">
                            <i class="fas fa-trash"></i> Excluir Obra
                        </x-button>
                    </x-confirm-form>
                </div>
            </x-card>
        </div>
    </div>

    @if($obrasRelacionadas->count() > 0)
        <x-card title="Outras Obras do Apoiador {{ $obra->apoiador->nome ?? 'Responsável' }}" icon="link" class="mt-6">
            <x-table>
                <x-slot:head>
                    <tr>
                        <th class="px-3 py-2 font-semibold text-gray-700">Título</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Categoria</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Progresso</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                    </tr>
                </x-slot:head>
                @foreach($obrasRelacionadas as $obraRelacionada)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2">
                            <strong>{{ $obraRelacionada->titulo }}</strong>
                            @if($obraRelacionada->local)
                                <br><span class="text-sm text-gray-500">{{ $obraRelacionada->local }}</span>
                            @endif
                        </td>
                        <td class="px-3 py-2">
                            <x-badge variant="{{ $obraRelacionada->categoria_color }}">{{ $obraRelacionada->categoria_label }}</x-badge>
                        </td>
                        <td class="px-3 py-2">
                            <x-badge variant="{{ $obraRelacionada->status_color }}">{{ $obraRelacionada->status_label }}</x-badge>
                        </td>
                        <td class="px-3 py-2">
                            <div class="h-4 w-full min-w-[80px] rounded-full bg-gray-200">
                                <div class="flex h-4 items-center justify-center rounded-full text-[10px] text-white {{ $progressBg($obraRelacionada->progresso_color) }}" style="width: {{ $obraRelacionada->percentual_conclusao }}%">
                                    {{ $obraRelacionada->formatted_percentual }}
                                </div>
                            </div>
                        </td>
                        <td class="px-3 py-2">
                            <x-button href="{{ route('obras.show', $obraRelacionada) }}" variant="outline-primary" size="sm">
                                <i class="fas fa-eye"></i>
                            </x-button>
                        </td>
                    </tr>
                @endforeach
            </x-table>
        </x-card>
    @endif
</div>
@endsection
