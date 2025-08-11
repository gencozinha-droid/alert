@extends('layouts.app')

@section('title', 'Novo Bairro')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-plus"></i>
                        Novo Bairro
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('bairros.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nome">Nome do Bairro *</label>
                                    <input type="text" name="nome" id="nome" 
                                           class="form-control @error('nome') is-invalid @enderror" 
                                           value="{{ old('nome') }}" required>
                                    @error('nome')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="distrito_id">Distrito *</label>
                                    <select name="distrito_id" id="distrito_id" 
                                            class="form-control @error('distrito_id') is-invalid @enderror" required>
                                        <option value="">Selecione um distrito</option>
                                        @foreach(\App\Models\Distrito::orderBy('nome')->get() as $distrito)
                                            <option value="{{ $distrito->id }}" {{ old('distrito_id') == $distrito->id ? 'selected' : '' }}>
                                                {{ $distrito->nome }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('distrito_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="descricao">Descrição</label>
                                    <textarea name="descricao" id="descricao" rows="3" 
                                              class="form-control @error('descricao') is-invalid @enderror">{{ old('descricao') }}</textarea>
                                    @error('descricao')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" name="ativo" id="ativo" 
                                               class="custom-control-input" value="1" 
                                               {{ old('ativo', true) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="ativo">
                                            Ativo
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Salvar
                                    </button>
                                    <a href="{{ route('bairros.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Voltar
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 