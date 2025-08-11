@extends('layouts.app')

@section('title', 'Nova Transação - Finanças')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-plus"></i>
                        Nova Transação
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('financas.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tipo">Tipo *</label>
                                    <select name="tipo" id="tipo" class="form-control @error('tipo') is-invalid @enderror" required>
                                        <option value="">Selecione o tipo</option>
                                        <option value="receita" {{ old('tipo') == 'receita' ? 'selected' : '' }}>Receita</option>
                                        <option value="despesa" {{ old('tipo') == 'despesa' ? 'selected' : '' }}>Despesa</option>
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
                                        <option value="campanha" {{ old('categoria') == 'campanha' ? 'selected' : '' }}>Campanha</option>
                                        <option value="eventos" {{ old('categoria') == 'eventos' ? 'selected' : '' }}>Eventos</option>
                                        <option value="material" {{ old('categoria') == 'material' ? 'selected' : '' }}>Material</option>
                                        <option value="transporte" {{ old('categoria') == 'transporte' ? 'selected' : '' }}>Transporte</option>
                                        <option value="alimentacao" {{ old('categoria') == 'alimentacao' ? 'selected' : '' }}>Alimentação</option>
                                        <option value="outros" {{ old('categoria') == 'outros' ? 'selected' : '' }}>Outros</option>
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
                                           value="{{ old('valor') }}" required>
                                    @error('valor')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="data">Data *</label>
                                    <input type="date" name="data" id="data" class="form-control @error('data') is-invalid @enderror" 
                                           value="{{ old('data', date('Y-m-d')) }}" required>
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
                                           value="{{ old('descricao') }}" required>
                                    @error('descricao')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="forma_pagamento">Forma de Pagamento</label>
                                    <select name="forma_pagamento" id="forma_pagamento" class="form-control">
                                        <option value="dinheiro" {{ old('forma_pagamento') == 'dinheiro' ? 'selected' : '' }}>Dinheiro</option>
                                        <option value="pix" {{ old('forma_pagamento') == 'pix' ? 'selected' : '' }}>PIX</option>
                                        <option value="cartao" {{ old('forma_pagamento') == 'cartao' ? 'selected' : '' }}>Cartão</option>
                                        <option value="transferencia" {{ old('forma_pagamento') == 'transferencia' ? 'selected' : '' }}>Transferência</option>
                                        <option value="cheque" {{ old('forma_pagamento') == 'cheque' ? 'selected' : '' }}>Cheque</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="observacoes">Observações</label>
                            <textarea name="observacoes" id="observacoes" rows="3" class="form-control @error('observacoes') is-invalid @enderror">{{ old('observacoes') }}</textarea>
                            @error('observacoes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Salvar Transação
                            </button>
                            <a href="{{ route('financas.index') }}" class="btn btn-secondary">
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