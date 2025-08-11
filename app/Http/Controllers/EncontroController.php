<?php

namespace App\Http\Controllers;

use App\Models\Encontro;
use App\Models\Entidade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EncontroController extends Controller
{
    public function index()
    {
        $encontros = Encontro::with(['entidade', 'user'])
            ->orderBy('data_encontro', 'desc')
            ->paginate(15);

        return view('encontros.index', compact('encontros'));
    }

    public function create()
    {
        $entidades = Entidade::where('status', 'ativo')->orderBy('nome')->get();
        return view('encontros.create', compact('entidades'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'entidade_id' => 'required|exists:entidades,id',
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string',
            'data_encontro' => 'required|date',
            'hora_inicio' => 'nullable|date_format:H:i',
            'hora_fim' => 'nullable|date_format:H:i|after:hora_inicio',
            'local' => 'nullable|string|max:255',
            'tipo_encontro' => 'required|in:reuniao,evento,visita,parceria,apresentacao',
            'status' => 'required|in:agendado,realizado,cancelado,adiado',
            'resultados' => 'nullable|string',
            'proximos_passos' => 'nullable|string',
            'participantes' => 'nullable|array',
            'anexos.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048'
        ]);

        $encontro = new Encontro($request->all());
        $encontro->user_id = auth()->id();

        // Processar anexos
        if ($request->hasFile('anexos')) {
            $anexos = [];
            foreach ($request->file('anexos') as $file) {
                $path = $file->store('encontros/anexos', 'public');
                $anexos[] = [
                    'nome' => $file->getClientOriginalName(),
                    'path' => $path,
                    'tipo' => $file->getMimeType(),
                    'tamanho' => $file->getSize()
                ];
            }
            $encontro->anexos = $anexos;
        }

        $encontro->save();

        return redirect()->route('encontros.show', $encontro)
            ->with('success', 'Encontro criado com sucesso!');
    }

    public function show(Encontro $encontro)
    {
        $encontro->load(['entidade', 'user']);
        return view('encontros.show', compact('encontro'));
    }

    public function edit(Encontro $encontro)
    {
        $entidades = Entidade::where('status', 'ativo')->orderBy('nome')->get();
        return view('encontros.edit', compact('encontro', 'entidades'));
    }

    public function update(Request $request, Encontro $encontro)
    {
        $request->validate([
            'entidade_id' => 'required|exists:entidades,id',
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string',
            'data_encontro' => 'required|date',
            'hora_inicio' => 'nullable|date_format:H:i',
            'hora_fim' => 'nullable|date_format:H:i|after:hora_inicio',
            'local' => 'nullable|string|max:255',
            'tipo_encontro' => 'required|in:reuniao,evento,visita,parceria,apresentacao',
            'status' => 'required|in:agendado,realizado,cancelado,adiado',
            'resultados' => 'nullable|string',
            'proximos_passos' => 'nullable|string',
            'participantes' => 'nullable|array',
            'anexos.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048'
        ]);

        $encontro->fill($request->except('anexos'));

        // Processar novos anexos
        if ($request->hasFile('anexos')) {
            $anexosExistentes = $encontro->anexos ?? [];
            foreach ($request->file('anexos') as $file) {
                $path = $file->store('encontros/anexos', 'public');
                $anexosExistentes[] = [
                    'nome' => $file->getClientOriginalName(),
                    'path' => $path,
                    'tipo' => $file->getMimeType(),
                    'tamanho' => $file->getSize()
                ];
            }
            $encontro->anexos = $anexosExistentes;
        }

        $encontro->save();

        return redirect()->route('encontros.show', $encontro)
            ->with('success', 'Encontro atualizado com sucesso!');
    }

    public function destroy(Encontro $encontro)
    {
        // Remover anexos do storage
        if ($encontro->anexos) {
            foreach ($encontro->anexos as $anexo) {
                if (Storage::disk('public')->exists($anexo['path'])) {
                    Storage::disk('public')->delete($anexo['path']);
                }
            }
        }

        $encontro->delete();

        return redirect()->route('encontros.index')
            ->with('success', 'Encontro excluído com sucesso!');
    }

    public function porEntidade(Entidade $entidade)
    {
        $encontros = $entidade->encontros()
            ->with('user')
            ->orderBy('data_encontro', 'desc')
            ->paginate(15);

        return view('encontros.por-entidade', compact('entidade', 'encontros'));
    }

    public function downloadAnexo(Encontro $encontro, $index)
    {
        $anexos = $encontro->anexos;
        
        if (!isset($anexos[$index])) {
            abort(404);
        }

        $anexo = $anexos[$index];
        $path = storage_path('app/public/' . $anexo['path']);

        if (!file_exists($path)) {
            abort(404);
        }

        return response()->download($path, $anexo['nome']);
    }

    public function removerAnexo(Encontro $encontro, $index)
    {
        $anexos = $encontro->anexos;
        
        if (!isset($anexos[$index])) {
            return response()->json(['error' => 'Anexo não encontrado'], 404);
        }

        $anexo = $anexos[$index];
        
        // Remover arquivo do storage
        if (Storage::disk('public')->exists($anexo['path'])) {
            Storage::disk('public')->delete($anexo['path']);
        }

        // Remover do array
        unset($anexos[$index]);
        $anexos = array_values($anexos); // Reindexar array

        $encontro->anexos = $anexos;
        $encontro->save();

        return response()->json(['success' => 'Anexo removido com sucesso']);
    }
}
