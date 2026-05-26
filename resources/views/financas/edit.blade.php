@extends('layouts.app')

@section('title', 'Editar Transação - Finanças')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Editar Transação" icon="edit">
        <form action="{{ route('financas.update', 1) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-select label="Tipo" name="tipo"  required>
                    <option value="">Selecione o tipo</option>
                    <option value="receita" {{ old('tipo', $tipo ?? 'receita') == 'receita' ? 'selected' : '' }}>Receita</option>
                    <option value="despesa" {{ old('tipo', $tipo ?? 'receita') == 'despesa' ? 'selected' : '' }}>Despesa</option>
                </x-select>

                <x-select label="Categoria" name="categoria"  required>
                    <option value="">Selecione a categoria</option>
                    <option value="campanha" {{ old('categoria', $categoria ?? 'campanha') == 'campanha' ? 'selected' : '' }}>Campanha</option>
                    <option value="eventos" {{ old('categoria', $categoria ?? 'campanha') == 'eventos' ? 'selected' : '' }}>Eventos</option>
                    <option value="material" {{ old('categoria', $categoria ?? 'campanha') == 'material' ? 'selected' : '' }}>Material</option>
                    <option value="transporte" {{ old('categoria', $categoria ?? 'campanha') == 'transporte' ? 'selected' : '' }}>Transporte</option>
                    <option value="alimentacao" {{ old('categoria', $categoria ?? 'campanha') == 'alimentacao' ? 'selected' : '' }}>Alimentação</option>
                    <option value="outros" {{ old('categoria', $categoria ?? 'campanha') == 'outros' ? 'selected' : '' }}>Outros</option>
                </x-select>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-input label="Valor" name="valor" type="number" step="0.01" :value="old('valor', $valor ?? 0)" required />
                <x-input label="Data" name="data" type="date" :value="old('data', $data ?? date('Y-m-d'))" required />
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="md:col-span-8">
                    <x-input label="Descrição" name="descricao" :value="old('descricao', $descricao ?? 'Descrição da transação')" required />
                </div>
                <div class="md:col-span-4">
                    <x-select label="Forma de Pagamento" name="forma_pagamento" >
                        <option value="dinheiro" {{ old('forma_pagamento', $forma_pagamento ?? 'dinheiro') == 'dinheiro' ? 'selected' : '' }}>Dinheiro</option>
                        <option value="pix" {{ old('forma_pagamento', $forma_pagamento ?? 'dinheiro') == 'pix' ? 'selected' : '' }}>PIX</option>
                        <option value="cartao" {{ old('forma_pagamento', $forma_pagamento ?? 'dinheiro') == 'cartao' ? 'selected' : '' }}>Cartão</option>
                        <option value="transferencia" {{ old('forma_pagamento', $forma_pagamento ?? 'dinheiro') == 'transferencia' ? 'selected' : '' }}>Transferência</option>
                        <option value="cheque" {{ old('forma_pagamento', $forma_pagamento ?? 'dinheiro') == 'cheque' ? 'selected' : '' }}>Cheque</option>
                    </x-select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                <div class="col-span-12">
                    <x-textarea label="Observações" name="observacoes"  rows="3" :value="old('observacoes', $observacoes ?? '')"/>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <x-button type="submit" variant="primary">
                    <i class="fas fa-save"></i> Atualizar Transação
                </x-button>
                <x-button href="{{ route('financas.show', 1) }}" variant="secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
