@extends('layouts.app')

@section('title', 'Editar Transação - Finanças')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit"></i>
                        Editar Transação
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('financas.update', 1) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tipo">Tipo *</label>
                                    <select name="tipo" id="tipo" class="form-control @error('tipo') is-invalid @enderror" required>
                                        <option value="">Selecione o tipo</option>
                                        <option value="receita" {{ old('tipo', $tipo ?? 'receita') == 'receita' ? 'selected' : '' }}>Receita</option>
                                        <option value="despesa" {{ old('tipo', $tipo ?? 'receita') == 'despesa' ? 'selected' : '' }}>Despesa</option>
                                    </select>
                                    @error('tipo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="categoria">Categoria *</label>
                                    <select name="categoria" id="categoria" class="form-control @error('categoria') is-invalid @enderror" required>
                                        <option value="">Selecione a categoria</option>
                                        <option value="campanha" {{ old('categoria', $categoria ?? 'campanha') == 'campanha' ? 'selected' : '' }}>Campanha</option>
                                        <option value="eventos" {{ old('categoria', $categoria ?? 'campanha') == 'eventos' ? 'selected' : '' }}>Eventos</option>
                                        <option value="material" {{ old('categoria', $categoria ?? 'campanha') == 'material' ? 'selected' : '' }}>Material</option>
                                        <option value="transporte" {{ old('categoria', $categoria ?? 'campanha') == 'transporte' ? 'selected' : '' }}>Transporte</option>
                                        <option value="alimentacao" {{ old('categoria', $categoria ?? 'campanha') == 'alimentacao' ? 'selected' : '' }}>Alimentação</option>
                                        <option value="outros" {{ old('categoria', $categoria ?? 'campanha') == 'outros' ? 'selected' : '' }}>Outros</option>
                                    </select>
                                    @error('categoria')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="valor">Valor *</label>
                                    <input type="number" step="0.01" name="valor" id="valor" class="form-control @error('valor') is-invalid @enderror" 
                                           value="{{ old('valor', $valor ?? 0) }}" required>
                                    @error('valor')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="data">Data *</label>
                                    <input type="date" name="data" id="data" class="form-control @error('data') is-invalid @enderror" 
                                           value="{{ old('data', $data ?? date('Y-m-d')) }}" required>
                                    @error('data')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="descricao">Descrição *</label>
                                    <input type="text" name="descricao" id="descricao" class="form-control @error('descricao') is-invalid @enderror" 
                                           value="{{ old('descricao', $descricao ?? 'Descrição da transação') }}" required>
                                    @error('descricao')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="forma_pagamento">Forma de Pagamento</label>
                                    <select name="forma_pagamento" id="forma_pagamento" class="form-control">
                                        <option value="dinheiro" {{ old('forma_pagamento', $forma_pagamento ?? 'dinheiro') == 'dinheiro' ? 'selected' : '' }}>Dinheiro</option>
                                        <option value="pix" {{ old('forma_pagamento', $forma_pagamento ?? 'dinheiro') == 'pix' ? 'selected' : '' }}>PIX</option>
                                        <option value="cartao" {{ old('forma_pagamento', $forma_pagamento ?? 'dinheiro') == 'cartao' ? 'selected' : '' }}>Cartão</option>
                                        <option value="transferencia" {{ old('forma_pagamento', $forma_pagamento ?? 'dinheiro') == 'transferencia' ? 'selected' : '' }}>Transferência</option>
                                        <option value="cheque" {{ old('forma_pagamento', $forma_pagamento ?? 'dinheiro') == 'cheque' ? 'selected' : '' }}>Cheque</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="observacoes">Observações</label>
                            <textarea name="observacoes" id="observacoes" rows="3" class="form-control @error('observacoes') is-invalid @enderror">{{ old('observacoes', $observacoes ?? '') }}</textarea>
                            @error('observacoes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Atualizar Transação
                            </button>
                            <a href="{{ route('financas.show', 1) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Voltar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 