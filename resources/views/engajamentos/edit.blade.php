@extends('layouts.app')

@section('title', 'Editar Engajamento - ALERT')
@section('page-title', 'Editar Engajamento')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Editar Engajamento: {{ $engajamento->apoiador->nome }}" icon="edit">
        <form action="{{ route('engajamentos.update', $engajamento) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-select label="Apoiador" name="apoiador_id"  required>
                        <option value="">Selecione um apoiador...</option>
                        @foreach($apoiadores as $apoiador)
                            <option value="{{ $apoiador->id }}" {{ old('apoiador_id', $engajamento->apoiador_id) == $apoiador->id ? 'selected' : '' }}>
                                {{ $apoiador->nome }} - {{ $apoiador->cidade ?: 'Cidade não informada' }}
                            </option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-select label="Tipo de Interação" name="tipo_interacao"  required>
                        <option value="">Selecione o tipo...</option>
                        <option value="voluntario" {{ old('tipo_interacao', $engajamento->tipo_interacao) == 'voluntario' ? 'selected' : '' }}>Voluntário</option>
                        <option value="apoio" {{ old('tipo_interacao', $engajamento->tipo_interacao) == 'apoio' ? 'selected' : '' }}>Apoio</option>
                        <option value="participacao" {{ old('tipo_interacao', $engajamento->tipo_interacao) == 'participacao' ? 'selected' : '' }}>Participação</option>
                        <option value="doacao" {{ old('tipo_interacao', $engajamento->tipo_interacao) == 'doacao' ? 'selected' : '' }}>Doação</option>
                        <option value="evento" {{ old('tipo_interacao', $engajamento->tipo_interacao) == 'evento' ? 'selected' : '' }}>Evento</option>
                    </x-select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-textarea label="Data da Interação"
                        name="data_interacao"
                        type="date"
                        :value="old('data_interacao', $engajamento->data_interacao ? $engajamento->data_interacao->format('Y-m-d') : now()->format('Y-m-d'))"
                        required
                    />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Tempo de Resposta (minutos)" name="tempo_resposta_minutos" type="number" :value="old('tempo_resposta_minutos', $engajamento->tempo_resposta_minutos)" min="0" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-input label="Conteúdo" name="conteudo" rows="4" :value="old('conteudo', $engajamento->conteudo)" placeholder="Conteúdo da interação, comentário, mensagem..."/>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-textarea label="Devolutiva" name="devolutiva" rows="3" :value="old('devolutiva', $engajamento->devolutiva)" placeholder="Resposta, feedback ou devolutiva da interação..."/>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <x-button type="submit" variant="primary">
                    <i class="fas fa-save"></i> Atualizar Engajamento
                </x-button>
                <x-button href="{{ route('engajamentos.show', $engajamento) }}" variant="secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </x-button>
            </div>
        </form>
    </x-card>

    <x-card title="Informações do Registro" icon="history" class="mt-6">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <dl class="space-y-3 text-sm">
                <div class="flex gap-4">
                    <dt class="w-40 font-semibold text-gray-700">Criado em:</dt>
                    <dd class="text-gray-600">{{ $engajamento->created_at->format('d/m/Y H:i') }}</dd>
                </div>
                <div class="flex gap-4">
                    <dt class="w-40 font-semibold text-gray-700">Última atualização:</dt>
                    <dd class="text-gray-600">{{ $engajamento->updated_at->format('d/m/Y H:i') }}</dd>
                </div>
            </dl>
            <x-alert variant="info">
                <i class="fas fa-info-circle"></i>
                <strong>Dica:</strong> Mantenha as informações atualizadas para um melhor acompanhamento do engajamento.
            </x-alert>
        </div>
    </x-card>
</div>
@endsection
