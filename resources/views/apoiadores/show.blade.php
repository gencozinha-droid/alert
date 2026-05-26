@extends('layouts.app')

@section('title', 'Detalhes do Apoiador - ALERT')
@section('page-title', 'Detalhes do Apoiador')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-user text-alert-primary"></i>
                {{ $apoiador->nome }}
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('apoiadores.edit', $apoiador) }}" variant="warning">
                <i class="fas fa-edit"></i> Editar
            </x-button>
            <x-button href="{{ route('apoiadores.index') }}" variant="secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
        </x-slot:actions>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <h5 class="mb-3 text-sm font-semibold text-gray-500">Informações Pessoais</h5>
                        <dl class="space-y-2 text-sm">
                            <div class="flex gap-2"><dt class="font-semibold text-gray-700">Nome:</dt><dd class="text-gray-600">{{ $apoiador->nome }}</dd></div>
                            <div class="flex gap-2"><dt class="font-semibold text-gray-700">Email:</dt><dd class="text-gray-600">{{ $apoiador->email }}</dd></div>
                            <div class="flex gap-2"><dt class="font-semibold text-gray-700">Telefone:</dt><dd class="text-gray-600">{{ $apoiador->telefone }}</dd></div>
                            @if($apoiador->data_nascimento)
                            <div class="flex gap-2"><dt class="font-semibold text-gray-700">Data de Nascimento:</dt><dd class="text-gray-600">{{ $apoiador->data_nascimento->format('d/m/Y') }}</dd></div>
                            @endif
                            <div class="flex items-center gap-2">
                                <dt class="font-semibold text-gray-700">Status:</dt>
                                <dd>
                                    @if($apoiador->ativo)
                                        <x-badge variant="success">Ativo</x-badge>
                                    @else
                                        <x-badge variant="secondary">Inativo</x-badge>
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    </div>
                    <div>
                        <h5 class="mb-3 text-sm font-semibold text-gray-500">Endereço</h5>
                        <dl class="space-y-2 text-sm">
                            @if($apoiador->endereco)
                            <div class="flex gap-2"><dt class="font-semibold text-gray-700">Endereço:</dt><dd class="text-gray-600">{{ $apoiador->endereco }}</dd></div>
                            @endif
                            @if($apoiador->bairro)
                            <div class="flex gap-2"><dt class="font-semibold text-gray-700">Bairro:</dt><dd class="text-gray-600">{{ $apoiador->bairro }}</dd></div>
                            @endif
                            @if($apoiador->cidade)
                            <div class="flex gap-2"><dt class="font-semibold text-gray-700">Cidade:</dt><dd class="text-gray-600">{{ $apoiador->cidade }}, {{ $apoiador->estado }}</dd></div>
                            @endif
                            @if($apoiador->cep)
                            <div class="flex gap-2"><dt class="font-semibold text-gray-700">CEP:</dt><dd class="text-gray-600">{{ $apoiador->cep }}</dd></div>
                            @endif
                        </dl>
                    </div>
                </div>

                @if($apoiador->observacoes)
                <div class="mt-6">
                    <h5 class="mb-2 text-sm font-semibold text-gray-500">Observações</h5>
                    <p class="text-sm text-gray-600">{{ $apoiador->observacoes }}</p>
                </div>
                @endif
            </div>

            <div class="lg:col-span-4">
                <div class="rounded-lg bg-gray-50 p-6 text-center">
                    <div class="mx-auto mb-3 flex h-20 w-20 items-center justify-center rounded-full bg-alert-primary text-3xl font-semibold text-white">
                        {{ strtoupper(substr($apoiador->nome, 0, 1)) }}
                    </div>
                    <h5 class="font-semibold text-gray-900">{{ $apoiador->nome }}</h5>
                    <p class="text-sm text-gray-500">{{ $apoiador->email }}</p>
                    <div class="mt-4 grid grid-cols-2 gap-4 text-center">
                        <div>
                            <p class="text-2xl font-bold text-alert-primary">{{ $apoiador->reclamacoes->count() }}</p>
                            <p class="text-xs text-gray-500">Reclamações</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-green-600">{{ $apoiador->engajamentos->count() }}</p>
                            <p class="text-xs text-gray-500">Engajamentos</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($apoiador->documentos->count() > 0)
        <div class="mt-6 border-t border-gray-200 pt-6">
            <h5 class="mb-4 flex items-center gap-2 text-sm font-semibold text-gray-700">
                <i class="fas fa-file"></i> Documentos ({{ $apoiador->documentos->count() }})
            </h5>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                @foreach($apoiador->documentos as $documento)
                <div class="rounded-lg border border-gray-200 p-4">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-file-pdf text-2xl text-red-500"></i>
                        <div class="min-w-0 flex-1">
                            <p class="font-medium text-gray-900">{{ $documento->nome_original }}</p>
                            <p class="text-xs text-gray-500">{{ $documento->tamanho_formatado }}</p>
                        </div>
                    </div>
                    <div class="mt-3">
                        <x-button href="{{ route('documentos.download', ['apoiador' => $apoiador, 'documento' => $documento]) }}" variant="outline-primary" size="sm">
                            <i class="fas fa-download"></i> Download
                        </x-button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if($apoiador->reclamacoes->count() > 0)
        <div class="mt-6 border-t border-gray-200 pt-6">
            <h5 class="mb-4 flex items-center gap-2 text-sm font-semibold text-gray-700">
                <i class="fas fa-exclamation-triangle"></i> Reclamações Recentes
            </h5>
            <x-table>
                <x-slot:head>
                    <tr>
                        <th class="px-3 py-2 font-semibold text-gray-700">Título</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                        <th class="px-3 py-2 font-semibold text-gray-700">Data</th>
                    </tr>
                </x-slot:head>
                @foreach($apoiador->reclamacoes->take(5) as $reclamacao)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2 text-gray-900">{{ $reclamacao->titulo }}</td>
                    <td class="px-3 py-2">
                        <x-badge variant="{{ $reclamacao->status_color }}">{{ $reclamacao->status }}</x-badge>
                    </td>
                    <td class="px-3 py-2 text-gray-600">{{ $reclamacao->created_at->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </x-table>
        </div>
        @endif
    </x-card>
</div>
@endsection
