@extends('layouts.app')

@section('title', 'Detalhes do Membro')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-user me-2"></i>
                    Detalhes do Membro
                </h1>
                <div>
                    <a href="{{ route('equipe-gabinete.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Voltar
                    </a>
                    <a href="{{ route('equipe-gabinete.edit', $membro) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-1"></i>
                        Editar
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <!-- Card do Membro -->
                    <div class="card">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="fas fa-user-circle fa-5x text-primary"></i>
                            </div>
                            <h4 class="card-title">{{ $membro->nome }}</h4>
                            <p class="text-muted">{{ $membro->funcao_label }}</p>
                            @if($membro->ativo)
                                <span class="badge bg-success">Ativo</span>
                            @else
                                <span class="badge bg-secondary">Inativo</span>
                            @endif
                        </div>
                    </div>

                    <!-- Informações de Contato -->
                    <div class="card mt-3">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-phone me-2"></i>
                                Contato
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                <strong>Telefone:</strong><br>
                                <a href="tel:{{ $membro->telefone }}">{{ $membro->telefone }}</a>
                            </div>
                            @if($membro->email)
                            <div class="mb-2">
                                <strong>E-mail:</strong><br>
                                <a href="mailto:{{ $membro->email }}">{{ $membro->email }}</a>
                            </div>
                            @endif
                            @if($membro->facebook)
                            <div class="mb-2">
                                <strong>Facebook:</strong><br>
                                <a href="{{ $membro->facebook }}" target="_blank">
                                    <i class="fab fa-facebook"></i> Ver perfil
                                </a>
                            </div>
                            @endif
                            @if($membro->instagram)
                            <div class="mb-2">
                                <strong>Instagram:</strong><br>
                                <a href="{{ $membro->instagram }}" target="_blank">
                                    <i class="fab fa-instagram"></i> Ver perfil
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <!-- Informações Profissionais -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-briefcase me-2"></i>
                                Informações Profissionais
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Função:</strong></td>
                                            <td>{{ $membro->funcao_label }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Data de Admissão:</strong></td>
                                            <td>{{ $membro->data_admissao ? $membro->data_admissao->format('d/m/Y') : '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Salário:</strong></td>
                                            <td>R$ {{ number_format($membro->salario, 2, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Regime:</strong></td>
                                            <td>{{ $membro->regime_contratacao_label ?? '-' }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Tempo na Equipe:</strong></td>
                                            <td>{{ $membro->tempo_equipe }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Status:</strong></td>
                                            <td>
                                                @if($membro->ativo)
                                                    <span class="badge bg-success">Ativo</span>
                                                @else
                                                    <span class="badge bg-secondary">Inativo</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @if($membro->indicado_por)
                                        <tr>
                                            <td><strong>Indicado por:</strong></td>
                                            <td>{{ $membro->indicado_por }}</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td><strong>Membro desde:</strong></td>
                                            <td>{{ $membro->created_at->format('d/m/Y') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informações Pessoais -->
                    @if($membro->cpf || $membro->endereco)
                    <div class="card mt-3">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-user me-2"></i>
                                Informações Pessoais
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @if($membro->cpf)
                                <div class="col-md-6">
                                    <strong>CPF:</strong><br>
                                    {{ $membro->cpf }}
                                </div>
                                @endif
                                @if($membro->endereco)
                                <div class="col-md-6">
                                    <strong>Endereço:</strong><br>
                                    {{ $membro->endereco }}
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Observações -->
                    @if($membro->observacoes)
                    <div class="card mt-3">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-sticky-note me-2"></i>
                                Observações
                            </h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-0">{{ $membro->observacoes }}</p>
                        </div>
                    </div>
                    @endif

                    <!-- Estatísticas do Membro -->
                    <div class="card mt-3">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-chart-bar me-2"></i>
                                Estatísticas
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    <div class="border rounded p-3">
                                        <h4 class="text-primary">{{ $estatisticas['acoes_realizadas'] ?? 0 }}</h4>
                                        <small class="text-muted">Ações Realizadas</small>
                                    </div>
                                </div>
                                <div class="col-md-3 text-center">
                                    <div class="border rounded p-3">
                                        <h4 class="text-success">{{ $estatisticas['projetos_coordenados'] ?? 0 }}</h4>
                                        <small class="text-muted">Projetos Coordenados</small>
                                    </div>
                                </div>
                                <div class="col-md-3 text-center">
                                    <div class="border rounded p-3">
                                        <h4 class="text-info">{{ $estatisticas['reunioes_participadas'] ?? 0 }}</h4>
                                        <small class="text-muted">Reuniões Participadas</small>
                                    </div>
                                </div>
                                <div class="col-md-3 text-center">
                                    <div class="border rounded p-3">
                                        <h4 class="text-warning">{{ $estatisticas['tempo_equipe_meses'] ?? 0 }}</h4>
                                        <small class="text-muted">Meses na Equipe</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 