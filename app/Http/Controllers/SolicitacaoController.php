<?php

namespace App\Http\Controllers;

use App\Models\Solicitacao;
use App\Models\Apoiador;
use Illuminate\Http\Request;

class SolicitacaoController extends Controller
{
    public function index()
    {
        $solicitacoes = Solicitacao::with(['apoiador', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $estatisticas = [
            'total' => Solicitacao::count(),
            'pendentes' => Solicitacao::where('status', 'pendente')->count(),
            'em_andamento' => Solicitacao::where('status', 'em_andamento')->count(),
            'concluidas' => Solicitacao::where('status', 'concluida')->count(),
        ];

        return view('solicitacoes.index', compact('solicitacoes', 'estatisticas'));
    }

    public function create()
    {
        $apoiadores = Apoiador::orderBy('nome')->get();
        
        $tipos = [
            'documento' => 'Documento',
            'informacao' => 'Informação',
            'ajuda' => 'Ajuda',
            'orientacao' => 'Orientação',
            'outro' => 'Outro'
        ];

        $prioridades = [
            'baixa' => 'Baixa',
            'media' => 'Média',
            'alta' => 'Alta',
            'urgente' => 'Urgente'
        ];

        return view('solicitacoes.create', compact('apoiadores', 'tipos', 'prioridades'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'apoiador_id' => 'required|exists:apoiadores,id',
            'tipo' => 'required|string',
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string',
            'prioridade' => 'required|in:baixa,media,alta,urgente',
            'data_limite' => 'nullable|date',
            'status' => 'required|in:pendente,em_andamento,concluida,cancelada',
        ]);

        $solicitacao = Solicitacao::create([
            'apoiador_id' => $request->apoiador_id,
            'user_id' => auth()->id(),
            'tipo' => $request->tipo,
            'titulo' => $request->titulo,
            'descricao' => $request->descricao,
            'prioridade' => $request->prioridade,
            'data_limite' => $request->data_limite,
            'status' => $request->status,
        ]);

        return redirect()->route('solicitacoes.show', $solicitacao)
            ->with('success', 'Solicitação criada com sucesso!');
    }

    public function show(Solicitacao $solicitacao)
    {
        return view('solicitacoes.show', compact('solicitacao'));
    }

    public function edit(Solicitacao $solicitacao)
    {
        $apoiadores = Apoiador::orderBy('nome')->get();
        
        $tipos = [
            'documento' => 'Documento',
            'informacao' => 'Informação',
            'ajuda' => 'Ajuda',
            'orientacao' => 'Orientação',
            'outro' => 'Outro'
        ];

        $prioridades = [
            'baixa' => 'Baixa',
            'media' => 'Média',
            'alta' => 'Alta',
            'urgente' => 'Urgente'
        ];

        return view('solicitacoes.edit', compact('solicitacao', 'apoiadores', 'tipos', 'prioridades'));
    }

    public function update(Request $request, Solicitacao $solicitacao)
    {
        $request->validate([
            'apoiador_id' => 'required|exists:apoiadores,id',
            'tipo' => 'required|string',
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string',
            'prioridade' => 'required|in:baixa,media,alta,urgente',
            'data_limite' => 'nullable|date',
            'status' => 'required|in:pendente,em_andamento,concluida,cancelada',
        ]);

        $solicitacao->update($request->all());

        return redirect()->route('solicitacoes.show', $solicitacao)
            ->with('success', 'Solicitação atualizada com sucesso!');
    }

    public function destroy(Solicitacao $solicitacao)
    {
        $solicitacao->delete();

        return redirect()->route('solicitacoes.index')
            ->with('success', 'Solicitação excluída com sucesso!');
    }
}
