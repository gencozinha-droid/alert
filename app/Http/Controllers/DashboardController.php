<?php

namespace App\Http\Controllers;

use App\Models\Apoiador;
use App\Models\AtividadeRecente;
use App\Models\Reclamacao;
use App\Models\Tarefa;
use App\Models\Obra;
use App\Models\Registro;
use App\Models\Solicitacao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        if (! auth()->check()) {
            return $this->dashboardDefault();
        }

        $user = auth()->user();

        // Dashboard dinâmico baseado no role do usuário
        if ($user->isVereador()) {
            return $this->dashboardVereador();
        } elseif ($user->isAssessor()) {
            return $this->dashboardDefault();
        } elseif ($user->isCoordenador()) {
            return $this->dashboardCoordenador();
        } else {
            return $this->dashboardDefault();
        }
    }

    private function dashboardVereador()
    {
        // Visão política: engajamento, metas por bairro, obras
        $estatisticas = [
            'total_apoiadores' => Apoiador::count(),
            'apoiadores_ativos' => Apoiador::where('ativo', true)->count(),
            'total_engajamentos' => \App\Models\Engajamento::count(),
            'engajamentos_mes' => \App\Models\Engajamento::whereRaw("CAST(strftime('%m', data_interacao) AS INTEGER) = ?", [now()->month])->count(),
            'total_obras' => Obra::count(),
            'obras_em_andamento' => Obra::where('status', 'em_andamento')->count(),
            'obras_concluidas' => Obra::where('status', 'concluida')->count(),
            'total_reclamacoes' => Reclamacao::count(),
            'reclamacoes_resolvidas' => Reclamacao::where('status', 'Feito')->count(),
        ];

        // Metas por bairro
        $metasPorBairro = Apoiador::with('bairro')
            ->select('bairro_id', DB::raw('count(*) as total'))
            ->groupBy('bairro_id')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->bairro->nome ?? 'Sem bairro' => $item->total];
            })
            ->toArray();

        // Engajamento por período
        $engajamentoPorMes = \App\Models\Engajamento::select(
                DB::raw("CAST(strftime('%m', data_interacao) AS INTEGER) as mes"),
                DB::raw('count(*) as total')
            )
            ->whereRaw("strftime('%Y', data_interacao) = ?", [now()->year])
            ->groupBy('mes')
            ->pluck('total', 'mes')
            ->toArray();

        // Obras por status
        $obrasPorStatus = Obra::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('dashboard.vereador', compact(
            'estatisticas',
            'metasPorBairro',
            'engajamentoPorMes',
            'obrasPorStatus'
        ));
    }

    public function assessor()
    {
        // Visão de tarefas e comunicação
        $estatisticas = [
            'total_tarefas' => Tarefa::count(),
            'tarefas_urgentes' => Tarefa::where('prioridade', 'urgente')->count(),
            'tarefas_em_andamento' => Tarefa::where('status', 'em_andamento')->count(),
            'tarefas_concluidas' => Tarefa::where('status', 'concluida')->count(),
            'total_interacoes' => \App\Models\Engajamento::count() + Registro::count(),
            'interacoes_hoje' => \App\Models\Engajamento::whereDate('data_interacao', today())->count() + 
                                Registro::whereDate('created_at', today())->count(),
            'total_apoiadores' => Apoiador::count(),
            'apoiadores_ativos' => Apoiador::where('ativo', true)->count(),
        ];

        // Tarefas por prioridade
        $tarefasPorPrioridade = Tarefa::select('prioridade', DB::raw('count(*) as total'))
            ->groupBy('prioridade')
            ->pluck('total', 'prioridade')
            ->toArray();

        // Tarefas por tipo
        $tarefasPorTipo = Tarefa::select('tipo', DB::raw('count(*) as total'))
            ->groupBy('tipo')
            ->pluck('total', 'tipo')
            ->toArray();

        // Interações por tipo
        $interacoesPorTipo = [
            'engajamentos' => \App\Models\Engajamento::count(),
            'atividades' => Registro::count(),
            'reclamacoes' => Reclamacao::count(),
        ];

        return view('dashboard.assessor', compact(
            'estatisticas',
            'tarefasPorPrioridade',
            'tarefasPorTipo',
            'interacoesPorTipo'
        ));
    }

    private function dashboardCoordenador()
    {
        // Visão operacional: atendimentos, impedimentos, andamento de projetos
        $estatisticas = [
            'total_reclamacoes' => Reclamacao::count(),
            'reclamacoes_pendentes' => Reclamacao::where('status', 'Aberto')->count(),
            'reclamacoes_resolvidas' => Reclamacao::where('status', 'Feito')->count(),
            'total_impedimentos' => \App\Models\Impedimento::count(),
            'impedimentos_ativos' => \App\Models\Impedimento::where('status', 'ativo')->count(),
            'impedimentos_resolvidos' => \App\Models\Impedimento::where('status', 'resolvido')->count(),
            'total_obras' => Obra::count(),
            'obras_em_andamento' => Obra::where('status', 'em_andamento')->count(),
            'total_registros' => Registro::count(),
            'registros_hoje' => Registro::whereDate('created_at', today())->count(),
        ];

        // Reclamações por status
        $reclamacoesPorStatus = Reclamacao::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        // Impedimentos por tipo
        $impedimentosPorTipo = \App\Models\Impedimento::select('tipo', DB::raw('count(*) as total'))
            ->groupBy('tipo')
            ->pluck('total', 'tipo')
            ->toArray();

        // Obras por status
        $obrasPorStatus = Obra::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('dashboard.coordenador', compact(
            'estatisticas',
            'reclamacoesPorStatus',
            'impedimentosPorTipo',
            'obrasPorStatus'
        ));
    }

    private function dashboardDefault()
    {
        // Dashboard padrão (fallback)
        $estatisticas = [
            'total_apoiadores' => Apoiador::count(),
            'apoiadores_ativos' => Apoiador::where('ativo', true)->count(),
            'total_reclamacoes' => Reclamacao::count(),
            'reclamacoes_pendentes' => Reclamacao::where('status', 'pendente')->count(),
            'total_tarefas' => Tarefa::count(),
            'tarefas_urgentes' => Tarefa::where('prioridade', 'urgente')->count(),
            'total_obras' => Obra::count(),
            'obras_em_andamento' => Obra::where('status', 'em_andamento')->count(),
            'total_registros' => Registro::count(),
            'registros_hoje' => Registro::whereDate('created_at', today())->count(),
        ];

        $atividadesRecentes = AtividadeRecente::publicadas()
            ->ordenadas()
            ->limit(4)
            ->get();

        return view('dashboard.index', compact('estatisticas', 'atividadesRecentes'));
    }

    public function getStats()
    {
        $estatisticas = [
            'total_apoiadores' => Apoiador::count(),
            'apoiadores_ativos' => Apoiador::where('ativo', true)->count(),
            'total_reclamacoes' => Reclamacao::count(),
            'reclamacoes_pendentes' => Reclamacao::where('status', 'pendente')->count(),
            'total_tarefas' => Tarefa::count(),
            'tarefas_urgentes' => Tarefa::where('prioridade', 'urgente')->count(),
            'total_obras' => Obra::count(),
            'obras_em_andamento' => Obra::where('status', 'em_andamento')->count(),
            'total_registros' => Registro::count(),
            'registros_hoje' => Registro::whereDate('created_at', today())->count(),
        ];

        return response()->json($estatisticas);
    }

    public function analise()
    {
        // Dashboard de análise de dados
        $estatisticas = [
            'total_apoiadores' => Apoiador::count(),
            'apoiadores_ativos' => Apoiador::where('ativo', true)->count(),
            'total_reclamacoes' => Reclamacao::count(),
            'reclamacoes_pendentes' => Reclamacao::where('status', 'pendente')->count(),
            'total_tarefas' => Tarefa::count(),
            'tarefas_urgentes' => Tarefa::where('prioridade', 'urgente')->count(),
            'total_obras' => Obra::count(),
            'obras_em_andamento' => Obra::where('status', 'em_andamento')->count(),
            'total_registros' => Registro::count(),
            'registros_hoje' => Registro::whereDate('created_at', today())->count(),
        ];

        // Dados para gráficos
        $apoiadoresPorBairro = Apoiador::with('bairro')
            ->select('bairro_id', DB::raw('count(*) as total'))
            ->groupBy('bairro_id')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->bairro->nome ?? 'Sem bairro' => $item->total];
            })
            ->toArray();

        $reclamacoesPorStatus = Reclamacao::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $obrasPorStatus = Obra::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('dashboard.analise', compact('estatisticas', 'apoiadoresPorBairro', 'reclamacoesPorStatus', 'obrasPorStatus'));
    }

    public function solicitacoes()
    {
        // Dashboard de análise de solicitações
        $estatisticas = [
            'total_solicitacoes' => Solicitacao::count(),
            'solicitacoes_pendentes' => Solicitacao::where('status', 'pendente')->count(),
            'solicitacoes_em_andamento' => Solicitacao::where('status', 'em_andamento')->count(),
            'solicitacoes_concluidas' => Solicitacao::where('status', 'concluida')->count(),
            'solicitacoes_hoje' => Solicitacao::whereDate('created_at', today())->count(),
        ];

        // Dados para gráficos
        $solicitacoesPorStatus = Solicitacao::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $solicitacoesPorMes = Solicitacao::select(
                DB::raw("CAST(strftime('%m', created_at) AS INTEGER) as mes"),
                DB::raw('count(*) as total')
            )
            ->whereRaw("strftime('%Y', created_at) = ?", [now()->year])
            ->groupBy('mes')
            ->pluck('total', 'mes')
            ->toArray();

        return view('dashboard.solicitacoes', compact('estatisticas', 'solicitacoesPorStatus', 'solicitacoesPorMes'));
    }

    public function reclamacoes()
    {
        // Dashboard de análise de reclamações
        $estatisticas = [
            'total_reclamacoes' => Reclamacao::count(),
            'reclamacoes_pendentes' => Reclamacao::where('status', 'pendente')->count(),
            'reclamacoes_em_andamento' => Reclamacao::where('status', 'em_andamento')->count(),
            'reclamacoes_resolvidas' => Reclamacao::where('status', 'resolvida')->count(),
            'reclamacoes_hoje' => Reclamacao::whereDate('created_at', today())->count(),
        ];

        // Dados para gráficos
        $reclamacoesPorStatus = Reclamacao::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $reclamacoesPorMes = Reclamacao::select(
                DB::raw("CAST(strftime('%m', created_at) AS INTEGER) as mes"),
                DB::raw('count(*) as total')
            )
            ->whereRaw("strftime('%Y', created_at) = ?", [now()->year])
            ->groupBy('mes')
            ->pluck('total', 'mes')
            ->toArray();

        $reclamacoesPorBairro = Reclamacao::with('bairro')
            ->select('bairro_id', DB::raw('count(*) as total'))
            ->groupBy('bairro_id')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->bairro->nome ?? 'Sem bairro' => $item->total];
            })
            ->toArray();

        return view('dashboard.reclamacoes', compact('estatisticas', 'reclamacoesPorStatus', 'reclamacoesPorMes', 'reclamacoesPorBairro'));
    }

    public function kanban()
    {
        // Dashboard de kanban para visualização de tarefas e processos
        $estatisticas = [
            'total_tarefas' => Tarefa::count(),
            'tarefas_pendentes' => Tarefa::where('status', 'pendente')->count(),
            'tarefas_em_andamento' => Tarefa::where('status', 'em_andamento')->count(),
            'tarefas_concluidas' => Tarefa::where('status', 'concluida')->count(),
            'total_processos' => \App\Models\Processo::count(),
            'processos_em_andamento' => \App\Models\Processo::where('status', 'em_andamento')->count(),
            'total_obras' => Obra::count(),
            'obras_em_andamento' => Obra::where('status', 'em_andamento')->count(),
        ];

        // Tarefas por status para o kanban
        $tarefasPorStatus = [
            'pendente' => Tarefa::where('status', 'pendente')->orderBy('prioridade', 'desc')->get(),
            'em_andamento' => Tarefa::where('status', 'em_andamento')->orderBy('updated_at', 'desc')->get(),
            'concluida' => Tarefa::where('status', 'concluida')->orderBy('updated_at', 'desc')->limit(10)->get(),
        ];

        // Processos por status
        $processosPorStatus = [
            'pendente' => \App\Models\Processo::where('status', 'pendente')->orderBy('prioridade', 'desc')->get(),
            'em_andamento' => \App\Models\Processo::where('status', 'em_andamento')->orderBy('updated_at', 'desc')->get(),
            'concluido' => \App\Models\Processo::where('status', 'concluido')->orderBy('updated_at', 'desc')->limit(10)->get(),
        ];

        return view('dashboard.kanban', compact('estatisticas', 'tarefasPorStatus', 'processosPorStatus'));
    }
} 