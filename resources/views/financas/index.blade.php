@extends('layouts.app')

@section('title', 'Finanças - ALERT')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">
                        <i class="fas fa-calculator"></i>
                        Prestação de Contas
                    </h3>
                    <div>
                        <a href="{{ route('financas.create') }}" class="btn btn-success">
                            <i class="fas fa-plus"></i> Nova Transação
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Resumo Financeiro -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-success">
                                    <i class="fas fa-arrow-up"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Receitas</span>
                                    <span class="info-box-number">R$ {{ number_format($dados['receitas'], 2, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-danger">
                                    <i class="fas fa-arrow-down"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Despesas</span>
                                    <span class="info-box-number">R$ {{ number_format($dados['despesas'], 2, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-info">
                                    <i class="fas fa-balance-scale"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Saldo</span>
                                    <span class="info-box-number">R$ {{ number_format($dados['saldo'], 2, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-warning">
                                    <i class="fas fa-calendar"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Período</span>
                                    <span class="info-box-number">{{ $dados['periodo'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Formulário de Nova Transação -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-plus"></i> Nova Transação
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('financas.store') }}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="tipo">Tipo *</label>
                                                    <select name="tipo" id="tipo" class="form-control @error('tipo') is-invalid @enderror" required>
                                                        <option value="">Selecione o tipo</option>
                                                        <option value="receita">Receita</option>
                                                        <option value="despesa">Despesa</option>
                                                    </select>
                                                    @error('tipo')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="categoria">Categoria *</label>
                                                    <select name="categoria" id="categoria" class="form-control @error('categoria') is-invalid @enderror" required>
                                                        <option value="">Selecione a categoria</option>
                                                        <option value="campanha">Campanha</option>
                                                        <option value="eventos">Eventos</option>
                                                        <option value="material">Material</option>
                                                        <option value="transporte">Transporte</option>
                                                        <option value="alimentacao">Alimentação</option>
                                                        <option value="outros">Outros</option>
                                                    </select>
                                                    @error('categoria')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="valor">Valor *</label>
                                                    <input type="number" step="0.01" name="valor" id="valor" class="form-control @error('valor') is-invalid @enderror" 
                                                           value="{{ old('valor') }}" required>
                                                    @error('valor')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="data">Data *</label>
                                                    <input type="date" name="data" id="data" class="form-control @error('data') is-invalid @enderror" 
                                                           value="{{ old('data', date('Y-m-d')) }}" required>
                                                    @error('data')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label for="descricao">Descrição *</label>
                                                    <input type="text" name="descricao" id="descricao" class="form-control @error('descricao') is-invalid @enderror" 
                                                           value="{{ old('descricao') }}" required>
                                                    @error('descricao')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="forma_pagamento">Forma de Pagamento</label>
                                                    <select name="forma_pagamento" id="forma_pagamento" class="form-control">
                                                        <option value="dinheiro">Dinheiro</option>
                                                        <option value="pix">PIX</option>
                                                        <option value="cartao">Cartão</option>
                                                        <option value="transferencia">Transferência</option>
                                                        <option value="cheque">Cheque</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-save"></i> Salvar Transação
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Histórico de Transações -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-history"></i> Histórico de Transações
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Data</th>
                                                    <th>Tipo</th>
                                                    <th>Categoria</th>
                                                    <th>Descrição</th>
                                                    <th>Valor</th>
                                                    <th>Forma Pagamento</th>
                                                    <th>Ações</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td colspan="7" class="text-center">
                                                        <div class="alert alert-info">
                                                            <i class="fas fa-info-circle"></i>
                                                            Nenhuma transação registrada ainda.
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gráficos -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-chart-pie"></i> Receitas vs Despesas
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="graficoReceitasDespesas" width="400" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        <i class="fas fa-chart-bar"></i> Por Categoria
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="graficoCategorias" width="400" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.info-box {
    display: flex;
    min-height: 80px;
    background: #fff;
    width: 100%;
    box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
    border-radius: 0.25rem;
    margin-bottom: 1rem;
}

.info-box-icon {
    border-radius: 0.25rem 0 0 0.25rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.875rem;
    font-weight: 700;
    text-align: center;
    width: 70px;
    text-shadow: 0 1px 1px rgba(0,0,0,.2);
}

.info-box-content {
    display: flex;
    flex-direction: column;
    justify-content: center;
    height: 80px;
    flex: 1;
    padding: 0 10px;
}

.info-box-text {
    display: block;
    font-size: 1rem;
    font-weight: 400;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.info-box-number {
    display: block;
    font-weight: 700;
    font-size: 1.25rem;
}
</style>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gráfico de Receitas vs Despesas
    const ctx1 = document.getElementById('graficoReceitasDespesas').getContext('2d');
    new Chart(ctx1, {
        type: 'doughnut',
        data: {
            labels: ['Receitas', 'Despesas'],
            datasets: [{
                data: [{{ $dados['receitas'] }}, {{ $dados['despesas'] }}],
                backgroundColor: ['#28a745', '#dc3545']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Gráfico por Categoria
    const ctx2 = document.getElementById('graficoCategorias').getContext('2d');
    new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: ['Campanha', 'Eventos', 'Material', 'Transporte', 'Alimentação', 'Outros'],
            datasets: [{
                label: 'Valor (R$)',
                data: [0, 0, 0, 0, 0, 0],
                backgroundColor: 'rgba(54, 162, 235, 0.8)'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>
@endpush 