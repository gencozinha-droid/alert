@extends('layouts.app')

@section('title', 'Secretarias & Órgãos')

@section('content')
<div class="mx-auto max-w-7xl p-4" x-data="{
    ...toggleStatus('/secretarias'),
    busca: '',
    categoria: '',
    matchesSecretaria(categoria, nome, descricao) {
        const termo = this.busca.toLowerCase();
        if (termo && !nome.includes(termo) && !descricao.includes(termo)) return false;
        if (this.categoria && categoria !== this.categoria) return false;
        return true;
    },
}">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-building text-alert-primary"></i>
                Secretarias & Órgãos Locais
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('secretarias.create') }}" variant="primary"><i class="fas fa-plus"></i> Nova Secretaria</x-button>
            <x-button href="{{ route('secretarias.dashboard') }}" variant="info"><i class="fas fa-chart-bar"></i> Dashboard</x-button>
        </x-slot:actions>

        @if(session('success'))
            <x-alert variant="success" class="mb-4">{{ session('success') }}</x-alert>
        @endif

        <x-card title="Busca e Filtros" icon="search" class="mb-6">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-input
                        label="Buscar"
                        name="busca_secretaria"
                        x-model.debounce.300ms="busca"
                        placeholder="Buscar secretarias, órgãos..."
                    />
                </div>
                <div class="md:col-span-6">
                    <x-select label="Categoria" name="categoria_filter" x-model="categoria">
                        <option value="">Todas as categorias</option>
                        @foreach($categorias as $catItem)
                            <option value="{{ $catItem }}">{{ $catItem }}</option>
                        @endforeach
                    </x-select>
                </div>
            </div>
        </x-card>

        <x-card title="Links de Acesso Rápido" icon="bolt" class="mb-6">
            <div class="mb-6">
                <h6 class="mb-3 flex items-center gap-2 text-sm font-semibold text-cyan-700"><i class="fas fa-map"></i> Estado do RJ</h6>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach([
                        ['https://www.rj.gov.br/', 'Governo do Estado', 'map'],
                        ['https://www.alerj.rj.gov.br/', 'ALERJ', 'scroll'],
                        ['https://www.der.rj.gov.br/', 'DER-RJ (Estradas)', 'road'],
                        ['https://www.tce.rj.gov.br/', 'TCE-RJ', 'chart-bar'],
                    ] as [$url, $label, $icon])
                        <x-button href="{{ $url }}" variant="secondary" target="_blank" class="w-full justify-center"><i class="fas fa-{{ $icon }}"></i> {{ $label }}</x-button>
                    @endforeach
                </div>
            </div>
            <div>
                <h6 class="mb-3 flex items-center gap-2 text-sm font-semibold text-amber-700"><i class="fas fa-balance-scale"></i> Justiça & Fiscalização</h6>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach([
                        ['https://www.mprj.mp.br/', 'Ministério Público RJ', 'balance-scale'],
                        ['https://www.defensoria.rj.def.br/', 'Defensoria Pública RJ', 'gavel'],
                        ['https://www.tre-rj.jus.br/', 'TRE-RJ', 'vote-yea'],
                    ] as [$url, $label, $icon])
                        <x-button href="{{ $url }}" variant="secondary" target="_blank" class="w-full justify-center"><i class="fas fa-{{ $icon }}"></i> {{ $label }}</x-button>
                    @endforeach
                </div>
            </div>
        </x-card>

        <div id="secretariasContainer" class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
            @forelse($secretarias as $secretaria)
                <div
                    class="secretaria-item flex h-full flex-col overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm"
                    x-show="matchesSecretaria(@js($secretaria->categoria), @js(strtolower($secretaria->nome)), @js(strtolower($secretaria->descricao ?? '')))"
                    x-transition
                >
                    <div class="flex items-center justify-between border-b border-gray-200 px-4 py-3">
                        <span class="flex items-center gap-2 text-sm font-semibold text-gray-800">
                            <i class="{{ $secretaria->categoria_icon }} text-alert-primary"></i>
                            {{ $secretaria->categoria }}
                        </span>
                        <div class="relative" x-data="{ open: false }">
                            <button type="button" class="rounded border border-gray-300 px-2 py-1 text-sm text-gray-600 hover:bg-gray-50" @click="open = !open"><i class="fas fa-ellipsis-v"></i></button>
                            <div x-show="open" @click.outside="open = false" x-cloak class="absolute right-0 z-10 mt-1 w-44 rounded-lg border border-gray-200 bg-white py-1 shadow-lg">
                                <a href="{{ route('secretarias.show', $secretaria) }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"><i class="fas fa-eye"></i> Visualizar</a>
                                <a href="{{ route('secretarias.edit', $secretaria) }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"><i class="fas fa-edit"></i> Editar</a>
                                <button type="button" class="flex w-full items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"
                                    @click="open = false; toggleId = {{ $secretaria->id }}; $dispatch('open-modal', 'toggle-status')">
                                    <i class="fas fa-{{ $secretaria->ativo ? 'eye-slash' : 'eye' }}"></i> {{ $secretaria->ativo ? 'Desativar' : 'Ativar' }}
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-1 flex-col p-4">
                        <h5 class="mb-2 font-semibold text-gray-900">{{ $secretaria->nome }}</h5>
                        @if($secretaria->sub_orgao)
                            <p class="mb-2 text-sm text-gray-500"><i class="fas fa-sitemap"></i> {{ $secretaria->sub_orgao }}</p>
                        @endif
                        @if($secretaria->descricao)
                            <p class="mb-3 text-sm text-gray-600">{{ $secretaria->descricao }}</p>
                        @endif
                        <div class="mt-auto space-y-1 text-sm">
                            @if($secretaria->telefone)
                                <p><i class="fas fa-phone text-alert-primary"></i> <a href="tel:{{ $secretaria->telefone }}" class="hover:underline">{{ $secretaria->telefone_formatado }}</a></p>
                            @endif
                            @if($secretaria->email)
                                <p><i class="fas fa-envelope text-alert-primary"></i> <a href="mailto:{{ $secretaria->email }}" class="hover:underline">{{ $secretaria->email }}</a></p>
                            @endif
                            @if($secretaria->url)
                                <p><i class="fas fa-globe text-alert-primary"></i> <a href="{{ $secretaria->url_formatada }}" target="_blank" class="hover:underline">Acessar site</a></p>
                            @endif
                        </div>
                    </div>
                    <div class="border-t border-gray-100 px-4 py-2 text-xs text-gray-500">
                        <i class="fas fa-clock"></i> Atualizado em {{ $secretaria->updated_at->format('d/m/Y H:i') }}
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center">
                    <i class="fas fa-building mb-3 text-5xl text-gray-300"></i>
                    <h5 class="font-semibold text-gray-700">Nenhuma secretaria encontrada</h5>
                    <p class="text-gray-500">Clique em "Nova Secretaria" para começar.</p>
                </div>
            @endforelse
        </div>
    </x-card>

    <x-modal name="toggle-status" title="Alterar Status">
        <p class="text-sm text-gray-600">Tem certeza que deseja alterar o status deste item?</p>
        <div class="mt-4 flex justify-end gap-2">
            <x-button type="button" variant="secondary" @click="$dispatch('close-modal', 'toggle-status')">Cancelar</x-button>
            <x-button type="button" variant="primary" @click="executarToggle()">Confirmar</x-button>
        </div>
    </x-modal>
</div>
@endsection
