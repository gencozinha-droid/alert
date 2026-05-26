@extends('layouts.app')

@section('title', 'Portais Públicos')

@section('content')
<div class="mx-auto max-w-7xl p-4" x-data="toggleStatus('/portais')">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-link text-alert-primary"></i>
                Portais Públicos
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('portais.create') }}" variant="primary"><i class="fas fa-plus"></i> Novo Portal</x-button>
            <x-button href="{{ route('portais.dashboard') }}" variant="info"><i class="fas fa-chart-bar"></i> Dashboard</x-button>
        </x-slot:actions>

        @if(session('success'))
            <x-alert variant="success" class="mb-4">{{ session('success') }}</x-alert>
        @endif

        <x-card title="Filtrar por Categoria" icon="filter" class="mb-6">
            <div class="flex flex-wrap gap-2">
                <x-button href="{{ route('portais.index') }}" variant="{{ !request('categoria') ? 'primary' : 'secondary' }}" size="sm">Todas</x-button>
                @foreach($categorias as $categoria)
                    <x-button href="{{ route('portais.index', ['categoria' => $categoria]) }}" variant="{{ request('categoria') == $categoria ? 'primary' : 'secondary' }}" size="sm">{{ $categoria }}</x-button>
                @endforeach
            </div>
        </x-card>

        <x-card title="Links de Acesso Rápido" icon="bolt" class="mb-6">
            <div class="mb-6">
                <h6 class="mb-3 flex items-center gap-2 text-sm font-semibold text-alert-primary"><i class="fas fa-city"></i> Maricá</h6>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach([
                        ['https://www.camaramarica.rj.gov.br/', 'Câmara Municipal', 'landmark'],
                        ['https://www.marica.rj.gov.br/', 'Prefeitura de Maricá', 'city'],
                        ['https://ept.marica.rj.gov.br/', 'Transporte Gratuito (EPT)', 'bus'],
                        ['https://codemar-sa.com.br/', 'Codemar (Desenvolvimento)', 'building'],
                        ['https://ictim.marica.rj.gov.br/', 'ICTIM (Inovação)', 'flask'],
                    ] as [$url, $label, $icon])
                        <x-button href="{{ $url }}" variant="secondary" target="_blank" class="w-full justify-center"><i class="fas fa-{{ $icon }}"></i> {{ $label }}</x-button>
                    @endforeach
                </div>
            </div>
            <div>
                <h6 class="mb-3 flex items-center gap-2 text-sm font-semibold text-green-700"><i class="fas fa-flag"></i> Governo Federal</h6>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach([
                        ['https://www.gov.br/', 'Portal do Governo', 'flag'],
                        ['https://www.transparencia.gov.br/', 'Portal da Transparência', 'search'],
                        ['https://www.fnde.gov.br/', 'FNDE (Educação)', 'graduation-cap'],
                        ['https://www.gov.br/saude', 'Ministério da Saúde', 'hospital'],
                    ] as [$url, $label, $icon])
                        <x-button href="{{ $url }}" variant="secondary" target="_blank" class="w-full justify-center"><i class="fas fa-{{ $icon }}"></i> {{ $label }}</x-button>
                    @endforeach
                </div>
            </div>
        </x-card>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
            @forelse($portais as $portal)
                <div class="flex h-full flex-col overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-gray-200 px-4 py-3">
                        <span class="flex items-center gap-2 text-sm font-semibold text-gray-800">
                            <i class="{{ $portal->categoria_icon }} text-alert-primary"></i>
                            {{ $portal->categoria }}
                        </span>
                        <div class="relative" x-data="{ open: false }">
                            <button type="button" class="rounded border border-gray-300 px-2 py-1 text-sm text-gray-600 hover:bg-gray-50" @click="open = !open"><i class="fas fa-ellipsis-v"></i></button>
                            <div x-show="open" @click.outside="open = false" x-cloak class="absolute right-0 z-10 mt-1 w-44 rounded-lg border border-gray-200 bg-white py-1 shadow-lg">
                                <a href="{{ route('portais.show', $portal) }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"><i class="fas fa-eye"></i> Visualizar</a>
                                <a href="{{ route('portais.edit', $portal) }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"><i class="fas fa-edit"></i> Editar</a>
                                <button type="button" class="flex w-full items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"
                                    @click="open = false; toggleId = {{ $portal->id }}; $dispatch('open-modal', 'toggle-status')">
                                    <i class="fas fa-{{ $portal->ativo ? 'eye-slash' : 'eye' }}"></i> {{ $portal->ativo ? 'Desativar' : 'Ativar' }}
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-1 flex-col p-4">
                        <h5 class="mb-2 font-semibold text-gray-900">{{ $portal->titulo }}</h5>
                        @if($portal->descricao)
                            <p class="mb-4 text-sm text-gray-600">{{ $portal->descricao }}</p>
                        @endif
                        <x-button href="{{ $portal->url_formatada }}" variant="primary" size="sm" target="_blank" class="mt-auto w-full justify-center">
                            <i class="fas fa-external-link-alt"></i> Acessar
                        </x-button>
                    </div>
                    <div class="border-t border-gray-100 px-4 py-2 text-xs text-gray-500">
                        <i class="fas fa-clock"></i> Atualizado em {{ $portal->updated_at->format('d/m/Y H:i') }}
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center">
                    <i class="fas fa-link mb-3 text-5xl text-gray-300"></i>
                    <h5 class="font-semibold text-gray-700">Nenhum portal encontrado</h5>
                    <p class="text-gray-500">Clique em "Novo Portal" para começar.</p>
                </div>
            @endforelse
        </div>
    </x-card>

    <x-modal name="toggle-status" title="Alterar Status">
        <p class="text-sm text-gray-600">Tem certeza que deseja alterar o status deste portal?</p>
        <div class="mt-4 flex justify-end gap-2">
            <x-button type="button" variant="secondary" @click="$dispatch('close-modal', 'toggle-status')">Cancelar</x-button>
            <x-button type="button" variant="primary" @click="executarToggle()">Confirmar</x-button>
        </div>
    </x-modal>
</div>
@endsection
