import Alpine from 'alpinejs';
import Swal from 'sweetalert2/dist/sweetalert2.esm.all.js';
import { initChart } from '../modules/charts';
import { showNotification } from '../modules/notify';

export function registerRelatoriosPersonalizados() {
    document.addEventListener('alpine:init', () => {
        Alpine.data('relatoriosPersonalizados', (config) => ({
            dadosAtuais: [],
            filtrosAtuais: {},
            loading: false,

            badgeInfo: 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold bg-cyan-100 text-cyan-800',

            badgeStatus(status) {
                return `inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold badge-status-${status}`;
            },

            showFeedback(message, type = 'success') {
                showNotification(message, type === 'danger' ? 'error' : type);
            },

            async gerarRelatorio(tipoSaida) {
                const form = document.getElementById('relatorioForm');
                const formData = new FormData(form);
                formData.append('tipo_saida', tipoSaida);

                if (formData.getAll('fontes[]').length === 0) {
                    this.showFeedback('Selecione pelo menos uma fonte de dados', 'warning');
                    return;
                }

                this.loading = true;

                try {
                    const response = await fetch(config.gerarUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': config.csrfToken,
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(Object.fromEntries(formData)),
                    });

                    if (tipoSaida === 'excel' || tipoSaida === 'pdf') {
                        const blob = await response.blob();
                        this.downloadBlob(blob, `relatorio_${tipoSaida}_${new Date().toISOString().slice(0, 10)}.${tipoSaida === 'excel' ? 'xlsx' : 'pdf'}`);
                        this.showFeedback(`Relatório ${tipoSaida.toUpperCase()} gerado com sucesso!`, 'success');
                        return;
                    }

                    const data = await response.json();

                    if (tipoSaida === 'preview') {
                        this.dadosAtuais = data.dados;
                        this.filtrosAtuais = data.filtros;
                        this.exibirResultados(data);
                    } else if (tipoSaida === 'grafico') {
                        this.dadosAtuais = data.dados;
                        this.filtrosAtuais = data.filtros;
                        this.exibirGraficos(data);
                    }
                } catch (error) {
                    console.error('Erro:', error);
                    this.showFeedback('Erro ao gerar relatório', 'danger');
                } finally {
                    this.loading = false;
                }
            },

            exibirResultados(data) {
                document.getElementById('resultados')?.classList.remove('hidden');
                document.getElementById('graficos')?.classList.add('hidden');
                document.getElementById('totalRegistros').textContent = `${data.dados.length} registros`;
                this.exibirEstatisticasRapidas(data.estatisticas);

                const tbody = document.getElementById('tabelaBody');
                tbody.innerHTML = '';

                data.dados.forEach((item) => {
                    const row = document.createElement('tr');
                    row.className = 'hover:bg-gray-50';
                    row.innerHTML = `
                        <td class="px-3 py-2 text-gray-900">${item.id}</td>
                        <td class="px-3 py-2"><span class="${this.badgeInfo}">${item.fonte}</span></td>
                        <td class="px-3 py-2 text-gray-600">${item.subtipo_label || item.tipo}</td>
                        <td class="px-3 py-2 font-medium text-gray-900">${item.titulo}</td>
                        <td class="px-3 py-2"><span class="${this.badgeStatus(item.status)}">${item.status_label}</span></td>
                        <td class="px-3 py-2 text-gray-600">${item.fase_label}</td>
                        <td class="px-3 py-2 text-gray-600">${item.bairro || '-'}</td>
                        <td class="px-3 py-2 text-gray-600">${item.responsavel || '-'}</td>
                        <td class="px-3 py-2 text-gray-600">${item.created_at}</td>
                        <td class="px-3 py-2">
                            <div class="h-5 w-full overflow-hidden rounded-full bg-gray-200">
                                <div class="flex h-5 items-center justify-center rounded-full bg-alert-primary text-xs font-semibold text-white" style="width: ${item.progresso}%">${item.progresso}%</div>
                            </div>
                        </td>
                    `;
                    tbody.appendChild(row);
                });
            },

            exibirGraficos(data) {
                document.getElementById('resultados')?.classList.add('hidden');
                document.getElementById('graficos')?.classList.remove('hidden');
                this.gerarGrafico('graficoStatus', 'doughnut', data.estatisticas.por_status, 'Distribuição por Status');
                this.gerarGrafico('graficoBairros', 'bar', data.estatisticas.por_bairro, 'Top 10 Bairros');
                this.gerarGrafico('graficoFontes', 'pie', data.estatisticas.por_fonte, 'Distribuição por Fonte');
                this.gerarGrafico('graficoFases', 'bar', data.estatisticas.por_fase, 'Distribuição por Fase');
            },

            gerarGrafico(elementId, type, dados, title) {
                initChart(elementId, type, {
                    labels: Object.keys(dados),
                    datasets: [{
                        label: type === 'bar' ? 'Quantidade' : undefined,
                        data: Object.values(dados),
                        backgroundColor: type === 'bar'
                            ? 'rgba(52, 152, 219, 0.8)'
                            : ['#3498db', '#e74c3c', '#2ecc71', '#f39c12', '#9b59b6', '#1abc9c', '#34495e', '#e67e22'],
                    }],
                }, {
                    plugins: { title: { display: true, text: title } },
                });
            },

            exibirEstatisticasRapidas(estatisticas) {
                const stats = [
                    { label: 'Total', value: estatisticas.total, bg: 'bg-blue-50' },
                    { label: 'Urgentes', value: estatisticas.urgentes, bg: 'bg-amber-50' },
                    { label: 'Dias Média', value: estatisticas.duracao_media, bg: 'bg-cyan-50' },
                    { label: 'Fontes', value: Object.keys(estatisticas.por_fonte).length, bg: 'bg-green-50' },
                    { label: 'Status', value: Object.keys(estatisticas.por_status).length, bg: 'bg-gray-100' },
                    { label: 'Bairros', value: Object.keys(estatisticas.por_bairro).length, bg: 'bg-gray-200' },
                ];

                document.getElementById('estatisticasRapidas').innerHTML = stats.map((stat) => `
                    <div class="rounded-lg ${stat.bg} p-4 text-center">
                        <p class="text-2xl font-bold text-gray-900">${stat.value}</p>
                        <p class="text-xs text-gray-600">${stat.label}</p>
                    </div>
                `).join('');
            },

            async carregarEstatisticas() {
                try {
                    const response = await fetch(config.estatisticasUrl);
                    const data = await response.json();
                    if (data.success) {
                        this.exibirModalEstatisticas(data.estatisticas);
                    }
                } catch (error) {
                    console.error('Erro:', error);
                    this.showFeedback('Erro ao carregar estatísticas', 'danger');
                }
            },

            exibirModalEstatisticas(estatisticas) {
                document.getElementById('estatisticasModalBody').innerHTML = `
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <h6 class="mb-3 font-semibold text-gray-800">Processos</h6>
                            <ul class="space-y-1 text-sm text-gray-600">
                                <li>Total: ${estatisticas.total_processos}</li>
                                <li>Pendentes: ${estatisticas.processos_pendentes}</li>
                                <li>Em Andamento: ${estatisticas.processos_em_andamento}</li>
                                <li>Concluídos: ${estatisticas.processos_concluidos}</li>
                            </ul>
                        </div>
                        <div>
                            <h6 class="mb-3 font-semibold text-gray-800">Outros Módulos</h6>
                            <ul class="space-y-1 text-sm text-gray-600">
                                <li>Apoiadores: ${estatisticas.total_apoiadores}</li>
                                <li>Projetos: ${estatisticas.total_projetos}</li>
                                <li>Reclamações: ${estatisticas.total_reclamacoes}</li>
                                <li>Impedimentos: ${estatisticas.total_impedimentos}</li>
                                <li>Obras: ${estatisticas.total_obras}</li>
                            </ul>
                        </div>
                    </div>
                `;

                window.dispatchEvent(new CustomEvent('open-modal', { detail: 'estatisticas-gerais' }));
            },

            limparFiltros() {
                document.getElementById('relatorioForm')?.reset();
                document.getElementById('resultados')?.classList.add('hidden');
                document.getElementById('graficos')?.classList.add('hidden');
            },

            async exportarResultados() {
                if (this.dadosAtuais.length === 0) {
                    this.showFeedback('Nenhum resultado para exportar', 'warning');
                    return;
                }

                const { value: formato } = await Swal.fire({
                    title: 'Escolha o formato',
                    input: 'radio',
                    inputOptions: { excel: 'Excel (.xlsx)', pdf: 'PDF (.pdf)' },
                    inputValue: 'excel',
                    showCancelButton: true,
                    cancelButtonText: 'Cancelar',
                    confirmButtonText: 'Exportar',
                });

                if (!formato) return;

                const tipo = formato;

                try {
                    const response = await fetch(config.exportarUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': config.csrfToken,
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            dados: this.dadosAtuais,
                            filtros: this.filtrosAtuais,
                            tipo,
                        }),
                    });

                    const blob = await response.blob();
                    this.downloadBlob(blob, `relatorio_${tipo}_${new Date().toISOString().slice(0, 10)}.${tipo === 'excel' ? 'xlsx' : 'pdf'}`);
                    this.showFeedback(`Relatório ${tipo.toUpperCase()} exportado com sucesso!`, 'success');
                } catch (error) {
                    console.error('Erro:', error);
                    this.showFeedback('Erro ao exportar relatório', 'danger');
                }
            },

            downloadBlob(blob, filename) {
                const url = window.URL.createObjectURL(blob);
                const anchor = document.createElement('a');
                anchor.href = url;
                anchor.download = filename;
                document.body.appendChild(anchor);
                anchor.click();
                window.URL.revokeObjectURL(url);
                document.body.removeChild(anchor);
            },
        }));
    });
}
