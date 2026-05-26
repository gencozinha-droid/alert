@extends('layouts.app')

@section('title', 'Editar Reclamação - ALERT')
@section('page-title', 'Editar Reclamação')

@section('content')
<div
    class="mx-auto max-w-7xl p-4"
    x-data="{
        pontuacao: {{ (int) old('pontuacao', $reclamacao->pontuacao) }},
        clampPontuacao() {
            if (this.pontuacao < 0) this.pontuacao = 0;
            if (this.pontuacao > 100) this.pontuacao = 100;
        },
        get pontuacaoFeedback() {
            const valor = parseInt(this.pontuacao) || 0;
            if (valor >= 76) return { icon: 'exclamation-triangle text-red-600', text: 'Problema Crítico' };
            if (valor >= 51) return { icon: 'exclamation-triangle text-amber-500', text: 'Problema Importante' };
            if (valor >= 26) return { icon: 'info-circle text-cyan-600', text: 'Problema Moderado' };
            return { icon: 'check-circle text-green-600', text: 'Problema Menor' };
        },
    }"
>
    <x-card title="Editar Reclamação: {{ $reclamacao->titulo }}" icon="edit">
        <form action="{{ route('reclamacoes.update', $reclamacao) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-8">
                    <x-textarea label="Título da Reclamação" name="titulo" :value="old('titulo', $reclamacao->titulo)" placeholder="Descreva brevemente o problema..." required />
                </div>
                <div class="md:col-span-4">
                    <x-select label="Apoiador" name="apoiador_id"  required>
                        <option value="">Selecione um apoiador...</option>
                        @foreach($apoiadores as $apoiador)
                            <option value="{{ $apoiador->id }}" {{ old('apoiador_id', $reclamacao->apoiador_id) == $apoiador->id ? 'selected' : '' }}>
                                {{ $apoiador->nome }} - {{ $apoiador->cidade ?: 'Cidade não informada' }}
                            </option>
                        @endforeach
                    </x-select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-4">
                    <x-select label="Categoria" name="categoria"  required>
                        <option value="">Selecione a categoria...</option>
                        <option value="infraestrutura" {{ old('categoria', $reclamacao->categoria) == 'infraestrutura' ? 'selected' : '' }}>Infraestrutura</option>
                        <option value="saude" {{ old('categoria', $reclamacao->categoria) == 'saude' ? 'selected' : '' }}>Saúde</option>
                        <option value="educacao" {{ old('categoria', $reclamacao->categoria) == 'educacao' ? 'selected' : '' }}>Educação</option>
                        <option value="seguranca" {{ old('categoria', $reclamacao->categoria) == 'seguranca' ? 'selected' : '' }}>Segurança</option>
                        <option value="transporte" {{ old('categoria', $reclamacao->categoria) == 'transporte' ? 'selected' : '' }}>Transporte</option>
                        <option value="meio_ambiente" {{ old('categoria', $reclamacao->categoria) == 'meio_ambiente' ? 'selected' : '' }}>Meio Ambiente</option>
                        <option value="outros" {{ old('categoria', $reclamacao->categoria) == 'outros' ? 'selected' : '' }}>Outros</option>
                    </x-select>
                </div>
                <div class="md:col-span-4">
                    <x-select label="Status" name="status"  required>
                        <option value="">Selecione o status...</option>
                        <option value="pendente" {{ old('status', $reclamacao->status) == 'pendente' ? 'selected' : '' }}>Pendente</option>
                        <option value="em_andamento" {{ old('status', $reclamacao->status) == 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                        <option value="resolvido" {{ old('status', $reclamacao->status) == 'resolvido' ? 'selected' : '' }}>Resolvido</option>
                        <option value="cancelado" {{ old('status', $reclamacao->status) == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                    </x-select>
                </div>
                <div class="md:col-span-4">
                    <x-select label="Prioridade" name="prioridade"  required>
                        <option value="">Selecione a prioridade...</option>
                        <option value="baixa" {{ old('prioridade', $reclamacao->prioridade) == 'baixa' ? 'selected' : '' }}>Baixa</option>
                        <option value="media" {{ old('prioridade', $reclamacao->prioridade) == 'media' ? 'selected' : '' }}>Média</option>
                        <option value="alta" {{ old('prioridade', $reclamacao->prioridade) == 'alta' ? 'selected' : '' }}>Alta</option>
                        <option value="urgente" {{ old('prioridade', $reclamacao->prioridade) == 'urgente' ? 'selected' : '' }}>Urgente</option>
                    </x-select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-input label="Descrição Detalhada" name="descricao" rows="5" :value="old('descricao', $reclamacao->descricao)" required/>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-textarea label="Local da Ocorrência" name="local" :value="old('local', $reclamacao->local)" />
                </div>
                <div class="md:col-span-6">
                    <label for="pontuacao" class="mb-1 block text-sm font-medium text-gray-700">Pontuação (0-100)</label>
                    <input
                        type="number"
                        name="pontuacao"
                        id="pontuacao"
                        x-model.number="pontuacao"
                        @input="clampPontuacao()"
                        min="0"
                        max="100"
                        class="w-full rounded border border-gray-300 p-2 text-sm shadow-sm focus:border-alert-primary focus:outline-none focus:ring-2 focus:ring-alert-primary/20"
                    >
                    <p class="mt-1 text-sm text-gray-600" x-show="pontuacao !== ''" x-cloak>
                        <i class="fas" :class="pontuacaoFeedback.icon"></i>
                        <span x-text="pontuacaoFeedback.text"></span>
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-input label="Observações" name="observacoes" rows="3" :value="old('observacoes', $reclamacao->observacoes)"/>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
                <x-button href="{{ route('reclamacoes.show', $reclamacao) }}" variant="secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </x-button>
                <x-button type="submit" variant="primary">
                    <i class="fas fa-save"></i> Atualizar Reclamação
                </x-button>
            </div>
        </form>
    </x-card>

    <x-card title="Informações do Registro" icon="history" class="mt-6">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
            <div class="md:col-span-6">
                <dl class="space-y-2 text-sm">
                    <div class="flex gap-4">
                        <dt class="font-semibold text-gray-700">Criado em:</dt>
                        <dd class="text-gray-600">{{ $reclamacao->created_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div class="flex gap-4">
                        <dt class="font-semibold text-gray-700">Última atualização:</dt>
                        <dd class="text-gray-600">{{ $reclamacao->updated_at->format('d/m/Y H:i') }}</dd>
                    </div>
                </dl>
            </div>
            <div class="md:col-span-6">
                <x-alert variant="info">
                    <i class="fas fa-info-circle"></i>
                    <strong>Dica:</strong> Mantenha as informações atualizadas para um melhor acompanhamento da reclamação.
                </x-alert>
            </div>
        </div>
    </x-card>
</div>
@endsection
