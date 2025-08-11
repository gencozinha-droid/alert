@extends('layouts.app')

@section('title', 'Detalhes da Entidade')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-building text-primary me-2"></i>
                        {{ $entidade->nome }}
                    </h1>
                    <p class="text-muted mb-0">{{ $entidade->tipo_label }}</p>
                </div>
                <div>
                    <a href="{{ route('entidades.edit', $entidade) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>
                        Editar
                    </a>
                    <a href="{{ route('entidades.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>
                        Voltar
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-info-circle me-2"></i>
                                Informações Básicas
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Nome:</strong> {{ $entidade->nome }}</p>
                                    <p><strong>Tipo:</strong> {{ $entidade->tipo_label }}</p>
                                    <p><strong>CNPJ:</strong> {{ $entidade->cnpj ?? 'N/A' }}</p>
                                    <p><strong>Status:</strong> 
                                        <span class="badge bg-{{ $entidade->status_color }}">
                                            {{ ucfirst($entidade->status) }}
                                        </span>
                                    </p>
                                    @if($entidade->area_atuacao)
                                        <p><strong>Área de Atuação:</strong> {{ $entidade->area_atuacao }}</p>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Endereço:</strong> {{ $entidade->endereco }}</p>
                                    <p><strong>Bairro:</strong> {{ $entidade->bairro }}</p>
                                    <p><strong>Cidade:</strong> {{ $entidade->cidade }}/{{ $entidade->estado }}</p>
                                    <p><strong>CEP:</strong> {{ $entidade->cep }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-phone me-2"></i>
                                Contato
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    @if($entidade->telefone)
                                        <p><strong>Telefone:</strong> {{ $entidade->telefone }}</p>
                                    @endif
                                    @if($entidade->email)
                                        <p><strong>E-mail:</strong> 
                                            <a href="mailto:{{ $entidade->email }}">{{ $entidade->email }}</a>
                                        </p>
                                    @endif
                                    @if($entidade->website)
                                        <p><strong>Website:</strong> 
                                            <a href="{{ $entidade->website }}" target="_blank">{{ $entidade->website }}</a>
                                        </p>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    @if($entidade->responsavel_nome)
                                        <p><strong>Responsável:</strong> {{ $entidade->responsavel_nome }}</p>
                                        @if($entidade->responsavel_cargo)
                                            <p><strong>Cargo:</strong> {{ $entidade->responsavel_cargo }}</p>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- Estatísticas -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-chart-bar me-2"></i>
                                Estatísticas
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6">
                                    <h4 class="text-primary">{{ $entidade->contatos()->count() }}</h4>
                                    <small class="text-muted">Contatos</small>
                                </div>
                                <div class="col-6">
                                    <h4 class="text-success">{{ $entidade->encontros()->count() }}</h4>
                                    <small class="text-muted">Encontros</small>
                                </div>
                            </div>
                            <div class="row text-center mt-3">
                                <div class="col-6">
                                    <h4 class="text-warning">{{ $entidade->encontrosFuturos()->count() }}</h4>
                                    <small class="text-muted">Agendados</small>
                                </div>
                                <div class="col-6">
                                    <h4 class="text-info">{{ $entidade->encontrosRealizados()->count() }}</h4>
                                    <small class="text-muted">Realizados</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ações Rápidas -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-bolt me-2"></i>
                                Ações Rápidas
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('encontros.create', ['entidade_id' => $entidade->id]) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-calendar-plus me-2"></i>
                                    Novo Encontro
                                </a>
                                <a href="{{ route('contatos-entidades.create', ['entidade_id' => $entidade->id]) }}" class="btn btn-success btn-sm">
                                    <i class="fas fa-user-plus me-2"></i>
                                    Novo Contato
                                </a>
                                <a href="{{ route('encontros.por-entidade', $entidade) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-list me-2"></i>
                                    Ver Encontros
                                </a>
                                <a href="{{ route('contatos-entidades.por-entidade', $entidade) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-address-book me-2"></i>
                                    Ver Contatos
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h6 class="card-title mb-0">
                                <i class="fas fa-chart-pie me-2"></i>
                                Status
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge bg-{{ $entidade->status_color }} me-2">
                                    {{ ucfirst($entidade->status) }}
                                </span>
                                <small class="text-muted">Status atual</small>
                            </div>
                            @if($entidade->parceiro_strategico)
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-warning me-2">
                                        <i class="fas fa-star me-1"></i>Estratégico
                                    </span>
                                    <small class="text-muted">Parceiro estratégico</small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seção de Contatos -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-address-book me-2"></i>
                                Contatos da Entidade
                            </h5>
                            <a href="{{ route('contatos-entidades.create', ['entidade_id' => $entidade->id]) }}" class="btn btn-success btn-sm">
                                <i class="fas fa-plus me-2"></i>
                                Novo Contato
                            </a>
                        </div>
                        <div class="card-body">
                            @if($entidade->contatos()->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Nome</th>
                                                <th>Cargo</th>
                                                <th>Telefone</th>
                                                <th>Email</th>
                                                <th>Principal</th>
                                                <th>Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($entidade->contatos()->orderBy('contato_principal', 'desc')->orderBy('nome')->get() as $contato)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $contato->nome }}</strong>
                                                        @if($contato->departamento)
                                                            <br><small class="text-muted">{{ $contato->departamento }}</small>
                                                        @endif
                                                    </td>
                                                    <td>{{ $contato->cargo ?? 'N/A' }}</td>
                                                    <td>
                                                        @if($contato->telefone_formatado)
                                                            <i class="fas fa-phone text-muted me-1"></i>
                                                            {{ $contato->telefone_formatado }}
                                                        @endif
                                                        @if($contato->celular_formatado)
                                                            <br><i class="fas fa-mobile-alt text-muted me-1"></i>
                                                            {{ $contato->celular_formatado }}
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($contato->email)
                                                            <a href="mailto:{{ $contato->email }}">{{ $contato->email }}</a>
                                                        @else
                                                            N/A
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($contato->contato_principal)
                                                            <span class="badge bg-success">Principal</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="btn-group btn-group-sm">
                                                            <a href="{{ route('contatos-entidades.show', $contato) }}" class="btn btn-info">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="{{ route('contatos-entidades.edit', $contato) }}" class="btn btn-warning">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-address-book fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Nenhum contato cadastrado para esta entidade.</p>
                                    <a href="{{ route('contatos-entidades.create', ['entidade_id' => $entidade->id]) }}" class="btn btn-success">
                                        <i class="fas fa-plus me-2"></i>
                                        Adicionar Primeiro Contato
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seção de Encontros -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-calendar-alt me-2"></i>
                                Encontros Recentes
                            </h5>
                            <a href="{{ route('encontros.create', ['entidade_id' => $entidade->id]) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-2"></i>
                                Novo Encontro
                            </a>
                        </div>
                        <div class="card-body">
                            @if($entidade->encontros()->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Data</th>
                                                <th>Título</th>
                                                <th>Tipo</th>
                                                <th>Status</th>
                                                <th>Responsável</th>
                                                <th>Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($entidade->encontros()->with('user')->orderBy('data_encontro', 'desc')->limit(5)->get() as $encontro)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $encontro->data_formatada }}</strong>
                                                        @if($encontro->hora_formatada)
                                                            <br><small class="text-muted">{{ $encontro->hora_formatada }}</small>
                                                        @endif
                                                    </td>
                                                    <td>{{ $encontro->titulo }}</td>
                                                    <td>
                                                        <span class="badge bg-info">{{ $encontro->tipo_label }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-{{ $encontro->status_color }}">
                                                            {{ $encontro->status_label }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $encontro->user->name }}</td>
                                                    <td>
                                                        <div class="btn-group btn-group-sm">
                                                            <a href="{{ route('encontros.show', $encontro) }}" class="btn btn-info">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="{{ route('encontros.edit', $encontro) }}" class="btn btn-warning">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="text-center mt-3">
                                    <a href="{{ route('encontros.por-entidade', $entidade) }}" class="btn btn-outline-primary">
                                        <i class="fas fa-list me-2"></i>
                                        Ver Todos os Encontros
                                    </a>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Nenhum encontro registrado para esta entidade.</p>
                                    <a href="{{ route('encontros.create', ['entidade_id' => $entidade->id]) }}" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>
                                        Agendar Primeiro Encontro
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 