@extends('layouts.app')

@section('title', 'Gerenciar Cache')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-broom"></i>
                        Gerenciar Cache
                    </h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-trash"></i>
                                        Limpar Cache
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted">
                                        Limpar o cache pode melhorar o desempenho do sistema, mas pode causar 
                                        uma pequena lentidão na primeira requisição após a limpeza.
                                    </p>
                                    
                                    <form action="{{ route('configuracoes.limpar-cache') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-warning" 
                                                onclick="return confirm('Tem certeza que deseja limpar todo o cache?')">
                                            <i class="fas fa-broom"></i> Limpar Todo o Cache
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-info-circle"></i>
                                        Informações do Cache
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="info-box">
                                                <span class="info-box-icon bg-info">
                                                    <i class="fas fa-database"></i>
                                                </span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">Cache de Aplicação</span>
                                                    <span class="info-box-number">Ativo</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="info-box">
                                                <span class="info-box-icon bg-success">
                                                    <i class="fas fa-route"></i>
                                                </span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">Cache de Rotas</span>
                                                    <span class="info-box-number">Ativo</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <div class="info-box">
                                                <span class="info-box-icon bg-warning">
                                                    <i class="fas fa-eye"></i>
                                                </span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">Cache de Views</span>
                                                    <span class="info-box-number">Ativo</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="info-box">
                                                <span class="info-box-icon bg-primary">
                                                    <i class="fas fa-cog"></i>
                                                </span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">Cache de Config</span>
                                                    <span class="info-box-number">Ativo</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-tools"></i>
                                        Comandos Artisan
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="card">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-route fa-2x text-primary mb-2"></i>
                                                    <h6>Cache de Rotas</h6>
                                                    <p class="text-muted small">Limpa o cache de rotas</p>
                                                    <button class="btn btn-sm btn-outline-primary" disabled>
                                                        <i class="fas fa-play"></i> Executar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-4">
                                            <div class="card">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-eye fa-2x text-warning mb-2"></i>
                                                    <h6>Cache de Views</h6>
                                                    <p class="text-muted small">Limpa o cache de views</p>
                                                    <button class="btn btn-sm btn-outline-warning" disabled>
                                                        <i class="fas fa-play"></i> Executar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-4">
                                            <div class="card">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-cog fa-2x text-info mb-2"></i>
                                                    <h6>Cache de Config</h6>
                                                    <p class="text-muted small">Limpa o cache de configurações</p>
                                                    <button class="btn btn-sm btn-outline-info" disabled>
                                                        <i class="fas fa-play"></i> Executar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <h5><i class="fas fa-info-circle"></i> Dicas sobre Cache</h5>
                                <ul>
                                    <li><strong>Cache de Aplicação:</strong> Armazena dados frequentemente acessados</li>
                                    <li><strong>Cache de Rotas:</strong> Acelera o roteamento da aplicação</li>
                                    <li><strong>Cache de Views:</strong> Melhora o tempo de renderização</li>
                                    <li><strong>Cache de Config:</strong> Otimiza o carregamento de configurações</li>
                                </ul>
                                <p class="mb-0">
                                    <strong>Nota:</strong> Em ambiente de desenvolvimento, é recomendado manter o cache desabilitado 
                                    para facilitar o debug. Em produção, mantenha o cache habilitado para melhor performance.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <a href="{{ route('configuracoes.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Voltar às Configurações
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 