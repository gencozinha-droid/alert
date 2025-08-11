@extends('layouts.app')

@section('title', 'Novo Engajamento - ALERT')
@section('page-title', 'Novo Engajamento')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-handshake me-2"></i>
                    Registrar Novo Engajamento
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('engajamentos.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="apoiador_id" class="form-label">Apoiador *</label>
                                <select class="form-select @error('apoiador_id') is-invalid @enderror" 
                                        id="apoiador_id" name="apoiador_id" required>
                                    <option value="">Selecione um apoiador...</option>
                                    @foreach($apoiadores as $apoiador)
                                        <option value="{{ $apoiador->id }}" {{ old('apoiador_id') == $apoiador->id ? 'selected' : '' }}>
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
                                    <option value="voluntario" {{ old('tipo') == 'voluntario' ? 'selected' : '' }}>Voluntário</option>
                                    <option value="apoio" {{ old('tipo') == 'apoio' ? 'selected' : '' }}>Apoio</option>
                                    <option value="participacao" {{ old('tipo') == 'participacao' ? 'selected' : '' }}>Participação</option>
                                    <option value="doacao" {{ old('tipo') == 'doacao' ? 'selected' : '' }}>Doação</option>
                                    <option value="evento" {{ old('tipo') == 'evento' ? 'selected' : '' }}>Evento</option>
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
                                       value="{{ old('data_engajamento', now()->format('Y-m-d\TH:i')) }}" required>
                                @error('data_engajamento')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="duracao" class="form-label">Duração (horas)</label>
                                <input type="number" class="form-control @error('duracao') is-invalid @enderror" 
                                       id="duracao" name="duracao" value="{{ old('duracao') }}" min="0" step="0.5">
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
                                  placeholder="Descreva o engajamento, atividades realizadas, impacto gerado...">{{ old('descricao') }}</textarea>
                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="local" class="form-label">Local</label>
                                <input type="text" class="form-control @error('local') is-invalid @enderror" 
                                       id="local" name="local" value="{{ old('local') }}" 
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
                                       id="pontuacao" name="pontuacao" value="{{ old('pontuacao', 50) }}" 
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
                                    <option value="baixo" {{ old('impacto') == 'baixo' ? 'selected' : '' }}>Baixo</option>
                                    <option value="medio" {{ old('impacto') == 'medio' ? 'selected' : '' }}>Médio</option>
                                    <option value="alto" {{ old('impacto') == 'alto' ? 'selected' : '' }}>Alto</option>
                                    <option value="muito_alto" {{ old('impacto') == 'muito_alto' ? 'selected' : '' }}>Muito Alto</option>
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
                                  placeholder="Observações adicionais, feedback, próximos passos...">{{ old('observacoes') }}</textarea>
                        @error('observacoes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="ativo" name="ativo" value="1" 
                                   {{ old('ativo', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="ativo">
                                Engajamento Ativo
                            </label>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('engajamentos.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Voltar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Salvar Engajamento
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Dicas de Engajamento -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-lightbulb me-2"></i>
                    Dicas para Registrar Engajamentos
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary">✅ O que incluir:</h6>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Descrição detalhada das atividades</li>
                            <li><i class="fas fa-check text-success me-2"></i>Impacto gerado na comunidade</li>
                            <li><i class="fas fa-check text-success me-2"></i>Número de pessoas beneficiadas</li>
                            <li><i class="fas fa-check text-success me-2"></i>Feedback dos participantes</li>
                            <li><i class="fas fa-check text-success me-2"></i>Fotos ou evidências (se aplicável)</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-info">📊 Pontuação Sugerida:</h6>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-star text-warning me-2"></i><strong>0-25:</strong> Participação básica</li>
                            <li><i class="fas fa-star text-warning me-2"></i><strong>26-50:</strong> Envolvimento moderado</li>
                            <li><i class="fas fa-star text-warning me-2"></i><strong>51-75:</strong> Participação ativa</li>
                            <li><i class="fas fa-star text-warning me-2"></i><strong>76-100:</strong> Liderança/impacto alto</li>
                        </ul>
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
    // Auto-preenchimento da data atual
    const dataInput = document.getElementById('data_engajamento');
    if (!dataInput.value) {
        const now = new Date();
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        
        dataInput.value = `${year}-${month}-${day}T${hours}:${minutes}`;
    }

    // Validação de pontuação
    const pontuacaoInput = document.getElementById('pontuacao');
    pontuacaoInput.addEventListener('input', function() {
        let value = parseInt(this.value);
        if (value < 0) this.value = 0;
        if (value > 100) this.value = 100;
    });
});
</script>
@endpush 