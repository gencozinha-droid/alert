<?php

namespace App\Http\Controllers;

use App\Models\Reclamacao;
use App\Models\Apoiador;
use App\Models\ReclamacaoStatusLog;
use Illuminate\Http\Request;

class ReclamacaoController extends Controller
{
    public function index()
    {
        $reclamacoes = Reclamacao::with('apoiador')
            ->latest()
            ->paginate(15);
        
        $totalReclamacoes = Reclamacao::count();
        $reclamacoesPendentes = Reclamacao::where('status', 'Aberto')->count();
        $reclamacoesResolvidas = Reclamacao::where('status', 'Feito')->count();
        $mediaPontuacao = Reclamacao::avg('pontuacao') ?? 0;
        
        return view('reclamacoes.index', compact(
            'reclamacoes', 
            'totalReclamacoes', 
            'reclamacoesPendentes', 
            'reclamacoesResolvidas', 
            'mediaPontuacao'
        ));
    }

    public function create()
    {
        $apoiadores = Apoiador::all();
        return view('reclamacoes.create', compact('apoiadores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'apoiador_id' => 'required|exists:apoiadores,id',
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string',
            'status' => 'required|in:Aberto,Em Andamento,Feito,Impossível,Cancelado'
        ]);

        $reclamacao = Reclamacao::create($request->all());

        // Registrar log inicial
        ReclamacaoStatusLog::create([
            'reclamacao_id' => $reclamacao->id,
            'status_anterior' => null,
            'status_novo' => $request->status,
            'comentario' => 'Reclamação criada',
            'atualizado_por' => auth()->user()->name
        ]);

        return redirect()->route('reclamacoes.index')
            ->with('success', 'Reclamação registrada com sucesso!');
    }

    public function show(Reclamacao $reclamacao)
    {
        $reclamacao->load(['apoiador', 'statusLogs']);
        return view('reclamacoes.show', compact('reclamacao'));
    }

    public function edit(Reclamacao $reclamacao)
    {
        $apoiadores = Apoiador::all();
        return view('reclamacoes.edit', compact('reclamacao', 'apoiadores'));
    }

    public function update(Request $request, Reclamacao $reclamacao)
    {
        $request->validate([
            'apoiador_id' => 'required|exists:apoiadores,id',
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string',
            'status' => 'required|in:Aberto,Em Andamento,Feito,Impossível,Cancelado',
            'descricao_atendimento' => 'nullable|string',
            'responsavel' => 'nullable|string|max:255',
            'comentario_status' => 'nullable|string'
        ]);

        $statusAnterior = $reclamacao->status;
        $reclamacao->update($request->all());

        // Registrar mudança de status
        if ($statusAnterior != $request->status) {
            ReclamacaoStatusLog::create([
                'reclamacao_id' => $reclamacao->id,
                'status_anterior' => $statusAnterior,
                'status_novo' => $request->status,
                'comentario' => $request->comentario_status ?? 'Status alterado',
                'atualizado_por' => auth()->user()->name
            ]);
        }

        return redirect()->route('reclamacoes.index')
            ->with('success', 'Reclamação atualizada com sucesso!');
    }

    public function destroy(Reclamacao $reclamacao)
    {
        $reclamacao->delete();
        return redirect()->route('reclamacoes.index')
            ->with('success', 'Reclamação removida com sucesso!');
    }

    public function relatorio()
    {
        $reclamacoes = Reclamacao::with('apoiador')
            ->latest()
            ->get();

        $estatisticas = [
            'total' => $reclamacoes->count(),
            'por_status' => $reclamacoes->groupBy('status')->map->count(),
            'por_mes' => $reclamacoes->groupBy(function ($reclamacao) {
                return $reclamacao->created_at->format('Y-m');
            })->map->count(),
            'por_apoiador' => $reclamacoes->groupBy('apoiador.nome')->map->count(),
            'abertas' => $reclamacoes->where('status', 'Aberto')->count(),
            'em_andamento' => $reclamacoes->where('status', 'Em Andamento')->count(),
            'feitas' => $reclamacoes->where('status', 'Feito')->count(),
            'impossiveis' => $reclamacoes->where('status', 'Impossível')->count(),
            'canceladas' => $reclamacoes->where('status', 'Cancelado')->count()
        ];

        return view('reclamacoes.relatorio', compact('reclamacoes', 'estatisticas'));
    }

    public function updateStatus(Request $request, Reclamacao $reclamacao)
    {
        $request->validate([
            'status' => 'required|in:Aberto,Em Andamento,Feito,Impossível,Cancelado',
            'comentario' => 'nullable|string'
        ]);

        $statusAnterior = $reclamacao->status;
        $reclamacao->update(['status' => $request->status]);

        // Registrar log
        ReclamacaoStatusLog::create([
            'reclamacao_id' => $reclamacao->id,
            'status_anterior' => $statusAnterior,
            'status_novo' => $request->status,
            'comentario' => $request->comentario ?? 'Status alterado',
            'atualizado_por' => auth()->user()->name
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status atualizado com sucesso!'
        ]);
    }
} 