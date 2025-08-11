<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->get('data', now()->format('Y-m-d'));
        
        $agendas = Agenda::porData($data)
            ->ordenadoPorHorario()
            ->paginate(20);
            
        return view('agenda.index', compact('agendas', 'data'));
    }

    public function create()
    {
        return view('agenda.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'horario' => 'required|date_format:H:i',
            'nome' => 'required|string|max:255',
            'telefone' => 'nullable|string|max:20',
            'descricao' => 'required|string',
            'data' => 'required|date',
            'status' => 'required|in:agendado,confirmado,cancelado,realizado',
            'observacoes' => 'nullable|string'
        ]);

        Agenda::create($request->all());

        return redirect()->route('agenda.index')
            ->with('success', 'Compromisso agendado com sucesso!');
    }

    public function show(Agenda $agenda)
    {
        return view('agenda.show', compact('agenda'));
    }

    public function edit(Agenda $agenda)
    {
        return view('agenda.edit', compact('agenda'));
    }

    public function update(Request $request, Agenda $agenda)
    {
        $request->validate([
            'horario' => 'required|date_format:H:i',
            'nome' => 'required|string|max:255',
            'telefone' => 'nullable|string|max:20',
            'descricao' => 'required|string',
            'data' => 'required|date',
            'status' => 'required|in:agendado,confirmado,cancelado,realizado',
            'observacoes' => 'nullable|string'
        ]);

        $agenda->update($request->all());

        return redirect()->route('agenda.index')
            ->with('success', 'Compromisso atualizado com sucesso!');
    }

    public function destroy(Agenda $agenda)
    {
        $agenda->delete();

        return redirect()->route('agenda.index')
            ->with('success', 'Compromisso removido com sucesso!');
    }

    public function relatorio(Request $request)
    {
        $dataInicio = $request->get('data_inicio', now()->startOfMonth()->format('Y-m-d'));
        $dataFim = $request->get('data_fim', now()->endOfMonth()->format('Y-m-d'));
        
        $agendas = Agenda::whereBetween('data', [$dataInicio, $dataFim])
            ->ordenadoPorHorario()
            ->get();
            
        $estatisticas = [
            'total' => $agendas->count(),
            'agendados' => $agendas->where('status', 'agendado')->count(),
            'confirmados' => $agendas->where('status', 'confirmado')->count(),
            'realizados' => $agendas->where('status', 'realizado')->count(),
            'cancelados' => $agendas->where('status', 'cancelado')->count()
        ];
        
        return view('agenda.relatorio', compact('agendas', 'estatisticas', 'dataInicio', 'dataFim'));
    }
} 