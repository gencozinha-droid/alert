@extends('layouts.app')

@section('title', 'Novo Registro - ALERT')
@section('page-title', 'Novo Registro de Atividade')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-plus me-2"></i>
                    Criar Novo Registro
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('registros.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <!-- Informações Básicas -->
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="titulo" class="form-label">Título da Atividade *</label>
                                        <input type="text" class="form-control @error('titulo') is-invalid @enderror" 
                                               id="titulo" name="titulo" value="{{ old('titulo') }}" required>
                                        @error('titulo')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="tipo_atividade" class="form-label">Tipo de Atividade *</label>
                                        <select class="form-select @error('tipo_atividade') is-invalid @enderror" 
                                                id="tipo_atividade" name="tipo_atividade" required>
                                            <option value="">Selecione...</option>
                                            <option value="visita" {{ old('tipo_atividade') == 'visita' ? 'selected' : '' }}>Visita</option>
                                            <option value="evento" {{ old('tipo_atividade') == 'evento' ? 'selected' : '' }}>Evento</option>
                                            <option value="reuniao" {{ old('tipo_atividade') == 'reuniao' ? 'selected' : '' }}>Reunião</option>
                                            <option value="campanha" {{ old('tipo_atividade') == 'campanha' ? 'selected' : '' }}>Campanha</option>
                                            <option value="outro" {{ old('tipo_atividade') == 'outro' ? 'selected' : '' }}>Outro</option>
                                        </select>
                                        @error('tipo_atividade')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="bairro_id" class="form-label">Bairro *</label>
                                        <select class="form-select @error('bairro_id') is-invalid @enderror" 
                                                id="bairro_id" name="bairro_id" required>
                                            <option value="">Selecione o bairro...</option>
                                            @foreach($bairros as $bairro)
                                                <option value="{{ $bairro->id }}" {{ old('bairro_id') == $bairro->id ? 'selected' : '' }}>
                                                    {{ $bairro->nome }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('bairro_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="data_atividade" class="form-label">Data da Atividade *</label>
                                        <input type="date" class="form-control @error('data_atividade') is-invalid @enderror" 
                                               id="data_atividade" name="data_atividade" value="{{ old('data_atividade', date('Y-m-d')) }}" required>
                                        @error('data_atividade')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="hora_inicio" class="form-label">Hora de Início</label>
                                        <input type="time" class="form-control @error('hora_inicio') is-invalid @enderror" 
                                               id="hora_inicio" name="hora_inicio" value="{{ old('hora_inicio') }}">
                                        @error('hora_inicio')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="hora_fim" class="form-label">Hora de Fim</label>
                                        <input type="time" class="form-control @error('hora_fim') is-invalid @enderror" 
                                               id="hora_fim" name="hora_fim" value="{{ old('hora_fim') }}">
                                        @error('hora_fim')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="local" class="form-label">Local</label>
                                <input type="text" class="form-control @error('local') is-invalid @enderror" 
                                       id="local" name="local" value="{{ old('local') }}" placeholder="Endereço ou local específico">
                                @error('local')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="endereco" class="form-label">Endereço Completo</label>
                                <textarea class="form-control @error('endereco') is-invalid @enderror" 
                                          id="endereco" name="endereco" rows="2" 
                                          placeholder="Endereço completo do eleitor...">{{ old('endereco') }}</textarea>
                                @error('endereco')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="zona_eleitoral" class="form-label">Zona Eleitoral</label>
                                        <input type="text" class="form-control @error('zona_eleitoral') is-invalid @enderror" 
                                               id="zona_eleitoral" name="zona_eleitoral" value="{{ old('zona_eleitoral') }}" 
                                               placeholder="Ex: 123ª ZE">
                                        @error('zona_eleitoral')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="numero_titulo" class="form-label">Número do Título</label>
                                        <input type="text" class="form-control @error('numero_titulo') is-invalid @enderror" 
                                               id="numero_titulo" name="numero_titulo" value="{{ old('numero_titulo') }}" 
                                               placeholder="Número do título de eleitor">
                                        @error('numero_titulo')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="descricao" class="form-label">Descrição da Atividade *</label>
                                <textarea class="form-control @error('descricao') is-invalid @enderror" 
                                          id="descricao" name="descricao" rows="4" required 
                                          placeholder="Descreva detalhadamente a atividade realizada...">{{ old('descricao') }}</textarea>
                                @error('descricao')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="participantes" class="form-label">Participantes</label>
                                <textarea class="form-control @error('participantes') is-invalid @enderror" 
                                          id="participantes" name="participantes" rows="2" 
                                          placeholder="Liste os participantes da atividade...">{{ old('participantes') }}</textarea>
                                @error('participantes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="resultados" class="form-label">Resultados</label>
                                <textarea class="form-control @error('resultados') is-invalid @enderror" 
                                          id="resultados" name="resultados" rows="3" 
                                          placeholder="Descreva os resultados obtidos...">{{ old('resultados') }}</textarea>
                                @error('resultados')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="observacoes" class="form-label">Observações</label>
                                <textarea class="form-control @error('observacoes') is-invalid @enderror" 
                                          id="observacoes" name="observacoes" rows="3" 
                                          placeholder="Observações adicionais...">{{ old('observacoes') }}</textarea>
                                @error('observacoes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Upload de Arquivos -->
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">
                                        <i class="fas fa-paperclip me-2"></i>
                                        Anexos
                                    </h6>
                                </div>
                                                                 <div class="card-body">
                                     <!-- Upload de Foto de Perfil -->
                                     <div class="mb-4">
                                         <label for="foto_perfil" class="form-label">
                                             <i class="fas fa-user-circle me-1"></i>
                                             Foto de Perfil do Eleitor
                                         </label>
                                         <input type="file" class="form-control @error('foto_perfil') is-invalid @enderror" 
                                                id="foto_perfil" name="foto_perfil" accept="image/*">
                                         <div class="form-text">
                                             Foto de perfil do eleitor (máx. 2MB)
                                         </div>
                                         @error('foto_perfil')
                                             <div class="invalid-feedback">{{ $message }}</div>
                                         @enderror
                                         
                                         <!-- Preview da foto de perfil -->
                                         <div id="fotoPerfilPreview" class="mt-3 d-none">
                                             <h6>Preview da Foto de Perfil:</h6>
                                             <div class="text-center">
                                                 <img id="fotoPerfilImg" src="" class="img-fluid rounded" 
                                                      style="max-width: 200px; max-height: 200px; object-fit: cover;" alt="Foto de Perfil">
                                             </div>
                                         </div>
                                     </div>

                                     <!-- Upload de Fotos -->
                                     <div class="mb-4">
                                        <label for="fotos" class="form-label">
                                            <i class="fas fa-camera me-1"></i>
                                            Fotos
                                        </label>
                                        <input type="file" class="form-control @error('fotos.*') is-invalid @enderror" 
                                               id="fotos" name="fotos[]" multiple accept="image/*">
                                        <div class="form-text">
                                            Selecione uma ou mais fotos (máx. 2MB cada)
                                        </div>
                                        @error('fotos.*')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        
                                        <!-- Preview das fotos -->
                                        <div id="fotosPreview" class="mt-3 d-none">
                                            <h6>Preview das Fotos:</h6>
                                            <div id="fotosContainer" class="row g-2"></div>
                                        </div>
                                    </div>

                                    <!-- Upload de Documentos -->
                                    <div class="mb-4">
                                        <label for="documentos" class="form-label">
                                            <i class="fas fa-file-alt me-1"></i>
                                            Documentos
                                        </label>
                                        <input type="file" class="form-control @error('documentos.*') is-invalid @enderror" 
                                               id="documentos" name="documentos[]" multiple 
                                               accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx">
                                        <div class="form-text">
                                            Selecione documentos (máx. 5MB cada)
                                        </div>
                                        @error('documentos.*')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        
                                        <!-- Lista de documentos -->
                                        <div id="documentosPreview" class="mt-3 d-none">
                                            <h6>Documentos Selecionados:</h6>
                                            <ul id="documentosList" class="list-unstyled"></ul>
                                        </div>
                                    </div>

                                    <!-- Apoiadores Relacionados -->
                                    <div class="mb-3">
                                        <label for="apoiadores" class="form-label">
                                            <i class="fas fa-users me-1"></i>
                                            Apoiadores Relacionados
                                        </label>
                                        <select class="form-select" id="apoiadores" name="apoiadores[]" multiple>
                                            @foreach($apoiadores as $apoiador)
                                                <option value="{{ $apoiador->id }}" {{ in_array($apoiador->id, old('apoiadores', [])) ? 'selected' : '' }}>
                                                    {{ $apoiador->nome }} - {{ $apoiador->bairro ?? 'N/A' }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="form-text">
                                            Selecione os apoiadores relacionados (opcional)
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botões -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('registros.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-1"></i>Voltar
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save me-1"></i>Salvar Registro
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Preview de foto de perfil
    const fotoPerfilInput = document.getElementById('foto_perfil');
    const fotoPerfilPreview = document.getElementById('fotoPerfilPreview');
    const fotoPerfilImg = document.getElementById('fotoPerfilImg');

    fotoPerfilInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            const file = this.files[0];
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    fotoPerfilImg.src = e.target.result;
                    fotoPerfilPreview.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            }
        } else {
            fotoPerfilPreview.classList.add('d-none');
        }
    });

    // Preview de fotos
    const fotosInput = document.getElementById('fotos');
    const fotosPreview = document.getElementById('fotosPreview');
    const fotosContainer = document.getElementById('fotosContainer');

    fotosInput.addEventListener('change', function() {
        fotosContainer.innerHTML = '';
        
        if (this.files.length > 0) {
            fotosPreview.classList.remove('d-none');
            
            Array.from(this.files).forEach((file, index) => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const col = document.createElement('div');
                        col.className = 'col-6';
                        col.innerHTML = `
                            <div class="card">
                                <img src="${e.target.result}" class="card-img-top" style="height: 100px; object-fit: cover;" alt="Preview">
                                <div class="card-body p-2">
                                    <small class="text-muted">${file.name}</small>
                                </div>
                            </div>
                        `;
                        fotosContainer.appendChild(col);
                    };
                    reader.readAsDataURL(file);
                }
            });
        } else {
            fotosPreview.classList.add('d-none');
        }
    });

    // Preview de documentos
    const documentosInput = document.getElementById('documentos');
    const documentosPreview = document.getElementById('documentosPreview');
    const documentosList = document.getElementById('documentosList');

    documentosInput.addEventListener('change', function() {
        documentosList.innerHTML = '';
        
        if (this.files.length > 0) {
            documentosPreview.classList.remove('d-none');
            
            Array.from(this.files).forEach((file, index) => {
                const li = document.createElement('li');
                li.className = 'mb-2';
                li.innerHTML = `
                    <div class="d-flex align-items-center">
                        <i class="fas fa-file me-2 text-primary"></i>
                        <div class="flex-grow-1">
                            <small class="d-block">${file.name}</small>
                            <small class="text-muted">${(file.size / 1024 / 1024).toFixed(2)} MB</small>
                        </div>
                    </div>
                `;
                documentosList.appendChild(li);
            });
        } else {
            documentosPreview.classList.add('d-none');
        }
    });
});
</script>
@endpush 