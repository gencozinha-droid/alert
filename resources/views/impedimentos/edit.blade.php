@extends('layouts.app')

@section('title', 'Editar Impedimento - ALERT')
@section('page-title', 'Editar Impedimento')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-edit me-2"></i>
                    Editar Impedimento: {{ $impedimento->titulo }}
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('impedimentos.update', $impedimento->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="titulo" class="form-label">Título *</label>
                                <input type="text" class="form-control @error('titulo') is-invalid @enderror" 
                                       id="titulo" name="titulo" value="{{ old('titulo', $impedimento->titulo) }}" required>
                                @error('titulo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="apoiador_id" class="form-label">Apoiador *</label>
                                <select class="form-select @error('apoiador_id') is-invalid @enderror" 
                                        id="apoiador_id" name="apoiador_id" required>
                                    <option value="">Selecione o apoiador...</option>
                                    @foreach($apoiadores as $apoiador)
                                        <option value="{{ $apoiador->id }}" {{ old('apoiador_id', $impedimento->apoiador_id) == $apoiador->id ? 'selected' : '' }}>
                                            {{ $apoiador->nome }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('apoiador_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="tipo" class="form-label">Tipo *</label>
                                <select class="form-select @error('tipo') is-invalid @enderror" 
                                        id="tipo" name="tipo" required>
                                    <option value="">Selecione o tipo...</option>
                                    <option value="infraestrutura" {{ old('tipo', $impedimento->tipo) == 'infraestrutura' ? 'selected' : '' }}>Infraestrutura</option>
                                    <option value="licenciamento" {{ old('tipo', $impedimento->tipo) == 'licenciamento' ? 'selected' : '' }}>Licenciamento</option>
                                    <option value="recursos" {{ old('tipo', $impedimento->tipo) == 'recursos' ? 'selected' : '' }}>Recursos</option>
                                    <option value="outros" {{ old('tipo', $impedimento->tipo) == 'outros' ? 'selected' : '' }}>Outros</option>
                                </select>
                                @error('tipo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="prioridade" class="form-label">Prioridade *</label>
                                <select class="form-select @error('prioridade') is-invalid @enderror" 
                                        id="prioridade" name="prioridade" required>
                                    <option value="">Selecione a prioridade...</option>
                                    <option value="baixa" {{ old('prioridade', $impedimento->prioridade) == 'baixa' ? 'selected' : '' }}>Baixa</option>
                                    <option value="media" {{ old('prioridade', $impedimento->prioridade) == 'media' ? 'selected' : '' }}>Média</option>
                                    <option value="alta" {{ old('prioridade', $impedimento->prioridade) == 'alta' ? 'selected' : '' }}>Alta</option>
                                    <option value="urgente" {{ old('prioridade', $impedimento->prioridade) == 'urgente' ? 'selected' : '' }}>Urgente</option>
                                </select>
                                @error('prioridade')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status *</label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" name="status" required>
                                    <option value="">Selecione o status...</option>
                                    <option value="ativo" {{ old('status', $impedimento->status) == 'ativo' ? 'selected' : '' }}>Ativo</option>
                                    <option value="pendente" {{ old('status', $impedimento->status) == 'pendente' ? 'selected' : '' }}>Pendente</option>
                                    <option value="resolvido" {{ old('status', $impedimento->status) == 'resolvido' ? 'selected' : '' }}>Resolvido</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="data_inicio" class="form-label">Data de Início *</label>
                                <input type="date" class="form-control @error('data_inicio') is-invalid @enderror" 
                                       id="data_inicio" name="data_inicio" value="{{ old('data_inicio', $impedimento->data_inicio->format('Y-m-d')) }}" required>
                                @error('data_inicio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="data_prevista_resolucao" class="form-label">Data Prevista de Resolução</label>
                                <input type="date" class="form-control @error('data_prevista_resolucao') is-invalid @enderror" 
                                       id="data_prevista_resolucao" name="data_prevista_resolucao" 
                                       value="{{ old('data_prevista_resolucao', $impedimento->data_prevista_resolucao ? $impedimento->data_prevista_resolucao->format('Y-m-d') : '') }}">
                                @error('data_prevista_resolucao')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="impacto" class="form-label">Impacto *</label>
                                <select class="form-select @error('impacto') is-invalid @enderror" 
                                        id="impacto" name="impacto" required>
                                    <option value="">Selecione o impacto...</option>
                                    <option value="baixo" {{ old('impacto', $impedimento->impacto) == 'baixo' ? 'selected' : '' }}>Baixo</option>
                                    <option value="medio" {{ old('impacto', $impedimento->impacto) == 'medio' ? 'selected' : '' }}>Médio</option>
                                    <option value="alto" {{ old('impacto', $impedimento->impacto) == 'alto' ? 'selected' : '' }}>Alto</option>
                                    <option value="muito_alto" {{ old('impacto', $impedimento->impacto) == 'muito_alto' ? 'selected' : '' }}>Muito Alto</option>
                                </select>
                                @error('impacto')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição *</label>
                        <textarea class="form-control @error('descricao') is-invalid @enderror" 
                                  id="descricao" name="descricao" rows="4" required>{{ old('descricao', $impedimento->descricao) }}</textarea>
                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="observacoes" class="form-label">Observações</label>
                        <textarea class="form-control @error('observacoes') is-invalid @enderror" 
                                  id="observacoes" name="observacoes" rows="3">{{ old('observacoes', $impedimento->observacoes) }}</textarea>
                        @error('observacoes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('impedimentos.show', $impedimento->id) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Voltar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Atualizar Impedimento
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 