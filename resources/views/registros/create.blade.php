@extends('layouts.app')

@section('title', 'Novo Registro - ALERT')
@section('page-title', 'Novo Registro de Atividade')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Criar Novo Registro" icon="plus">
        <form action="{{ route('registros.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 gap-6 md:grid-cols-12">
                <div class="md:col-span-8 space-y-4">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                        <div class="md:col-span-6">
                            <x-input label="Título da Atividade" name="titulo" :value="old('titulo')" required />
                        </div>
                        <div class="md:col-span-6">
                            <x-select label="Tipo de Atividade" name="tipo_atividade"  required>
                                <option value="">Selecione...</option>
                                <option value="visita" {{ old('tipo_atividade') == 'visita' ? 'selected' : '' }}>Visita</option>
                                <option value="evento" {{ old('tipo_atividade') == 'evento' ? 'selected' : '' }}>Evento</option>
                                <option value="reuniao" {{ old('tipo_atividade') == 'reuniao' ? 'selected' : '' }}>Reunião</option>
                                <option value="campanha" {{ old('tipo_atividade') == 'campanha' ? 'selected' : '' }}>Campanha</option>
                                <option value="outro" {{ old('tipo_atividade') == 'outro' ? 'selected' : '' }}>Outro</option>
                            </x-select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                        <div class="md:col-span-6">
                            <x-select label="Bairro" name="bairro_id"  required>
                                <option value="">Selecione o bairro...</option>
                                @foreach($bairros as $bairro)
                                    <option value="{{ $bairro->id }}" {{ old('bairro_id') == $bairro->id ? 'selected' : '' }}>
                                        {{ $bairro->nome }}
                                    </option>
                                @endforeach
                            </x-select>
                        </div>
                        <div class="md:col-span-6">
                            <x-input label="Data da Atividade" name="data_atividade" type="date" :value="old('data_atividade', date('Y-m-d'))" required />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                        <div class="md:col-span-6">
                            <x-input label="Hora de Início" name="hora_inicio" type="time" :value="old('hora_inicio')" />
                        </div>
                        <div class="md:col-span-6">
                            <x-input label="Hora de Fim" name="hora_fim" type="time" :value="old('hora_fim')" />
                        </div>
                    </div>

                    <x-input label="Local" name="local" :value="old('local')" placeholder="Endereço ou local específico" />

                    <x-textarea label="Endereço Completo" name="endereco"  rows="2" :value="old('endereco')" placeholder="Endereço completo do eleitor..."/>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                        <div class="md:col-span-6">
                            <x-input label="Zona Eleitoral" name="zona_eleitoral" :value="old('zona_eleitoral')" placeholder="Ex: 123ª ZE" />
                        </div>
                        <div class="md:col-span-6">
                            <x-input label="Número do Título" name="numero_titulo" :value="old('numero_titulo')" placeholder="Número do título de eleitor" />
                        </div>
                    </div>

                    <x-textarea label="Descrição da Atividade" name="descricao"  rows="4" :value="old('descricao')" placeholder="Descreva detalhadamente a atividade realizada..." required/>

                    <x-textarea label="Participantes" name="participantes"  rows="2" :value="old('participantes')" placeholder="Liste os participantes da atividade..."/>

                    <x-textarea label="Resultados" name="resultados"  rows="3" :value="old('resultados')" placeholder="Descreva os resultados obtidos..."/>

                    <x-textarea label="Observações" name="observacoes"  rows="3" :value="old('observacoes')" placeholder="Observações adicionais..."/>
                </div>

                <div class="md:col-span-4">
                    <x-card title="Anexos" icon="paperclip">
                        {{-- Foto de perfil --}}
                        <div class="mb-4" x-data="filePreview({ imageOnly: true })">
                            <label for="foto_perfil" class="mb-1 block text-sm font-medium text-gray-700">
                                <i class="fas fa-user-circle"></i> Foto de Perfil do Eleitor
                            </label>
                            <input type="file" id="foto_perfil" name="foto_perfil" accept="image/*"
                                class="w-full rounded border border-gray-300 p-2 text-sm @error('foto_perfil') border-red-500 @enderror"
                                @change="handleFiles($event)">
                            <p class="mt-1 text-xs text-gray-500">Foto de perfil do eleitor (máx. 2MB)</p>
                            @error('foto_perfil')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <div class="mt-3" x-show="hasFiles" x-cloak>
                                <h6 class="mb-2 text-sm font-medium text-gray-700">Preview da Foto de Perfil:</h6>
                                <div class="text-center">
                                    <template x-for="preview in previews" :key="preview.src">
                                        <img :src="preview.src" class="mx-auto max-h-48 max-w-full rounded object-cover" alt="Foto de Perfil">
                                    </template>
                                </div>
                            </div>
                        </div>

                        {{-- Fotos múltiplas --}}
                        <div class="mb-4" x-data="filePreview({ imageOnly: true })">
                            <label for="fotos" class="mb-1 block text-sm font-medium text-gray-700">
                                <i class="fas fa-camera"></i> Fotos
                            </label>
                            <input type="file" id="fotos" name="fotos[]" multiple accept="image/*"
                                class="w-full rounded border border-gray-300 p-2 text-sm @error('fotos.*') border-red-500 @enderror"
                                @change="handleFiles($event)">
                            <p class="mt-1 text-xs text-gray-500">Selecione uma ou mais fotos (máx. 2MB cada)</p>
                            @error('fotos.*')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <div class="mt-3 grid grid-cols-2 gap-2" x-show="hasFiles" x-cloak>
                                <template x-for="preview in previews" :key="preview.src">
                                    <div class="overflow-hidden rounded border border-gray-200">
                                        <img :src="preview.src" class="h-24 w-full object-cover" :alt="preview.name">
                                        <p class="truncate p-1 text-xs text-gray-500" x-text="preview.name"></p>
                                    </div>
                                </template>
                            </div>
                        </div>

                        {{-- Documentos --}}
                        <div class="mb-4" x-data="filePreview()">
                            <label for="documentos" class="mb-1 block text-sm font-medium text-gray-700">
                                <i class="fas fa-file-alt"></i> Documentos
                            </label>
                            <input type="file" id="documentos" name="documentos[]" multiple
                                accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx"
                                class="w-full rounded border border-gray-300 p-2 text-sm @error('documentos.*') border-red-500 @enderror"
                                @change="handleFiles($event)">
                            <p class="mt-1 text-xs text-gray-500">Selecione documentos (máx. 5MB cada)</p>
                            @error('documentos.*')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <ul class="mt-3 space-y-2" x-show="hasFiles" x-cloak>
                                <template x-for="preview in previews" :key="preview.name">
                                    <li class="flex items-center gap-2 text-sm">
                                        <i class="fas fa-file text-alert-primary"></i>
                                        <span class="flex-1 truncate" x-text="preview.name"></span>
                                        <span class="text-xs text-gray-500" x-text="preview.size + ' MB'"></span>
                                    </li>
                                </template>
                            </ul>
                        </div>

                        <div>
                            <label for="apoiadores" class="mb-1 block text-sm font-medium text-gray-700">
                                <i class="fas fa-users"></i> Apoiadores Relacionados
                            </label>
                            <select id="apoiadores" name="apoiadores[]" multiple
                                class="w-full rounded border border-gray-300 p-2 text-sm focus:border-alert-primary focus:outline-none focus:ring-2 focus:ring-alert-primary/20">
                                @foreach($apoiadores as $apoiador)
                                    <option value="{{ $apoiador->id }}" {{ in_array($apoiador->id, old('apoiadores', [])) ? 'selected' : '' }}>
                                        {{ $apoiador->nome }} - {{ $apoiador->bairro ?? 'N/A' }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-xs text-gray-500">Selecione os apoiadores relacionados (opcional)</p>
                        </div>
                    </x-card>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-2 border-t border-gray-200 pt-4">
                <x-button href="{{ route('registros.index') }}" variant="secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </x-button>
                <x-button type="submit" variant="primary">
                    <i class="fas fa-save"></i> Salvar Registro
                </x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection

