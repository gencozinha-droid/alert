@extends('layouts.app')

@section('title', 'Nova Transação - Finanças')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Nova Transação" icon="plus">
        <form action="{{ route('financas.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-select label="Tipo" name="tipo"  required>
                    <option value="">Selecione o tipo</option>
                    <option value="receita" {{ old('tipo') == 'receita' ? 'selected' : '' }}>Receita</option>
                    <option value="despesa" {{ old('tipo') == 'despesa' ? 'selected' : '' }}>Despesa</option>
                </x-select>

                <x-select label="Categoria" name="categoria"  required>
                    <option value="">Selecione a categoria</option>
                    <option value="campanha" {{ old('categoria') == 'campanha' ? 'selected' : '' }}>Campanha</option>
                    <option value="eventos" {{ old('categoria') == 'eventos' ? 'selected' : '' }}>Eventos</option>
                    <option value="material" {{ old('categoria') == 'material' ? 'selected' : '' }}>Material</option>
                    <option value="transporte" {{ old('categoria') == 'transporte' ? 'selected' : '' }}>Transporte</option>
                    <option value="alimentacao" {{ old('categoria') == 'alimentacao' ? 'selected' : '' }}>Alimentação</option>
                    <option value="outros" {{ old('categoria') == 'outros' ? 'selected' : '' }}>Outros</option>
                </x-select>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-input label="Valor" name="valor" type="number" step="0.01" :value="old('valor')" required />
                <x-input label="Data" name="data" type="date" :value="old('data', date('Y-m-d'))" required />
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-8">
                    <x-input label="Descrição" name="descricao" :value="old('descricao')" required />
                </div>
                <div class="md:col-span-4">
                    <x-select label="Forma de Pagamento" name="forma_pagamento" >
                        <option value="dinheiro" {{ old('forma_pagamento') == 'dinheiro' ? 'selected' : '' }}>Dinheiro</option>
                        <option value="pix" {{ old('forma_pagamento') == 'pix' ? 'selected' : '' }}>PIX</option>
                        <option value="cartao" {{ old('forma_pagamento') == 'cartao' ? 'selected' : '' }}>Cartão</option>
                        <option value="transferencia" {{ old('forma_pagamento') == 'transferencia' ? 'selected' : '' }}>Transferência</option>
                        <option value="cheque" {{ old('forma_pagamento') == 'cheque' ? 'selected' : '' }}>Cheque</option>
                    </x-select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-textarea label="Observações" name="observacoes"  rows="3" :value="old('observacoes')"/>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <x-button type="submit" variant="primary">
                    <i class="fas fa-save"></i> Salvar Transação
                </x-button>
                <x-button href="{{ route('financas.index') }}" variant="secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
