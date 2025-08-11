<?php

namespace App\Http\Controllers;

use App\Models\Tarefa;
use App\Models\Coluna;
use App\Models\Apoiador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KanbanController extends Controller
{
    public function index()
    {
        $colunas = Coluna::ativas()->ordenadas()->with(['tarefas.responsavel', 'tarefas.criadoPor'])->get();
        $apoiadores = Apoiador::where('ativo', true)->get();
        
        // Estatísticas gerais
        $totalTarefas = Tarefa::count();
        $tarefasConcluidas = Tarefa::where('status', 'concluida')->count();
        $tarefasUrgentes = Tarefa::urgentes()->count();
        $tarefasAtrasadas = Tarefa::atrasadas()->count();
        
        // Progresso geral
        $progressoGeral = $totalTarefas > 0 ? round(($tarefasConcluidas / $totalTarefas) * 100, 1) : 0;
        
        return view('kanban.index', compact('colunas', 'apoiadores', 'totalTarefas', 'tarefasConcluidas', 'tarefasUrgentes', 'tarefasAtrasadas', 'progressoGeral'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'coluna_id' => 'required|exists:colunas,id',
            'responsavel_id' => 'nullable|exists:apoiadores,id',
            'prioridade' => 'required|in:baixa,media,alta,urgente',
            'data_limite' => 'nullable|date|after_or_equal:today',
            'observacoes' => 'nullable|string',
            'tipo' => 'required|in:tarefa_interna,demanda_apoiador,obra,outro'
        ]);

        // Determinar status baseado na coluna
        $coluna = Coluna::find($request->coluna_id);
        $status = match($coluna->nome) {
            'A Fazer' => 'a_fazer',
            'Em Andamento' => 'em_andamento',
            'Em Revisão' => 'revisao',
            'Concluída' => 'concluida',
            default => 'a_fazer'
        };

        $tarefa = Tarefa::create([
            'titulo' => $request->titulo,
            'descricao' => $request->descricao,
            'status' => $status,
            'prioridade' => $request->prioridade,
            'coluna_id' => $request->coluna_id,
            'responsavel_id' => $request->responsavel_id,
            'criado_por' => 1, // Usar primeiro apoiador como padrão
            'data_limite' => $request->data_limite,
            'ordem' => Tarefa::where('coluna_id', $request->coluna_id)->max('ordem') + 1,
            'observacoes' => $request->observacoes,
            'tipo' => $request->tipo
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tarefa criada com sucesso!',
            'tarefa' => $tarefa
        ]);
    }

    public function show(Tarefa $tarefa)
    {
        $tarefa->load(['coluna', 'responsavel', 'criadoPor']);
        $apoiadores = Apoiador::where('ativo', true)->get();
        $colunas = Coluna::ativas()->ordenadas()->get();
        
        return view('kanban.show', compact('tarefa', 'apoiadores', 'colunas'));
    }

    public function update(Request $request, Tarefa $tarefa)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'coluna_id' => 'required|exists:colunas,id',
            'responsavel_id' => 'nullable|exists:apoiadores,id',
            'status' => 'required|in:a_fazer,em_andamento,revisao,concluida',
            'prioridade' => 'required|in:baixa,media,alta,urgente',
            'data_limite' => 'nullable|date',
            'observacoes' => 'nullable|string',
            'tipo' => 'required|in:tarefa_interna,demanda_apoiador,obra,outro'
        ]);

        $tarefa->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Tarefa atualizada com sucesso!'
        ]);
    }

    public function destroy(Tarefa $tarefa)
    {
        $tarefa->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tarefa excluída com sucesso!'
        ]);
    }

    public function move(Request $request)
    {
        $request->validate([
            'tarefa_id' => 'required|exists:tarefas,id',
            'coluna_id' => 'required|exists:colunas,id',
            'ordem' => 'required|integer|min:0'
        ]);

        $tarefa = Tarefa::find($request->tarefa_id);
        $novaColuna = Coluna::find($request->coluna_id);

        // Reordenar tarefas na coluna de origem
        Tarefa::where('coluna_id', $tarefa->coluna_id)
              ->where('ordem', '>', $tarefa->ordem)
              ->decrement('ordem');

        // Reordenar tarefas na coluna de destino
        Tarefa::where('coluna_id', $request->coluna_id)
              ->where('ordem', '>=', $request->ordem)
              ->increment('ordem');

        // Mover a tarefa
        $tarefa->update([
            'coluna_id' => $request->coluna_id,
            'ordem' => $request->ordem
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tarefa movida com sucesso!'
        ]);
    }

    public function updateStatus(Request $request, Tarefa $tarefa)
    {
        $request->validate([
            'status' => 'required|in:a_fazer,em_andamento,revisao,concluida'
        ]);

        $tarefa->update([
            'status' => $request->status,
            'data_conclusao' => $request->status === 'concluida' ? now() : null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status atualizado com sucesso!'
        ]);
    }

    public function relatorio()
    {
        $colunas = Coluna::with(['tarefas' => function($query) {
            $query->orderBy('ordem');
        }, 'tarefas.responsavel', 'tarefas.criadoPor'])->get();

        $totalTarefas = $colunas->sum('tarefas_count');
        $tarefasConcluidas = $colunas->flatMap->tarefas->where('status', 'concluida')->count();
        $tarefasUrgentes = $colunas->flatMap->tarefas->where('prioridade', 'urgente')->count();
        $tarefasAtrasadas = $colunas->flatMap->tarefas->filter(function($tarefa) {
            return $tarefa->data_limite && $tarefa->data_limite < now() && $tarefa->status != 'concluida';
        })->count();
        
        $progressoGeral = $totalTarefas > 0 ? round(($tarefasConcluidas / $totalTarefas) * 100, 1) : 0;

        // Estatísticas por coluna
        $estatisticasColunas = $colunas->map(function($coluna) {
            $tarefas = $coluna->tarefas;
            $total = $tarefas->count();
            $concluidas = $tarefas->where('status', 'concluida')->count();
            $urgentes = $tarefas->where('prioridade', 'urgente')->count();
            $atrasadas = $tarefas->filter(function($tarefa) {
                return $tarefa->data_limite && $tarefa->data_limite < now() && $tarefa->status != 'concluida';
            })->count();
            
            return [
                'nome' => $coluna->nome,
                'total_tarefas' => $total,
                'tarefas_concluidas' => $concluidas,
                'progresso' => $total > 0 ? round(($concluidas / $total) * 100, 1) : 0,
                'tarefas_urgentes' => $urgentes,
                'tarefas_atrasadas' => $atrasadas
            ];
        });

        // Estatísticas por responsável
        $apoiadores = Apoiador::where('ativo', true)->get();
        $estatisticasResponsaveis = $apoiadores->map(function($apoiador) use ($colunas) {
            $tarefas = $colunas->flatMap->tarefas->where('responsavel_id', $apoiador->id);
            $total = $tarefas->count();
            $concluidas = $tarefas->where('status', 'concluida')->count();
            $urgentes = $tarefas->where('prioridade', 'urgente')->count();
            $atrasadas = $tarefas->filter(function($tarefa) {
                return $tarefa->data_limite && $tarefa->data_limite < now() && $tarefa->status != 'concluida';
            })->count();
            
            return [
                'nome' => $apoiador->nome,
                'total_tarefas' => $total,
                'tarefas_concluidas' => $concluidas,
                'progresso' => $total > 0 ? round(($concluidas / $total) * 100, 1) : 0,
                'tarefas_urgentes' => $urgentes,
                'tarefas_atrasadas' => $atrasadas
            ];
        })->filter(function($estatistica) {
            return $estatistica['total_tarefas'] > 0;
        });

        // Estatísticas por tipo
        $estatisticasTipos = collect([
            'tarefa_interna' => 'Tarefa Interna',
            'demanda_apoiador' => 'Demanda de Apoiador',
            'obra' => 'Obra',
            'outro' => 'Outro'
        ])->map(function($label, $tipo) use ($colunas) {
            $tarefas = $colunas->flatMap->tarefas->where('tipo', $tipo);
            $total = $tarefas->count();
            $concluidas = $tarefas->where('status', 'concluida')->count();
            $urgentes = $tarefas->where('prioridade', 'urgente')->count();
            $atrasadas = $tarefas->filter(function($tarefa) {
                return $tarefa->data_limite && $tarefa->data_limite < now() && $tarefa->status != 'concluida';
            })->count();
            
            return [
                'nome' => $label,
                'total_tarefas' => $total,
                'tarefas_concluidas' => $concluidas,
                'progresso' => $total > 0 ? round(($concluidas / $total) * 100, 1) : 0,
                'tarefas_urgentes' => $urgentes,
                'tarefas_atrasadas' => $atrasadas
            ];
        })->filter(function($estatistica) {
            return $estatistica['total_tarefas'] > 0;
        });

        return view('kanban.relatorio', compact(
            'colunas', 
            'totalTarefas', 
            'tarefasConcluidas', 
            'tarefasUrgentes', 
            'tarefasAtrasadas', 
            'progressoGeral',
            'estatisticasColunas',
            'estatisticasResponsaveis',
            'estatisticasTipos'
        ));
    }
}
