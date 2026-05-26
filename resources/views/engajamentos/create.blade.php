@extends('layouts.app')

@section('title', 'Novo Engajamento - ALERT')
@section('page-title', 'Novo Engajamento')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Registrar Novo Engajamento" icon="handshake">
        <form action="{{ route('engajamentos.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-select label="Apoiador" name="apoiador_id"  required>
                        <option value="">Selecione um apoiador...</option>
                        @foreach($apoiadores as $apoiador)
                            <option value="{{ $apoiador->id }}" {{ old('apoiador_id') == $apoiador->id ? 'selected' : '' }}>
                                {{ $apoiador->nome }} - {{ $apoiador->cidade ?: 'Cidade não informada' }}
                            </option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-select label="Tipo de Interação" name="tipo_interacao"  required>
                        <option value="">Selecione o tipo...</option>
                        <option value="voluntario" {{ old('tipo_interacao') == 'voluntario' ? 'selected' : '' }}>Voluntário</option>
                        <option value="apoio" {{ old('tipo_interacao') == 'apoio' ? 'selected' : '' }}>Apoio</option>
                        <option value="participacao" {{ old('tipo_interacao') == 'participacao' ? 'selected' : '' }}>Participação</option>
                        <option value="doacao" {{ old('tipo_interacao') == 'doacao' ? 'selected' : '' }}>Doação</option>
                        <option value="evento" {{ old('tipo_interacao') == 'evento' ? 'selected' : '' }}>Evento</option>
                    </x-select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-input label="Data da Interação" name="data_interacao" type="date" :value="old('data_interacao', now()->format('Y-m-d'))" required />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Tempo de Resposta (minutos)" name="tempo_resposta_minutos" type="number" :value="old('tempo_resposta_minutos')" min="0" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-textarea label="Conteúdo" name="conteudo"  rows="4" :value="old('conteudo')" placeholder="Conteúdo da interação, comentário, mensagem..."/>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-textarea label="Devolutiva" name="devolutiva"  rows="3" :value="old('devolutiva')" placeholder="Resposta, feedback ou devolutiva da interação..."/>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <x-button type="submit" variant="primary">
                    <i class="fas fa-save"></i> Salvar Engajamento
                </x-button>
                <x-button href="{{ route('engajamentos.index') }}" variant="secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </x-button>
            </div>
        </form>
    </x-card>

    <x-card title="Dicas para Registrar Engajamentos" icon="lightbulb" class="mt-6">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <h6 class="mb-3 font-semibold text-alert-primary">O que incluir:</h6>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-start gap-2"><i class="fas fa-check mt-0.5 text-green-600"></i>Descrição detalhada das atividades</li>
                    <li class="flex items-start gap-2"><i class="fas fa-check mt-0.5 text-green-600"></i>Impacto gerado na comunidade</li>
                    <li class="flex items-start gap-2"><i class="fas fa-check mt-0.5 text-green-600"></i>Número de pessoas beneficiadas</li>
                    <li class="flex items-start gap-2"><i class="fas fa-check mt-0.5 text-green-600"></i>Feedback dos participantes</li>
                    <li class="flex items-start gap-2"><i class="fas fa-check mt-0.5 text-green-600"></i>Fotos ou evidências (se aplicável)</li>
                </ul>
            </div>
            <div>
                <h6 class="mb-3 font-semibold text-cyan-600">Pontuação Sugerida:</h6>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-start gap-2"><i class="fas fa-star mt-0.5 text-amber-500"></i><strong>0-25:</strong> Participação básica</li>
                    <li class="flex items-start gap-2"><i class="fas fa-star mt-0.5 text-amber-500"></i><strong>26-50:</strong> Envolvimento moderado</li>
                    <li class="flex items-start gap-2"><i class="fas fa-star mt-0.5 text-amber-500"></i><strong>51-75:</strong> Participação ativa</li>
                    <li class="flex items-start gap-2"><i class="fas fa-star mt-0.5 text-amber-500"></i><strong>76-100:</strong> Liderança/impacto alto</li>
                </ul>
            </div>
        </div>
    </x-card>
</div>
@endsection
