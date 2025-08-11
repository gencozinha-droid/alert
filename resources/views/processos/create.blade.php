@extends('layouts.app')

@section('title', 'Novo Processo')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-plus text-primary"></i>
                            Novo Processo
                        </h5>
                        <a href="{{ route('processos.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Voltar
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('processos.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="subtipo" class="form-label">Subtipo do Processo *</label>
                                    <select name="subtipo" id="subtipo" class="form-select @error('subtipo') is-invalid @enderror" required>
                                        <option value="">Selecione o subtipo</option>
                                        @foreach($subtipos as $value => $label)
                                            <option value="{{ $value }}" {{ old('subtipo') == $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('subtipo')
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

                        <div class="mb-3">
                            <label for="descricao" class="form-label">Descrição *</label>
                            <textarea name="descricao" id="descricao" rows="4" class="form-control @error('descricao') is-invalid @enderror" required>{{ old('descricao') }}</textarea>
                            @error('descricao')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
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
                                    <label for="fase" class="form-label">Fase *</label>
                                    <select name="fase" id="fase" class="form-select @error('fase') is-invalid @enderror" required>
                                        <option value="">Selecione a fase</option>
                                        @foreach($fases as $value => $label)
                                            <option value="{{ $value }}" {{ old('fase') == $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('fase')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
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
                            <div class="col-md-6">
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
                        </div>

                        <div class="row">
                            <div class="col-md-6">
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
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tags" class="form-label">Tags (separadas por vírgula)</label>
                                    <input type="text" name="tags" id="tags" class="form-control @error('tags') is-invalid @enderror" 
                                           value="{{ old('tags') }}" placeholder="educação, mobilidade, saúde">
                                    @error('tags')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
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

                        <div class="mb-3">
                            <label for="comentario_inicial" class="form-label">Comentário Inicial</label>
                            <textarea name="comentario_inicial" id="comentario_inicial" rows="3" class="form-control @error('comentario_inicial') is-invalid @enderror" 
                                      placeholder="Descreva o contexto inicial do processo...">{{ old('comentario_inicial') }}</textarea>
                            @error('comentario_inicial')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="anexos" class="form-label">Anexos</label>
                            <input type="file" name="anexos[]" id="anexos" class="form-control @error('anexos') is-invalid @enderror" multiple>
                            <div class="form-text">Você pode selecionar múltiplos arquivos. Formatos aceitos: PDF, imagens, documentos.</div>
                            @error('anexos')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('processos.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Criar Processo
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 