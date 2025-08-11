@extends('layouts.app')

@section('title', 'Editar Engajamento - ALERT')
@section('page-title', 'Editar Engajamento')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-edit me-2"></i>
                    Editar Engajamento: {{ $engajamento->apoiador->nome }}
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('engajamentos.update', $engajamento) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="apoiador_id" class="form-label">Apoiador *</label>
                                <select class="form-select @error('apoiador_id') is-invalid @enderror" 
                                        id="apoiador_id" name="apoiador_id" required>
                                    <option value="">Selecione um apoiador...</option>
                                    @foreach($apoiadores as $apoiador)
                                        <option value="{{ $apoiador->id }}" 
                                                {{ old('apoiador_id', $engajamento->apoiador_id) == $apoiador->id ? 'selected' : '' }}>
                                            {{ $apoiador->nome }} - {{ $apoiador->cidade ?: 'Cidade não informada' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('apoiador_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tipo" class="form-label">Tipo de Engajamento *</label>
                                <select class="form-select @error('tipo') is-invalid @enderror" 
                                        id="tipo" name="tipo" required>
                                    <option value="">Selecione o tipo...</option>
                                    <option value="voluntario" {{ old('tipo', $engajamento->tipo) == 'voluntario' ? 'selected' : '' }}>Voluntário</option>
                                    <option value="apoio" {{ old('tipo', $engajamento->tipo) == 'apoio' ? 'selected' : '' }}>Apoio</option>
                                    <option value="participacao" {{ old('tipo', $engajamento->tipo) == 'participacao' ? 'selected' : '' }}>Participação</option>
                                    <option value="doacao" {{ old('tipo', $engajamento->tipo) == 'doacao' ? 'selected' : '' }}>Doação</option>
                                    <option value="evento" {{ old('tipo', $engajamento->tipo) == 'evento' ? 'selected' : '' }}>Evento</option>
                                </select>
                                @error('tipo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="data_engajamento" class="form-label">Data do Engajamento *</label>
                                <input type="datetime-local" class="form-control @error('data_engajamento') is-invalid @enderror" 
                                       id="data_engajamento" name="data_engajamento" 
                                       value="{{ old('data_engajamento', $engajamento->data_engajamento->format('Y-m-d\TH:i')) }}" required>
                                @error('data_engajamento')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="duracao" class="form-label">Duração (horas)</label>
                                <input type="number" class="form-control @error('duracao') is-invalid @enderror" 
                                       id="duracao" name="duracao" value="{{ old('duracao', $engajamento->duracao) }}" min="0" step="0.5">
                                @error('duracao')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição *</label>
                        <textarea class="form-control @error('descricao') is-invalid @enderror" 
                                  id="descricao" name="descricao" rows="4" 
                                  placeholder="Descreva o engajamento, atividades realizadas, impacto gerado...">{{ old('descricao', $engajamento->descricao) }}</textarea>
                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="local" class="form-label">Local</label>
                                <input type="text" class="form-control @error('local') is-invalid @enderror" 
                                       id="local" name="local" value="{{ old('local', $engajamento->local) }}" 
                                       placeholder="Endereço, bairro, cidade...">
                                @error('local')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="pontuacao" class="form-label">Pontuação (0-100)</label>
                                <input type="number" class="form-control @error('pontuacao') is-invalid @enderror" 
                                       id="pontuacao" name="pontuacao" value="{{ old('pontuacao', $engajamento->pontuacao) }}" 
                                       min="0" max="100">
                                @error('pontuacao')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="impacto" class="form-label">Nível de Impacto</label>
                                <select class="form-select @error('impacto') is-invalid @enderror" id="impacto" name="impacto">
                                    <option value="">Selecione...</option>
                                    <option value="baixo" {{ old('impacto', $engajamento->impacto) == 'baixo' ? 'selected' : '' }}>Baixo</option>
                                    <option value="medio" {{ old('impacto', $engajamento->impacto) == 'medio' ? 'selected' : '' }}>Médio</option>
                                    <option value="alto" {{ old('impacto', $engajamento->impacto) == 'alto' ? 'selected' : '' }}>Alto</option>
                                    <option value="muito_alto" {{ old('impacto', $engajamento->impacto) == 'muito_alto' ? 'selected' : '' }}>Muito Alto</option>
                                </select>
                                @error('impacto')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="observacoes" class="form-label">Observações</label>
                        <textarea class="form-control @error('observacoes') is-invalid @enderror" 
                                  id="observacoes" name="observacoes" rows="3" 
                                  placeholder="Observações adicionais, feedback, próximos passos...">{{ old('observacoes', $engajamento->observacoes) }}</textarea>
                        @error('observacoes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="ativo" name="ativo" value="1" 
                                   {{ old('ativo', $engajamento->ativo) ? 'checked' : '' }}>
                            <label class="form-check-label" for="ativo">
                                Engajamento Ativo
                            </label>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('engajamentos.show', $engajamento) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Voltar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Atualizar Engajamento
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Histórico de Alterações -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-history me-2"></i>
                    Informações do Registro
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Criado em:</strong></td>
                                <td>{{ $engajamento->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Última atualização:</strong></td>
                                <td>{{ $engajamento->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Dica:</strong> Mantenha as informações atualizadas para um melhor acompanhamento do engajamento.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validação de pontuação
    const pontuacaoInput = document.getElementById('pontuacao');
    pontuacaoInput.addEventListener('input', function() {
        let value = parseInt(this.value);
        if (value < 0) this.value = 0;
        if (value > 100) this.value = 100;
    });

    // Preview da pontuação
    pontuacaoInput.addEventListener('input', function() {
        const valor = parseInt(this.value) || 0;
        const feedback = document.getElementById('pontuacao-feedback');
        
        if (!feedback) {
            const div = document.createElement('div');
            div.id = 'pontuacao-feedback';
            div.className = 'form-text';
            this.parentNode.appendChild(div);
        }
        
        let texto = '';
        if (valor >= 76) {
            texto = '<i class="fas fa-star text-warning"></i> Liderança/Impacto Alto';
        } else if (valor >= 51) {
            texto = '<i class="fas fa-star text-warning"></i> Participação Ativa';
        } else if (valor >= 26) {
            texto = '<i class="fas fa-star text-warning"></i> Envolvimento Moderado';
        } else {
            texto = '<i class="fas fa-star text-warning"></i> Participação Básica';
        }
        
        document.getElementById('pontuacao-feedback').innerHTML = texto;
    });
});
</script>
@endpush 