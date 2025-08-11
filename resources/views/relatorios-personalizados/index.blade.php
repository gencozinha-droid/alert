@extends('layouts.app')

@section('title', 'Relatórios Personalizados')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="fas fa-chart-pie text-primary me-2"></i>
                        Relatórios Personalizados
                    </h1>
                    <p class="text-muted mb-0">Gere relatórios customizados com múltiplas fontes de dados</p>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-filter me-2"></i>
                        Filtros Avançados
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('relatorios-personalizados.gerar') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Fontes de Dados</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fontes[]" value="processos" id="fonte_processos">
                                    <label class="form-check-label" for="fonte_processos">Processos</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fontes[]" value="apoiadores" id="fonte_apoiadores">
                                    <label class="form-check-label" for="fonte_apoiadores">Apoiadores</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fontes[]" value="reclamacoes" id="fonte_reclamacoes">
                                    <label class="form-check-label" for="fonte_reclamacoes">Reclamações</label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Período</label>
                                <div class="row">
                                    <div class="col-6">
                                        <input type="date" class="form-control" name="periodo_inicio" placeholder="Data Início">
                                    </div>
                                    <div class="col-6">
                                        <input type="date" class="form-control" name="periodo_fim" placeholder="Data Fim">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>Gerar Relatório
                            </button>
                            <button type="button" class="btn btn-success">
                                <i class="fas fa-file-excel me-2"></i>Exportar Excel
                            </button>
                            <button type="button" class="btn btn-danger">
                                <i class="fas fa-file-pdf me-2"></i>Exportar PDF
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 