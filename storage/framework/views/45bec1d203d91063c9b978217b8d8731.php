

<?php $__env->startSection('title', 'Relatórios Personalizados'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">
                <i class="fas fa-chart-line text-primary"></i>
                Relatórios Personalizados
            </h1>
            <p class="text-muted">Gere relatórios customizados combinando dados de múltiplos módulos</p>
        </div>
        <div>
            <button type="button" class="btn btn-outline-info" onclick="carregarEstatisticas()">
                <i class="fas fa-chart-bar"></i> Estatísticas Gerais
            </button>
        </div>
    </div>

    <!-- Filtros -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-filter"></i> Configurar Relatório
                    </h5>
                </div>
                <div class="card-body">
                    <form id="relatorioForm">
                        <?php echo csrf_field(); ?>
                        
                        <!-- Fontes de Dados -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-database"></i> Fontes de Dados *
                                </label>
                                <div class="row">
                                    <?php $__currentLoopData = $fontes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-md-3 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input fonte-checkbox" type="checkbox" 
                                                       name="fontes[]" value="<?php echo e($key); ?>" id="fonte_<?php echo e($key); ?>">
                                                <label class="form-check-label" for="fonte_<?php echo e($key); ?>">
                                                    <i class="fas fa-database"></i>
                                                    <?php echo e($label); ?>

                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>

                        <!-- Filtros Avançados -->
                        <div class="row">
                            <!-- Período -->
                            <div class="col-md-3">
                                <label class="form-label">Período de Criação</label>
                                <div class="row">
                                    <div class="col-6">
                                        <input type="date" name="periodo_inicio" class="form-control" placeholder="De">
                                    </div>
                                    <div class="col-6">
                                        <input type="date" name="periodo_fim" class="form-control" placeholder="Até">
                                    </div>
                                </div>
                            </div>

                            <!-- Bairros -->
                            <div class="col-md-3">
                                <label class="form-label">Bairros</label>
                                <select name="bairros[]" class="form-select" multiple data-placeholder="Selecione os bairros">
                                    <?php $__currentLoopData = $bairros; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bairro): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($bairro); ?>"><?php echo e($bairro); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <!-- Status -->
                            <div class="col-md-3">
                                <label class="form-label">Status</label>
                                <select name="status[]" class="form-select" multiple data-placeholder="Selecione os status">
                                    <?php $__currentLoopData = $status; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($key); ?>"><?php echo e($label); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <!-- Fases -->
                            <div class="col-md-3">
                                <label class="form-label">Fases</label>
                                <select name="fases[]" class="form-select" multiple data-placeholder="Selecione as fases">
                                    <?php $__currentLoopData = $fases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($key); ?>"><?php echo e($label); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>

                        <!-- Filtros Adicionais -->
                        <div class="row mt-3">
                            <!-- Apoiadores -->
                            <div class="col-md-4">
                                <label class="form-label">Apoiadores</label>
                                <select name="apoiadores[]" class="form-select" multiple data-placeholder="Selecione os apoiadores">
                                    <?php $__currentLoopData = $apoiadores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $apoiador): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($apoiador->id); ?>"><?php echo e($apoiador->nome); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <!-- Busca -->
                            <div class="col-md-4">
                                <label class="form-label">Busca</label>
                                <input type="text" name="busca" class="form-control" 
                                       placeholder="Buscar por título, descrição, bairro...">
                            </div>

                            <!-- Limite -->
                            <div class="col-md-4">
                                <label class="form-label">Limite de Registros</label>
                                <select name="limite" class="form-select">
                                    <option value="100">100 registros</option>
                                    <option value="500">500 registros</option>
                                    <option value="1000" selected>1000 registros</option>
                                    <option value="5000">5000 registros</option>
                                    <option value="10000">10000 registros</option>
                                </select>
                            </div>
                        </div>

                        <!-- Ações -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-primary" onclick="gerarRelatorio('preview')">
                                        <i class="fas fa-eye"></i> Visualizar
                                    </button>
                                    <button type="button" class="btn btn-success" onclick="gerarRelatorio('excel')">
                                        <i class="fas fa-file-excel"></i> Exportar Excel
                                    </button>
                                    <button type="button" class="btn btn-danger" onclick="gerarRelatorio('pdf')">
                                        <i class="fas fa-file-pdf"></i> Exportar PDF
                                    </button>
                                    <button type="button" class="btn btn-info" onclick="gerarRelatorio('grafico')">
                                        <i class="fas fa-chart-pie"></i> Gráficos
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary" onclick="limparFiltros()">
                                        <i class="fas fa-times"></i> Limpar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Resultados -->
    <div class="row mt-4" id="resultados" style="display: none;">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-table"></i> Resultados do Relatório
                    </h5>
                    <div>
                        <span class="badge bg-primary" id="totalRegistros">0 registros</span>
                        <button type="button" class="btn btn-sm btn-outline-secondary ms-2" onclick="exportarResultados()">
                            <i class="fas fa-download"></i> Exportar
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Estatísticas Rápidas -->
                    <div class="row mb-3" id="estatisticasRapidas">
                        <!-- Estatísticas serão carregadas aqui -->
                    </div>

                    <!-- Tabela de Resultados -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="tabelaResultados">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Fonte</th>
                                    <th>Tipo</th>
                                    <th>Título</th>
                                    <th>Status</th>
                                    <th>Fase</th>
                                    <th>Bairro</th>
                                    <th>Responsável</th>
                                    <th>Criado em</th>
                                    <th>Progresso</th>
                                </tr>
                            </thead>
                            <tbody id="tabelaBody">
                                <!-- Dados serão carregados aqui -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficos -->
    <div class="row mt-4" id="graficos" style="display: none;">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-pie"></i> Visualizações Gráficas
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <canvas id="graficoStatus" width="400" height="200"></canvas>
                        </div>
                        <div class="col-md-6">
                            <canvas id="graficoBairros" width="400" height="200"></canvas>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <canvas id="graficoFontes" width="400" height="200"></canvas>
                        </div>
                        <div class="col-md-6">
                            <canvas id="graficoFases" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Estatísticas Gerais -->
<div class="modal fade" id="estatisticasModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-chart-bar"></i> Estatísticas Gerais do Sistema
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="estatisticasModalBody">
                <!-- Estatísticas serão carregadas aqui -->
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
let dadosAtuais = [];
let filtrosAtuais = {};

// Gerar relatório
function gerarRelatorio(tipoSaida) {
    const form = document.getElementById('relatorioForm');
    const formData = new FormData(form);
    
    // Adicionar tipo de saída
    formData.append('tipo_saida', tipoSaida);
    
    // Validar fontes selecionadas
    const fontesSelecionadas = formData.getAll('fontes[]');
    if (fontesSelecionadas.length === 0) {
        showFeedback('Selecione pelo menos uma fonte de dados', 'warning');
        return;
    }

    // Mostrar loading
    showLoading();
    
    fetch('/relatorios-personalizados/gerar', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(Object.fromEntries(formData))
    })
    .then(response => {
        if (tipoSaida === 'excel' || tipoSaida === 'pdf') {
            return response.blob();
        }
        return response.json();
    })
    .then(data => {
        hideLoading();
        
        if (tipoSaida === 'excel' || tipoSaida === 'pdf') {
            // Download do arquivo
            const url = window.URL.createObjectURL(data);
            const a = document.createElement('a');
            a.href = url;
            a.download = `relatorio_${tipoSaida}_${new Date().toISOString().slice(0,10)}.${tipoSaida === 'excel' ? 'xlsx' : 'pdf'}`;
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            document.body.removeChild(a);
            
            showFeedback(`Relatório ${tipoSaida.toUpperCase()} gerado com sucesso!`, 'success');
        } else if (tipoSaida === 'preview') {
            // Exibir resultados
            dadosAtuais = data.dados;
            filtrosAtuais = data.filtros;
            exibirResultados(data);
        } else if (tipoSaida === 'grafico') {
            // Exibir gráficos
            dadosAtuais = data.dados;
            filtrosAtuais = data.filtros;
            exibirGraficos(data);
        }
    })
    .catch(error => {
        hideLoading();
        console.error('Erro:', error);
        showFeedback('Erro ao gerar relatório', 'danger');
    });
}

// Exibir resultados
function exibirResultados(data) {
    document.getElementById('resultados').style.display = 'block';
    document.getElementById('graficos').style.display = 'none';
    
    // Atualizar total
    document.getElementById('totalRegistros').textContent = `${data.dados.length} registros`;
    
    // Exibir estatísticas rápidas
    exibirEstatisticasRapidas(data.estatisticas);
    
    // Preencher tabela
    const tbody = document.getElementById('tabelaBody');
    tbody.innerHTML = '';
    
    data.dados.forEach(item => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${item.id}</td>
            <td><span class="badge bg-info">${item.fonte}</span></td>
            <td>${item.subtipo_label || item.tipo}</td>
            <td>${item.titulo}</td>
            <td><span class="badge badge-status-${item.status}">${item.status_label}</span></td>
            <td>${item.fase_label}</td>
            <td>${item.bairro || '-'}</td>
            <td>${item.responsavel || '-'}</td>
            <td>${item.created_at}</td>
            <td>
                <div class="progress" style="height: 20px;">
                    <div class="progress-bar" style="width: ${item.progresso}%">${item.progresso}%</div>
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// Exibir gráficos
function exibirGraficos(data) {
    document.getElementById('resultados').style.display = 'none';
    document.getElementById('graficos').style.display = 'block';
    
    // Gerar gráficos
    gerarGraficoStatus(data.estatisticas.por_status);
    gerarGraficoBairros(data.estatisticas.por_bairro);
    gerarGraficoFontes(data.estatisticas.por_fonte);
    gerarGraficoFases(data.estatisticas.por_fase);
}

// Gerar gráfico de status
function gerarGraficoStatus(dados) {
    const ctx = document.getElementById('graficoStatus').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: Object.keys(dados),
            datasets: [{
                data: Object.values(dados),
                backgroundColor: [
                    '#3498db', '#e74c3c', '#2ecc71', '#f39c12', '#9b59b6'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Distribuição por Status'
                }
            }
        }
    });
}

// Gerar gráfico de bairros
function gerarGraficoBairros(dados) {
    const ctx = document.getElementById('graficoBairros').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: Object.keys(dados),
            datasets: [{
                label: 'Quantidade',
                data: Object.values(dados),
                backgroundColor: 'rgba(52, 152, 219, 0.8)'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Top 10 Bairros'
                }
            }
        }
    });
}

// Gerar gráfico de fontes
function gerarGraficoFontes(dados) {
    const ctx = document.getElementById('graficoFontes').getContext('2d');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: Object.keys(dados),
            datasets: [{
                data: Object.values(dados),
                backgroundColor: [
                    '#3498db', '#e74c3c', '#2ecc71', '#f39c12', '#9b59b6',
                    '#1abc9c', '#34495e', '#e67e22'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Distribuição por Fonte'
                }
            }
        }
    });
}

// Gerar gráfico de fases
function gerarGraficoFases(dados) {
    const ctx = document.getElementById('graficoFases').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: Object.keys(dados),
            datasets: [{
                label: 'Quantidade',
                data: Object.values(dados),
                backgroundColor: 'rgba(46, 204, 113, 0.8)'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Distribuição por Fase'
                }
            }
        }
    });
}

// Exibir estatísticas rápidas
function exibirEstatisticasRapidas(estatisticas) {
    const container = document.getElementById('estatisticasRapidas');
    container.innerHTML = `
        <div class="col-md-2">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h4>${estatisticas.total}</h4>
                    <small>Total</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h4>${estatisticas.urgentes}</h4>
                    <small>Urgentes</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h4>${estatisticas.duracao_media}</h4>
                    <small>Dias Média</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h4>${Object.keys(estatisticas.por_fonte).length}</h4>
                    <small>Fontes</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-secondary text-white">
                <div class="card-body text-center">
                    <h4>${Object.keys(estatisticas.por_status).length}</h4>
                    <small>Status</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-dark text-white">
                <div class="card-body text-center">
                    <h4>${Object.keys(estatisticas.por_bairro).length}</h4>
                    <small>Bairros</small>
                </div>
            </div>
        </div>
    `;
}

// Carregar estatísticas gerais
function carregarEstatisticas() {
    fetch('/relatorios-personalizados/estatisticas-gerais')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                exibirModalEstatisticas(data.estatisticas);
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            showFeedback('Erro ao carregar estatísticas', 'danger');
        });
}

// Exibir modal de estatísticas
function exibirModalEstatisticas(estatisticas) {
    const modalBody = document.getElementById('estatisticasModalBody');
    modalBody.innerHTML = `
        <div class="row">
            <div class="col-md-6">
                <h6>Processos</h6>
                <ul class="list-unstyled">
                    <li>Total: ${estatisticas.total_processos}</li>
                    <li>Pendentes: ${estatisticas.processos_pendentes}</li>
                    <li>Em Andamento: ${estatisticas.processos_em_andamento}</li>
                    <li>Concluídos: ${estatisticas.processos_concluidos}</li>
                </ul>
            </div>
            <div class="col-md-6">
                <h6>Outros Módulos</h6>
                <ul class="list-unstyled">
                    <li>Apoiadores: ${estatisticas.total_apoiadores}</li>
                    <li>Projetos: ${estatisticas.total_projetos}</li>
                    <li>Reclamações: ${estatisticas.total_reclamacoes}</li>
                    <li>Impedimentos: ${estatisticas.total_impedimentos}</li>
                    <li>Obras: ${estatisticas.total_obras}</li>
                </ul>
            </div>
        </div>
    `;
    
    new bootstrap.Modal(document.getElementById('estatisticasModal')).show();
}

// Limpar filtros
function limparFiltros() {
    document.getElementById('relatorioForm').reset();
    document.getElementById('resultados').style.display = 'none';
    document.getElementById('graficos').style.display = 'none';
}

// Exportar resultados atuais
function exportarResultados() {
    if (dadosAtuais.length === 0) {
        showFeedback('Nenhum resultado para exportar', 'warning');
        return;
    }
    
    const tipo = confirm('Escolha o formato de exportação:\n\nOK = Excel\nCancelar = PDF') ? 'excel' : 'pdf';
    
    fetch('/relatorios-personalizados/exportar', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            dados: dadosAtuais,
            filtros: filtrosAtuais,
            tipo: tipo
        })
    })
    .then(response => response.blob())
    .then(blob => {
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `relatorio_${tipo}_${new Date().toISOString().slice(0,10)}.${tipo === 'excel' ? 'xlsx' : 'pdf'}`;
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
        document.body.removeChild(a);
        
        showFeedback(`Relatório ${tipo.toUpperCase()} exportado com sucesso!`, 'success');
    })
    .catch(error => {
        console.error('Erro:', error);
        showFeedback('Erro ao exportar relatório', 'danger');
    });
}

// Inicialização
document.addEventListener('DOMContentLoaded', function() {
    // Configurar select múltiplo
    $('select[multiple]').select2({
        placeholder: function() {
            return $(this).data('placeholder');
        }
    });
});
</script>
<?php $__env->stopPush(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\eduar\OneDrive\Área de Trabalho\Projeto-Alert\resources\views/relatorios/personalizados/index.blade.php ENDPATH**/ ?>