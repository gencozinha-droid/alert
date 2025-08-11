@extends('layouts.app')

@section('title', 'Detalhes do Apoiador - ALERT')
@section('page-title', 'Detalhes do Apoiador')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-user me-2"></i>
                    {{ $apoiador->nome }}
                </h5>
                <div>
                    <a href="{{ route('apoiadores.edit', $apoiador) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit me-2"></i>Editar
                    </a>
                    <a href="{{ route('apoiadores.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-2"></i>Voltar
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-3">Informações Pessoais</h6>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Nome:</strong></td>
                                        <td>{{ $apoiador->nome }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Email:</strong></td>
                                        <td>{{ $apoiador->email }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Telefone:</strong></td>
                                        <td>{{ $apoiador->telefone }}</td>
                                    </tr>
                                    @if($apoiador->data_nascimento)
                                    <tr>
                                        <td><strong>Data de Nascimento:</strong></td>
                                        <td>{{ $apoiador->data_nascimento->format('d/m/Y') }}</td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <td><strong>Status:</strong></td>
                                        <td>
                                            @if($apoiador->ativo)
                                                <span class="badge bg-success">Ativo</span>
                                            @else
                                                <span class="badge bg-secondary">Inativo</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            
                            <div class="col-md-6">
                                <h6 class="text-muted mb-3">Endereço</h6>
                                <table class="table table-borderless">
                                    @if($apoiador->endereco)
                                    <tr>
                                        <td><strong>Endereço:</strong></td>
                                        <td>{{ $apoiador->endereco }}</td>
                                    </tr>
                                    @endif
                                    @if($apoiador->bairro)
                                    <tr>
                                        <td><strong>Bairro:</strong></td>
                                        <td>{{ $apoiador->bairro }}</td>
                                    </tr>
                                    @endif
                                    @if($apoiador->cidade)
                                    <tr>
                                        <td><strong>Cidade:</strong></td>
                                        <td>{{ $apoiador->cidade }}, {{ $apoiador->estado }}</td>
                                    </tr>
                                    @endif
                                    @if($apoiador->cep)
                                    <tr>
                                        <td><strong>CEP:</strong></td>
                                        <td>{{ $apoiador->cep }}</td>
                                    </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                        
                        @if($apoiador->observacoes)
                        <div class="mt-4">
                            <h6 class="text-muted mb-3">Observações</h6>
                            <p class="text-muted">{{ $apoiador->observacoes }}</p>
                        </div>
                        @endif
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <div class="avatar-lg mx-auto mb-3">
                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 80px; height: 80px; font-size: 2rem;">
                                        {{ strtoupper(substr($apoiador->nome, 0, 1)) }}
                                    </div>
                                </div>
                                <h5>{{ $apoiador->nome }}</h5>
                                <p class="text-muted">{{ $apoiador->email }}</p>
                                
                                <div class="row text-center mt-4">
                                    <div class="col-6">
                                        <h4 class="text-primary">{{ $apoiador->reclamacoes->count() }}</h4>
                                        <small class="text-muted">Reclamações</small>
                                    </div>
                                    <div class="col-6">
                                        <h4 class="text-success">{{ $apoiador->engajamentos->count() }}</h4>
                                        <small class="text-muted">Engajamentos</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                @if($apoiador->documentos->count() > 0)
                <div class="mt-4">
                    <h6 class="text-muted mb-3">
                        <i class="fas fa-file me-2"></i>
                        Documentos ({{ $apoiador->documentos->count() }})
                    </h6>
                    <div class="row">
                        @foreach($apoiador->documentos as $documento)
                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-file-pdf fa-2x text-danger"></i>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-1">{{ $documento->nome_original }}</h6>
                                            <small class="text-muted">{{ $documento->tamanho_formatado }}</small>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <a href="{{ route('documentos.download', ['apoiador' => $apoiador, 'documento' => $documento]) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-download me-2"></i>Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
                
                @if($apoiador->reclamacoes->count() > 0)
                <div class="mt-4">
                    <h6 class="text-muted mb-3">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Reclamações Recentes
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Título</th>
                                    <th>Status</th>
                                    <th>Data</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($apoiador->reclamacoes->take(5) as $reclamacao)
                                <tr>
                                    <td>{{ $reclamacao->titulo }}</td>
                                    <td>
                                        <span class="badge bg-{{ $reclamacao->status_color }}">
                                            {{ $reclamacao->status }}
                                        </span>
                                    </td>
                                    <td>{{ $reclamacao->created_at->format('d/m/Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 