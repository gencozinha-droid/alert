<?php

namespace App\Http\Controllers;

use App\Models\Bairro;
use Illuminate\Http\Request;

class BairroController extends Controller
{
    public function index()
    {
        $bairros = Bairro::orderBy('nome')->paginate(15);
        return view('bairros.index', compact('bairros'));
    }

    public function create()
    {
        return view('bairros.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255|unique:bairros',
            'distrito_id' => 'required|exists:distritos,id',
            'descricao' => 'nullable|string|max:500',
            'ativo' => 'boolean',
        ]);

        Bairro::create($request->all());

        return redirect()->route('bairros.index')
            ->with('success', 'Bairro criado com sucesso!');
    }

    public function show(Bairro $bairro)
    {
        $bairro->load(['distrito', 'apoiadores', 'reclamacoes']);
        
        $estatisticas = [
            'total_apoiadores' => $bairro->apoiadores()->count(),
            'apoiadores_ativos' => $bairro->apoiadores()->where('ativo', true)->count(),
            'total_reclamacoes' => $bairro->reclamacoes()->count(),
            'reclamacoes_pendentes' => $bairro->reclamacoes()->where('status', 'pendente')->count(),
            'reclamacoes_resolvidas' => $bairro->reclamacoes()->where('status', 'resolvida')->count(),
        ];

        return view('bairros.show', compact('bairro', 'estatisticas'));
    }

    public function edit(Bairro $bairro)
    {
        $distritos = \App\Models\Distrito::orderBy('nome')->get();
        return view('bairros.edit', compact('bairro', 'distritos'));
    }

    public function update(Request $request, Bairro $bairro)
    {
        $request->validate([
            'nome' => 'required|string|max:255|unique:bairros,nome,' . $bairro->id,
            'distrito_id' => 'required|exists:distritos,id',
            'descricao' => 'nullable|string|max:500',
            'ativo' => 'boolean',
        ]);

        $bairro->update($request->all());

        return redirect()->route('bairros.show', $bairro)
            ->with('success', 'Bairro atualizado com sucesso!');
    }

    public function destroy(Bairro $bairro)
    {
        // Verificar se há apoiadores ou reclamações associadas
        if ($bairro->apoiadores()->count() > 0 || $bairro->reclamacoes()->count() > 0) {
            return redirect()->route('bairros.index')
                ->with('error', 'Não é possível excluir este bairro pois há registros associados.');
        }

        $bairro->delete();

        return redirect()->route('bairros.index')
            ->with('success', 'Bairro excluído com sucesso!');
    }

    public function estatisticas(Bairro $bairro)
    {
        $estatisticas = [
            'total_apoiadores' => $bairro->apoiadores()->count(),
            'apoiadores_ativos' => $bairro->apoiadores()->where('ativo', true)->count(),
            'total_reclamacoes' => $bairro->reclamacoes()->count(),
            'reclamacoes_pendentes' => $bairro->reclamacoes()->where('status', 'pendente')->count(),
            'reclamacoes_resolvidas' => $bairro->reclamacoes()->where('status', 'resolvida')->count(),
        ];

        // Dados para gráficos
        $apoiadoresPorStatus = $bairro->apoiadores()
            ->select('ativo', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('ativo')
            ->pluck('total', 'ativo')
            ->toArray();

        $reclamacoesPorStatus = $bairro->reclamacoes()
            ->select('status', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('bairros.estatisticas', compact('bairro', 'estatisticas', 'apoiadoresPorStatus', 'reclamacoesPorStatus'));
    }
} 