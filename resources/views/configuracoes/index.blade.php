@extends('layouts.app')

@section('title', 'Configurações do Sistema')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cog"></i>
                        Configurações do Sistema
                    </h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('configuracoes.update') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Informações Gerais</h5>
                                
                                <div class="form-group">
                                    <label for="sistema_nome">Nome do Sistema *</label>
                                    <input type="text" name="sistema_nome" id="sistema_nome" 
                                           class="form-control @error('sistema_nome') is-invalid @enderror" 
                                           value="{{ old('sistema_nome', $configuracoes['sistema_nome']) }}" required>
                                    @error('sistema_nome')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="sistema_descricao">Descrição do Sistema</label>
                                    <textarea name="sistema_descricao" id="sistema_descricao" rows="3" 
                                              class="form-control @error('sistema_descricao') is-invalid @enderror">{{ old('sistema_descricao', $configuracoes['sistema_descricao']) }}</textarea>
                                    @error('sistema_descricao')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="email_contato">Email de Contato *</label>
                                    <input type="email" name="email_contato" id="email_contato" 
                                           class="form-control @error('email_contato') is-invalid @enderror" 
                                           value="{{ old('email_contato', $configuracoes['email_contato']) }}" required>
                                    @error('email_contato')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="telefone_contato">Telefone de Contato</label>
                                    <input type="text" name="telefone_contato" id="telefone_contato" 
                                           class="form-control @error('telefone_contato') is-invalid @enderror" 
                                           value="{{ old('telefone_contato', $configuracoes['telefone_contato']) }}">
                                    @error('telefone_contato')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="endereco_contato">Endereço de Contato</label>
                                    <input type="text" name="endereco_contato" id="endereco_contato" 
                                           class="form-control @error('endereco_contato') is-invalid @enderror" 
                                           value="{{ old('endereco_contato', $configuracoes['endereco_contato']) }}">
                                    @error('endereco_contato')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <h5>Configurações Técnicas</h5>
                                
                                <div class="form-group">
                                    <label for="timezone">Fuso Horário *</label>
                                    <select name="timezone" id="timezone" class="form-control @error('timezone') is-invalid @enderror" required>
                                        <option value="America/Sao_Paulo" {{ old('timezone', $configuracoes['timezone']) == 'America/Sao_Paulo' ? 'selected' : '' }}>
                                            America/Sao_Paulo (Brasília)
                                        </option>
                                        <option value="America/Manaus" {{ old('timezone', $configuracoes['timezone']) == 'America/Manaus' ? 'selected' : '' }}>
                                            America/Manaus (Manaus)
                                        </option>
                                        <option value="America/Belem" {{ old('timezone', $configuracoes['timezone']) == 'America/Belem' ? 'selected' : '' }}>
                                            America/Belem (Belém)
                                        </option>
                                        <option value="America/Fortaleza" {{ old('timezone', $configuracoes['timezone']) == 'America/Fortaleza' ? 'selected' : '' }}>
                                            America/Fortaleza (Fortaleza)
                                        </option>
                                        <option value="America/Recife" {{ old('timezone', $configuracoes['timezone']) == 'America/Recife' ? 'selected' : '' }}>
                                            America/Recife (Recife)
                                        </option>
                                        <option value="America/Noronha" {{ old('timezone', $configuracoes['timezone']) == 'America/Noronha' ? 'selected' : '' }}>
                                            America/Noronha (Fernando de Noronha)
                                        </option>
                                    </select>
                                    @error('timezone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="locale">Idioma *</label>
                                    <select name="locale" id="locale" class="form-control @error('locale') is-invalid @enderror" required>
                                        <option value="pt_BR" {{ old('locale', $configuracoes['locale']) == 'pt_BR' ? 'selected' : '' }}>
                                            Português (Brasil)
                                        </option>
                                        <option value="en" {{ old('locale', $configuracoes['locale']) == 'en' ? 'selected' : '' }}>
                                            English
                                        </option>
                                        <option value="es" {{ old('locale', $configuracoes['locale']) == 'es' ? 'selected' : '' }}>
                                            Español
                                        </option>
                                    </select>
                                    @error('locale')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="limite_upload">Limite de Upload (MB) *</label>
                                    <input type="number" name="limite_upload" id="limite_upload" 
                                           class="form-control @error('limite_upload') is-invalid @enderror" 
                                           value="{{ old('limite_upload', $configuracoes['limite_upload']) }}" 
                                           min="1" max="10000" required>
                                    @error('limite_upload')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h5>Configurações Avançadas</h5>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" name="debug_mode" id="debug_mode" 
                                                       class="custom-control-input" value="1" 
                                                       {{ old('debug_mode', $configuracoes['debug_mode']) ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="debug_mode">
                                                    Modo Debug
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" name="manutencao" id="manutencao" 
                                                       class="custom-control-input" value="1" 
                                                       {{ old('manutencao', $configuracoes['manutencao']) ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="manutencao">
                                                    Modo Manutenção
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" name="backup_automatico" id="backup_automatico" 
                                                       class="custom-control-input" value="1" 
                                                       {{ old('backup_automatico', $configuracoes['backup_automatico']) ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="backup_automatico">
                                                    Backup Automático
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" name="notificacoes_email" id="notificacoes_email" 
                                                       class="custom-control-input" value="1" 
                                                       {{ old('notificacoes_email', $configuracoes['notificacoes_email']) ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="notificacoes_email">
                                                    Notificações por Email
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" name="notificacoes_push" id="notificacoes_push" 
                                                       class="custom-control-input" value="1" 
                                                       {{ old('notificacoes_push', $configuracoes['notificacoes_push']) ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="notificacoes_push">
                                                    Notificações Push
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Salvar Configurações
                                    </button>
                                    <a href="{{ route('configuracoes.cache') }}" class="btn btn-warning">
                                        <i class="fas fa-broom"></i> Gerenciar Cache
                                    </a>
                                    <a href="{{ route('configuracoes.logs') }}" class="btn btn-info">
                                        <i class="fas fa-file-alt"></i> Ver Logs
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 