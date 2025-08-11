<?php

namespace App\Http\Controllers;

use App\Models\Apoiador;
use App\Models\Documento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApoiadorController extends Controller
{
    public function index()
    {
        $apoiadores = Apoiador::with('documentos')->paginate(15);
        return view('apoiadores.index', compact('apoiadores'));
    }

    public function create()
    {
        return view('apoiadores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:apoiadores',
            'telefone' => 'required|string|max:20',
            'endereco' => 'nullable|string|max:500',
            'bairro' => 'nullable|string|max:100',
            'cidade' => 'nullable|string|max:100',
            'estado' => 'nullable|string|max:2',
            'cep' => 'nullable|string|max:10',
            'data_nascimento' => 'nullable|date',
            'documentos.*' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048'
        ]);

        $apoiador = Apoiador::create($request->except('documentos'));

        if ($request->hasFile('documentos')) {
            foreach ($request->file('documentos') as $documento) {
                $path = $documento->store('documentos', 'public');
                
                Documento::create([
                    'apoiador_id' => $apoiador->id,
                    'nome' => $documento->getClientOriginalName(),
                    'caminho' => $path,
                    'tipo' => $documento->getClientMimeType(),
                    'tamanho' => $documento->getSize()
                ]);
            }
        }

        return redirect()->route('apoiadores.index')
            ->with('success', 'Apoiador cadastrado com sucesso!');
    }

    public function show(Apoiador $apoiador)
    {
        $apoiador->load(['documentos', 'reclamacoes', 'engajamentos']);
        return view('apoiadores.show', compact('apoiador'));
    }

    public function edit(Apoiador $apoiador)
    {
        return view('apoiadores.edit', compact('apoiador'));
    }

    public function update(Request $request, Apoiador $apoiador)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:apoiadores,email,' . $apoiador->id,
            'telefone' => 'required|string|max:20',
            'endereco' => 'nullable|string|max:500',
            'bairro' => 'nullable|string|max:100',
            'cidade' => 'nullable|string|max:100',
            'estado' => 'nullable|string|max:2',
            'cep' => 'nullable|string|max:10',
            'data_nascimento' => 'nullable|date',
            'documentos.*' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048'
        ]);

        $apoiador->update($request->except('documentos'));

        if ($request->hasFile('documentos')) {
            foreach ($request->file('documentos') as $documento) {
                $path = $documento->store('documentos', 'public');
                
                Documento::create([
                    'apoiador_id' => $apoiador->id,
                    'nome' => $documento->getClientOriginalName(),
                    'caminho' => $path,
                    'tipo' => $documento->getClientMimeType(),
                    'tamanho' => $documento->getSize()
                ]);
            }
        }

        return redirect()->route('apoiadores.index')
            ->with('success', 'Apoiador atualizado com sucesso!');
    }

    public function destroy(Apoiador $apoiador)
    {
        // Remove documentos
        foreach ($apoiador->documentos as $documento) {
            Storage::disk('public')->delete($documento->caminho);
            $documento->delete();
        }

        $apoiador->delete();

        return redirect()->route('apoiadores.index')
            ->with('success', 'Apoiador removido com sucesso!');
    }

    public function downloadDocumento(Documento $documento)
    {
        return Storage::disk('public')->download($documento->caminho, $documento->nome);
    }
} 