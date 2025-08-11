@extends('layouts.app')

@section('title', 'Novo Projeto')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-plus text-primary"></i>
                            Novo Projeto
                        </h5>
                        <a href="{{ route('projetos.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Voltar
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('projetos.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <!-- Tipo e Título -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tipo" class="form-label">Tipo de Projeto *</label>
                                    <select name="tipo" id="tipo" class="form-select @error('tipo') is-invalid @enderror" required>
                                        <option value="">Selecione o tipo</option>
                                        @foreach($tipos as $value => $label)
                                            <option value="{{ $value }}" {{ old('tipo') == $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('tipo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="titulo" class="form-label">Título *</label>
                                    <input type="text" name="titulo" id="titulo" class="form-control @error('titulo') is-invalid @enderror" 
                                           value="{{ old('titulo') }}" required>
                                    @error('titulo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Descrição -->
                        <div class="mb-3">
                            <label for="descricao" class="form-label">Descrição *</label>
                            <textarea name="descricao" id="descricao" rows="4" class="form-control @error('descricao') is-invalid @enderror" required>{{ old('descricao') }}</textarea>
                            @error('descricao')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <!-- Status e Responsável -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status *</label>
                                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                        <option value="">Selecione o status</option>
                                        @foreach($status as $value => $label)
                                            <option value="{{ $value }}" {{ old('status') == $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="responsavel" class="form-label">Responsável</label>
                                    <input type="text" name="responsavel" id="responsavel" class="form-control @error('responsavel') is-invalid @enderror" 
                                           value="{{ old('responsavel') }}">
                                    @error('responsavel')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Localização -->
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="bairro" class="form-label">Bairro</label>
                                    <select name="bairro" id="bairro" class="form-select @error('bairro') is-invalid @enderror">
                                        <option value="">Selecione o bairro</option>
                                        @foreach($bairros as $bairro)
                                            <option value="{{ $bairro->nome }}" {{ old('bairro') == $bairro->nome ? 'selected' : '' }}>
                                                {{ $bairro->nome }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('bairro')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="endereco" class="form-label">Endereço</label>
                                    <input type="text" name="endereco" id="endereco" class="form-control @error('endereco') is-invalid @enderror" 
                                           value="{{ old('endereco') }}">
                                    @error('endereco')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="apoiador_id" class="form-label">Apoiador</label>
                                    <select name="apoiador_id" id="apoiador_id" class="form-select @error('apoiador_id') is-invalid @enderror">
                                        <option value="">Selecione o apoiador</option>
                                        @foreach($apoiadores as $apoiador)
                                            <option value="{{ $apoiador->id }}" {{ old('apoiador_id') == $apoiador->id ? 'selected' : '' }}>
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
                            <!-- Coordenadas -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="latitude" class="form-label">Latitude</label>
                                    <input type="number" step="any" name="latitude" id="latitude" class="form-control @error('latitude') is-invalid @enderror" 
                                           value="{{ old('latitude') }}">
                                    @error('latitude')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="longitude" class="form-label">Longitude</label>
                                    <input type="number" step="any" name="longitude" id="longitude" class="form-control @error('longitude') is-invalid @enderror" 
                                           value="{{ old('longitude') }}">
                                    @error('longitude')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Datas -->
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="data_inicio" class="form-label">Data de Início</label>
                                    <input type="date" name="data_inicio" id="data_inicio" class="form-control @error('data_inicio') is-invalid @enderror" 
                                           value="{{ old('data_inicio') }}">
                                    @error('data_inicio')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="data_fim" class="form-label">Data de Fim</label>
                                    <input type="date" name="data_fim" id="data_fim" class="form-control @error('data_fim') is-invalid @enderror" 
                                           value="{{ old('data_fim') }}">
                                    @error('data_fim')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="data_agendamento" class="form-label">Data Agendada</label>
                                    <input type="date" name="data_agendamento" id="data_agendamento" class="form-control @error('data_agendamento') is-invalid @enderror" 
                                           value="{{ old('data_agendamento') }}">
                                    @error('data_agendamento')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Orçamento e Progresso -->
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="orcamento" class="form-label">Orçamento (R$)</label>
                                    <input type="number" step="0.01" name="orcamento" id="orcamento" class="form-control @error('orcamento') is-invalid @enderror" 
                                           value="{{ old('orcamento') }}">
                                    @error('orcamento')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="percentual_conclusao" class="form-label">Percentual de Conclusão (%)</label>
                                    <input type="number" min="0" max="100" name="percentual_conclusao" id="percentual_conclusao" 
                                           class="form-control @error('percentual_conclusao') is-invalid @enderror" 
                                           value="{{ old('percentual_conclusao') }}">
                                    @error('percentual_conclusao')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="pontuacao" class="form-label">Pontuação (1-5)</label>
                                    <input type="number" min="1" max="5" name="pontuacao" id="pontuacao" class="form-control @error('pontuacao') is-invalid @enderror" 
                                           value="{{ old('pontuacao') }}">
                                    @error('pontuacao')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Tags -->
                        <div class="mb-3">
                            <label for="tags" class="form-label">Tags</label>
                            <input type="text" name="tags" id="tags" class="form-control @error('tags') is-invalid @enderror" 
                                   value="{{ old('tags') }}" placeholder="educação, mobilidade, saúde (separadas por vírgula)">
                            <small class="form-text text-muted">Separe as tags por vírgula</small>
                            @error('tags')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Anexos -->
                        <div class="mb-3">
                            <label for="anexos" class="form-label">Anexos</label>
                            <input type="file" name="anexos[]" id="anexos" class="form-control @error('anexos') is-invalid @enderror" multiple>
                            <small class="form-text text-muted">Você pode selecionar múltiplos arquivos</small>
                            @error('anexos')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Botões -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('projetos.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Criar Projeto
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Validação de datas
    document.getElementById('data_fim').addEventListener('change', function() {
        const dataInicio = document.getElementById('data_inicio').value;
        const dataFim = this.value;
        
        if (dataInicio && dataFim && dataFim < dataInicio) {
            alert('A data de fim não pode ser anterior à data de início');
            this.value = '';
        }
    });
</script>
@endpush 