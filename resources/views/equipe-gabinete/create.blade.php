@extends('layouts.app')

@section('title', 'Novo Membro da Equipe')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-user-plus text-alert-primary"></i>
                Novo Membro da Equipe
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('equipe-gabinete.index') }}" variant="secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
        </x-slot:actions>

        <form action="{{ route('equipe-gabinete.store') }}" method="POST">
            @csrf

            <p class="mb-3 text-sm font-medium text-gray-500">Informações Pessoais</p>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-input label="Nome Completo" name="nome" :value="old('nome')" required />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Telefone" name="telefone" type="tel" :value="old('telefone')" required x-mask-telefone />
                </div>
                <div class="md:col-span-6">
                    <x-input label="E-mail" name="email" type="email" :value="old('email')" />
                </div>
                <div class="md:col-span-6">
                    <x-input label="CPF" name="cpf" :value="old('cpf')" placeholder="000.000.000-00" x-mask-cpf />
                </div>
            </div>

            <p class="mb-3 mt-4 text-sm font-medium text-gray-500">Informações Profissionais</p>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-select label="Função" name="funcao"  required>
                        <option value="">Selecione uma função</option>
                        <option value="assessor" {{ old('funcao') == 'assessor' ? 'selected' : '' }}>Assessor</option>
                        <option value="coordenador" {{ old('funcao') == 'coordenador' ? 'selected' : '' }}>Coordenador</option>
                        <option value="assistente" {{ old('funcao') == 'assistente' ? 'selected' : '' }}>Assistente</option>
                        <option value="estagiario" {{ old('funcao') == 'estagiario' ? 'selected' : '' }}>Estagiário</option>
                        <option value="secretario" {{ old('funcao') == 'secretario' ? 'selected' : '' }}>Secretário</option>
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-input label="Data de Admissão" name="data_admissao" type="date" :value="old('data_admissao')" required />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Salário (R$)" name="salario" type="number" step="0.01" :value="old('salario')" required />
                </div>
                <div class="md:col-span-6">
                    <x-select label="Regime de Contratação" name="regime_contratacao" >
                        <option value="">Selecione o regime</option>
                        <option value="clt" {{ old('regime_contratacao') == 'clt' ? 'selected' : '' }}>CLT</option>
                        <option value="estatutario" {{ old('regime_contratacao') == 'estatutario' ? 'selected' : '' }}>Estatutário</option>
                        <option value="temporario" {{ old('regime_contratacao') == 'temporario' ? 'selected' : '' }}>Temporário</option>
                        <option value="comissionado" {{ old('regime_contratacao') == 'comissionado' ? 'selected' : '' }}>Comissionado</option>
                    </x-select>
                </div>
            </div>

            <p class="mb-3 mt-4 text-sm font-medium text-gray-500">Informações Adicionais</p>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-textarea label="Endereço" name="endereco"  rows="3" :value="old('endereco')"/>
                </div>
                <div class="md:col-span-6">
                    <x-textarea label="Observações" name="observacoes"  rows="3" :value="old('observacoes')"/>
                </div>
                <div class="md:col-span-4">
                    <x-input label="Facebook" name="facebook" type="url" :value="old('facebook')" placeholder="https://facebook.com/usuario" />
                </div>
                <div class="md:col-span-4">
                    <x-input label="Instagram" name="instagram" type="url" :value="old('instagram')" placeholder="https://instagram.com/usuario" />
                </div>
                <div class="md:col-span-4">
                    <x-input label="Indicado por" name="indicado_por" :value="old('indicado_por')" />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Membro ativo na equipe" name="ativo" type="checkbox" :value="old('ativo', true)" />
                </div>
            </div>

            <div class="mt-6 flex flex-wrap justify-end gap-2">
                <x-button href="{{ route('equipe-gabinete.index') }}" variant="secondary">Cancelar</x-button>
                <x-button type="submit" variant="primary"><i class="fas fa-save"></i> Salvar Membro</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
