@extends('layouts.app')

@section('title', 'Editar Compromisso - ALERT')
@section('page-title', 'Editar Compromisso')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-edit me-2"></i>
                    Editar Compromisso
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('agenda.update', $agenda) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="data" class="form-label">Data *</label>
                                <input type="date" class="form-control @error('data') is-invalid @enderror" 
                                       id="data" name="data" value="{{ old('data', $agenda->data->format('Y-m-d')) }}" required>
                                @error('data')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="horario" class="form-label">Horário *</label>
                                <input type="time" class="form-control @error('horario') is-invalid @enderror" 
                                       id="horario" name="horario" value="{{ old('horario', $agenda->horario->format('H:i')) }}" required>
                                @error('horario')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome *</label>
                                <input type="text" class="form-control @error('nome') is-invalid @enderror" 
                                       id="nome" name="nome" value="{{ old('nome', $agenda->nome) }}" required>
                                @error('nome')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="telefone" class="form-label">Telefone</label>
                                <input type="tel" class="form-control @error('telefone') is-invalid @enderror" 
                                       id="telefone" name="telefone" value="{{ old('telefone', $agenda->telefone) }}">
                                @error('telefone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição do Compromisso *</label>
                        <textarea class="form-control @error('descricao') is-invalid @enderror" 
                                  id="descricao" name="descricao" rows="4" required>{{ old('descricao', $agenda->descricao) }}</textarea>
                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status *</label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" name="status" required>
                                    <option value="">Selecione...</option>
                                    <option value="agendado" {{ old('status', $agenda->status) == 'agendado' ? 'selected' : '' }}>Agendado</option>
                                    <option value="confirmado" {{ old('status', $agenda->status) == 'confirmado' ? 'selected' : '' }}>Confirmado</option>
                                    <option value="realizado" {{ old('status', $agenda->status) == 'realizado' ? 'selected' : '' }}>Realizado</option>
                                    <option value="cancelado" {{ old('status', $agenda->status) == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="observacoes" class="form-label">Observações</label>
                                <textarea class="form-control @error('observacoes') is-invalid @enderror" 
                                          id="observacoes" name="observacoes" rows="3">{{ old('observacoes', $agenda->observacoes) }}</textarea>
                                @error('observacoes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('agenda.show', $agenda) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Voltar
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Atualizar Compromisso
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 