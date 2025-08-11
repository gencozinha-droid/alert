@extends('layouts.app')

@section('title', 'Nova Entrega')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-plus"></i>
                        Nova Entrega
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('entregas.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="apoiador_id">Apoiador *</label>
                                    <select name="apoiador_id" id="apoiador_id" class="form-control @error('apoiador_id') is-invalid @enderror" required>
                                        <option value="">Selecione o apoiador</option>
                                        @foreach($apoiadores as $apoiador)
                                            <option value="{{ $apoiador->id }}" {{ old('apoiador_id') == $apoiador->id ? 'selected' : '' }}>
                                                {{ $apoiador->nome }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('apoiador_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tipo">Tipo *</label>
                                    <select name="tipo" id="tipo" class="form-control @error('tipo') is-invalid @enderror" required>
                                        <option value="">Selecione o tipo</option>
                                        @foreach($tipos as $key => $label)
                                            <option value="{{ $key }}" {{ old('tipo') == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('tipo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="titulo">Título *</label>
                                    <input type="text" name="titulo" id="titulo" class="form-control @error('titulo') is-invalid @enderror" 
                                           value="{{ old('titulo') }}" required>
                                    @error('titulo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="descricao">Descrição *</label>
                                    <textarea name="descricao" id="descricao" rows="3" class="form-control @error('descricao') is-invalid @enderror" required>{{ old('descricao') }}</textarea>
                                    @error('descricao')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="data_entrega">Data de Entrega *</label>
                                    <input type="date" name="data_entrega" id="data_entrega" class="form-control @error('data_entrega') is-invalid @enderror" 
                                           value="{{ old('data_entrega', date('Y-m-d')) }}" required>
                                    @error('data_entrega')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="local">Local *</label>
                                    <input type="text" name="local" id="local" class="form-control @error('local') is-invalid @enderror" 
                                           value="{{ old('local') }}" required>
                                    @error('local')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status *</label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                        @foreach($status as $key => $label)
                                            <option value="{{ $key }}" {{ old('status', 'pendente') == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="impacto">Impacto</label>
                                    <select name="impacto" id="impacto" class="form-control">
                                        <option value="">Selecione o impacto</option>
                                        <option value="baixo" {{ old('impacto') == 'baixo' ? 'selected' : '' }}>Baixo</option>
                                        <option value="medio" {{ old('impacto') == 'medio' ? 'selected' : '' }}>Médio</option>
                                        <option value="alto" {{ old('impacto') == 'alto' ? 'selected' : '' }}>Alto</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="observacoes">Observações</label>
                                    <textarea name="observacoes" id="observacoes" rows="3" class="form-control @error('observacoes') is-invalid @enderror">{{ old('observacoes') }}</textarea>
                                    @error('observacoes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Salvar Entrega
                            </button>
                            <a href="{{ route('entregas.index') }}" class="btn btn-secondary">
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