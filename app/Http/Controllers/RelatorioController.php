<?php

namespace App\Http\Controllers;

use App\Models\Apoiador;
use App\Models\Reclamacao;
use App\Models\Tarefa;
use App\Models\Obra;
use App\Models\Registro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PDF;

class RelatorioController extends Controller
{
    public function index()
    {
        $estatisticas = [
            'total_apoiadores' => Apoiador::count(),
            'apoiadores_ativos' => Apoiador::where('ativo', true)->count(),
            'total_reclamacoes' => Reclamacao::count(),
            'reclamacoes_pendentes' => Reclamacao::where('status', 'pendente')->count(),
            'reclamacoes_em_andamento' => Reclamacao::where('status', 'em_andamento')->count(),
            'reclamacoes_resolvidas' => Reclamacao::where('status', 'resolvida')->count(),
            'reclamacoes_impossivel' => Reclamacao::where('status', 'impossivel')->count(),
            'reclamacoes_canceladas' => Reclamacao::where('status', 'cancelada')->count(),
            'total_tarefas' => Tarefa::count(),
            'tarefas_urgentes' => Tarefa::where('prioridade', 'urgente')->count(),
        ];

        return view('relatorios.index', compact('estatisticas'));
    }

    public function apoiadores()
    {
        $apoiadores = Apoiador::with(['bairro', 'reclamacoes'])
            ->orderBy('nome')
            ->get();

        $estatisticas = [
            'total' => $apoiadores->count(),
            'ativos' => $apoiadores->where('ativo', true)->count(),
            'inativos' => $apoiadores->where('ativo', false)->count(),
            'com_reclamacoes' => $apoiadores->filter(function($a) {
                return $a->reclamacoes->count() > 0;
            })->count(),
            'por_genero' => [
                'masculino' => $apoiadores->where('genero', 'M')->count(),
                'feminino' => $apoiadores->where('genero', 'F')->count(),
            ]
        ];

        return view('relatorios.apoiadores', compact('apoiadores', 'estatisticas'));
    }

    public function reclamacoes()
    {
        $reclamacoes = Reclamacao::with(['apoiador', 'bairro'])
            ->orderBy('created_at', 'desc')
            ->get();

        $estatisticas = [
            'total' => $reclamacoes->count(),
            'resolvidas' => $reclamacoes->where('status', 'resolvida')->count(),
            'pendentes' => $reclamacoes->where('status', 'pendente')->count(),
            'em_andamento' => $reclamacoes->where('status', 'em_andamento')->count(),
            'por_prioridade' => [
                'baixa' => $reclamacoes->where('prioridade', 'baixa')->count(),
                'media' => $reclamacoes->where('prioridade', 'media')->count(),
                'alta' => $reclamacoes->where('prioridade', 'alta')->count(),
                'urgente' => $reclamacoes->where('prioridade', 'urgente')->count(),
            ]
        ];

        return view('relatorios.reclamacoes', compact('reclamacoes', 'estatisticas'));
    }

    public function tarefas()
    {
        $tarefas = Tarefa::with(['responsavel', 'criadoPor', 'coluna'])
            ->orderBy('created_at', 'desc')
            ->get();

        $estatisticas = [
            'total' => $tarefas->count(),
            'a_fazer' => $tarefas->where('status', 'a_fazer')->count(),
            'em_andamento' => $tarefas->where('status', 'em_andamento')->count(),
            'revisao' => $tarefas->where('status', 'revisao')->count(),
            'concluidas' => $tarefas->where('status', 'concluida')->count(),
            'urgentes' => $tarefas->where('prioridade', 'urgente')->count(),
            'atrasadas' => $tarefas->filter(function($t) {
                return $t->data_limite && $t->data_limite < now() && $t->status != 'concluida';
            })->count(),
        ];

        return view('relatorios.tarefas', compact('tarefas', 'estatisticas'));
    }

    public function engajamento()
    {
        $apoiadores = Apoiador::with(['reclamacoes', 'registros'])
            ->where('ativo', true)
            ->get();

        $estatisticas = [
            'total_apoiadores' => $apoiadores->count(),
            'com_reclamacoes' => $apoiadores->filter(function($a) {
                return $a->reclamacoes->count() > 0;
            })->count(),
            'com_registros' => $apoiadores->filter(function($a) {
                return $a->registros->count() > 0;
            })->count(),
            'media_reclamacoes' => $apoiadores->avg(function($a) {
                return $a->reclamacoes->count();
            }),
            'media_registros' => $apoiadores->avg(function($a) {
                return $a->registros->count();
            }),
        ];

        return view('relatorios.engajamento', compact('apoiadores', 'estatisticas'));
    }

    public function dashboard()
    {
        $estatisticas = [
            'total_apoiadores' => Apoiador::count(),
            'total_reclamacoes' => Reclamacao::count(),
            'total_tarefas' => Tarefa::count(),
            'total_obras' => Obra::count(),
            'total_registros' => Registro::count(),
        ];

        return view('relatorios.dashboard', compact('estatisticas'));
    }

    public function exportarPdf($tipo)
    {
        switch ($tipo) {
            case 'apoiadores':
                $data = Apoiador::with(['bairro', 'reclamacoes'])->get();
                $view = 'relatorios.pdf.apoiadores';
                $filename = 'relatorio-apoiadores.pdf';
                break;
            case 'reclamacoes':
                $data = Reclamacao::with(['apoiador', 'bairro'])->get();
                $view = 'relatorios.pdf.reclamacoes';
                $filename = 'relatorio-reclamacoes.pdf';
                break;
            case 'tarefas':
                $data = Tarefa::with(['responsavel', 'criadoPor', 'coluna'])->get();
                $view = 'relatorios.pdf.tarefas';
                $filename = 'relatorio-tarefas.pdf';
                break;
            case 'engajamento':
                $data = Apoiador::with(['reclamacoes', 'registros'])->get();
                $view = 'relatorios.pdf.engajamento';
                $filename = 'relatorio-engajamento.pdf';
                break;
            default:
                abort(404);
        }

        $pdf = PDF::loadView($view, compact('data'));
        return $pdf->download($filename);
    }

    public function getDashboardData()
    {
        $estatisticas = [
            'total_apoiadores' => Apoiador::count(),
            'total_reclamacoes' => Reclamacao::count(),
            'total_tarefas' => Tarefa::count(),
            'total_obras' => Obra::count(),
            'total_registros' => Registro::count(),
        ];

        // Dados para gráficos
        $apoiadoresPorBairro = Apoiador::select('bairro_id', DB::raw('count(*) as total'))
            ->with('bairro')
            ->groupBy('bairro_id')
            ->get();

        $reclamacoesPorStatus = Reclamacao::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();

        $tarefasPorTipo = Tarefa::select('tipo', DB::raw('count(*) as total'))
            ->groupBy('tipo')
            ->get();

        return response()->json([
            'estatisticas' => $estatisticas,
            'apoiadores_por_bairro' => $apoiadoresPorBairro,
            'reclamacoes_por_status' => $reclamacoesPorStatus,
            'tarefas_por_tipo' => $tarefasPorTipo,
        ]);
    }
} 