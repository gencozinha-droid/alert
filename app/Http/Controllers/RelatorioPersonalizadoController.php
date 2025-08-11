<?php

namespace App\Http\Controllers;

use App\Models\Processo;
use App\Models\Projeto;
use App\Models\Apoiador;
use App\Models\Reclamacao;
use App\Models\Impedimento;
use App\Models\Obra;
use App\Models\User;
use App\Services\GeradorDeRelatorioService;
use App\Services\ExportadorExcelService;
use App\Services\GeradorPDFService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RelatorioPersonalizadoController extends Controller
{
    protected $geradorRelatorio;
    protected $exportadorExcel;
    protected $geradorPDF;

    public function __construct(
        GeradorDeRelatorioService $geradorRelatorio,
        ExportadorExcelService $exportadorExcel,
        GeradorPDFService $geradorPDF
    ) {
        $this->geradorRelatorio = $geradorRelatorio;
        $this->exportadorExcel = $exportadorExcel;
        $this->geradorPDF = $geradorPDF;
    }

    /**
     * Exibe a tela principal de relatórios personalizados
     */
    public function index()
    {
        // Dados para os filtros
        $fontes = [
            'processos' => 'Processos (Unificado)',
            'projetos' => 'Projetos e Ações',
            'apoiadores' => 'Apoiadores',
            'reclamacoes' => 'Reclamações',
            'impedimentos' => 'Impedimentos',
            'obras' => 'Obras',
            'entregas' => 'Entregas',
            'solicitacoes' => 'Solicitações'
        ];

        $bairros = $this->getBairrosDisponiveis();
        $apoiadores = Apoiador::orderBy('nome')->get();
        $status = $this->getStatusDisponiveis();
        $fases = $this->getFasesDisponiveis();

        return view('relatorios.personalizados.index', compact(
            'fontes', 'bairros', 'apoiadores', 'status', 'fases'
        ));
    }

    /**
     * Gera relatório com base nos filtros selecionados
     */
    public function gerar(Request $request)
    {
        $request->validate([
            'fontes' => 'required|array|min:1',
            'periodo_inicio' => 'nullable|date',
            'periodo_fim' => 'nullable|date|after_or_equal:periodo_inicio',
            'bairros' => 'nullable|array',
            'apoiadores' => 'nullable|array',
            'status' => 'nullable|array',
            'fases' => 'nullable|array',
            'tipo_saida' => 'required|in:preview,pdf,excel,grafico'
        ]);

        try {
            $filtros = $this->prepararFiltros($request);
            $dados = $this->geradorRelatorio->gerar($filtros);

            switch ($request->tipo_saida) {
                case 'preview':
                    return response()->json([
                        'success' => true,
                        'dados' => $dados,
                        'estatisticas' => $this->calcularEstatisticas($dados)
                    ]);

                case 'pdf':
                    return $this->geradorPDF->gerar($dados, $filtros);

                case 'excel':
                    return $this->exportadorExcel->exportar($dados, $filtros);

                case 'grafico':
                    return response()->json([
                        'success' => true,
                        'dados' => $dados,
                        'graficos' => $this->prepararDadosGrafico($dados, $filtros)
                    ]);

                default:
                    return response()->json(['success' => false, 'message' => 'Tipo de saída inválido']);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao gerar relatório: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exibe dados para gráficos específicos
     */
    public function graficos(Request $request)
    {
        $request->validate([
            'tipo_grafico' => 'required|in:barras,pizza,linha,area',
            'fonte' => 'required|string',
            'agrupamento' => 'required|string'
        ]);

        $dados = $this->gerarDadosGrafico(
            $request->tipo_grafico,
            $request->fonte,
            $request->agrupamento,
            $request->all()
        );

        return response()->json([
            'success' => true,
            'dados' => $dados
        ]);
    }

    /**
     * Exporta dados para Excel
     */
    public function exportarExcel(Request $request)
    {
        $request->validate([
            'dados' => 'required|array',
            'filtros' => 'required|array'
        ]);

        return $this->exportadorExcel->exportar($request->dados, $request->filtros);
    }

    /**
     * Exporta dados para PDF
     */
    public function exportarPDF(Request $request)
    {
        $request->validate([
            'dados' => 'required|array',
            'filtros' => 'required|array'
        ]);

        return $this->geradorPDF->gerar($request->dados, $request->filtros);
    }

    /**
     * Retorna dados para autocomplete de bairros
     */
    public function bairrosAutocomplete(Request $request)
    {
        $termo = $request->get('term');
        
        $bairros = DB::table('processos')
            ->whereNotNull('bairro')
            ->where('bairro', 'like', "%{$termo}%")
            ->distinct()
            ->pluck('bairro')
            ->take(10);

        return response()->json($bairros);
    }

    /**
     * Retorna estatísticas gerais do sistema
     */
    public function estatisticasGerais()
    {
        $estatisticas = [
            'total_processos' => Processo::count(),
            'processos_pendentes' => Processo::where('status', 'pendente')->count(),
            'processos_em_andamento' => Processo::where('status', 'em_andamento')->count(),
            'processos_concluidos' => Processo::where('status', 'concluido')->count(),
            'total_apoiadores' => Apoiador::count(),
            'total_projetos' => Projeto::count(),
            'total_reclamacoes' => Reclamacao::count(),
            'total_impedimentos' => Impedimento::count(),
            'total_obras' => Obra::count(),
        ];

        return response()->json([
            'success' => true,
            'estatisticas' => $estatisticas
        ]);
    }

    /**
     * Prepara filtros para o relatório
     */
    private function prepararFiltros(Request $request): array
    {
        return [
            'fontes' => $request->fontes,
            'periodo_inicio' => $request->periodo_inicio ? Carbon::parse($request->periodo_inicio) : null,
            'periodo_fim' => $request->periodo_fim ? Carbon::parse($request->periodo_fim) : null,
            'bairros' => $request->bairros ?? [],
            'apoiadores' => $request->apoiadores ?? [],
            'status' => $request->status ?? [],
            'fases' => $request->fases ?? [],
            'busca' => $request->busca,
            'limite' => $request->limite ?? 1000
        ];
    }

    /**
     * Calcula estatísticas dos dados
     */
    private function calcularEstatisticas(array $dados): array
    {
        $total = count($dados);
        $porStatus = collect($dados)->groupBy('status')->map->count();
        $porFase = collect($dados)->groupBy('fase')->map->count();
        $porBairro = collect($dados)->groupBy('bairro')->map->count();

        return [
            'total' => $total,
            'por_status' => $porStatus,
            'por_fase' => $porFase,
            'por_bairro' => $porBairro
        ];
    }

    /**
     * Gera dados para gráficos
     */
    private function gerarDadosGrafico(string $tipo, string $fonte, string $agrupamento, array $filtros): array
    {
        $dados = $this->geradorRelatorio->gerar($filtros);
        
        switch ($tipo) {
            case 'barras':
                return $this->prepararDadosBarras($dados, $agrupamento);
            case 'pizza':
                return $this->prepararDadosPizza($dados, $agrupamento);
            case 'linha':
                return $this->prepararDadosLinha($dados, $agrupamento);
            case 'area':
                return $this->prepararDadosArea($dados, $agrupamento);
            default:
                return [];
        }
    }

    /**
     * Prepara dados para gráfico de barras
     */
    private function prepararDadosBarras(array $dados, string $agrupamento): array
    {
        $agrupados = collect($dados)->groupBy($agrupamento)->map->count();
        
        return [
            'labels' => $agrupados->keys()->toArray(),
            'datasets' => [
                [
                    'label' => 'Quantidade',
                    'data' => $agrupados->values()->toArray(),
                    'backgroundColor' => 'rgba(52, 152, 219, 0.8)',
                    'borderColor' => 'rgba(52, 152, 219, 1)',
                    'borderWidth' => 1
                ]
            ]
        ];
    }

    /**
     * Prepara dados para gráfico de pizza
     */
    private function prepararDadosPizza(array $dados, string $agrupamento): array
    {
        $agrupados = collect($dados)->groupBy($agrupamento)->map->count();
        
        return [
            'labels' => $agrupados->keys()->toArray(),
            'datasets' => [
                [
                    'data' => $agrupados->values()->toArray(),
                    'backgroundColor' => [
                        '#3498db', '#e74c3c', '#2ecc71', '#f39c12', '#9b59b6',
                        '#1abc9c', '#34495e', '#e67e22', '#95a5a6', '#16a085'
                    ]
                ]
            ]
        ];
    }

    /**
     * Prepara dados para gráfico de linha
     */
    private function prepararDadosLinha(array $dados, string $agrupamento): array
    {
        $agrupados = collect($dados)->groupBy($agrupamento)->map->count();
        
        return [
            'labels' => $agrupados->keys()->toArray(),
            'datasets' => [
                [
                    'label' => 'Quantidade',
                    'data' => $agrupados->values()->toArray(),
                    'borderColor' => 'rgba(52, 152, 219, 1)',
                    'backgroundColor' => 'rgba(52, 152, 219, 0.1)',
                    'tension' => 0.4
                ]
            ]
        ];
    }

    /**
     * Prepara dados para gráfico de área
     */
    private function prepararDadosArea(array $dados, string $agrupamento): array
    {
        $agrupados = collect($dados)->groupBy($agrupamento)->map->count();
        
        return [
            'labels' => $agrupados->keys()->toArray(),
            'datasets' => [
                [
                    'label' => 'Quantidade',
                    'data' => $agrupados->values()->toArray(),
                    'backgroundColor' => 'rgba(52, 152, 219, 0.3)',
                    'borderColor' => 'rgba(52, 152, 219, 1)',
                    'fill' => true
                ]
            ]
        ];
    }

    /**
     * Retorna bairros disponíveis
     */
    private function getBairrosDisponiveis(): array
    {
        return DB::table('processos')
            ->whereNotNull('bairro')
            ->distinct()
            ->pluck('bairro')
            ->toArray();
    }

    /**
     * Retorna status disponíveis
     */
    private function getStatusDisponiveis(): array
    {
        return [
            'pendente' => 'Pendente',
            'em_andamento' => 'Em Andamento',
            'concluido' => 'Concluído',
            'recusado' => 'Recusado',
            'cancelado' => 'Cancelado'
        ];
    }

    /**
     * Retorna fases disponíveis
     */
    private function getFasesDisponiveis(): array
    {
        return [
            'proposto' => 'Proposto',
            'analisado' => 'Analisado',
            'aprovado' => 'Aprovado',
            'em_execucao' => 'Em Execução',
            'finalizado' => 'Finalizado'
        ];
    }

    /**
     * Retorna ícone para uma fonte específica
     */
    public function getFonteIcon(string $fonte): string
    {
        return match($fonte) {
            'processos' => 'fas fa-cogs',
            'projetos' => 'fas fa-project-diagram',
            'apoiadores' => 'fas fa-users',
            'reclamacoes' => 'fas fa-exclamation-triangle',
            'impedimentos' => 'fas fa-ban',
            'obras' => 'fas fa-hammer',
            'entregas' => 'fas fa-check-circle',
            'solicitacoes' => 'fas fa-file-alt',
            default => 'fas fa-database'
        };
    }
    
    /**
     * Prepara dados para gráficos
     */
    private function prepararDadosGrafico(array $dados, array $filtros): array
    {
        $graficos = [];
        
        // Gráfico por status
        if (!empty($dados)) {
            $statusCount = [];
            foreach ($dados as $fonte => $items) {
                foreach ($items as $item) {
                    $status = $item['status'] ?? 'pendente';
                    $statusCount[$status] = ($statusCount[$status] ?? 0) + 1;
                }
            }
            
            if (!empty($statusCount)) {
                $graficos[] = [
                    'titulo' => 'Distribuição por Status',
                    'tipo' => 'pie',
                    'descricao' => 'Quantidade de registros por status',
                    'dados' => $statusCount
                ];
            }
        }
        
        return $graficos;
    }
} 