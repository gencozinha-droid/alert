<?php

namespace App\Http\Controllers;

use App\Models\Entidade;
use Illuminate\Http\Request;

class EntidadeController extends Controller
{
    public function index()
    {
        $entidades = Entidade::orderBy('nome')->paginate(15);
        
        $estatisticas = [
            'total' => Entidade::count(),
            'ativas' => Entidade::where('status', 'ativo')->count(),
            'parceiros' => Entidade::where('parceiro_strategico', true)->count(),
        ];

        return view('entidades.index', compact('entidades', 'estatisticas'));
    }

    public function create()
    {
        $tipos = [
            'associacao' => 'Associação',
            'empresa' => 'Empresa',
            'orgao_publico' => 'Órgão Público',
            'ong' => 'ONG',
            'sindicato' => 'Sindicato',
            'cooperativa' => 'Cooperativa',
            'fundacao' => 'Fundação'
        ];

        $areas = [
            'saude' => 'Saúde',
            'educacao' => 'Educação',
            'meio_ambiente' => 'Meio Ambiente',
            'assistencia_social' => 'Assistência Social',
            'cultura' => 'Cultura',
            'esporte' => 'Esporte',
            'seguranca' => 'Segurança',
            'transporte' => 'Transporte',
            'trabalho' => 'Trabalho',
            'outros' => 'Outros'
        ];

        return view('entidades.create', compact('tipos', 'areas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'tipo' => 'required|string',
            'cnpj' => 'nullable|string|max:18',
            'endereco' => 'required|string|max:255',
            'bairro' => 'required|string|max:100',
            'cidade' => 'required|string|max:100',
            'estado' => 'required|string|max:2',
            'cep' => 'required|string|max:9',
            'telefone' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'responsavel_nome' => 'nullable|string|max:255',
            'responsavel_cargo' => 'nullable|string|max:100',
            'status' => 'required|in:ativo,inativo,pendente',
            'area_atuacao' => 'nullable|string',
            'parceiro_strategico' => 'boolean',
        ]);

        Entidade::create($request->all());

        return redirect()->route('entidades.index')
            ->with('success', 'Entidade cadastrada com sucesso!');
    }

    public function show(Entidade $entidade)
    {
        return view('entidades.show', compact('entidade'));
    }

    public function edit(Entidade $entidade)
    {
        $tipos = [
            'associacao' => 'Associação',
            'empresa' => 'Empresa',
            'orgao_publico' => 'Órgão Público',
            'ong' => 'ONG',
            'sindicato' => 'Sindicato',
            'cooperativa' => 'Cooperativa',
            'fundacao' => 'Fundação'
        ];

        $areas = [
            'saude' => 'Saúde',
            'educacao' => 'Educação',
            'meio_ambiente' => 'Meio Ambiente',
            'assistencia_social' => 'Assistência Social',
            'cultura' => 'Cultura',
            'esporte' => 'Esporte',
            'seguranca' => 'Segurança',
            'transporte' => 'Transporte',
            'trabalho' => 'Trabalho',
            'outros' => 'Outros'
        ];

        return view('entidades.edit', compact('entidade', 'tipos', 'areas'));
    }

    public function update(Request $request, Entidade $entidade)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'tipo' => 'required|string',
            'cnpj' => 'nullable|string|max:18',
            'endereco' => 'required|string|max:255',
            'bairro' => 'required|string|max:100',
            'cidade' => 'required|string|max:100',
            'estado' => 'required|string|max:2',
            'cep' => 'required|string|max:9',
            'telefone' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'responsavel_nome' => 'nullable|string|max:255',
            'responsavel_cargo' => 'nullable|string|max:100',
            'status' => 'required|in:ativo,inativo,pendente',
            'area_atuacao' => 'nullable|string',
            'parceiro_strategico' => 'boolean',
        ]);

        $entidade->update($request->all());

        return redirect()->route('entidades.index')
            ->with('success', 'Entidade atualizada com sucesso!');
    }

    public function destroy(Entidade $entidade)
    {
        $entidade->delete();

        return redirect()->route('entidades.index')
            ->with('success', 'Entidade excluída com sucesso!');
    }
}
