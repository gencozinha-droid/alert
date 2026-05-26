@extends('layouts.app')

@section('title', 'Editar Layout')

@section('content')
<div class="mx-auto max-w-7xl p-4" x-data="{ section: location.hash?.slice(1) || 'footer' }">
    <x-page-header
        title="Layout do Sistema"
        subtitle="Edite footer, contato, links e redes sociais do layout"
        icon="palette"
    >
        <x-slot:actions>
            <x-button href="{{ route('admin.index') }}" variant="secondary">
                <i class="fas fa-arrow-left"></i> Área Administrativa
            </x-button>
        </x-slot:actions>
    </x-page-header>

    @if(session('success'))
        <x-alert variant="success">{{ session('success') }}</x-alert>
    @endif

    @if($errors->any())
        <x-alert variant="danger">
            <strong><i class="fas fa-exclamation-triangle mr-2"></i>Erro ao salvar.</strong>
            <ul class="mt-2 list-inside list-disc text-sm">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </x-alert>
    @endif

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
        <div class="lg:col-span-3">
            <x-card class="lg:sticky lg:top-24">
                <x-slot:header>
                    <h3 class="text-sm font-semibold text-gray-800">
                        <i class="fas fa-th-large text-alert-primary mr-2"></i>Navegação
                    </h3>
                </x-slot:header>
                <nav class="flex flex-col gap-1">
                    @foreach([
                        ['id' => 'footer', 'icon' => 'address-card', 'label' => 'Footer'],
                        ['id' => 'contact', 'icon' => 'phone', 'label' => 'Contato'],
                        ['id' => 'links', 'icon' => 'link', 'label' => 'Links Úteis'],
                        ['id' => 'social', 'icon' => 'share-alt', 'label' => 'Redes Sociais'],
                    ] as $nav)
                        <button type="button" @click="section = '{{ $nav['id'] }}'; location.hash = '{{ $nav['id'] }}'"
                            :class="section === '{{ $nav['id'] }}' ? 'bg-alert-primary/10 text-alert-primary' : 'text-gray-600 hover:bg-gray-50'"
                            class="flex items-center gap-2 rounded-lg px-3 py-2 text-left text-sm font-medium transition">
                            <i class="fas fa-{{ $nav['icon'] }} w-5"></i>{{ $nav['label'] }}
                        </button>
                    @endforeach
                </nav>
            </x-card>
        </div>

        <div class="lg:col-span-9">
            <form action="{{ route('layout-configs.update') }}" method="POST" id="form-area-admin">
                @csrf
                @method('PUT')

                <div x-show="section === 'footer'" id="footer" class="scroll-mt-4">
                    <x-card>
                        <x-slot:header>
                            <h3 class="text-base font-semibold text-gray-800">
                                <i class="fas fa-address-card text-alert-primary mr-2"></i>Footer
                            </h3>
                        </x-slot:header>
                        <x-textarea label="Descrição do sistema" name="footer_description"  rows="3"
                            :value="old('footer_description', $defaultConfigs['footer']['footer_description'])"
                            placeholder="Sistema de Gestão e Acompanhamento de Demandas e Reclamações"/>
                        <p class="-mt-2 mb-4 text-xs text-gray-500">Texto exibido na seção de descrição do footer.</p>
                        <x-input label="Texto de copyright" name="footer_copyright"
                            :value="old('footer_copyright', $defaultConfigs['footer']['footer_copyright'])"
                            placeholder="Sistema ALERT. Todos os direitos reservados." />
                        <p class="-mt-2 text-xs text-gray-500">O ano é adicionado automaticamente (ex.: © 2025 …).</p>
                    </x-card>
                </div>

                <div x-show="section === 'contact'" id="contact" class="scroll-mt-4" x-cloak>
                    <x-card>
                        <x-slot:header>
                            <h3 class="text-base font-semibold text-gray-800">
                                <i class="fas fa-phone text-green-600 mr-2"></i>Contato
                            </h3>
                        </x-slot:header>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                            <div class="md:col-span-4">
                                <x-input label="E-mail" name="contact_email" type="email"
                                    :value="old('contact_email', $defaultConfigs['contact']['contact_email'])"
                                    placeholder="contato@alert.com.br" />
                            </div>
                            <div class="md:col-span-4">
                                <x-input label="Telefone" name="contact_phone"
                                    :value="old('contact_phone', $defaultConfigs['contact']['contact_phone'])"
                                    placeholder="(11) 1234-5678" />
                            </div>
                            <div class="md:col-span-4">
                                <x-input label="Endereço" name="contact_address"
                                    :value="old('contact_address', $defaultConfigs['contact']['contact_address'])"
                                    placeholder="São Paulo, SP" />
                            </div>
                        </div>
                    </x-card>
                </div>

                <div x-show="section === 'links'" id="links" class="scroll-mt-4" x-cloak>
                    <x-card>
                        <x-slot:header>
                            <h3 class="text-base font-semibold text-gray-800">
                                <i class="fas fa-link text-amber-600 mr-2"></i>Links Úteis
                            </h3>
                        </x-slot:header>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                            @foreach([
                                ['name' => 'link_sobre', 'label' => 'Sobre'],
                                ['name' => 'link_ajuda', 'label' => 'Ajuda'],
                                ['name' => 'link_documentacao', 'label' => 'Documentação'],
                                ['name' => 'link_privacidade', 'label' => 'Política de privacidade'],
                                ['name' => 'link_termos', 'label' => 'Termos de uso'],
                                ['name' => 'link_cookies', 'label' => 'Cookies'],
                            ] as $link)
                                <x-input :label="$link['label']" :name="$link['name']" type="url"
                                    :value="old($link['name'], $defaultConfigs['links'][$link['name']])" />
                            @endforeach
                        </div>
                    </x-card>
                </div>

                <div x-show="section === 'social'" id="social" class="scroll-mt-4" x-cloak>
                    <x-card>
                        <x-slot:header>
                            <h3 class="text-base font-semibold text-gray-800">
                                <i class="fas fa-share-alt text-cyan-600 mr-2"></i>Redes Sociais
                            </h3>
                        </x-slot:header>
                        @php
                            $socialMedia = $defaultConfigs['social'];
                            $platforms = ['facebook', 'instagram', 'whatsapp', 'tiktok', 'youtube', 'twitter'];
                        @endphp
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                            @foreach($platforms as $platform)
                                @php
                                    $isChecked = old("social_{$platform}_enabled") !== null
                                        ? (bool) old("social_{$platform}_enabled")
                                        : ($socialMedia[$platform]['enabled'] ?? false);
                                @endphp
                                <div class="rounded-lg border border-gray-200 p-4"
                                     x-data="{ on: {{ $isChecked ? 'true' : 'false' }} }">
                                    <div class="mb-3 flex items-center justify-between">
                                        <span class="flex items-center gap-2 text-sm font-semibold text-gray-800">
                                            <i class="{{ $socialMedia[$platform]['icon'] ?? 'fas fa-link' }}"></i>
                                            {{ ucfirst($platform) }}
                                        </span>
                                        <label class="relative inline-flex cursor-pointer items-center">
                                            <input type="hidden" name="social_{{ $platform }}_enabled" :value="on ? 1 : 0">
                                            <button type="button" @click="on = !on"
                                                :class="on ? 'bg-alert-primary' : 'bg-gray-300'"
                                                class="relative h-6 w-11 rounded-full transition-colors">
                                                <span :class="on ? 'translate-x-5' : 'translate-x-0.5'"
                                                    class="absolute top-0.5 left-0 h-5 w-5 rounded-full bg-white shadow transition-transform"></span>
                                            </button>
                                        </label>
                                    </div>
                                    <x-input label="URL" name="social_{{ $platform }}_url" type="url"
                                        :value="old('social_'.$platform.'_url', $socialMedia[$platform]['url'] ?? '#')"
                                        placeholder="https://..." />
                                </div>
                            @endforeach
                        </div>
                    </x-card>
                </div>

                <div class="mt-6 flex flex-wrap items-center justify-between gap-2">
                    <x-button href="{{ route('admin.index') }}" variant="secondary">
                        <i class="fas fa-arrow-left"></i> Voltar à Área Administrativa
                    </x-button>
                    <x-button type="submit" variant="primary" size="lg">
                        <i class="fas fa-save"></i> Salvar alterações
                    </x-button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
