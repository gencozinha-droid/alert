@extends('layouts.app')

@section('title', 'Novo Projeto de Lei - ALERT')
@section('page-title', 'Novo Projeto de Lei')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-plus me-2"></i>
                    Novo Projeto de Lei
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('projetos-lei.store') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título do Projeto *</label>
                        <input type="text" class="form-control @error('titulo') is-invalid @enderror" 
                               id="titulo" name="titulo" value="{{ old('titulo') }}" required>
                        @error('titulo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição</label>
                        <textarea class="form-control @error('descricao') is-invalid @enderror" 
                                  id="descricao" name="descricao" rows="4">{{ old('descricao') }}</textarea>
                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('projetos-lei.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Voltar
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Salvar Projeto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 