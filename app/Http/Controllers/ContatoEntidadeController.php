<?php

namespace App\Http\Controllers;

use App\Models\ContatoEntidade;
use App\Models\Entidade;
use Illuminate\Http\Request;

class ContatoEntidadeController extends Controller
{
    public function index()
    {
        $contatos = ContatoEntidade::with('entidade')
            ->orderBy('nome')
            ->paginate(20);

        return view('contatos-entidades.index', compact('contatos'));
    }

    public function create()
    {
        $entidades = Entidade::where('status', 'ativo')->orderBy('nome')->get();
        return view('contatos-entidades.create', compact('entidades'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'entidade_id' => 'required|exists:entidades,id',
            'nome' => 'required|string|max:255',
            'cargo' => 'nullable|string|max:255',
            'departamento' => 'nullable|string|max:255',
            'telefone' => 'nullable|string|max:20',
            'celular' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'whatsapp' => 'nullable|string|max:20',
            'linkedin' => 'nullable|url|max:255',
            'observacoes' => 'nullable|string',
            'contato_principal' => 'boolean',
            'ativo' => 'boolean'
        ]);

        // Se for contato principal, desmarcar outros
        if ($request->contato_principal) {
            ContatoEntidade::where('entidade_id', $request->entidade_id)
                ->where('contato_principal', true)
                ->update(['contato_principal' => false]);
        }

        ContatoEntidade::create($request->all());

        return redirect()->route('contatos-entidades.index')
            ->with('success', 'Contato criado com sucesso!');
    }

    public function show(ContatoEntidade $contatoEntidade)
    {
        $contatoEntidade->load('entidade');
        return view('contatos-entidades.show', compact('contatoEntidade'));
    }

    public function edit(ContatoEntidade $contatoEntidade)
    {
        $entidades = Entidade::where('status', 'ativo')->orderBy('nome')->get();
        return view('contatos-entidades.edit', compact('contatoEntidade', 'entidades'));
    }

    public function update(Request $request, ContatoEntidade $contatoEntidade)
    {
        $request->validate([
            'entidade_id' => 'required|exists:entidades,id',
            'nome' => 'required|string|max:255',
            'cargo' => 'nullable|string|max:255',
            'departamento' => 'nullable|string|max:255',
            'telefone' => 'nullable|string|max:20',
            'celular' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'whatsapp' => 'nullable|string|max:20',
            'linkedin' => 'nullable|url|max:255',
            'observacoes' => 'nullable|string',
            'contato_principal' => 'boolean',
            'ativo' => 'boolean'
        ]);

        // Se for contato principal, desmarcar outros
        if ($request->contato_principal) {
            ContatoEntidade::where('entidade_id', $request->entidade_id)
                ->where('id', '!=', $contatoEntidade->id)
                ->where('contato_principal', true)
                ->update(['contato_principal' => false]);
        }

        $contatoEntidade->update($request->all());

        return redirect()->route('contatos-entidades.show', $contatoEntidade)
            ->with('success', 'Contato atualizado com sucesso!');
    }

    public function destroy(ContatoEntidade $contatoEntidade)
    {
        $contatoEntidade->delete();

        return redirect()->route('contatos-entidades.index')
            ->with('success', 'Contato excluído com sucesso!');
    }

    public function porEntidade(Entidade $entidade)
    {
        $contatos = $entidade->contatos()
            ->orderBy('contato_principal', 'desc')
            ->orderBy('nome')
            ->paginate(15);

        return view('contatos-entidades.por-entidade', compact('entidade', 'contatos'));
    }

    public function togglePrincipal(ContatoEntidade $contatoEntidade)
    {
        // Desmarcar outros contatos principais da mesma entidade
        ContatoEntidade::where('entidade_id', $contatoEntidade->entidade_id)
            ->where('id', '!=', $contatoEntidade->id)
            ->update(['contato_principal' => false]);

        // Marcar este como principal
        $contatoEntidade->update(['contato_principal' => !$contatoEntidade->contato_principal]);

        return response()->json([
            'success' => true,
            'contato_principal' => $contatoEntidade->contato_principal
        ]);
    }

    public function toggleAtivo(ContatoEntidade $contatoEntidade)
    {
        $contatoEntidade->update(['ativo' => !$contatoEntidade->ativo]);

        return response()->json([
            'success' => true,
            'ativo' => $contatoEntidade->ativo
        ]);
    }
}
