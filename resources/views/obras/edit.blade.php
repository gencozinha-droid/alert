@extends('layouts.app')

@section('title', 'Editar Obra - ALERT')

@section('page-title', 'Editar Obra')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-edit"></i> Editar Obra: {{ $obra->titulo }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('obras.update', $obra) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <!-- Título -->
                        <div class="col-md-12 mb-3">
                            <label for="titulo" class="form-label">Título da Obra *</label>
                            <input type="text" 
                                   class="form-control @error('titulo') is-invalid @enderror" 
                                   id="titulo" 
                                   name="titulo" 
                                   value="{{ old('titulo', $obra->titulo) }}" 
                                   required>
                            @error('titulo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Apoiador -->
                        <div class="col-md-6 mb-3">
                            <label for="apoiador_id" class="form-label">Apoiador Responsável *</label>
                            <select class="form-select @error('apoiador_id') is-invalid @enderror" 
                                    id="apoiador_id" 
                                    name="apoiador_id" 
                                    required>
                                <option value="">Selecione um apoiador</option>
                                @foreach($apoiadores as $apoiador)
                                    <option value="{{ $apoiador->id }}" 
                                            {{ old('apoiador_id', $obra->apoiador_id) == $apoiador->id ? 'selected' : '' }}>
                                        {{ $apoiador->nome }}
                                    </option>
                                @endforeach
                            </select>
                            @error('apoiador_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Categoria -->
                        <div class="col-md-6 mb-3">
                            <label for="categoria" class="form-label">Categoria *</label>
                            <select class="form-select @error('categoria') is-invalid @enderror" 
                                    id="categoria" 
                                    name="categoria" 
                                    required>
                                <option value="">Selecione uma categoria</option>
                                <option value="infraestrutura" {{ old('categoria', $obra->categoria) == 'infraestrutura' ? 'selected' : '' }}>
                                    Infraestrutura
                                </option>
                                <option value="saude" {{ old('categoria', $obra->categoria) == 'saude' ? 'selected' : '' }}>
                                    Saúde
                                </option>
                                <option value="educacao" {{ old('categoria', $obra->categoria) == 'educacao' ? 'selected' : '' }}>
                                    Educação
                                </option>
                                <option value="transporte" {{ old('categoria', $obra->categoria) == 'transporte' ? 'selected' : '' }}>
                                    Transporte
                                </option>
                                <option value="seguranca" {{ old('categoria', $obra->categoria) == 'seguranca' ? 'selected' : '' }}>
                                    Segurança
                                </option>
                                <option value="outros" {{ old('categoria', $obra->categoria) == 'outros' ? 'selected' : '' }}>
                                    Outros
                                </option>
                            </select>
                            @error('categoria')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status *</label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" 
                                    name="status" 
                                    required>
                                <option value="">Selecione um status</option>
                                <option value="prevista" {{ old('status', $obra->status) == 'prevista' ? 'selected' : '' }}>
                                    Prevista
                                </option>
                                <option value="em_andamento" {{ old('status', $obra->status) == 'em_andamento' ? 'selected' : '' }}>
                                    Em Andamento
                                </option>
                                <option value="pausada" {{ old('status', $obra->status) == 'pausada' ? 'selected' : '' }}>
                                    Pausada
                                </option>
                                <option value="concluida" {{ old('status', $obra->status) == 'concluida' ? 'selected' : '' }}>
                                    Concluída
                                </option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Percentual de Conclusão -->
                        <div class="col-md-6 mb-3">
                            <label for="percentual_conclusao" class="form-label">Percentual de Conclusão *</label>
                            <div class="input-group">
                                <input type="number" 
                                       class="form-control @error('percentual_conclusao') is-invalid @enderror" 
                                       id="percentual_conclusao" 
                                       name="percentual_conclusao" 
                                       value="{{ old('percentual_conclusao', $obra->percentual_conclusao) }}" 
                                       min="0" 
                                       max="100" 
                                       step="0.1" 
                                       required>
                                <span class="input-group-text">%</span>
                            </div>
                            @error('percentual_conclusao')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Data de Início -->
                        <div class="col-md-6 mb-3">
                            <label for="data_inicio" class="form-label">Data de Início *</label>
                            <input type="date" 
                                   class="form-control @error('data_inicio') is-invalid @enderror" 
                                   id="data_inicio" 
                                   name="data_inicio" 
                                   value="{{ old('data_inicio', $obra->data_inicio->format('Y-m-d')) }}" 
                                   required>
                            @error('data_inicio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Data Prevista de Conclusão -->
                        <div class="col-md-6 mb-3">
                            <label for="data_prevista_conclusao" class="form-label">Data Prevista de Conclusão</label>
                            <input type="date" 
                                   class="form-control @error('data_prevista_conclusao') is-invalid @enderror" 
                                   id="data_prevista_conclusao" 
                                   name="data_prevista_conclusao" 
                                   value="{{ old('data_prevista_conclusao', $obra->data_prevista_conclusao ? $obra->data_prevista_conclusao->format('Y-m-d') : '') }}">
                            @error('data_prevista_conclusao')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Data de Conclusão -->
                        <div class="col-md-6 mb-3">
                            <label for="data_conclusao" class="form-label">Data de Conclusão</label>
                            <input type="date" 
                                   class="form-control @error('data_conclusao') is-invalid @enderror" 
                                   id="data_conclusao" 
                                   name="data_conclusao" 
                                   value="{{ old('data_conclusao', $obra->data_conclusao ? $obra->data_conclusao->format('Y-m-d') : '') }}">
                            @error('data_conclusao')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Orçamento -->
                        <div class="col-md-6 mb-3">
                            <label for="orcamento" class="form-label">Orçamento (R$)</label>
                            <input type="number" 
                                   class="form-control @error('orcamento') is-invalid @enderror" 
                                   id="orcamento" 
                                   name="orcamento" 
                                   value="{{ old('orcamento', $obra->orcamento) }}" 
                                   min="0" 
                                   step="0.01">
                            @error('orcamento')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Local -->
                        <div class="col-md-12 mb-3">
                            <label for="local" class="form-label">Local da Obra</label>
                            <input type="text" 
                                   class="form-control @error('local') is-invalid @enderror" 
                                   id="local" 
                                   name="local" 
                                   value="{{ old('local', $obra->local) }}" 
                                   placeholder="Endereço ou localização da obra">
                            @error('local')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Descrição -->
                        <div class="col-md-12 mb-3">
                            <label for="descricao" class="form-label">Descrição da Obra *</label>
                            <textarea class="form-control @error('descricao') is-invalid @enderror" 
                                      id="descricao" 
                                      name="descricao" 
                                      rows="4" 
                                      required>{{ old('descricao', $obra->descricao) }}</textarea>
                            @error('descricao')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Observações -->
                        <div class="col-md-12 mb-3">
                            <label for="observacoes" class="form-label">Observações</label>
                            <textarea class="form-control @error('observacoes') is-invalid @enderror" 
                                      id="observacoes" 
                                      name="observacoes" 
                                      rows="3">{{ old('observacoes', $obra->observacoes) }}</textarea>
                            @error('observacoes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Botões -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('obras.show', $obra) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Voltar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Atualizar Obra
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 