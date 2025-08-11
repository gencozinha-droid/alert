<?php

namespace App\Http\Controllers;

use App\Models\Secretaria;
use Illuminate\Http\Request;

class SecretariaController extends Controller
{
    public function index()
    {
        $secretarias = Secretaria::ativos()->ordenados()->get();
        $categorias = Secretaria::ativos()->distinct()->pluck('categoria')->sort();
        
        return view('secretarias.index', compact('secretarias', 'categorias'));
    }

    public function create()
    {
        $categorias = [
            'Saúde',
            'Educação',
            'Obras Públicas',
            'Assistência Social',
            'Meio Ambiente',
            'Transporte',
            'Segurança',
            'Cultura',
            'Administração'
        ];

        return view('secretarias.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'categoria' => 'required|string|max:255',
            'url' => 'nullable|url',
            'telefone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'descricao' => 'nullable|string',
            'sub_orgao' => 'nullable|string|max:255',
            'responsavel' => 'nullable|string|max:255',
            'endereco' => 'nullable|string',
            'ordem' => 'nullable|integer|min:0'
        ]);

        Secretaria::create($request->all());

        return redirect()->route('secretarias.index')
            ->with('success', 'Secretaria criada com sucesso!');
    }

    public function show(Secretaria $secretaria)
    {
        return view('secretarias.show', compact('secretaria'));
    }

    public function edit(Secretaria $secretaria)
    {
        $categorias = [
            'Saúde',
            'Educação',
            'Obras Públicas',
            'Assistência Social',
            'Meio Ambiente',
            'Transporte',
            'Segurança',
            'Cultura',
            'Administração'
        ];

        return view('secretarias.edit', compact('secretaria', 'categorias'));
    }

    public function update(Request $request, Secretaria $secretaria)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'categoria' => 'required|string|max:255',
            'url' => 'nullable|url',
            'telefone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'descricao' => 'nullable|string',
            'sub_orgao' => 'nullable|string|max:255',
            'responsavel' => 'nullable|string|max:255',
            'endereco' => 'nullable|string',
            'ordem' => 'nullable|integer|min:0',
            'ativo' => 'boolean'
        ]);

        $secretaria->update($request->all());

        return redirect()->route('secretarias.index')
            ->with('success', 'Secretaria atualizada com sucesso!');
    }

    public function destroy(Secretaria $secretaria)
    {
        $secretaria->delete();

        return redirect()->route('secretarias.index')
            ->with('success', 'Secretaria excluída com sucesso!');
    }

    public function toggleStatus(Secretaria $secretaria)
    {
        $secretaria->update(['ativo' => !$secretaria->ativo]);

        return response()->json([
            'success' => true,
            'message' => $secretaria->ativo ? 'Secretaria ativada!' : 'Secretaria desativada!',
            'ativo' => $secretaria->ativo
        ]);
    }

    public function porCategoria($categoria)
    {
        $secretarias = Secretaria::ativos()->porCategoria($categoria)->ordenados()->get();
        
        return view('secretarias.por-categoria', compact('secretarias', 'categoria'));
    }

    public function dashboard()
    {
        $totalSecretarias = Secretaria::count();
        $secretariasAtivas = Secretaria::ativos()->count();
        $secretariasPorCategoria = Secretaria::ativos()
            ->select('categoria', \DB::raw('count(*) as total'))
            ->groupBy('categoria')
            ->orderBy('total', 'desc')
            ->get();

        $ultimasSecretarias = Secretaria::latest()->limit(5)->get();

        return view('secretarias.dashboard', compact(
            'totalSecretarias',
            'secretariasAtivas',
            'secretariasPorCategoria',
            'ultimasSecretarias'
        ));
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $categoria = $request->get('categoria');

        $secretarias = Secretaria::ativos();

        if ($query) {
            $secretarias->where(function($q) use ($query) {
                $q->where('nome', 'like', "%{$query}%")
                  ->orWhere('descricao', 'like', "%{$query}%")
                  ->orWhere('responsavel', 'like', "%{$query}%");
            });
        }

        if ($categoria) {
            $secretarias->porCategoria($categoria);
        }

        $secretarias = $secretarias->ordenados()->get();

        return response()->json($secretarias);
    }
} 