@extends('layouts.app')

@section('title', 'Editar Reclamação - ALERT')
@section('page-title', 'Editar Reclamação')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-edit me-2"></i>
                    Editar Reclamação: {{ $reclamacao->titulo }}
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('reclamacoes.update', $reclamacao) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="titulo" class="form-label">Título da Reclamação *</label>
                                <input type="text" class="form-control @error('titulo') is-invalid @enderror" 
                                       id="titulo" name="titulo" value="{{ old('titulo', $reclamacao->titulo) }}" 
                                       placeholder="Descreva brevemente o problema..." required>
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
                                    <option value="">Selecione um apoiador...</option>
                                    @foreach($apoiadores as $apoiador)
                                        <option value="{{ $apoiador->id }}" 
                                                {{ old('apoiador_id', $reclamacao->apoiador_id) == $apoiador->id ? 'selected' : '' }}>
                                            {{ $apoiador->nome }} - {{ $apoiador->cidade ?: 'Cidade não informada' }}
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
                                <label for="categoria" class="form-label">Categoria *</label>
                                <select class="form-select @error('categoria') is-invalid @enderror" 
                                        id="categoria" name="categoria" required>
                                    <option value="">Selecione a categoria...</option>
                                    <option value="infraestrutura" {{ old('categoria', $reclamacao->categoria) == 'infraestrutura' ? 'selected' : '' }}>Infraestrutura</option>
                                    <option value="saude" {{ old('categoria', $reclamacao->categoria) == 'saude' ? 'selected' : '' }}>Saúde</option>
                                    <option value="educacao" {{ old('categoria', $reclamacao->categoria) == 'educacao' ? 'selected' : '' }}>Educação</option>
                                    <option value="seguranca" {{ old('categoria', $reclamacao->categoria) == 'seguranca' ? 'selected' : '' }}>Segurança</option>
                                    <option value="transporte" {{ old('categoria', $reclamacao->categoria) == 'transporte' ? 'selected' : '' }}>Transporte</option>
                                    <option value="meio_ambiente" {{ old('categoria', $reclamacao->categoria) == 'meio_ambiente' ? 'selected' : '' }}>Meio Ambiente</option>
                                    <option value="outros" {{ old('categoria', $reclamacao->categoria) == 'outros' ? 'selected' : '' }}>Outros</option>
                                </select>
                                @error('categoria')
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
                                    <option value="pendente" {{ old('status', $reclamacao->status) == 'pendente' ? 'selected' : '' }}>Pendente</option>
                                    <option value="em_andamento" {{ old('status', $reclamacao->status) == 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                                    <option value="resolvido" {{ old('status', $reclamacao->status) == 'resolvido' ? 'selected' : '' }}>Resolvido</option>
                                    <option value="cancelado" {{ old('status', $reclamacao->status) == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                                </select>
                                @error('status')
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
                                    <option value="baixa" {{ old('prioridade', $reclamacao->prioridade) == 'baixa' ? 'selected' : '' }}>Baixa</option>
                                    <option value="media" {{ old('prioridade', $reclamacao->prioridade) == 'media' ? 'selected' : '' }}>Média</option>
                                    <option value="alta" {{ old('prioridade', $reclamacao->prioridade) == 'alta' ? 'selected' : '' }}>Alta</option>
                                    <option value="urgente" {{ old('prioridade', $reclamacao->prioridade) == 'urgente' ? 'selected' : '' }}>Urgente</option>
                                </select>
                                @error('prioridade')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição Detalhada *</label>
                        <textarea class="form-control @error('descricao') is-invalid @enderror" 
                                  id="descricao" name="descricao" rows="5" 
                                  placeholder="Descreva detalhadamente o problema, localização, impacto na comunidade...">{{ old('descricao', $reclamacao->descricao) }}</textarea>
                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="local" class="form-label">Local da Ocorrência</label>
                                <input type="text" class="form-control @error('local') is-invalid @enderror" 
                                       id="local" name="local" value="{{ old('local', $reclamacao->local) }}" 
                                       placeholder="Endereço, bairro, ponto de referência...">
                                @error('local')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="pontuacao" class="form-label">Pontuação (0-100)</label>
                                <input type="number" class="form-control @error('pontuacao') is-invalid @enderror" 
                                       id="pontuacao" name="pontuacao" value="{{ old('pontuacao', $reclamacao->pontuacao) }}" 
                                       min="0" max="100">
                                @error('pontuacao')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="observacoes" class="form-label">Observações</label>
                        <textarea class="form-control @error('observacoes') is-invalid @enderror" 
                                  id="observacoes" name="observacoes" rows="3" 
                                  placeholder="Observações adicionais, sugestões, informações complementares...">{{ old('observacoes', $reclamacao->observacoes) }}</textarea>
                        @error('observacoes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('reclamacoes.show', $reclamacao) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Voltar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Atualizar Reclamação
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
                                <td>{{ $reclamacao->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Última atualização:</strong></td>
                                <td>{{ $reclamacao->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Dica:</strong> Mantenha as informações atualizadas para um melhor acompanhamento da reclamação.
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
            texto = '<i class="fas fa-exclamation-triangle text-danger"></i> Problema Crítico';
        } else if (valor >= 51) {
            texto = '<i class="fas fa-exclamation-triangle text-warning"></i> Problema Importante';
        } else if (valor >= 26) {
            texto = '<i class="fas fa-info-circle text-info"></i> Problema Moderado';
        } else {
            texto = '<i class="fas fa-check-circle text-success"></i> Problema Menor';
        }
        
        document.getElementById('pontuacao-feedback').innerHTML = texto;
    });
});
</script>
@endpush 