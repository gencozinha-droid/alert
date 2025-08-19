<?php

namespace App\Http\Controllers;

use App\Models\Apoiador;
use App\Models\Engajamento;
use App\Models\Registro;
use App\Models\Reclamacao;
use App\Models\Tarefa;
use App\Models\Obra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InteracaoController extends Controller
{
    public function index()
    {
        $apoiadores = Apoiador::with(['engajamentos', 'registros', 'reclamacoes', 'tarefas', 'obras'])
            ->orderBy('nome')
            ->paginate(20);

        $estatisticas = [
            'total_apoiadores' => Apoiador::count(),
            'total_interacoes' => Engajamento::count() + Registro::count(),
            'total_mensagens' => Engajamento::where('tipo_interacao', 'mensagem')->count(),
            'total_atividades' => Registro::count(),
            'total_reclamacoes' => Reclamacao::count(),
            'total_tarefas' => Tarefa::count(),
            'total_obras' => Obra::count(),
        ];

        return view('interacoes.index', compact('apoiadores', 'estatisticas'));
    }

    public function show($apoiadorId)
    {
        $apoiador = Apoiador::with([
            'engajamentos' => function($query) {
                $query->orderBy('data_interacao', 'desc');
            },
            'registros' => function($query) {
                $query->orderBy('created_at', 'desc');
            },
            'reclamacoes' => function($query) {
                $query->orderBy('created_at', 'desc');
            },
            'tarefas' => function($query) {
                $query->orderBy('created_at', 'desc');
            },
            'obras' => function($query) {
                $query->orderBy('created_at', 'desc');
            }
        ])->findOrFail($apoiadorId);

        // Timeline unificada
        $timeline = collect();
        
        // Adicionar engajamentos
        foreach ($apoiador->engajamentos as $engajamento) {
            $timeline->push([
                'tipo' => 'engajamento',
                'data' => $engajamento->data_interacao,
                'titulo' => 'Interação - ' . $engajamento->tipo_interacao,
                'descricao' => $engajamento->conteudo,
                'sentimento' => $engajamento->sentimento,
                'rede_social' => $engajamento->rede_social,
                'item' => $engajamento
            ]);
        }

        // Adicionar registros
        foreach ($apoiador->registros as $registro) {
            $timeline->push([
                'tipo' => 'registro',
                'data' => $registro->created_at,
                'titulo' => 'Atividade - ' . $registro->tipo_atividade,
                'descricao' => $registro->descricao,
                'duracao' => $registro->duracao,
                'fotos' => $registro->fotos,
                'item' => $registro
            ]);
        }

        // Adicionar reclamações
        foreach ($apoiador->reclamacoes as $reclamacao) {
            $timeline->push([
                'tipo' => 'reclamacao',
                'data' => $reclamacao->created_at,
                'titulo' => 'Reclamação - ' . $reclamacao->assunto,
                'descricao' => $reclamacao->descricao,
                'status' => $reclamacao->status,
                'pontuacao' => $reclamacao->pontuacao,
                'item' => $reclamacao
            ]);
        }

        // Adicionar tarefas
        foreach ($apoiador->tarefas as $tarefa) {
            $timeline->push([
                'tipo' => 'tarefa',
                'data' => $tarefa->created_at,
                'titulo' => 'Tarefa - ' . $tarefa->titulo,
                'descricao' => $tarefa->descricao,
                'status' => $tarefa->status,
                'prioridade' => $tarefa->prioridade,
                'item' => $tarefa
            ]);
        }

        // Adicionar obras
        foreach ($apoiador->obras as $obra) {
            $timeline->push([
                'tipo' => 'obra',
                'data' => $obra->created_at,
                'titulo' => 'Obra - ' . $obra->titulo,
                'descricao' => $obra->descricao,
                'status' => $obra->status,
                'percentual' => $obra->percentual_conclusao,
                'item' => $obra
            ]);
        }

        // Ordenar timeline por data
        $timeline = $timeline->sortByDesc('data');

        $estatisticas = [
            'total_engajamentos' => $apoiador->engajamentos->count(),
            'total_registros' => $apoiador->registros->count(),
            'total_reclamacoes' => $apoiador->reclamacoes->count(),
            'total_tarefas' => $apoiador->tarefas->count(),
            'total_obras' => $apoiador->obras->count(),
            'media_pontuacao' => $apoiador->engajamentos->avg('pontuacao') ?? 0,
            'ultima_interacao' => $timeline->first()['data'] ?? null,
        ];

        return view('interacoes.show', compact('apoiador', 'timeline', 'estatisticas'));
    }

    public function timeline()
    {
        $apoiadores = Apoiador::with(['engajamentos', 'registros', 'reclamacoes', 'tarefas', 'obras'])
            ->orderBy('nome')
            ->get();

        $timelineGlobal = collect();

        foreach ($apoiadores as $apoiador) {
            // Engajamentos
            foreach ($apoiador->engajamentos as $engajamento) {
                $timelineGlobal->push([
                    'apoiador' => $apoiador,
                    'tipo' => 'engajamento',
                    'data' => $engajamento->data_interacao,
                    'titulo' => $apoiador->nome . ' - Interação',
                    'descricao' => $engajamento->descricao,
                    'item' => $engajamento
                ]);
            }

            // Registros
            foreach ($apoiador->registros as $registro) {
                $timelineGlobal->push([
                    'apoiador' => $apoiador,
                    'tipo' => 'registro',
                    'data' => $registro->created_at,
                    'titulo' => $apoiador->nome . ' - Atividade',
                    'descricao' => $registro->descricao,
                    'item' => $registro
                ]);
            }

            // Reclamações
            foreach ($apoiador->reclamacoes as $reclamacao) {
                $timelineGlobal->push([
                    'apoiador' => $apoiador,
                    'tipo' => 'reclamacao',
                    'data' => $reclamacao->created_at,
                    'titulo' => $apoiador->nome . ' - Reclamação',
                    'descricao' => $reclamacao->assunto,
                    'item' => $reclamacao
                ]);
            }

            // Tarefas
            foreach ($apoiador->tarefas as $tarefa) {
                $timelineGlobal->push([
                    'apoiador' => $apoiador,
                    'tipo' => 'tarefa',
                    'data' => $tarefa->created_at,
                    'titulo' => $apoiador->nome . ' - Tarefa',
                    'descricao' => $tarefa->titulo,
                    'item' => $tarefa
                ]);
            }

            // Obras
            foreach ($apoiador->obras as $obra) {
                $timelineGlobal->push([
                    'apoiador' => $apoiador,
                    'tipo' => 'obra',
                    'data' => $obra->created_at,
                    'titulo' => $apoiador->nome . ' - Obra',
                    'descricao' => $obra->titulo,
                    'item' => $obra
                ]);
            }
        }

        $timelineGlobal = $timelineGlobal->sortByDesc('data')->paginate(50);

        return view('interacoes.timeline', compact('timelineGlobal'));
    }

    public function relatorio()
    {
        $apoiadores = Apoiador::with(['engajamentos', 'registros', 'reclamacoes', 'tarefas', 'obras'])->get();

        $estatisticas = [
            'total_apoiadores' => $apoiadores->count(),
            'total_interacoes' => $apoiadores->sum(function($ap) {
                return $ap->engajamentos->count() + $ap->registros->count();
            }),
            'media_interacoes_por_apoiador' => $apoiadores->avg(function($ap) {
                return $ap->engajamentos->count() + $ap->registros->count();
            }),
            'apoiadores_mais_ativos' => $apoiadores->sortByDesc(function($ap) {
                return $ap->engajamentos->count() + $ap->registros->count();
            })->take(10),
            'tipos_interacao' => [
                'engajamentos' => $apoiadores->sum(function($ap) { return $ap->engajamentos->count(); }),
                'registros' => $apoiadores->sum(function($ap) { return $ap->registros->count(); }),
                'reclamacoes' => $apoiadores->sum(function($ap) { return $ap->reclamacoes->count(); }),
                'tarefas' => $apoiadores->sum(function($ap) { return $ap->tarefas->count(); }),
                'obras' => $apoiadores->sum(function($ap) { return $ap->obras->count(); }),
            ]
        ];

        return view('interacoes.relatorio', compact('estatisticas', 'apoiadores'));
    }

    // Métodos auxiliares para as views
    public function getTimelineMarkerClass($tipo)
    {
        return match($tipo) {
            'engajamento' => 'engajamento',
            'registro' => 'registro',
            'reclamacao' => 'reclamacao',
            'tarefa' => 'tarefa',
            'obra' => 'obra',
            default => 'engajamento'
        };
    }

    public function getTimelineIcon($tipo)
    {
        return match($tipo) {
            'engajamento' => 'fas fa-comments',
            'registro' => 'fas fa-clipboard-list',
            'reclamacao' => 'fas fa-exclamation-triangle',
            'tarefa' => 'fas fa-tasks',
            'obra' => 'fas fa-hard-hat',
            default => 'fas fa-comments'
        };
    }

    public function getTimelineBadgeClass($tipo)
    {
        return match($tipo) {
            'engajamento' => 'bg-primary',
            'registro' => 'bg-success',
            'reclamacao' => 'bg-danger',
            'tarefa' => 'bg-warning',
            'obra' => 'bg-info',
            default => 'bg-secondary'
        };
    }

    public function getStatusBadgeClass($status)
    {
        return match($status) {
            'ativo', 'concluida', 'Feito' => 'bg-success',
            'pendente', 'em_andamento', 'Aberto' => 'bg-warning',
            'cancelado', 'inativo' => 'bg-danger',
            default => 'bg-secondary'
        };
    }

    public function getPriorityBadgeClass($prioridade)
    {
        return match($prioridade) {
            'urgente' => 'bg-danger',
            'alta' => 'bg-warning',
            'media' => 'bg-info',
            'baixa' => 'bg-secondary',
            default => 'bg-secondary'
        };
    }
} 