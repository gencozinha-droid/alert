<?php

namespace App\Http\Controllers;

use App\Models\Tarefa;
use App\Models\Apoiador;
use Illuminate\Http\Request;

class TarefaController extends Controller
{
    public function index()
    {
        $tarefas = Tarefa::with(['apoiador', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $estatisticas = [
            'total' => Tarefa::count(),
            'pendentes' => Tarefa::where('status', 'pendente')->count(),
            'em_andamento' => Tarefa::where('status', 'em_andamento')->count(),
            'concluidas' => Tarefa::where('status', 'concluida')->count(),
            'atrasadas' => Tarefa::where('data_limite', '<', now())->where('status', '!=', 'concluida')->count(),
        ];

        return view('tarefas.index', compact('tarefas', 'estatisticas'));
    }

    public function create()
    {
        $apoiadores = Apoiador::orderBy('nome')->get();
        
        $prioridades = [
            'baixa' => 'Baixa',
            'media' => 'Média',
            'alta' => 'Alta',
            'urgente' => 'Urgente'
        ];

        $status = [
            'pendente' => 'Pendente',
            'em_andamento' => 'Em Andamento',
            'concluida' => 'Concluída',
            'cancelada' => 'Cancelada'
        ];

        return view('tarefas.create', compact('apoiadores', 'prioridades', 'status'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'apoiador_id' => 'nullable|exists:apoiadores,id',
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string',
            'prioridade' => 'required|in:baixa,media,alta,urgente',
            'status' => 'required|in:pendente,em_andamento,concluida,cancelada',
            'data_limite' => 'nullable|date',
            'data_inicio' => 'nullable|date',
            'data_conclusao' => 'nullable|date',
            'observacoes' => 'nullable|string',
        ]);

        $tarefa = Tarefa::create([
            'apoiador_id' => $request->apoiador_id,
            'user_id' => auth()->id(),
            'titulo' => $request->titulo,
            'descricao' => $request->descricao,
            'prioridade' => $request->prioridade,
            'status' => $request->status,
            'data_limite' => $request->data_limite,
            'data_inicio' => $request->data_inicio,
            'data_conclusao' => $request->data_conclusao,
            'observacoes' => $request->observacoes,
        ]);

        return redirect()->route('tarefas.show', $tarefa)
            ->with('success', 'Tarefa criada com sucesso!');
    }

    public function show(Tarefa $tarefa)
    {
        return view('tarefas.show', compact('tarefa'));
    }

    public function edit(Tarefa $tarefa)
    {
        $apoiadores = Apoiador::orderBy('nome')->get();
        
        $prioridades = [
            'baixa' => 'Baixa',
            'media' => 'Média',
            'alta' => 'Alta',
            'urgente' => 'Urgente'
        ];

        $status = [
            'pendente' => 'Pendente',
            'em_andamento' => 'Em Andamento',
            'concluida' => 'Concluída',
            'cancelada' => 'Cancelada'
        ];

        return view('tarefas.edit', compact('tarefa', 'apoiadores', 'prioridades', 'status'));
    }

    public function update(Request $request, Tarefa $tarefa)
    {
        $request->validate([
            'apoiador_id' => 'nullable|exists:apoiadores,id',
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string',
            'prioridade' => 'required|in:baixa,media,alta,urgente',
            'status' => 'required|in:pendente,em_andamento,concluida,cancelada',
            'data_limite' => 'nullable|date',
            'data_inicio' => 'nullable|date',
            'data_conclusao' => 'nullable|date',
            'observacoes' => 'nullable|string',
        ]);

        $tarefa->update($request->all());

        return redirect()->route('tarefas.show', $tarefa)
            ->with('success', 'Tarefa atualizada com sucesso!');
    }

    public function destroy(Tarefa $tarefa)
    {
        $tarefa->delete();

        return redirect()->route('tarefas.index')
            ->with('success', 'Tarefa excluída com sucesso!');
    }
}
