<?php

namespace App\Http\Controllers;

use App\Models\EquipeGabinete;
use Illuminate\Http\Request;

class EquipeGabineteController extends Controller
{
    public function index(Request $request)
    {
        $funcao = $request->get('funcao');
        $status = $request->get('status', 'ativo');
        
        $query = EquipeGabinete::query();
        
        if ($funcao) {
            $query->porFuncao($funcao);
        }
        
        if ($status) {
            $query->where('status', $status);
        }
        
        $membros = $query->latest()->paginate(20);
        
        $funcoes = EquipeGabinete::distinct()->pluck('funcao')->filter()->values();
        
        return view('equipe-gabinete.index', compact('membros', 'funcoes', 'funcao', 'status'));
    }

    public function create()
    {
        return view('equipe-gabinete.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'telefone' => 'required|string|max:20',
            'funcao' => 'required|string|max:255',
            'data_admissao' => 'required|date',
            'salario' => 'required|numeric|min:0',
            'status' => 'required|in:ativo,inativo,demitido',
            'observacoes' => 'nullable|string'
        ]);

        EquipeGabinete::create($request->all());

        return redirect()->route('equipe-gabinete.index')
            ->with('success', 'Membro da equipe adicionado com sucesso!');
    }

    public function show(EquipeGabinete $equipeGabinete)
    {
        return view('equipe-gabinete.show', compact('equipeGabinete'));
    }

    public function edit(EquipeGabinete $equipeGabinete)
    {
        return view('equipe-gabinete.edit', compact('equipeGabinete'));
    }

    public function update(Request $request, EquipeGabinete $equipeGabinete)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'telefone' => 'required|string|max:20',
            'funcao' => 'required|string|max:255',
            'data_admissao' => 'required|date',
            'salario' => 'required|numeric|min:0',
            'status' => 'required|in:ativo,inativo,demitido',
            'observacoes' => 'nullable|string'
        ]);

        $equipeGabinete->update($request->all());

        return redirect()->route('equipe-gabinete.index')
            ->with('success', 'Membro da equipe atualizado com sucesso!');
    }

    public function destroy(EquipeGabinete $equipeGabinete)
    {
        $equipeGabinete->delete();

        return redirect()->route('equipe-gabinete.index')
            ->with('success', 'Membro da equipe removido com sucesso!');
    }

    public function relatorio()
    {
        $membros = EquipeGabinete::all();
        
        $estatisticas = [
            'total' => $membros->count(),
            'ativos' => $membros->where('status', 'ativo')->count(),
            'inativos' => $membros->where('status', 'inativo')->count(),
            'demitidos' => $membros->where('status', 'demitido')->count(),
            'total_salarios' => $membros->where('status', 'ativo')->sum('salario')
        ];
        
        $porFuncao = $membros->groupBy('funcao')->map(function ($grupo) {
            return [
                'total' => $grupo->count(),
                'ativos' => $grupo->where('status', 'ativo')->count(),
                'salario_medio' => $grupo->where('status', 'ativo')->avg('salario')
            ];
        });
        
        return view('equipe-gabinete.relatorio', compact('membros', 'estatisticas', 'porFuncao'));
    }
} 