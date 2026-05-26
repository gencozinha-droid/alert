@extends('layouts.app')

@section('title', 'Editar Membro da Equipe')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-user-edit text-alert-primary"></i>
                Editar Membro da Equipe
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('equipe-gabinete.index') }}" variant="secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
        </x-slot:actions>

        <form action="{{ route('equipe-gabinete.update', $membro) }}" method="POST">
            @csrf
            @method('PUT')

            <p class="mb-3 text-sm font-medium text-gray-500">Informações Pessoais</p>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-textarea label="Nome Completo" name="nome" :value="old('nome', $membro->nome)" required />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Telefone" name="telefone" type="tel" :value="old('telefone', $membro->telefone)" required x-mask-telefone />
                </div>
                <div class="md:col-span-6">
                    <x-input label="E-mail" name="email" type="email" :value="old('email', $membro->email)" />
                </div>
                <div class="md:col-span-6">
                    <x-input label="CPF" name="cpf" :value="old('cpf', $membro->cpf)" placeholder="000.000.000-00" x-mask-cpf />
                </div>
            </div>

            <p class="mb-3 mt-4 text-sm font-medium text-gray-500">Informações Profissionais</p>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-select label="Função" name="funcao" required>
                        <option value="">Selecione uma função</option>
                        <option value="assessor" {{ old('funcao', $membro->funcao) == 'assessor' ? 'selected' : '' }}>Assessor</option>
                        <option value="coordenador" {{ old('funcao', $membro->funcao) == 'coordenador' ? 'selected' : '' }}>Coordenador</option>
                        <option value="assistente" {{ old('funcao', $membro->funcao) == 'assistente' ? 'selected' : '' }}>Assistente</option>
                        <option value="estagiario" {{ old('funcao', $membro->funcao) == 'estagiario' ? 'selected' : '' }}>Estagiário</option>
                        <option value="secretario" {{ old('funcao', $membro->funcao) == 'secretario' ? 'selected' : '' }}>Secretário</option>
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-input label="Data de Admissão" name="data_admissao" type="date" :value="old('data_admissao', $membro->data_admissao?->format('Y-m-d'))" required />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Salário (R$)" name="salario" type="number" step="0.01" :value="old('salario', $membro->salario)" required />
                </div>
                <div class="md:col-span-6">
                    <x-select label="Regime de Contratação" name="regime_contratacao">
                        <option value="">Selecione o regime</option>
                        <option value="clt" {{ old('regime_contratacao', $membro->regime_contratacao) == 'clt' ? 'selected' : '' }}>CLT</option>
                        <option value="estatutario" {{ old('regime_contratacao', $membro->regime_contratacao) == 'estatutario' ? 'selected' : '' }}>Estatutário</option>
                        <option value="temporario" {{ old('regime_contratacao', $membro->regime_contratacao) == 'temporario' ? 'selected' : '' }}>Temporário</option>
                        <option value="comissionado" {{ old('regime_contratacao', $membro->regime_contratacao) == 'comissionado' ? 'selected' : '' }}>Comissionado</option>
                    </x-select>
                </div>
            </div>

            <p class="mb-3 mt-4 text-sm font-medium text-gray-500">Informações Adicionais</p>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-textarea label="Endereço" name="endereco" rows="3" :value="old('endereco', $membro->endereco)" />
                </div>
                <div class="md:col-span-6">
                    <x-textarea label="Observações" name="observacoes" rows="3" :value="old('observacoes', $membro->observacoes)" />
                </div>
                <div class="md:col-span-4">
                    <x-input label="Facebook" name="facebook" type="url" :value="old('facebook', $membro->facebook)" placeholder="https://facebook.com/usuario" />
                </div>
                <div class="md:col-span-4">
                    <x-input label="Instagram" name="instagram" type="url" :value="old('instagram', $membro->instagram)" placeholder="https://instagram.com/usuario" />
                </div>
                <div class="md:col-span-4">
                    <x-input label="Indicado por" name="indicado_por" :value="old('indicado_por', $membro->indicado_por)" />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Membro ativo na equipe" name="ativo" type="checkbox" :value="old('ativo', $membro->ativo)" />
                </div>
            </div>

            <div class="mt-6 flex flex-wrap justify-end gap-2">
                <x-button href="{{ route('equipe-gabinete.show', $membro) }}" variant="secondary">Cancelar</x-button>
                <x-button type="submit" variant="primary"><i class="fas fa-save"></i> Salvar Alterações</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
