@extends('layouts.app')

@section('title', 'Nova Reclamação - ALERT')
@section('page-title', 'Nova Reclamação')

@section('content')
<div
    class="mx-auto max-w-7xl p-4"
    x-data="{
        pontuacao: {{ (int) old('pontuacao', 50) }},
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
    <x-card title="Registrar Nova Reclamação" icon="exclamation-triangle">
        <form action="{{ route('reclamacoes.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-8">
                    <x-input label="Título da Reclamação" name="titulo" :value="old('titulo')" placeholder="Descreva brevemente o problema..." required />
                </div>
                <div class="md:col-span-4">
                    <x-select label="Apoiador" name="apoiador_id"  required>
                        <option value="">Selecione um apoiador...</option>
                        @foreach($apoiadores as $apoiador)
                            <option value="{{ $apoiador->id }}" {{ old('apoiador_id') == $apoiador->id ? 'selected' : '' }}>
                                {{ $apoiador->nome }} - {{ $apoiador->cidade ?: 'Cidade não informada' }}
                            </option>
                        @endforeach
                    </x-select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-select label="Categoria" name="categoria"  required>
                        <option value="">Selecione a categoria...</option>
                        <option value="infraestrutura" {{ old('categoria') == 'infraestrutura' ? 'selected' : '' }}>Infraestrutura</option>
                        <option value="saude" {{ old('categoria') == 'saude' ? 'selected' : '' }}>Saúde</option>
                        <option value="educacao" {{ old('categoria') == 'educacao' ? 'selected' : '' }}>Educação</option>
                        <option value="seguranca" {{ old('categoria') == 'seguranca' ? 'selected' : '' }}>Segurança</option>
                        <option value="transporte" {{ old('categoria') == 'transporte' ? 'selected' : '' }}>Transporte</option>
                        <option value="meio_ambiente" {{ old('categoria') == 'meio_ambiente' ? 'selected' : '' }}>Meio Ambiente</option>
                        <option value="outros" {{ old('categoria') == 'outros' ? 'selected' : '' }}>Outros</option>
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-select label="Prioridade" name="prioridade"  required>
                        <option value="">Selecione a prioridade...</option>
                        <option value="baixa" {{ old('prioridade') == 'baixa' ? 'selected' : '' }}>Baixa</option>
                        <option value="media" {{ old('prioridade') == 'media' ? 'selected' : '' }}>Média</option>
                        <option value="alta" {{ old('prioridade') == 'alta' ? 'selected' : '' }}>Alta</option>
                        <option value="urgente" {{ old('prioridade') == 'urgente' ? 'selected' : '' }}>Urgente</option>
                    </x-select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-textarea label="Descrição Detalhada" name="descricao"  rows="5" :value="old('descricao')" placeholder="Descreva detalhadamente o problema, localização, impacto na comunidade..." required/>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-input label="Local da Ocorrência" name="local" :value="old('local')" placeholder="Endereço, bairro, ponto de referência..." />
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
                    <x-textarea label="Observações" name="observacoes"  rows="3" :value="old('observacoes')" placeholder="Observações adicionais, sugestões, informações complementares..."/>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
                <x-button href="{{ route('reclamacoes.index') }}" variant="secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </x-button>
                <x-button type="submit" variant="primary">
                    <i class="fas fa-save"></i> Salvar Reclamação
                </x-button>
            </div>
        </form>
    </x-card>

    <x-card title="Dicas para Registrar Reclamações" icon="lightbulb" class="mt-6">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-12">
            <div class="md:col-span-6">
                <h6 class="mb-3 font-semibold text-alert-primary">O que incluir:</h6>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center gap-2"><i class="fas fa-check text-green-600"></i> Descrição clara e objetiva</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check text-green-600"></i> Localização precisa</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check text-green-600"></i> Impacto na comunidade</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check text-green-600"></i> Fotos ou evidências (se possível)</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check text-green-600"></i> Informações de contato</li>
                </ul>
            </div>
            <div class="md:col-span-6">
                <h6 class="mb-3 font-semibold text-cyan-700">Pontuação Sugerida:</h6>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li><i class="fas fa-star text-amber-500"></i> <strong>0-25:</strong> Problema menor</li>
                    <li><i class="fas fa-star text-amber-500"></i> <strong>26-50:</strong> Problema moderado</li>
                    <li><i class="fas fa-star text-amber-500"></i> <strong>51-75:</strong> Problema importante</li>
                    <li><i class="fas fa-star text-amber-500"></i> <strong>76-100:</strong> Problema crítico</li>
                </ul>
            </div>
        </div>
    </x-card>
</div>
@endsection
