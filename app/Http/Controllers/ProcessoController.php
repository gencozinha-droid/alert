<?php

namespace App\Http\Controllers;

use App\Models\Processo;
use App\Models\Apoiador;
use App\Models\Bairro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * @group Processos
 * 
 * APIs para gerenciamento de processos (obras, impedimentos, reclamações, solicitações e entregas)
 * 
 * Cada processo possui um subtipo, status, fase e pode ter anexos, comentários e histórico.
 */

class ProcessoController extends Controller
{
    /**
     * Listar processos
     * 
     * Retorna uma lista paginada de processos com filtros opcionais.
     * 
     * @authenticated
     * 
     * @queryParam subtipo string Filtro por subtipo do processo (obra, impedimento, reclamacao, solicitacao, entrega)
     * @queryParam status string Filtro por status (pendente, em_andamento, concluido, recusado, cancelado)
     * @queryParam fase string Filtro por fase (proposto, analisado, aprovado, em_execucao, finalizado)
     * @queryParam bairro string Filtro por bairro
     * @queryParam search string Busca por título, descrição ou bairro
     * @queryParam page integer Número da página para paginação
     * 
     * @response 200 {
     *   "data": [
     *     {
     *       "id": 1,
     *       "subtipo": "obra",
     *       "titulo": "Pavimentação da Rua Principal",
     *       "descricao": "Pavimentação da rua principal do bairro",
     *       "status": "em_andamento",
     *       "fase": "em_execucao",
     *       "bairro": "Centro",
     *       "responsavel": "João Silva",
     *       "created_at": "2025-01-15T10:00:00Z"
     *     }
     *   ],
     *   "meta": {
     *     "current_page": 1,
     *     "total": 25
     *   }
     * }
     */
    public function index(Request $request)
    {
        $query = Processo::with(['apoiador', 'user']);

        // Filtros
        if ($request->filled('subtipo')) {
            $query->porSubtipo($request->subtipo);
        }

        if ($request->filled('status')) {
            $query->porStatus($request->status);
        }

        if ($request->filled('fase')) {
            $query->porFase($request->fase);
        }

        if ($request->filled('bairro')) {
            $query->porBairro($request->bairro);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('titulo', 'like', "%{$search}%")
                  ->orWhere('descricao', 'like', "%{$search}%")
                  ->orWhere('bairro', 'like', "%{$search}%");
            });
        }

        $processos = $query->latest()->paginate(12);

        // Estatísticas
        $estatisticas = [
            'total' => Processo::count(),
            'obras' => Processo::porSubtipo('obra')->count(),
            'reclamacoes' => Processo::porSubtipo('reclamacao')->count(),
            'impedimentos' => Processo::porSubtipo('impedimento')->count(),
            'solicitacoes' => Processo::porSubtipo('solicitacao')->count(),
            'entregas' => Processo::porSubtipo('entrega')->count(),
            'urgentes' => Processo::urgentes()->count(),
            'em_andamento' => Processo::emAndamento()->count(),
            'concluidos' => Processo::concluidos()->count(),
        ];

        // Dados para filtros
        $subtipos = [
            'obra' => 'Obra',
            'impedimento' => 'Impedimento', 
            'reclamacao' => 'Reclamação',
            'solicitacao' => 'Solicitação',
            'entrega' => 'Entrega'
        ];

        $status = [
            'pendente' => 'Pendente',
            'em_andamento' => 'Em Andamento',
            'concluido' => 'Concluído',
            'recusado' => 'Recusado',
            'cancelado' => 'Cancelado'
        ];

        $fases = [
            'proposto' => 'Proposto',
            'analisado' => 'Analisado',
            'aprovado' => 'Aprovado',
            'em_execucao' => 'Em Execução',
            'finalizado' => 'Finalizado'
        ];

        $bairros = Bairro::orderBy('nome')->pluck('nome', 'nome')->toArray();

        return view('processos.index', compact('processos', 'estatisticas', 'subtipos', 'status', 'fases', 'bairros'));
    }

    public function create()
    {
        $subtipos = [
            'obra' => 'Obra',
            'impedimento' => 'Impedimento',
            'reclamacao' => 'Reclamação', 
            'solicitacao' => 'Solicitação',
            'entrega' => 'Entrega'
        ];

        $status = [
            'pendente' => 'Pendente',
            'em_andamento' => 'Em Andamento',
            'concluido' => 'Concluído',
            'recusado' => 'Recusado',
            'cancelado' => 'Cancelado'
        ];

        $fases = [
            'proposto' => 'Proposto',
            'analisado' => 'Analisado',
            'aprovado' => 'Aprovado',
            'em_execucao' => 'Em Execução',
            'finalizado' => 'Finalizado'
        ];

        $apoiadores = Apoiador::orderBy('nome')->get();
        $bairros = Bairro::orderBy('nome')->get();

        return view('processos.create', compact('subtipos', 'status', 'fases', 'apoiadores', 'bairros'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subtipo' => 'required|in:obra,impedimento,reclamacao,solicitacao,entrega',
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string',
            'bairro' => 'nullable|string|max:255',
            'status' => 'required|in:pendente,em_andamento,concluido,recusado,cancelado',
            'fase' => 'required|in:proposto,analisado,aprovado,em_execucao,finalizado',
            'responsavel' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'apoiador_id' => 'nullable|exists:apoiadores,id',
            'tags' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();
        
        // Processar tags
        if ($request->filled('tags')) {
            $data['tags'] = array_map('trim', explode(',', $request->tags));
        }

        // Processar anexos
        if ($request->hasFile('anexos')) {
            $anexos = [];
            foreach ($request->file('anexos') as $file) {
                $path = $file->store('processos/anexos', 'public');
                $anexos[] = $path;
            }
            $data['anexos'] = $anexos;
        }

        $processo = Processo::create($data);

        // Adicionar comentário inicial
        if ($request->filled('comentario_inicial')) {
            $processo->addComentario($request->comentario_inicial);
        }

        return redirect()->route('processos.show', $processo)
                        ->with('success', 'Processo criado com sucesso!');
    }

    public function show(Processo $processo)
    {
        $processo->load(['apoiador', 'user']);
        
        // Processos relacionados (mesmo bairro ou subtipo)
        $processosRelacionados = Processo::where('id', '!=', $processo->id)
                                       ->where(function($query) use ($processo) {
                                           $query->where('bairro', $processo->bairro)
                                                 ->orWhere('subtipo', $processo->subtipo);
                                       })
                                       ->with(['apoiador', 'user'])
                                       ->latest()
                                       ->limit(5)
                                       ->get();

        return view('processos.show', compact('processo', 'processosRelacionados'));
    }

    public function edit(Processo $processo)
    {
        $subtipos = [
            'obra' => 'Obra',
            'impedimento' => 'Impedimento',
            'reclamacao' => 'Reclamação',
            'solicitacao' => 'Solicitação',
            'entrega' => 'Entrega'
        ];

        $status = [
            'pendente' => 'Pendente',
            'em_andamento' => 'Em Andamento',
            'concluido' => 'Concluído',
            'recusado' => 'Recusado',
            'cancelado' => 'Cancelado'
        ];

        $fases = [
            'proposto' => 'Proposto',
            'analisado' => 'Analisado',
            'aprovado' => 'Aprovado',
            'em_execucao' => 'Em Execução',
            'finalizado' => 'Finalizado'
        ];

        $apoiadores = Apoiador::orderBy('nome')->get();
        $bairros = Bairro::orderBy('nome')->get();

        return view('processos.edit', compact('processo', 'subtipos', 'status', 'fases', 'apoiadores', 'bairros'));
    }

    public function update(Request $request, Processo $processo)
    {
        $request->validate([
            'subtipo' => 'required|in:obra,impedimento,reclamacao,solicitacao,entrega',
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string',
            'bairro' => 'nullable|string|max:255',
            'status' => 'required|in:pendente,em_andamento,concluido,recusado,cancelado',
            'fase' => 'required|in:proposto,analisado,aprovado,em_execucao,finalizado',
            'responsavel' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'apoiador_id' => 'nullable|exists:apoiadores,id',
            'tags' => 'nullable|string',
        ]);

        $data = $request->all();
        
        // Processar tags
        if ($request->filled('tags')) {
            $data['tags'] = array_map('trim', explode(',', $request->tags));
        }

        // Processar novos anexos
        if ($request->hasFile('anexos')) {
            $anexos = $processo->anexos ?? [];
            foreach ($request->file('anexos') as $file) {
                $path = $file->store('processos/anexos', 'public');
                $anexos[] = $path;
            }
            $data['anexos'] = $anexos;
        }

        $processo->update($data);

        return redirect()->route('processos.show', $processo)
                        ->with('success', 'Processo atualizado com sucesso!');
    }

    public function destroy(Processo $processo)
    {
        // Remover anexos
        if ($processo->anexos) {
            foreach ($processo->anexos as $anexo) {
                Storage::disk('public')->delete($anexo);
            }
        }

        $processo->delete();

        return redirect()->route('processos.index')
                        ->with('success', 'Processo excluído com sucesso!');
    }

    public function relatorio()
    {
        // Estatísticas gerais
        $estatisticas = [
            'total' => Processo::count(),
            'por_subtipo' => [
                'obra' => Processo::porSubtipo('obra')->count(),
                'impedimento' => Processo::porSubtipo('impedimento')->count(),
                'reclamacao' => Processo::porSubtipo('reclamacao')->count(),
                'solicitacao' => Processo::porSubtipo('solicitacao')->count(),
                'entrega' => Processo::porSubtipo('entrega')->count(),
            ],
            'por_status' => [
                'pendente' => Processo::porStatus('pendente')->count(),
                'em_andamento' => Processo::porStatus('em_andamento')->count(),
                'concluido' => Processo::porStatus('concluido')->count(),
                'recusado' => Processo::porStatus('recusado')->count(),
                'cancelado' => Processo::porStatus('cancelado')->count(),
            ],
            'por_fase' => [
                'proposto' => Processo::porFase('proposto')->count(),
                'analisado' => Processo::porFase('analisado')->count(),
                'aprovado' => Processo::porFase('aprovado')->count(),
                'em_execucao' => Processo::porFase('em_execucao')->count(),
                'finalizado' => Processo::porFase('finalizado')->count(),
            ],
            'urgentes' => Processo::urgentes()->count(),
            'em_andamento' => Processo::emAndamento()->count(),
            'concluidos' => Processo::concluidos()->count(),
        ];

        // Processos por bairro
        $processosPorBairro = Processo::selectRaw('bairro, COUNT(*) as total')
                                     ->whereNotNull('bairro')
                                     ->groupBy('bairro')
                                     ->orderBy('total', 'desc')
                                     ->get();

        // Processos recentes
        $processosRecentes = Processo::with(['apoiador', 'user'])
                                   ->latest()
                                   ->limit(10)
                                   ->get();

        // Processos urgentes
        $processosUrgentes = Processo::urgentes()
                                   ->with(['apoiador', 'user'])
                                   ->get();

        return view('processos.relatorio', compact(
            'estatisticas', 
            'processosPorBairro', 
            'processosRecentes', 
            'processosUrgentes'
        ));
    }

    public function updateStatus(Request $request, Processo $processo)
    {
        $request->validate([
            'status' => 'required|in:pendente,em_andamento,concluido,recusado,cancelado',
            'fase' => 'required|in:proposto,analisado,aprovado,em_execucao,finalizado',
        ]);

        $statusAnterior = $processo->status;
        $faseAnterior = $processo->fase;

        $processo->update([
            'status' => $request->status,
            'fase' => $request->fase,
        ]);

        // Registrar mudança no histórico
        if ($faseAnterior !== $request->fase) {
            $processo->addHistoricoFase($faseAnterior, $request->fase, $request->comentario);
        }

        return response()->json([
            'success' => true,
            'message' => 'Status e fase atualizados com sucesso!',
            'processo' => $processo->fresh()
        ]);
    }

    public function addComentario(Request $request, Processo $processo)
    {
        $request->validate([
            'comentario' => 'required|string|max:1000',
        ]);

        $processo->addComentario($request->comentario);

        return response()->json([
            'success' => true,
            'message' => 'Comentário adicionado com sucesso!',
            'processo' => $processo->fresh()
        ]);
    }

    /**
     * Retorna dados JSON do processo para preview
     */
    public function json(Processo $processo)
    {
        return response()->json([
            'id' => $processo->id,
            'titulo' => $processo->titulo,
            'descricao' => $processo->descricao,
            'subtipo' => $processo->subtipo,
            'subtipo_label' => $processo->getSubtipoLabel(),
            'status' => $processo->status,
            'status_label' => $processo->getStatusLabel(),
            'fase' => $processo->fase,
            'fase_label' => $processo->getFaseLabel(),
            'proxima_fase_label' => $processo->getProximaFase() ? $processo->getFaseLabel($processo->getProximaFase()) : null,
            'bairro' => $processo->bairro,
            'responsavel' => $processo->responsavel,
            'tags' => $processo->tags,
            'comentarios' => $processo->comentarios,
            'anexos' => $processo->anexos,
            'anexos_count' => $processo->anexos_count,
            'comentarios_count' => $processo->comentarios_count,
            'duracao_dias' => $processo->getDuracaoDias(),
            'progresso_percentual' => $processo->getProgressoPercentual(),
            'formatted_created_at' => $processo->formatted_created_at,
            'formatted_updated_at' => $processo->formatted_updated_at,
            'is_urgente' => $processo->isUrgente(),
            'pode_avancar_fase' => $processo->podeAvancarFase(),
        ]);
    }

    public function avancarFase(Request $request, Processo $processo)
    {
        $request->validate([
            'comentario' => 'nullable|string|max:500',
        ]);

        if (!$processo->podeAvancarFase()) {
            return response()->json([
                'success' => false,
                'message' => 'Este processo já está na fase final!'
            ], 400);
        }

        $processo->avancarFase($request->comentario);

        return response()->json([
            'success' => true,
            'message' => 'Fase avançada com sucesso!',
            'processo' => $processo->fresh()
        ]);
    }
}
