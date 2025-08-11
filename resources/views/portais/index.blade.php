@extends('layouts.app')

@section('title', 'Portais Públicos')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-link text-primary"></i>
                    Portais Públicos
                </h1>
                <div>
                    <a href="{{ route('portais.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Novo Portal
                    </a>
                    <a href="{{ route('portais.dashboard') }}" class="btn btn-info">
                        <i class="fas fa-chart-bar"></i> Dashboard
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Filtros por Categoria -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h6 class="mb-3">Filtrar por Categoria:</h6>
                            <div class="btn-group" role="group">
                                <a href="{{ route('portais.index') }}" 
                                   class="btn btn-outline-primary {{ !request('categoria') ? 'active' : '' }}">
                                    Todas
                                </a>
                                @foreach($categorias as $categoria)
                                    <a href="{{ route('portais.index', ['categoria' => $categoria]) }}" 
                                       class="btn btn-outline-primary {{ request('categoria') == $categoria ? 'active' : '' }}">
                                        {{ $categoria }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Links de Acesso Rápido -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-bolt text-warning"></i>
                                Links de Acesso Rápido
                            </h5>
                        </div>
                        <div class="card-body">
                            <!-- Municipais -->
                            <div class="mb-4">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-city"></i> 🌆 Maricá
                                </h6>
                                <div class="row">
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://www.camaramarica.rj.gov.br/" target="_blank" 
                                           class="btn btn-outline-primary btn-block w-100">
                                            <i class="fas fa-landmark"></i> Câmara Municipal
                                        </a>
                                    </div>
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://www.marica.rj.gov.br/" target="_blank" 
                                           class="btn btn-outline-primary btn-block w-100">
                                            <i class="fas fa-city"></i> Prefeitura de Maricá
                                        </a>
                                    </div>
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://ept.marica.rj.gov.br/" target="_blank" 
                                           class="btn btn-outline-primary btn-block w-100">
                                            <i class="fas fa-bus"></i> Transporte Gratuito (EPT)
                                        </a>
                                    </div>
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://codemar-sa.com.br/" target="_blank" 
                                           class="btn btn-outline-primary btn-block w-100">
                                            <i class="fas fa-building"></i> Codemar (Desenvolvimento)
                                        </a>
                                    </div>
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://ictim.marica.rj.gov.br/" target="_blank" 
                                           class="btn btn-outline-primary btn-block w-100">
                                            <i class="fas fa-flask"></i> ICTIM (Inovação)
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Federais -->
                            <div class="mb-4">
                                <h6 class="text-success mb-3">
                                    <i class="fas fa-flag"></i> 🇧🇷 Governo Federal
                                </h6>
                                <div class="row">
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://www.gov.br/" target="_blank" 
                                           class="btn btn-outline-success btn-block w-100">
                                            <i class="fas fa-flag"></i> Portal do Governo
                                        </a>
                                    </div>
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://www.transparencia.gov.br/" target="_blank" 
                                           class="btn btn-outline-success btn-block w-100">
                                            <i class="fas fa-search"></i> Portal da Transparência
                                        </a>
                                    </div>
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://www.fnde.gov.br/" target="_blank" 
                                           class="btn btn-outline-success btn-block w-100">
                                            <i class="fas fa-graduation-cap"></i> FNDE (Educação)
                                        </a>
                                    </div>
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://www.gov.br/saude" target="_blank" 
                                           class="btn btn-outline-success btn-block w-100">
                                            <i class="fas fa-hospital"></i> Ministério da Saúde
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lista de Portais -->
            <div class="row">
                @forelse($portais as $portal)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="card-title mb-0">
                                    <i class="{{ $portal->categoria_icon }} text-{{ $portal->categoria_color }}"></i>
                                    {{ $portal->categoria }}
                                </h6>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                            type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('portais.show', $portal) }}">
                                                <i class="fas fa-eye"></i> Visualizar
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('portais.edit', $portal) }}">
                                                <i class="fas fa-edit"></i> Editar
                                            </a>
                                        </li>
                                        <li>
                                            <button class="dropdown-item" 
                                                    onclick="toggleStatus({{ $portal->id }})">
                                                <i class="fas fa-{{ $portal->ativo ? 'eye-slash' : 'eye' }}"></i>
                                                {{ $portal->ativo ? 'Desativar' : 'Ativar' }}
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">{{ $portal->titulo }}</h5>
                                @if($portal->descricao)
                                    <p class="card-text text-muted">{{ $portal->descricao }}</p>
                                @endif
                                <div class="d-grid">
                                    <a href="{{ $portal->url_formatada }}" 
                                       target="_blank" 
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-external-link-alt"></i> Acessar
                                    </a>
                                </div>
                            </div>
                            <div class="card-footer">
                                <small class="text-muted">
                                    <i class="fas fa-clock"></i> 
                                    Atualizado em {{ $portal->updated_at->format('d/m/Y H:i') }}
                                </small>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body text-center py-5">
                                <i class="fas fa-link fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Nenhum portal encontrado</h5>
                                <p class="text-muted">Clique no botão "Novo Portal" para começar.</p>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleStatus(portalId) {
    if (confirm('Tem certeza que deseja alterar o status deste portal?')) {
        fetch(`/portais/${portalId}/toggle-status`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erro ao alterar status: ' + data.message);
            }
        })
        .catch(error => {
            alert('Erro ao alterar status: ' + error.message);
        });
    }
}
</script>
@endpush 