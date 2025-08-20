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
                                <label for="tipo_interacao" class="form-label">Tipo de Interação *</label>
                                <select class="form-select @error('tipo_interacao') is-invalid @enderror" 
                                        id="tipo_interacao" name="tipo_interacao" required>
                                    <option value="">Selecione o tipo...</option>
                                    <option value="voluntario" {{ old('tipo_interacao', $engajamento->tipo_interacao) == 'voluntario' ? 'selected' : '' }}>Voluntário</option>
                                    <option value="apoio" {{ old('tipo_interacao', $engajamento->tipo_interacao) == 'apoio' ? 'selected' : '' }}>Apoio</option>
                                    <option value="participacao" {{ old('tipo_interacao', $engajamento->tipo_interacao) == 'participacao' ? 'selected' : '' }}>Participação</option>
                                    <option value="doacao" {{ old('tipo_interacao', $engajamento->tipo_interacao) == 'doacao' ? 'selected' : '' }}>Doação</option>
                                    <option value="evento" {{ old('tipo_interacao', $engajamento->tipo_interacao) == 'evento' ? 'selected' : '' }}>Evento</option>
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
                                       value="{{ old('data_interacao', $engajamento->data_interacao ? $engajamento->data_interacao->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
                                @error('data_interacao')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tempo_resposta_minutos" class="form-label">Tempo de Resposta (minutos)</label>
                                <input type="number" class="form-control @error('tempo_resposta_minutos') is-invalid @enderror" 
                                       id="tempo_resposta_minutos" name="tempo_resposta_minutos" value="{{ old('tempo_resposta_minutos', $engajamento->tempo_resposta_minutos) }}" min="0">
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
                                  placeholder="Conteúdo da interação, comentário, mensagem...">{{ old('conteudo', $engajamento->conteudo) }}</textarea>
                        @error('conteudo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="devolutiva" class="form-label">Devolutiva</label>
                        <textarea class="form-control @error('devolutiva') is-invalid @enderror" 
                                  id="devolutiva" name="devolutiva" rows="3" 
                                  placeholder="Resposta, feedback ou devolutiva da interação...">{{ old('devolutiva', $engajamento->devolutiva) }}</textarea>
                        @error('devolutiva')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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