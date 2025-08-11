@extends('layouts.app')

@section('title', 'Editar Ação')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-edit me-2"></i>
                    Editar Ação
                </h1>
                <div>
                    <a href="{{ route('grupo-acoes.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Voltar
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-edit me-2"></i>
                        Editar Informações da Ação
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('grupo-acoes.update', $grupoAcao) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-3">Informações Básicas</h6>
                                
                                <div class="mb-3">
                                    <label for="nome" class="form-label">Nome *</label>
                                    <input type="text" class="form-control @error('nome') is-invalid @enderror" 
                                           id="nome" name="nome" value="{{ old('nome', $grupoAcao->nome) }}" required>
                                    @error('nome')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="categoria" class="form-label">Categoria *</label>
                                    <select class="form-select @error('categoria') is-invalid @enderror" 
                                            id="categoria" name="categoria" required>
                                        <option value="">Selecione uma categoria</option>
                                        <option value="saude" {{ old('categoria', $grupoAcao->categoria) == 'saude' ? 'selected' : '' }}>Saúde</option>
                                        <option value="educacao" {{ old('categoria', $grupoAcao->categoria) == 'educacao' ? 'selected' : '' }}>Educação</option>
                                        <option value="somar" {{ old('categoria', $grupoAcao->categoria) == 'somar' ? 'selected' : '' }}>SOMAR</option>
                                        <option value="sanemar" {{ old('categoria', $grupoAcao->categoria) == 'sanemar' ? 'selected' : '' }}>SANEMAR</option>
                                        <option value="bem_estar_animal" {{ old('categoria', $grupoAcao->categoria) == 'bem_estar_animal' ? 'selected' : '' }}>Bem-Estar Animal</option>
                                        <option value="assistencia_social" {{ old('categoria', $grupoAcao->categoria) == 'assistencia_social' ? 'selected' : '' }}>Assistência Social</option>
                                        <option value="emprego" {{ old('categoria', $grupoAcao->categoria) == 'emprego' ? 'selected' : '' }}>Emprego</option>
                                    </select>
                                    @error('categoria')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3" id="subcategoria-container" style="display: none;">
                                    <label for="subcategoria" class="form-label">Subcategoria</label>
                                    <select class="form-select @error('subcategoria') is-invalid @enderror" 
                                            id="subcategoria" name="subcategoria">
                                        <option value="">Selecione uma subcategoria</option>
                                    </select>
                                    @error('subcategoria')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="status" class="form-label">Status *</label>
                                    <select class="form-select @error('status') is-invalid @enderror" 
                                            id="status" name="status" required>
                                        <option value="pendente" {{ old('status', $grupoAcao->status) == 'pendente' ? 'selected' : '' }}>Pendente</option>
                                        <option value="em_andamento" {{ old('status', $grupoAcao->status) == 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                                        <option value="concluida" {{ old('status', $grupoAcao->status) == 'concluida' ? 'selected' : '' }}>Concluída</option>
                                        <option value="cancelada" {{ old('status', $grupoAcao->status) == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <h6 class="text-muted mb-3">Datas</h6>
                                
                                <div class="mb-3">
                                    <label for="data_solicitacao" class="form-label">Data da Solicitação</label>
                                    <input type="date" class="form-control @error('data_solicitacao') is-invalid @enderror" 
                                           id="data_solicitacao" name="data_solicitacao" 
                                           value="{{ old('data_solicitacao', $grupoAcao->data_solicitacao?->format('Y-m-d')) }}">
                                    @error('data_solicitacao')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="data_encaminhamento" class="form-label">Data de Encaminhamento</label>
                                    <input type="date" class="form-control @error('data_encaminhamento') is-invalid @enderror" 
                                           id="data_encaminhamento" name="data_encaminhamento" 
                                           value="{{ old('data_encaminhamento', $grupoAcao->data_encaminhamento?->format('Y-m-d')) }}">
                                    @error('data_encaminhamento')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="data_finalizacao" class="form-label">Data de Finalização</label>
                                    <input type="date" class="form-control @error('data_finalizacao') is-invalid @enderror" 
                                           id="data_finalizacao" name="data_finalizacao" 
                                           value="{{ old('data_finalizacao', $grupoAcao->data_finalizacao?->format('Y-m-d')) }}">
                                    @error('data_finalizacao')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <h6 class="text-muted mb-3">Detalhes</h6>
                                
                                <div class="mb-3">
                                    <label for="descricao" class="form-label">Descrição</label>
                                    <textarea class="form-control @error('descricao') is-invalid @enderror" 
                                              id="descricao" name="descricao" rows="4">{{ old('descricao', $grupoAcao->descricao) }}</textarea>
                                    @error('descricao')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="observacoes" class="form-label">Observações</label>
                                    <textarea class="form-control @error('observacoes') is-invalid @enderror" 
                                              id="observacoes" name="observacoes" rows="3">{{ old('observacoes', $grupoAcao->observacoes) }}</textarea>
                                    @error('observacoes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="arquivos" class="form-label">Arquivos</label>
                                    <input type="file" class="form-control @error('arquivos') is-invalid @enderror" 
                                           id="arquivos" name="arquivos[]" multiple>
                                    <div class="form-text">Você pode selecionar múltiplos arquivos</div>
                                    @error('arquivos')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                @if($grupoAcao->arquivos && count($grupoAcao->arquivos) > 0)
                                <div class="mb-3">
                                    <label class="form-label">Arquivos Atuais</label>
                                    <div class="row">
                                        @foreach($grupoAcao->arquivos as $index => $arquivo)
                                        <div class="col-md-4 mb-2">
                                            <div class="d-flex align-items-center p-2 border rounded">
                                                <i class="fas fa-file text-primary me-2"></i>
                                                <span class="flex-grow-1">{{ basename($arquivo) }}</span>
                                                <button type="button" class="btn btn-sm btn-outline-danger" 
                                                        onclick="removerArquivo({{ $index }})">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                            <input type="hidden" name="arquivos_atuais[]" value="{{ $arquivo }}">
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-end">
                                    <a href="{{ route('grupo-acoes.show', $grupoAcao) }}" class="btn btn-secondary me-2">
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
    const categoriaSelect = document.getElementById('categoria');
    const subcategoriaContainer = document.getElementById('subcategoria-container');
    const subcategoriaSelect = document.getElementById('subcategoria');
    
    // Configurações de subcategorias por categoria
    const subcategorias = {
        'saude': [
            { value: 'brenda', label: 'Brenda' },
            { value: 'roberta', label: 'Roberta' },
            { value: 'erika', label: 'Érika' },
            { value: 'rosangela', label: 'Rosângela' }
        ],
        'emprego': [
            { value: 'pmm', label: 'PMM' },
            { value: 'id', label: 'ID' }
        ]
    };

    function atualizarSubcategorias() {
        const categoria = categoriaSelect.value;
        subcategoriaSelect.innerHTML = '<option value="">Selecione uma subcategoria</option>';
        
        if (subcategorias[categoria]) {
            subcategorias[categoria].forEach(sub => {
                const option = document.createElement('option');
                option.value = sub.value;
                option.textContent = sub.label;
                subcategoriaSelect.appendChild(option);
            });
            subcategoriaContainer.style.display = 'block';
        } else {
            subcategoriaContainer.style.display = 'none';
        }
    }

    categoriaSelect.addEventListener('change', atualizarSubcategorias);
    
    // Inicializar com o valor atual
    atualizarSubcategorias();
    if ('{{ $grupoAcao->subcategoria }}') {
        subcategoriaSelect.value = '{{ $grupoAcao->subcategoria }}';
    }
});

function removerArquivo(index) {
    if (confirm('Tem certeza que deseja remover este arquivo?')) {
        const container = event.target.closest('.col-md-4');
        container.remove();
    }
}
</script>
@endsection 