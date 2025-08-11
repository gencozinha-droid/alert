@extends('layouts.app')

@section('title', 'Dashboard - ALERT')
@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center">
                <h1 class="mb-4">Dashboard ALERT</h1>
                <p class="lead">Bem-vindo, {{ auth()->user()->name }}!</p>
                
                <!-- Aba Rápida -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card border-info">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-bolt me-2"></i>
                                    Aba Rápida - Links Úteis
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <a href="https://www.marica.rj.gov.br/orgao/ictim/" target="_blank" class="btn btn-outline-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                                            <i class="fas fa-microchip fa-2x mb-2"></i>
                                            <span>ICTIM</span>
                                            <small class="text-muted">Instituto de Ciência, Tecnologia e Inovação</small>
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="https://www.marica.rj.gov.br/" target="_blank" class="btn btn-outline-success w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                                            <i class="fas fa-city fa-2x mb-2"></i>
                                            <span>Prefeitura</span>
                                            <small class="text-muted">Site Oficial de Maricá</small>
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="https://www.marica.rj.gov.br/transparencia/" target="_blank" class="btn btn-outline-warning w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                                            <i class="fas fa-chart-bar fa-2x mb-2"></i>
                                            <span>Transparência</span>
                                            <small class="text-muted">Portal da Transparência</small>
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="https://www.eptmarica.rj.gov.br/" target="_blank" class="btn btn-outline-info w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                                            <i class="fas fa-bus fa-2x mb-2"></i>
                                            <span>EPT</span>
                                            <small class="text-muted">Empresa Pública de Transportes</small>
                                        </a>
                                    </div>
                                </div>
                                
                                <!-- Links Adicionais -->
                                <div class="row mt-3">
                                    <div class="col-md-4 mb-3">
                                        <a href="https://www.marica.rj.gov.br/noticias/" target="_blank" class="btn btn-outline-secondary w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                                            <i class="fas fa-newspaper fa-2x mb-2"></i>
                                            <span>Notícias</span>
                                            <small class="text-muted">Últimas Notícias</small>
                                        </a>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <a href="https://marica.rj.leg.br/" target="_blank" class="btn btn-outline-dark w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                                            <i class="fas fa-landmark fa-2x mb-2"></i>
                                            <span>Câmara</span>
                                            <small class="text-muted">Câmara Municipal de Maricá</small>
                                        </a>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <a href="https://www.marica.rj.gov.br/fale-conosco/" target="_blank" class="btn btn-outline-danger w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                                            <i class="fas fa-phone fa-2x mb-2"></i>
                                            <span>Fale Conosco</span>
                                            <small class="text-muted">Central 156</small>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Estatísticas Principais -->
                <div class="row mt-5">
                    <div class="col-md-3 mb-4">
                        <div class="card bg-primary text-white h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-users fa-2x"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="card-title mb-1">Total Apoiadores</h5>
                                        <h2 class="mb-0">{{ $totalApoiadores ?? 0 }}</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="card-title mb-1">Tarefas Urgentes</h5>
                                        <h2 class="mb-0">{{ $estatisticas['tarefas_urgentes'] ?? 0 }}</h2>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-exclamation-triangle fa-3x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card bg-danger text-white h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-tasks fa-2x"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="card-title mb-1">Demandas Urgentes</h5>
                                        <h2 class="mb-0">{{ $demandasUrgentes ?? 0 }}</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card bg-success text-white h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-comments fa-2x"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="card-title mb-1">Engajamentos</h5>
                                        <h2 class="mb-0">{{ $totalEngajamentos ?? 0 }}</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Área de Impedimentos -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card border-danger">
                            <div class="card-header bg-danger text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-ban me-2"></i>
                                    Área de Impedimentos
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="card bg-light">
                                            <div class="card-body text-center">
                                                <i class="fas fa-exclamation-circle text-danger fa-3x mb-3"></i>
                                                <h4 class="text-danger">{{ $impedimentosAtivos ?? 0 }}</h4>
                                                <p class="mb-0">Impedimentos Ativos</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card bg-light">
                                            <div class="card-body text-center">
                                                <i class="fas fa-clock text-warning fa-3x mb-3"></i>
                                                <h4 class="text-warning">{{ $impedimentosPendentes ?? 0 }}</h4>
                                                <p class="mb-0">Pendentes de Resolução</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card bg-light">
                                            <div class="card-body text-center">
                                                <i class="fas fa-check-circle text-success fa-3x mb-3"></i>
                                                <h4 class="text-success">{{ $impedimentosResolvidos ?? 0 }}</h4>
                                                <p class="mb-0">Resolvidos este Mês</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row mt-3">
                                    <div class="col-12">
                                        <h6 class="text-muted">Tipos de Impedimentos:</h6>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="d-flex align-items-center mb-2">
                                                    <span class="badge bg-danger me-2">Infraestrutura</span>
                                                    <small>{{ $impedimentosInfraestrutura ?? 0 }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="d-flex align-items-center mb-2">
                                                    <span class="badge bg-warning me-2">Licenciamento</span>
                                                    <small>{{ $impedimentosLicenciamento ?? 0 }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="d-flex align-items-center mb-2">
                                                    <span class="badge bg-info me-2">Recursos</span>
                                                    <small>{{ $impedimentosRecursos ?? 0 }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="d-flex align-items-center mb-2">
                                                    <span class="badge bg-secondary me-2">Outros</span>
                                                    <small>{{ $impedimentosOutros ?? 0 }}</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Área de Obras -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card border-primary">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-hard-hat me-2"></i>
                                    Área de Obras
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="card bg-light">
                                            <div class="card-body text-center">
                                                <i class="fas fa-play-circle text-primary fa-3x mb-3"></i>
                                                <h4 class="text-primary">{{ $obrasEmAndamento ?? 0 }}</h4>
                                                <p class="mb-0">Em Andamento</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card bg-light">
                                            <div class="card-body text-center">
                                                <i class="fas fa-pause-circle text-warning fa-3x mb-3"></i>
                                                <h4 class="text-warning">{{ $obrasPausadas ?? 0 }}</h4>
                                                <p class="mb-0">Pausadas</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card bg-light">
                                            <div class="card-body text-center">
                                                <i class="fas fa-check-circle text-success fa-3x mb-3"></i>
                                                <h4 class="text-success">{{ $obrasConcluidas ?? 0 }}</h4>
                                                <p class="mb-0">Concluídas</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card bg-light">
                                            <div class="card-body text-center">
                                                <i class="fas fa-calendar-alt text-info fa-3x mb-3"></i>
                                                <h4 class="text-info">{{ $obrasPrevistas ?? 0 }}</h4>
                                                <p class="mb-0">Previstas</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row mt-3">
                                    <div class="col-12">
                                        <h6 class="text-muted">Categorias de Obras:</h6>
                                        <div class="row">
                                            <div class="col-md-2">
                                                <div class="d-flex align-items-center mb-2">
                                                    <span class="badge bg-primary me-2">Infraestrutura</span>
                                                    <small>{{ $obrasInfraestrutura ?? 0 }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="d-flex align-items-center mb-2">
                                                    <span class="badge bg-success me-2">Saúde</span>
                                                    <small>{{ $obrasSaude ?? 0 }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="d-flex align-items-center mb-2">
                                                    <span class="badge bg-info me-2">Educação</span>
                                                    <small>{{ $obrasEducacao ?? 0 }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="d-flex align-items-center mb-2">
                                                    <span class="badge bg-warning me-2">Transporte</span>
                                                    <small>{{ $obrasTransporte ?? 0 }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="d-flex align-items-center mb-2">
                                                    <span class="badge bg-secondary me-2">Segurança</span>
                                                    <small>{{ $obrasSeguranca ?? 0 }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="d-flex align-items-center mb-2">
                                                    <span class="badge bg-dark me-2">Outros</span>
                                                    <small>{{ $obrasOutros ?? 0 }}</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Progresso das Obras -->
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <h6 class="text-muted">Progresso Geral das Obras:</h6>
                                        <div class="progress" style="height: 25px;">
                                            <div class="progress-bar bg-success" style="width: {{ $progressoObras ?? 0 }}%">
                                                {{ $progressoObras ?? 0 }}% Concluído
                                            </div>
                                        </div>
                                        <small class="text-muted">Meta: 85% de conclusão até o final do ano</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Resumo do Sistema -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-chart-line me-2"></i>
                                    Resumo do Sistema
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6>Funcionalidades Disponíveis:</h6>
                                        <ul class="list-unstyled">
                                            <li><i class="fas fa-check text-success me-2"></i>Gestão de Apoiadores</li>
                                            <li><i class="fas fa-check text-success me-2"></i>Controle de Reclamações</li>
                                            <li><i class="fas fa-check text-success me-2"></i>Kanban (Tarefas & Demandas)</li>
                                            <li><i class="fas fa-check text-success me-2"></i>Gestão de Obras</li>
                                            <li><i class="fas fa-check text-success me-2"></i>Relatórios e Estatísticas</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Informações do Usuário:</h6>
                                        <ul class="list-unstyled">
                                            <li><strong>Nome:</strong> {{ auth()->user()->name }}</li>
                                            <li><strong>Email:</strong> {{ auth()->user()->email }}</li>
                                            <li><strong>Último Acesso:</strong> {{ auth()->user()->updated_at->format('d/m/Y H:i') }}</li>
                                        </ul>
                                        
                                        <h6 class="mt-3">Alertas Importantes:</h6>
                                        <ul class="list-unstyled">
                                            @if(($impedimentosAtivos ?? 0) > 0)
                                                <li><i class="fas fa-exclamation-triangle text-danger me-2"></i>{{ $impedimentosAtivos }} impedimentos ativos</li>
                                            @endif
                                            @if(($obrasPausadas ?? 0) > 0)
                                                <li><i class="fas fa-pause-circle text-warning me-2"></i>{{ $obrasPausadas }} obras pausadas</li>
                                            @endif
                                            @if(($reclamacoesAbertas ?? 0) > 10)
                                                <li><i class="fas fa-exclamation-triangle text-warning me-2"></i>Muitas reclamações em aberto</li>
                                            @endif
                                        </ul>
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