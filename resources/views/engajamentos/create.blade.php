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
                                <label for="tipo_interacao" class="form-label">Tipo de Interação *</label>
                                <select class="form-select @error('tipo_interacao') is-invalid @enderror" 
                                        id="tipo_interacao" name="tipo_interacao" required>
                                    <option value="">Selecione o tipo...</option>
                                    <option value="voluntario" {{ old('tipo_interacao') == 'voluntario' ? 'selected' : '' }}>Voluntário</option>
                                    <option value="apoio" {{ old('tipo_interacao') == 'apoio' ? 'selected' : '' }}>Apoio</option>
                                    <option value="participacao" {{ old('tipo_interacao') == 'participacao' ? 'selected' : '' }}>Participação</option>
                                    <option value="doacao" {{ old('tipo_interacao') == 'doacao' ? 'selected' : '' }}>Doação</option>
                                    <option value="evento" {{ old('tipo_interacao') == 'evento' ? 'selected' : '' }}>Evento</option>
                                </select>
                                @error('tipo_interacao')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="data_interacao" class="form-label">Data da Interação *</label>
                                <input type="date" class="form-control @error('data_interacao') is-invalid @enderror" 
                                       id="data_interacao" name="data_interacao" 
                                       value="{{ old('data_interacao', now()->format('Y-m-d')) }}" required>
                                @error('data_interacao')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tempo_resposta_minutos" class="form-label">Tempo de Resposta (minutos)</label>
                                <input type="number" class="form-control @error('tempo_resposta_minutos') is-invalid @enderror" 
                                       id="tempo_resposta_minutos" name="tempo_resposta_minutos" value="{{ old('tempo_resposta_minutos') }}" min="0">
                                @error('tempo_resposta_minutos')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="conteudo" class="form-label">Conteúdo</label>
                        <textarea class="form-control @error('conteudo') is-invalid @enderror" 
                                  id="conteudo" name="conteudo" rows="4" 
                                  placeholder="Conteúdo da interação, comentário, mensagem...">{{ old('conteudo') }}</textarea>
                        @error('conteudo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="devolutiva" class="form-label">Devolutiva</label>
                        <textarea class="form-control @error('devolutiva') is-invalid @enderror" 
                                  id="devolutiva" name="devolutiva" rows="3" 
                                  placeholder="Resposta, feedback ou devolutiva da interação...">{{ old('devolutiva') }}</textarea>
                        @error('devolutiva')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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