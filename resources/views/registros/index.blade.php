@extends('layouts.app')

@section('title', 'Registros de Atividades - ALERT')
@section('page-title', 'Registros de Atividades')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-clipboard-list me-2"></i>
                    Agenda de Registros
                </h5>
                <div>
                    <a href="{{ route('registros.create') }}" class="btn btn-success btn-sm me-2">
                        <i class="fas fa-plus me-1"></i>Novo Registro
                    </a>
                    <a href="{{ route('registros.relatorio') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-chart-bar me-1"></i>Relatório
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Estatísticas -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-clipboard fa-3x mb-3"></i>
                                <h3>{{ number_format($totalRegistros) }}</h3>
                                <p class="mb-0">Total de Registros</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-calendar-alt fa-3x mb-3"></i>
                                <h3>{{ number_format($registrosEsteMes) }}</h3>
                                <p class="mb-0">Este Mês</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-camera fa-3x mb-3"></i>
                                <h3>{{ number_format($registrosComFotos) }}</h3>
                                <p class="mb-0">Com Fotos</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <i class="fas fa-file-alt fa-3x mb-3"></i>
                                <h3>{{ number_format($registrosComDocumentos) }}</h3>
                                <p class="mb-0">Com Documentos</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filtros -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-filter me-2"></i>
                                    Filtros
                                </h6>
                            </div>
                            <div class="card-body">
                                <form method="GET" action="{{ route('registros.index') }}" class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Tipo de Atividade</label>
                                        <select name="tipo" class="form-select">
                                            <option value="">Todos</option>
                                            <option value="visita" {{ request('tipo') == 'visita' ? 'selected' : '' }}>Visita</option>
                                            <option value="evento" {{ request('tipo') == 'evento' ? 'selected' : '' }}>Evento</option>
                                            <option value="reuniao" {{ request('tipo') == 'reuniao' ? 'selected' : '' }}>Reunião</option>
                                            <option value="campanha" {{ request('tipo') == 'campanha' ? 'selected' : '' }}>Campanha</option>
                                            <option value="outro" {{ request('tipo') == 'outro' ? 'selected' : '' }}>Outro</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Data Início</label>
                                        <input type="date" name="data_inicio" class="form-control" value="{{ request('data_inicio') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Data Fim</label>
                                        <input type="date" name="data_fim" class="form-control" value="{{ request('data_fim') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">&nbsp;</label>
                                        <div>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-search me-1"></i>Filtrar
                                            </button>
                                            <a href="{{ route('registros.index') }}" class="btn btn-secondary">
                                                <i class="fas fa-times me-1"></i>Limpar
                                            </a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lista de Registros -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-list me-2"></i>
                                    Registros de Atividades
                                </h6>
                            </div>
                            <div class="card-body">
                                @if($registros->count() > 0)
                                    <div class="row">
                                        @foreach($registros as $registro)
                                            <div class="col-md-6 col-lg-4 mb-4">
                                                <div class="card h-100">
                                                    <!-- Cabeçalho do Card -->
                                                    <div class="card-header d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <span class="badge bg-{{ $registro->tipo_atividade_color }}">
                                                                <i class="{{ $registro->tipo_atividade_icon }} me-1"></i>
                                                                {{ $registro->tipo_atividade_label }}
                                                            </span>
                                                        </div>
                                                        <div class="dropdown">
                                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                                <i class="fas fa-ellipsis-v"></i>
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                                <li><a class="dropdown-item" href="{{ route('registros.show', $registro->id) }}">
                                                                    <i class="fas fa-eye me-2"></i>Ver Detalhes
                                                                </a></li>
                                                                <li><a class="dropdown-item" href="{{ route('registros.edit', $registro->id) }}">
                                                                    <i class="fas fa-edit me-2"></i>Editar
                                                                </a></li>
                                                                <li><hr class="dropdown-divider"></li>
                                                                <li>
                                                                    <form action="{{ route('registros.destroy', $registro->id) }}" method="POST" class="d-inline">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Tem certeza que deseja excluir este registro?')">
                                                                            <i class="fas fa-trash me-2"></i>Excluir
                                                                        </button>
                                                                    </form>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>

                                                    <!-- Corpo do Card -->
                                                    <div class="card-body">
                                                        <h6 class="card-title">{{ $registro->titulo }}</h6>
                                                        <p class="card-text text-muted small">
                                                            <i class="fas fa-map-marker-alt me-1"></i>
                                                            {{ $registro->bairro->nome ?? 'N/A' }}
                                                        </p>
                                                        <p class="card-text">{{ Str::limit($registro->descricao, 100) }}</p>
                                                        
                                                        <!-- Informações do Registro -->
                                                        <div class="row text-center mb-3">
                                                            <div class="col-4">
                                                                <small class="text-muted">
                                                                    <i class="fas fa-calendar me-1"></i>
                                                                    {{ $registro->formatted_data }}
                                                                </small>
                                                            </div>
                                                            <div class="col-4">
                                                                @if($registro->duracao)
                                                                    <small class="text-muted">
                                                                        <i class="fas fa-clock me-1"></i>
                                                                        {{ $registro->duracao }}
                                                                    </small>
                                                                @endif
                                                            </div>
                                                            <div class="col-4">
                                                                <small class="text-muted">
                                                                    <i class="fas fa-user me-1"></i>
                                                                    {{ $registro->apoiadores_count }}
                                                                </small>
                                                            </div>
                                                        </div>

                                                        <!-- Anexos -->
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <div>
                                                                @if($registro->fotos_count > 0)
                                                                    <span class="badge bg-info me-2">
                                                                        <i class="fas fa-camera me-1"></i>
                                                                        {{ $registro->fotos_count }} foto(s)
                                                                    </span>
                                                                @endif
                                                                @if($registro->documentos_count > 0)
                                                                    <span class="badge bg-warning">
                                                                        <i class="fas fa-file me-1"></i>
                                                                        {{ $registro->documentos_count }} doc(s)
                                                                    </span>
                                                                @endif
                                                            </div>
                                                            <small class="text-muted">
                                                                <i class="fas fa-user me-1"></i>
                                                                {{ $registro->user->name ?? 'N/A' }}
                                                            </small>
                                                        </div>
                                                    </div>

                                                    <!-- Galeria de Fotos (se houver) -->
                                                    @if($registro->fotos && count($registro->fotos) > 0)
                                                        <div class="card-footer p-0">
                                                            <div class="row g-0">
                                                                @foreach(array_slice($registro->fotos, 0, 3) as $index => $foto)
                                                                    <div class="col-4">
                                                                        <img src="{{ Storage::url($foto) }}" 
                                                                             class="img-fluid" 
                                                                             style="height: 80px; object-fit: cover;"
                                                                             alt="Foto {{ $index + 1 }}"
                                                                             data-bs-toggle="modal" 
                                                                             data-bs-target="#fotoModal"
                                                                             data-foto="{{ Storage::url($foto) }}"
                                                                             data-titulo="{{ $registro->titulo }}">
                                                                    </div>
                                                                @endforeach
                                                                @if(count($registro->fotos) > 3)
                                                                    <div class="col-4 d-flex align-items-center justify-content-center bg-dark text-white">
                                                                        <small>+{{ count($registro->fotos) - 3 }}</small>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <!-- Paginação -->
                                    <div class="d-flex justify-content-center mt-4">
                                        {{ $registros->links() }}
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <i class="fas fa-clipboard fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">Nenhum registro encontrado</h5>
                                        <p class="text-muted">Comece criando seu primeiro registro de atividade.</p>
                                        <a href="{{ route('registros.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus me-1"></i>Criar Primeiro Registro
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
</div>

<!-- Modal para Visualizar Fotos -->
<div class="modal fade" id="fotoModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="fotoModalTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="fotoModalImg" src="" class="img-fluid" alt="Foto">
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Modal para visualizar fotos
    const fotoModal = document.getElementById('fotoModal');
    if (fotoModal) {
        fotoModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const foto = button.getAttribute('data-foto');
            const titulo = button.getAttribute('data-titulo');
            
            const modalImg = document.getElementById('fotoModalImg');
            const modalTitle = document.getElementById('fotoModalTitle');
            
            modalImg.src = foto;
            modalTitle.textContent = titulo;
        });
    }
});
</script>
@endpush 