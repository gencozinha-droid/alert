<?php

namespace App\Http\Controllers;

use App\Models\Portal;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function index()
    {
        $portais = Portal::ativos()->ordenados()->get();
        $categorias = Portal::ativos()->distinct()->pluck('categoria')->sort();
        
        return view('portais.index', compact('portais', 'categorias'));
    }

    public function create()
    {
        $categorias = [
            'Prefeitura',
            'Câmara Municipal',
            'Saúde',
            'Educação',
            'Obras',
            'Assistência Social',
            'Transporte',
            'Emprego e Renda',
            'Justiça/Defesa Civil'
        ];

        return view('portais.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'url' => 'required|url',
            'categoria' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'ordem' => 'nullable|integer|min:0',
            'icone' => 'nullable|string|max:255'
        ]);

        Portal::create($request->all());

        return redirect()->route('portais.index')
            ->with('success', 'Portal criado com sucesso!');
    }

    public function show(Portal $portal)
    {
        return view('portais.show', compact('portal'));
    }

    public function edit(Portal $portal)
    {
        $categorias = [
            'Prefeitura',
            'Câmara Municipal',
            'Saúde',
            'Educação',
            'Obras',
            'Assistência Social',
            'Transporte',
            'Emprego e Renda',
            'Justiça/Defesa Civil'
        ];

        return view('portais.edit', compact('portal', 'categorias'));
    }

    public function update(Request $request, Portal $portal)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'url' => 'required|url',
            'categoria' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'ordem' => 'nullable|integer|min:0',
            'icone' => 'nullable|string|max:255',
            'ativo' => 'boolean'
        ]);

        $portal->update($request->all());

        return redirect()->route('portais.index')
            ->with('success', 'Portal atualizado com sucesso!');
    }

    public function destroy(Portal $portal)
    {
        $portal->delete();

        return redirect()->route('portais.index')
            ->with('success', 'Portal excluído com sucesso!');
    }

    public function toggleStatus(Portal $portal)
    {
        $portal->update(['ativo' => !$portal->ativo]);

        return response()->json([
            'success' => true,
            'message' => $portal->ativo ? 'Portal ativado!' : 'Portal desativado!',
            'ativo' => $portal->ativo
        ]);
    }

    public function porCategoria($categoria)
    {
        $portais = Portal::ativos()->porCategoria($categoria)->ordenados()->get();
        
        return view('portais.por-categoria', compact('portais', 'categoria'));
    }

    public function dashboard()
    {
        $totalPortais = Portal::count();
        $portaisAtivos = Portal::ativos()->count();
        $portaisPorCategoria = Portal::ativos()
            ->select('categoria', \DB::raw('count(*) as total'))
            ->groupBy('categoria')
            ->orderBy('total', 'desc')
            ->get();

        $ultimosPortais = Portal::latest()->limit(5)->get();

        return view('portais.dashboard', compact(
            'totalPortais',
            'portaisAtivos',
            'portaisPorCategoria',
            'ultimosPortais'
        ));
    }
} 