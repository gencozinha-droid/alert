@extends('layouts.app')

@section('title', 'Editar Membro da Equipe')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-user-edit me-2"></i>
                    Editar Membro da Equipe
                </h1>
                <div>
                    <a href="{{ route('equipe-gabinete.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Voltar
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-user-edit me-2"></i>
                        Editar Informações do Membro
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('equipe-gabinete.update', $membro) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-3">Informações Pessoais</h6>
                                
                                <div class="mb-3">
                                    <label for="nome" class="form-label">Nome Completo *</label>
                                    <input type="text" class="form-control @error('nome') is-invalid @enderror" 
                                           id="nome" name="nome" value="{{ old('nome', $membro->nome) }}" required>
                                    @error('nome')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="telefone" class="form-label">Telefone *</label>
                                    <input type="tel" class="form-control @error('telefone') is-invalid @enderror" 
                                           id="telefone" name="telefone" value="{{ old('telefone', $membro->telefone) }}" required>
                                    @error('telefone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">E-mail</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email', $membro->email) }}">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="cpf" class="form-label">CPF</label>
                                    <input type="text" class="form-control @error('cpf') is-invalid @enderror" 
                                           id="cpf" name="cpf" value="{{ old('cpf', $membro->cpf) }}" 
                                           placeholder="000.000.000-00">
                                    @error('cpf')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <h6 class="text-muted mb-3">Informações Profissionais</h6>
                                
                                <div class="mb-3">
                                    <label for="funcao" class="form-label">Função *</label>
                                    <select class="form-select @error('funcao') is-invalid @enderror" 
                                            id="funcao" name="funcao" required>
                                        <option value="">Selecione uma função</option>
                                        <option value="assessor" {{ old('funcao', $membro->funcao) == 'assessor' ? 'selected' : '' }}>Assessor</option>
                                        <option value="coordenador" {{ old('funcao', $membro->funcao) == 'coordenador' ? 'selected' : '' }}>Coordenador</option>
                                        <option value="assistente" {{ old('funcao', $membro->funcao) == 'assistente' ? 'selected' : '' }}>Assistente</option>
                                        <option value="estagiario" {{ old('funcao', $membro->funcao) == 'estagiario' ? 'selected' : '' }}>Estagiário</option>
                                        <option value="secretario" {{ old('funcao', $membro->funcao) == 'secretario' ? 'selected' : '' }}>Secretário</option>
                                    </select>
                                    @error('funcao')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="data_admissao" class="form-label">Data de Admissão *</label>
                                    <input type="date" class="form-control @error('data_admissao') is-invalid @enderror" 
                                           id="data_admissao" name="data_admissao" 
                                           value="{{ old('data_admissao', $membro->data_admissao?->format('Y-m-d')) }}" required>
                                    @error('data_admissao')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="salario" class="form-label">Salário *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">R$</span>
                                        <input type="number" step="0.01" class="form-control @error('salario') is-invalid @enderror" 
                                               id="salario" name="salario" value="{{ old('salario', $membro->salario) }}" required>
                                    </div>
                                    @error('salario')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="regime_contratacao" class="form-label">Regime de Contratação</label>
                                    <select class="form-select @error('regime_contratacao') is-invalid @enderror" 
                                            id="regime_contratacao" name="regime_contratacao">
                                        <option value="">Selecione o regime</option>
                                        <option value="clt" {{ old('regime_contratacao', $membro->regime_contratacao) == 'clt' ? 'selected' : '' }}>CLT</option>
                                        <option value="estatutario" {{ old('regime_contratacao', $membro->regime_contratacao) == 'estatutario' ? 'selected' : '' }}>Estatutário</option>
                                        <option value="temporario" {{ old('regime_contratacao', $membro->regime_contratacao) == 'temporario' ? 'selected' : '' }}>Temporário</option>
                                        <option value="comissionado" {{ old('regime_contratacao', $membro->regime_contratacao) == 'comissionado' ? 'selected' : '' }}>Comissionado</option>
                                    </select>
                                    @error('regime_contratacao')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <h6 class="text-muted mb-3">Informações Adicionais</h6>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="endereco" class="form-label">Endereço</label>
                                            <textarea class="form-control @error('endereco') is-invalid @enderror" 
                                                      id="endereco" name="endereco" rows="3">{{ old('endereco', $membro->endereco) }}</textarea>
                                            @error('endereco')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="observacoes" class="form-label">Observações</label>
                                            <textarea class="form-control @error('observacoes') is-invalid @enderror" 
                                                      id="observacoes" name="observacoes" rows="3">{{ old('observacoes', $membro->observacoes) }}</textarea>
                                            @error('observacoes')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="facebook" class="form-label">Facebook</label>
                                            <input type="url" class="form-control @error('facebook') is-invalid @enderror" 
                                                   id="facebook" name="facebook" value="{{ old('facebook', $membro->facebook) }}" 
                                                   placeholder="https://facebook.com/usuario">
                                            @error('facebook')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="instagram" class="form-label">Instagram</label>
                                            <input type="url" class="form-control @error('instagram') is-invalid @enderror" 
                                                   id="instagram" name="instagram" value="{{ old('instagram', $membro->instagram) }}" 
                                                   placeholder="https://instagram.com/usuario">
                                            @error('instagram')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="indicado_por" class="form-label">Indicado por</label>
                                            <input type="text" class="form-control @error('indicado_por') is-invalid @enderror" 
                                                   id="indicado_por" name="indicado_por" value="{{ old('indicado_por', $membro->indicado_por) }}">
                                            @error('indicado_por')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="ativo" name="ativo" value="1" 
                                               {{ old('ativo', $membro->ativo) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="ativo">
                                            Membro ativo na equipe
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-end">
                                    <a href="{{ route('equipe-gabinete.show', $membro) }}" class="btn btn-secondary me-2">
                                        Cancelar
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-1"></i>
                                        Salvar Alterações
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Máscara para CPF
    const cpfInput = document.getElementById('cpf');
    cpfInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        value = value.replace(/(\d{3})(\d)/, '$1.$2');
        value = value.replace(/(\d{3})(\d)/, '$1.$2');
        value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
        e.target.value = value;
    });

    // Máscara para telefone
    const telefoneInput = document.getElementById('telefone');
    telefoneInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length <= 11) {
            value = value.replace(/(\d{2})(\d)/, '($1) $2');
            value = value.replace(/(\d{5})(\d)/, '$1-$2');
        }
        e.target.value = value;
    });
});
</script>
@endsection 