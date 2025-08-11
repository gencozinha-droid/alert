@extends('layouts.app')

@section('title', $obra->titulo . ' - ALERT')

@section('page-title', 'Detalhes da Obra')

@section('content')
<div class="row">
    <!-- Informações Principais -->
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-tools"></i> {{ $obra->titulo }}</h5>
                    <div>
                        <a href="{{ route('obras.edit', $obra) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <a href="{{ route('obras.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Voltar
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Categoria:</strong> 
                            <span class="badge bg-{{ $obra->categoria_color }}">
                                <i class="{{ $obra->categoria_icon }}"></i>
                                {{ $obra->categoria_label }}
                            </span>
                        </p>
                        <p><strong>Status:</strong> 
                            <span class="badge bg-{{ $obra->status_color }}">
                                <i class="{{ $obra->status_icon }}"></i>
                                {{ $obra->status_label }}
                            </span>
                        </p>
                        <p><strong>Progresso:</strong> 
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar bg-{{ $obra->progresso_color }}" 
                                     role="progressbar" 
                                     style="width: {{ $obra->percentual_conclusao }}%" 
                                     aria-valuenow="{{ $obra->percentual_conclusao }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                    {{ $obra->formatted_percentual }}
                                </div>
                            </div>
                        </p>
                        @if($obra->local)
                            <p><strong>Local:</strong> {{ $obra->local }}</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <p><strong>Data de Início:</strong> {{ $obra->formatted_data_inicio }}</p>
                        @if($obra->data_prevista_conclusao)
                            <p><strong>Previsão de Conclusão:</strong> {{ $obra->formatted_data_prevista }}</p>
                            @if($obra->dias_atraso > 0)
                                <p><strong class="text-danger">Atraso:</strong> {{ $obra->dias_atraso }} dias</p>
                            @elseif($obra->dias_restantes)
                                <p><strong class="text-info">Dias Restantes:</strong> {{ $obra->dias_restantes }} dias</p>
                            @endif
                        @endif
                        @if($obra->data_conclusao)
                            <p><strong>Data de Conclusão:</strong> {{ $obra->formatted_data_conclusao }}</p>
                        @endif
                        @if($obra->orcamento)
                            <p><strong>Orçamento:</strong> {{ $obra->formatted_orcamento }}</p>
                            <p><strong>Valor Executado:</strong> {{ $obra->formatted_valor_executado }}</p>
                            <p><strong>Valor Restante:</strong> {{ $obra->formatted_valor_restante }}</p>
                        @endif
                    </div>
                </div>

                <!-- Descrição -->
                <div class="mt-4">
                    <h6><i class="fas fa-info-circle"></i> Descrição</h6>
                    <p class="text-muted">{{ $obra->descricao }}</p>
                </div>

                @if($obra->observacoes)
                    <div class="mt-4">
                        <h6><i class="fas fa-sticky-note"></i> Observações</h6>
                        <p class="text-muted">{{ $obra->observacoes }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar com Informações Adicionais -->
    <div class="col-md-4">
        <!-- Apoiador Responsável -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-user"></i> Apoiador Responsável</h6>
            </div>
            <div class="card-body">
                @if($obra->apoiador)
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas fa-user-circle fa-3x text-primary"></i>
                        </div>
                        <h6>{{ $obra->apoiador->nome }}</h6>
                        @if($obra->apoiador->telefone)
                            <p class="text-muted mb-1">
                                <i class="fas fa-phone"></i> {{ $obra->apoiador->telefone }}
                            </p>
                        @endif
                        @if($obra->apoiador->email)
                            <p class="text-muted mb-1">
                                <i class="fas fa-envelope"></i> {{ $obra->apoiador->email }}
                            </p>
                        @endif
                        @if($obra->apoiador->bairro)
                            <p class="text-muted mb-0">
                                <i class="fas fa-map-marker-alt"></i> {{ $obra->apoiador->bairro }}
                            </p>
                        @endif
                    </div>
                @else
                    <p class="text-muted text-center">Nenhum apoiador associado</p>
                @endif
            </div>
        </div>

        <!-- Estatísticas da Obra -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-chart-bar"></i> Estatísticas</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="h4 text-primary">{{ $obra->dias_duracao }}</div>
                        <small class="text-muted">Dias de Duração</small>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="h4 text-info">{{ $obra->formatted_percentual }}</div>
                        <small class="text-muted">Concluído</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ações -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-cogs"></i> Ações</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('obras.edit', $obra) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i> Editar Obra
                    </a>
                    <form action="{{ route('obras.destroy', $obra) }}" 
                          method="POST" 
                          class="d-grid"
                          onsubmit="return confirm('Tem certeza que deseja excluir esta obra?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i> Excluir Obra
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Obras Relacionadas -->
@if($obrasRelacionadas->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-link"></i> 
                        Outras Obras do Apoiador {{ $obra->apoiador->nome ?? 'Responsável' }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Título</th>
                                    <th>Categoria</th>
                                    <th>Status</th>
                                    <th>Progresso</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($obrasRelacionadas as $obraRelacionada)
                                    <tr>
                                        <td>
                                            <strong>{{ $obraRelacionada->titulo }}</strong>
                                            @if($obraRelacionada->local)
                                                <br><small class="text-muted">{{ $obraRelacionada->local }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $obraRelacionada->categoria_color }}">
                                                {{ $obraRelacionada->categoria_label }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $obraRelacionada->status_color }}">
                                                {{ $obraRelacionada->status_label }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="progress" style="height: 15px;">
                                                <div class="progress-bar bg-{{ $obraRelacionada->progresso_color }}" 
                                                     role="progressbar" 
                                                     style="width: {{ $obraRelacionada->percentual_conclusao }}%" 
                                                     aria-valuenow="{{ $obraRelacionada->percentual_conclusao }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">
                                                    {{ $obraRelacionada->formatted_percentual }}
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="{{ route('obras.show', $obraRelacionada) }}" 
                                               class="btn btn-outline-info btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection 