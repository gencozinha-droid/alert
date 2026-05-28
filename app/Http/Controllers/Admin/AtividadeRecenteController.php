<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AtividadeRecente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AtividadeRecenteController extends Controller
{
    public function index()
    {
        $atividades = AtividadeRecente::ordenadas()->get();
        return view('admin.atividades.index', compact('atividades'));
    }

    public function create()
    {
        $tipos = AtividadeRecente::$tiposDisponiveis;
        return view('admin.atividades.create', compact('tipos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo'       => 'required|string|max:120',
            'subtitulo'    => 'nullable|string|max:180',
            'descricao'    => 'nullable|string',
            'imagem'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'tipo'         => 'required|string',
            'link_externo' => 'nullable|url|max:255',
            'publicado'    => 'boolean',
            'ordem'        => 'integer|min:0',
        ]);

        if ($request->hasFile('imagem')) {
            $data['imagem'] = $request->file('imagem')->store('atividades-recentes', 'public');
        }

        $data['publicado'] = $request->boolean('publicado', true);

        AtividadeRecente::create($data);

        return redirect()->route('admin.atividades.index')
            ->with('success', 'Atividade criada com sucesso.');
    }

    public function edit(AtividadeRecente $atividade)
    {
        $tipos = AtividadeRecente::$tiposDisponiveis;
        return view('admin.atividades.edit', compact('atividade', 'tipos'));
    }

    public function update(Request $request, AtividadeRecente $atividade)
    {
        $data = $request->validate([
            'titulo'       => 'required|string|max:120',
            'subtitulo'    => 'nullable|string|max:180',
            'descricao'    => 'nullable|string',
            'imagem'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'tipo'         => 'required|string',
            'link_externo' => 'nullable|url|max:255',
            'publicado'    => 'boolean',
            'ordem'        => 'integer|min:0',
        ]);

        if ($request->hasFile('imagem')) {
            if ($atividade->imagem) {
                Storage::disk('public')->delete($atividade->imagem);
            }
            $data['imagem'] = $request->file('imagem')->store('atividades-recentes', 'public');
        }

        $data['publicado'] = $request->boolean('publicado', true);

        $atividade->update($data);

        return redirect()->route('admin.atividades.index')
            ->with('success', 'Atividade atualizada com sucesso.');
    }

    public function destroy(AtividadeRecente $atividade)
    {
        if ($atividade->imagem) {
            Storage::disk('public')->delete($atividade->imagem);
        }
        $atividade->delete();

        return redirect()->route('admin.atividades.index')
            ->with('success', 'Atividade removida.');
    }

    public function togglePublicado(AtividadeRecente $atividade)
    {
        $atividade->update(['publicado' => ! $atividade->publicado]);

        return back()->with('success', $atividade->publicado ? 'Atividade publicada.' : 'Atividade ocultada.');
    }
}
