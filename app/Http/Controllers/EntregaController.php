<?php

namespace App\Http\Controllers;

use App\Models\Entrega;
use App\Models\Apoiador;
use Illuminate\Http\Request;

class EntregaController extends Controller
{
    public function index()
    {
        $entregas = Entrega::with(['apoiador', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $estatisticas = [
            'total' => Entrega::count(),
            'realizadas' => Entrega::where('status', 'realizada')->count(),
            'pendentes' => Entrega::where('status', 'pendente')->count(),
            'canceladas' => Entrega::where('status', 'cancelada')->count(),
        ];

        return view('entregas.index', compact('entregas', 'estatisticas'));
    }

    public function create()
    {
        $apoiadores = Apoiador::orderBy('nome')->get();
        
        $tipos = [
            'evento' => 'Evento',
            'obra' => 'Obra',
            'servico' => 'Serviço',
            'documento' => 'Documento',
            'outro' => 'Outro'
        ];

        $status = [
            'pendente' => 'Pendente',
            'em_andamento' => 'Em Andamento',
            'realizada' => 'Realizada',
            'cancelada' => 'Cancelada'
        ];

        return view('entregas.create', compact('apoiadores', 'tipos', 'status'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'apoiador_id' => 'required|exists:apoiadores,id',
            'tipo' => 'required|string',
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string',
            'data_entrega' => 'required|date',
            'local' => 'required|string|max:255',
            'status' => 'required|in:pendente,em_andamento,realizada,cancelada',
            'impacto' => 'nullable|string',
            'observacoes' => 'nullable|string',
        ]);

        $entrega = Entrega::create([
            'apoiador_id' => $request->apoiador_id,
            'user_id' => auth()->id(),
            'tipo' => $request->tipo,
            'titulo' => $request->titulo,
            'descricao' => $request->descricao,
            'data_entrega' => $request->data_entrega,
            'local' => $request->local,
            'status' => $request->status,
            'impacto' => $request->impacto,
            'observacoes' => $request->observacoes,
        ]);

        return redirect()->route('entregas.show', $entrega)
            ->with('success', 'Entrega registrada com sucesso!');
    }

    public function show(Entrega $entrega)
    {
        return view('entregas.show', compact('entrega'));
    }

    public function edit(Entrega $entrega)
    {
        $apoiadores = Apoiador::orderBy('nome')->get();
        
        $tipos = [
            'evento' => 'Evento',
            'obra' => 'Obra',
            'servico' => 'Serviço',
            'documento' => 'Documento',
            'outro' => 'Outro'
        ];

        $status = [
            'pendente' => 'Pendente',
            'em_andamento' => 'Em Andamento',
            'realizada' => 'Realizada',
            'cancelada' => 'Cancelada'
        ];

        return view('entregas.edit', compact('entrega', 'apoiadores', 'tipos', 'status'));
    }

    public function update(Request $request, Entrega $entrega)
    {
        $request->validate([
            'apoiador_id' => 'required|exists:apoiadores,id',
            'tipo' => 'required|string',
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string',
            'data_entrega' => 'required|date',
            'local' => 'required|string|max:255',
            'status' => 'required|in:pendente,em_andamento,realizada,cancelada',
            'impacto' => 'nullable|string',
            'observacoes' => 'nullable|string',
        ]);

        $entrega->update($request->all());

        return redirect()->route('entregas.show', $entrega)
            ->with('success', 'Entrega atualizada com sucesso!');
    }

    public function destroy(Entrega $entrega)
    {
        $entrega->delete();

        return redirect()->route('entregas.index')
            ->with('success', 'Entrega excluída com sucesso!');
    }
}
