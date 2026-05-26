@extends('layouts.app')

@section('title', 'Configurações do Layout')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-page-header
        title="Configurações do Layout"
        subtitle="Gerencie footer, contato, links e redes sociais exibidos no sistema"
        icon="palette"
    >
        <x-slot:actions>
            <x-button href="{{ route('layout-configs.edit') }}" variant="primary">
                <i class="fas fa-cog"></i> Editar Tudo
            </x-button>
        </x-slot:actions>
    </x-page-header>

    @if(session('success'))
        <x-alert variant="success">{{ session('success') }}</x-alert>
    @endif

    <x-card class="mb-6">
        <x-slot:header>
            <h3 class="text-base font-semibold text-gray-800">
                <i class="fas fa-info-circle text-cyan-600 mr-2"></i>Área Administrativa do Layout
            </h3>
        </x-slot:header>
        <p class="text-sm text-gray-600 mb-4">
            Gerencie todas as informações exibidas no layout do sistema:
        </p>
        <ul class="grid grid-cols-1 gap-2 sm:grid-cols-2 text-sm text-gray-700">
            <li class="flex items-center gap-2"><i class="fas fa-check text-green-600"></i> Informações do Footer</li>
            <li class="flex items-center gap-2"><i class="fas fa-check text-green-600"></i> Dados de Contato</li>
            <li class="flex items-center gap-2"><i class="fas fa-check text-green-600"></i> Links Úteis</li>
            <li class="flex items-center gap-2"><i class="fas fa-check text-green-600"></i> Redes Sociais</li>
            <li class="flex items-center gap-2"><i class="fas fa-check text-green-600"></i> Copyright e Textos</li>
        </ul>
    </x-card>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
        @foreach([
            ['id' => 'footer', 'icon' => 'address-card', 'title' => 'Footer', 'desc' => 'Descrição, copyright e textos do rodapé', 'variant' => 'primary', 'color' => 'text-alert-primary'],
            ['id' => 'contact', 'icon' => 'phone', 'title' => 'Contato', 'desc' => 'Email, telefone e endereço', 'variant' => 'primary', 'color' => 'text-green-600'],
            ['id' => 'social', 'icon' => 'share-alt', 'title' => 'Redes Sociais', 'desc' => 'Links e ativação das redes', 'variant' => 'info', 'color' => 'text-cyan-600'],
            ['id' => 'links', 'icon' => 'link', 'title' => 'Links Úteis', 'desc' => 'Ajuda, documentação e políticas', 'variant' => 'warning', 'color' => 'text-amber-600'],
        ] as $section)
            <x-card class="flex flex-col text-center transition hover:shadow-md">
                <i class="fas fa-{{ $section['icon'] }} fa-3x {{ $section['color'] }} mb-3 mx-auto"></i>
                <h5 class="font-semibold text-gray-800">{{ $section['title'] }}</h5>
                <p class="mt-2 flex-1 text-sm text-gray-500">{{ $section['desc'] }}</p>
                <x-button href="{{ route('layout-configs.edit') }}#{{ $section['id'] }}" :variant="$section['variant']" class="mt-4 w-full">
                    <i class="fas fa-edit"></i> Editar
                </x-button>
            </x-card>
        @endforeach
    </div>
</div>
@endsection
