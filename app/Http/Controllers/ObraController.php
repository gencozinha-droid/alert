<?php

namespace App\Http\Controllers;

use App\Models\Obra;
use App\Models\Apoiador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ObraController extends Controller
{
    public function index()
    {
        $obras = Obra::with('apoiador')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $obrasEmAndamento = Obra::where('status', 'em_andamento')->count();
        $obrasPausadas = Obra::where('status', 'pausada')->count();
        $obrasConcluidas = Obra::where('status', 'concluida')->count();
        $obrasPrevistas = Obra::where('status', 'prevista')->count();

        // Estatísticas por categoria
        $obrasInfraestrutura = Obra::where('categoria', 'infraestrutura')->count();
        $obrasSaude = Obra::where('categoria', 'saude')->count();
        $obrasEducacao = Obra::where('categoria', 'educacao')->count();
        $obrasTransporte = Obra::where('categoria', 'transporte')->count();
        $obrasSeguranca = Obra::where('categoria', 'seguranca')->count();
        $obrasOutros = Obra::where('categoria', 'outros')->count();

        // Progresso geral das obras
        $progressoObras = $this->calcularProgressoObras();

        return view('obras.index', compact(
            'obras',
            'obrasEmAndamento',
            'obrasPausadas',
            'obrasConcluidas',
            'obrasPrevistas',
            'obrasInfraestrutura',
            'obrasSaude',
            'obrasEducacao',
            'obrasTransporte',
            'obrasSeguranca',
            'obrasOutros',
            'progressoObras'
        ));
    }

    public function create()
    {
        $apoiadores = Apoiador::where('ativo', true)->get();
        return view('obras.create', compact('apoiadores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'apoiador_id' => 'required|exists:apoiadores,id',
            'categoria' => 'required|in:infraestrutura,saude,educacao,transporte,seguranca,outros',
            'descricao' => 'required|string',
            'status' => 'required|in:prevista,em_andamento,pausada,concluida',
            'data_inicio' => 'required|date',
            'data_prevista_conclusao' => 'nullable|date|after:data_inicio',
            'data_conclusao' => 'nullable|date|after:data_inicio',
            'orcamento' => 'nullable|numeric|min:0',
            'percentual_conclusao' => 'required|numeric|min:0|max:100',
            'local' => 'nullable|string|max:500',
            'observacoes' => 'nullable|string'
        ]);

        $obra = Obra::create($request->all());

        return redirect()->route('obras.index')
            ->with('success', 'Obra registrada com sucesso!');
    }

    public function show(Obra $obra)
    {
        $obra->load('apoiador');
        
        $obrasRelacionadas = $obra->apoiador->obras()
            ->where('id', '!=', $obra->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('obras.show', compact('obra', 'obrasRelacionadas'));
    }

    public function edit(Obra $obra)
    {
        $apoiadores = Apoiador::where('ativo', true)->get();
        return view('obras.edit', compact('obra', 'apoiadores'));
    }

    public function update(Request $request, Obra $obra)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'apoiador_id' => 'required|exists:apoiadores,id',
            'categoria' => 'required|in:infraestrutura,saude,educacao,transporte,seguranca,outros',
            'descricao' => 'required|string',
            'status' => 'required|in:prevista,em_andamento,pausada,concluida',
            'data_inicio' => 'required|date',
            'data_prevista_conclusao' => 'nullable|date|after:data_inicio',
            'data_conclusao' => 'nullable|date|after:data_inicio',
            'orcamento' => 'nullable|numeric|min:0',
            'percentual_conclusao' => 'required|numeric|min:0|max:100',
            'local' => 'nullable|string|max:500',
            'observacoes' => 'nullable|string'
        ]);

        $obra->update($request->all());

        return redirect()->route('obras.index')
            ->with('success', 'Obra atualizada com sucesso!');
    }

    public function destroy(Obra $obra)
    {
        $obra->delete();

        return redirect()->route('obras.index')
            ->with('success', 'Obra excluída com sucesso!');
    }

    public function relatorio()
    {
        $obras = Obra::with('apoiador')
            ->orderBy('created_at', 'desc')
            ->get();

        $estatisticas = [
            'total' => $obras->count(),
            'em_andamento' => $obras->where('status', 'em_andamento')->count(),
            'pausadas' => $obras->where('status', 'pausada')->count(),
            'concluidas' => $obras->where('status', 'concluida')->count(),
            'previstas' => $obras->where('status', 'prevista')->count(),
            'por_categoria' => $obras->groupBy('categoria')->map->count(),
            'orcamento_total' => $obras->sum('orcamento') ?? 0,
            'progresso_medio' => $obras->avg('percentual_conclusao') ?? 0
        ];

        return view('obras.relatorio', compact('obras', 'estatisticas'));
    }

    private function calcularProgressoObras()
    {
        $obrasConcluidas = Obra::where('status', 'concluida')->count();
        $totalObras = Obra::count();
        
        if ($totalObras > 0) {
            return round(($obrasConcluidas / $totalObras) * 100, 1);
        }
        
        return 0;
    }
} 