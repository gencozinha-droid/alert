@extends('layouts.app')

@section('title', 'Editar Entidade')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <div>
                <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                    <i class="fas fa-edit text-alert-primary"></i>
                    Editar Entidade
                </h3>
                <p class="mt-1 text-sm text-gray-500">{{ $entidade->nome }}</p>
            </div>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('entidades.show', $entidade) }}" variant="info"><i class="fas fa-eye"></i> Ver Detalhes</x-button>
            <x-button href="{{ route('entidades.index') }}" variant="secondary"><i class="fas fa-arrow-left"></i> Voltar</x-button>
        </x-slot:actions>

        <form action="{{ route('entidades.update', $entidade) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-6">
                    <x-input label="Nome da Entidade" name="nome" :value="old('nome', $entidade->nome)" required />
                </div>
                <div class="md:col-span-6">
                    <x-select label="Tipo" name="tipo"  required>
                        <option value="">Selecione o tipo</option>
                        @foreach($tipos as $key => $tipo)
                            <option value="{{ $key }}" {{ old('tipo', $entidade->tipo) == $key ? 'selected' : '' }}>{{ $tipo }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-input label="CNPJ" name="cnpj" :value="old('cnpj', $entidade->cnpj)" />
                </div>
                <div class="md:col-span-6">
                    <x-select label="Área de Atuação" name="area_atuacao" >
                        <option value="">Selecione a área</option>
                        @foreach($areas as $key => $area)
                            <option value="{{ $key }}" {{ old('area_atuacao', $entidade->area_atuacao) == $key ? 'selected' : '' }}>{{ $area }}</option>
                        @endforeach
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-input label="Endereço" name="endereco" :value="old('endereco', $entidade->endereco)" required />
                </div>
                <div class="md:col-span-3">
                    <x-input label="Bairro" name="bairro" :value="old('bairro', $entidade->bairro)" required />
                </div>
                <div class="md:col-span-3">
                    <x-input label="CEP" name="cep" :value="old('cep', $entidade->cep)" required />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Cidade" name="cidade" :value="old('cidade', $entidade->cidade)" required />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Estado" name="estado" :value="old('estado', $entidade->estado)" required />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Telefone" name="telefone" :value="old('telefone', $entidade->telefone)" />
                </div>
                <div class="md:col-span-6">
                    <x-input label="E-mail" name="email" type="email" :value="old('email', $entidade->email)" />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Website" name="website" type="url" :value="old('website', $entidade->website)" />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Nome do Responsável" name="responsavel_nome" :value="old('responsavel_nome', $entidade->responsavel_nome)" />
                </div>
                <div class="md:col-span-6">
                    <x-input label="Cargo" name="responsavel_cargo" :value="old('responsavel_cargo', $entidade->responsavel_cargo)" />
                </div>
                <div class="md:col-span-6">
                    <x-select label="Status" name="status"  required>
                        <option value="ativo" {{ old('status', $entidade->status) == 'ativo' ? 'selected' : '' }}>Ativo</option>
                        <option value="inativo" {{ old('status', $entidade->status) == 'inativo' ? 'selected' : '' }}>Inativo</option>
                        <option value="pendente" {{ old('status', $entidade->status) == 'pendente' ? 'selected' : '' }}>Pendente</option>
                    </x-select>
                </div>
                <div class="md:col-span-6">
                    <x-input label="Parceiro Estratégico" name="parceiro_strategico" type="checkbox" :value="old('parceiro_strategico', $entidade->parceiro_strategico)" />
                </div>
            </div>

            <div class="mt-6 flex flex-wrap justify-end gap-2">
                <x-button href="{{ route('entidades.show', $entidade) }}" variant="secondary"><i class="fas fa-times"></i> Cancelar</x-button>
                <x-button type="submit" variant="primary"><i class="fas fa-save"></i> Atualizar Entidade</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
