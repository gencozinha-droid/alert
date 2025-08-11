@extends('layouts.app')

@section('title', 'Secretarias & Órgãos')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-building text-primary"></i>
                    Secretarias & Órgãos Locais
                </h1>
                <div>
                    <a href="{{ route('secretarias.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nova Secretaria
                    </a>
                    <a href="{{ route('secretarias.dashboard') }}" class="btn btn-info">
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

            <!-- Busca e Filtros -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="text" class="form-control" id="searchInput" 
                                       placeholder="Buscar secretarias, órgãos...">
                                <button class="btn btn-outline-secondary" type="button" onclick="buscar()">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <select class="form-select" id="categoriaFilter" onchange="filtrarPorCategoria()">
                                <option value="">Todas as categorias</option>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria }}">{{ $categoria }}</option>
                                @endforeach
                            </select>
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
                            <!-- Estaduais -->
                            <div class="mb-4">
                                <h6 class="text-info mb-3">
                                    <i class="fas fa-map"></i> 🏛️ Estado do RJ
                                </h6>
                                <div class="row">
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://www.rj.gov.br/" target="_blank" 
                                           class="btn btn-outline-info btn-block w-100">
                                            <i class="fas fa-map"></i> Governo do Estado
                                        </a>
                                    </div>
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://www.alerj.rj.gov.br/" target="_blank" 
                                           class="btn btn-outline-info btn-block w-100">
                                            <i class="fas fa-scroll"></i> ALERJ
                                        </a>
                                    </div>
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://www.der.rj.gov.br/" target="_blank" 
                                           class="btn btn-outline-info btn-block w-100">
                                            <i class="fas fa-road"></i> DER-RJ (Estradas)
                                        </a>
                                    </div>
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://www.tce.rj.gov.br/" target="_blank" 
                                           class="btn btn-outline-info btn-block w-100">
                                            <i class="fas fa-chart-bar"></i> TCE-RJ
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Justiça & Fiscalização -->
                            <div class="mb-4">
                                <h6 class="text-warning mb-3">
                                    <i class="fas fa-balance-scale"></i> ⚖️ Justiça & Fiscalização
                                </h6>
                                <div class="row">
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://www.mprj.mp.br/" target="_blank" 
                                           class="btn btn-outline-warning btn-block w-100">
                                            <i class="fas fa-balance-scale"></i> Ministério Público RJ
                                        </a>
                                    </div>
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://www.defensoria.rj.def.br/" target="_blank" 
                                           class="btn btn-outline-warning btn-block w-100">
                                            <i class="fas fa-gavel"></i> Defensoria Pública RJ
                                        </a>
                                    </div>
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <a href="https://www.tre-rj.jus.br/" target="_blank" 
                                           class="btn btn-outline-warning btn-block w-100">
                                            <i class="fas fa-vote-yea"></i> TRE-RJ
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lista de Secretarias -->
            <div class="row" id="secretariasContainer">
                @forelse($secretarias as $secretaria)
                    <div class="col-md-6 col-lg-4 mb-4 secretaria-item" 
                         data-categoria="{{ $secretaria->categoria }}"
                         data-nome="{{ strtolower($secretaria->nome) }}"
                         data-descricao="{{ strtolower($secretaria->descricao ?? '') }}">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="card-title mb-0">
                                    <i class="{{ $secretaria->categoria_icon }} text-{{ $secretaria->categoria_color }}"></i>
                                    {{ $secretaria->categoria }}
                                </h6>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                            type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('secretarias.show', $secretaria) }}">
                                                <i class="fas fa-eye"></i> Visualizar
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('secretarias.edit', $secretaria) }}">
                                                <i class="fas fa-edit"></i> Editar
                                            </a>
                                        </li>
                                        <li>
                                            <button class="dropdown-item" 
                                                    onclick="toggleStatus({{ $secretaria->id }})">
                                                <i class="fas fa-{{ $secretaria->ativo ? 'eye-slash' : 'eye' }}"></i>
                                                {{ $secretaria->ativo ? 'Desativar' : 'Ativar' }}
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">{{ $secretaria->nome }}</h5>
                                @if($secretaria->sub_orgao)
                                    <p class="card-text">
                                        <small class="text-muted">
                                            <i class="fas fa-sitemap"></i> {{ $secretaria->sub_orgao }}
                                        </small>
                                    </p>
                                @endif
                                @if($secretaria->descricao)
                                    <p class="card-text text-muted">{{ $secretaria->descricao }}</p>
                                @endif
                                
                                <!-- Informações de Contato -->
                                <div class="mt-3">
                                    @if($secretaria->telefone)
                                        <p class="mb-1">
                                            <i class="fas fa-phone text-primary"></i>
                                            <a href="tel:{{ $secretaria->telefone }}" class="text-decoration-none">
                                                {{ $secretaria->telefone_formatado }}
                                            </a>
                                        </p>
                                    @endif
                                    @if($secretaria->email)
                                        <p class="mb-1">
                                            <i class="fas fa-envelope text-primary"></i>
                                            <a href="mailto:{{ $secretaria->email }}" class="text-decoration-none">
                                                {{ $secretaria->email }}
                                            </a>
                                        </p>
                                    @endif
                                    @if($secretaria->url)
                                        <p class="mb-1">
                                            <i class="fas fa-globe text-primary"></i>
                                            <a href="{{ $secretaria->url_formatada }}" 
                                               target="_blank" 
                                               class="text-decoration-none">
                                                Acessar site
                                            </a>
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <div class="card-footer">
                                <small class="text-muted">
                                    <i class="fas fa-clock"></i> 
                                    Atualizado em {{ $secretaria->updated_at->format('d/m/Y H:i') }}
                                </small>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body text-center py-5">
                                <i class="fas fa-building fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Nenhuma secretaria encontrada</h5>
                                <p class="text-muted">Clique no botão "Nova Secretaria" para começar.</p>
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
function buscar() {
    const termo = document.getElementById('searchInput').value.toLowerCase();
    const items = document.querySelectorAll('.secretaria-item');
    
    items.forEach(item => {
        const nome = item.dataset.nome;
        const descricao = item.dataset.descricao;
        
        if (nome.includes(termo) || descricao.includes(termo)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

function filtrarPorCategoria() {
    const categoria = document.getElementById('categoriaFilter').value;
    const items = document.querySelectorAll('.secretaria-item');
    
    items.forEach(item => {
        if (!categoria || item.dataset.categoria === categoria) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

function toggleStatus(secretariaId) {
    if (confirm('Tem certeza que deseja alterar o status desta secretaria?')) {
        fetch(`/secretarias/${secretariaId}/toggle-status`, {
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

// Busca em tempo real
document.getElementById('searchInput').addEventListener('input', buscar);
</script>
@endpush 