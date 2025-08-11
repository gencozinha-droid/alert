<?php

namespace App\Http\Controllers;

use App\Models\Registro;
use App\Models\Bairro;
use App\Models\Apoiador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class RegistroController extends Controller
{
    public function index()
    {
        $registros = Registro::with(['bairro', 'apoiadores', 'user'])
            ->orderBy('data_atividade', 'desc')
            ->paginate(15);

        $totalRegistros = Registro::count();
        $registrosEsteMes = Registro::whereRaw('strftime("%m", data_atividade) = ?', [str_pad(now()->month, 2, '0', STR_PAD_LEFT)])->count();
        $registrosComFotos = Registro::whereNotNull('fotos')->count();
        $registrosComDocumentos = Registro::whereNotNull('documentos')->count();

        // Estatísticas por tipo de atividade
        $registrosVisita = Registro::where('tipo_atividade', 'visita')->count();
        $registrosEvento = Registro::where('tipo_atividade', 'evento')->count();
        $registrosReuniao = Registro::where('tipo_atividade', 'reuniao')->count();
        $registrosCampanha = Registro::where('tipo_atividade', 'campanha')->count();

        return view('registros.index', compact(
            'registros',
            'totalRegistros',
            'registrosEsteMes',
            'registrosComFotos',
            'registrosComDocumentos',
            'registrosVisita',
            'registrosEvento',
            'registrosReuniao',
            'registrosCampanha'
        ));
    }

    public function create()
    {
        $bairros = Bairro::orderBy('nome')->get();
        $apoiadores = Apoiador::where('ativo', true)->orderBy('nome')->get();
        
        return view('registros.create', compact('bairros', 'apoiadores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'bairro_id' => 'required|exists:bairros,id',
            'tipo_atividade' => 'required|in:visita,evento,reuniao,campanha,outro',
            'data_atividade' => 'required|date',
            'hora_inicio' => 'nullable|date_format:H:i',
            'hora_fim' => 'nullable|date_format:H:i|after:hora_inicio',
            'descricao' => 'required|string',
            'local' => 'nullable|string|max:500',
            'endereco' => 'nullable|string|max:500',
            'zona_eleitoral' => 'nullable|string|max:100',
            'numero_titulo' => 'nullable|string|max:50',
            'foto_perfil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'participantes' => 'nullable|string',
            'resultados' => 'nullable|string',
            'observacoes' => 'nullable|string',
            'fotos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'documentos.*' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx|max:5120',
            'apoiadores' => 'nullable|array',
            'apoiadores.*' => 'exists:apoiadores,id'
        ]);

        $registro = new Registro($request->all());
        $registro->user_id = Auth::id();
        $registro->save();

        // Processar foto de perfil
        if ($request->hasFile('foto_perfil')) {
            $path = $request->file('foto_perfil')->store('registros/perfil', 'public');
            $registro->foto_perfil = $path;
        }

        // Processar fotos
        if ($request->hasFile('fotos')) {
            $fotos = [];
            foreach ($request->file('fotos') as $foto) {
                $path = $foto->store('registros/fotos', 'public');
                $fotos[] = $path;
            }
            $registro->fotos = $fotos;
        }

        // Processar documentos
        if ($request->hasFile('documentos')) {
            $documentos = [];
            foreach ($request->file('documentos') as $documento) {
                $path = $documento->store('registros/documentos', 'public');
                $documentos[] = [
                    'nome' => $documento->getClientOriginalName(),
                    'path' => $path,
                    'tamanho' => $documento->getSize()
                ];
            }
            $registro->documentos = $documentos;
        }

        // Associar apoiadores
        if ($request->has('apoiadores')) {
            $registro->apoiadores()->attach($request->apoiadores);
        }

        $registro->save();

        return redirect()->route('registros.index')
            ->with('success', 'Registro criado com sucesso!');
    }

    public function show(Registro $registro)
    {
        $registro->load(['bairro', 'apoiadores', 'user']);
        
        return view('registros.show', compact('registro'));
    }

    public function edit(Registro $registro)
    {
        $bairros = Bairro::orderBy('nome')->get();
        $apoiadores = Apoiador::where('ativo', true)->orderBy('nome')->get();
        
        return view('registros.edit', compact('registro', 'bairros', 'apoiadores'));
    }

    public function update(Request $request, Registro $registro)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'bairro_id' => 'required|exists:bairros,id',
            'tipo_atividade' => 'required|in:visita,evento,reuniao,campanha,outro',
            'data_atividade' => 'required|date',
            'hora_inicio' => 'nullable|date_format:H:i',
            'hora_fim' => 'nullable|date_format:H:i|after:hora_inicio',
            'descricao' => 'required|string',
            'local' => 'nullable|string|max:500',
            'endereco' => 'nullable|string|max:500',
            'zona_eleitoral' => 'nullable|string|max:100',
            'numero_titulo' => 'nullable|string|max:50',
            'foto_perfil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'participantes' => 'nullable|string',
            'resultados' => 'nullable|string',
            'observacoes' => 'nullable|string',
            'fotos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'documentos.*' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx|max:5120',
            'apoiadores' => 'nullable|array',
            'apoiadores.*' => 'exists:apoiadores,id'
        ]);

        $registro->update($request->except(['fotos', 'documentos', 'apoiadores', 'foto_perfil']));

        // Processar nova foto de perfil
        if ($request->hasFile('foto_perfil')) {
            // Deletar foto antiga se existir
            if ($registro->foto_perfil) {
                Storage::disk('public')->delete($registro->foto_perfil);
            }
            $path = $request->file('foto_perfil')->store('registros/perfil', 'public');
            $registro->foto_perfil = $path;
        }

        // Processar novas fotos
        if ($request->hasFile('fotos')) {
            $fotos = $registro->fotos ?? [];
            foreach ($request->file('fotos') as $foto) {
                $path = $foto->store('registros/fotos', 'public');
                $fotos[] = $path;
            }
            $registro->fotos = $fotos;
        }

        // Processar novos documentos
        if ($request->hasFile('documentos')) {
            $documentos = $registro->documentos ?? [];
            foreach ($request->file('documentos') as $documento) {
                $path = $documento->store('registros/documentos', 'public');
                $documentos[] = [
                    'nome' => $documento->getClientOriginalName(),
                    'path' => $path,
                    'tamanho' => $documento->getSize()
                ];
            }
            $registro->documentos = $documentos;
        }

        // Atualizar apoiadores
        if ($request->has('apoiadores')) {
            $registro->apoiadores()->sync($request->apoiadores);
        } else {
            $registro->apoiadores()->detach();
        }

        $registro->save();

        return redirect()->route('registros.index')
            ->with('success', 'Registro atualizado com sucesso!');
    }

    public function destroy(Registro $registro)
    {
        // Deletar arquivos físicos
        if ($registro->foto_perfil) {
            Storage::disk('public')->delete($registro->foto_perfil);
        }

        if ($registro->fotos) {
            foreach ($registro->fotos as $foto) {
                Storage::disk('public')->delete($foto);
            }
        }

        if ($registro->documentos) {
            foreach ($registro->documentos as $documento) {
                Storage::disk('public')->delete($documento['path']);
            }
        }

        $registro->apoiadores()->detach();
        $registro->delete();

        return redirect()->route('registros.index')
            ->with('success', 'Registro excluído com sucesso!');
    }

    public function download($id, $tipo, $index)
    {
        $registro = Registro::findOrFail($id);
        
        if ($tipo === 'documento' && isset($registro->documentos[$index])) {
            $documento = $registro->documentos[$index];
            $path = $documento['path'];
            $nome = $documento['nome'];
            
            if (Storage::disk('public')->exists($path)) {
                return Storage::disk('public')->download($path, $nome);
            }
        }
        
        return back()->with('error', 'Arquivo não encontrado!');
    }

    public function relatorio()
    {
        $registros = Registro::with(['bairro', 'apoiadores', 'user'])
            ->orderBy('data_atividade', 'desc')
            ->get();

        $estatisticas = [
            'total' => $registros->count(),
            'por_tipo' => $registros->groupBy('tipo_atividade')->map->count(),
            'por_bairro' => $registros->groupBy('bairro.nome')->map->count(),
            'por_mes' => $registros->groupBy(function ($registro) {
                return $registro->data_atividade->format('Y-m');
            })->map->count(),
            'com_fotos' => $registros->whereNotNull('fotos')->count(),
            'com_documentos' => $registros->whereNotNull('documentos')->count()
        ];

        return view('registros.relatorio', compact('registros', 'estatisticas'));
    }

    public function bairro($bairroId)
    {
        $bairro = Bairro::findOrFail($bairroId);
        $registros = Registro::where('bairro_id', $bairroId)
            ->with(['apoiadores', 'user'])
            ->orderBy('data_atividade', 'desc')
            ->paginate(15);

        return view('registros.bairro', compact('bairro', 'registros'));
    }
} 