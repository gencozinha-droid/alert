<?php

namespace App\Http\Controllers;

use App\Models\Engajamento;
use App\Models\Apoiador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EngajamentoController extends Controller
{
    public function index()
    {
        $engajamentos = Engajamento::with('apoiador')
            ->orderBy('data_interacao', 'desc')
            ->paginate(20);

        $estatisticas = $this->getEstatisticas();
        
        // Variáveis específicas para a view
        $totalEngajamentos = Engajamento::count();
        $engajamentosPositivos = Engajamento::where('sentimento', 'Positivo')->count();
        $mediaTempoResposta = Engajamento::whereNotNull('tempo_resposta_minutos')->avg('tempo_resposta_minutos') ?? 0;
        $engajamentosMes = Engajamento::whereRaw("CAST(strftime('%m', data_interacao) AS INTEGER) = ?", [now()->month])
            ->whereRaw("strftime('%Y', data_interacao) = ?", [now()->year])
            ->count();

        return view('engajamentos.index', compact(
            'engajamentos', 
            'estatisticas',
            'totalEngajamentos',
            'engajamentosPositivos',
            'mediaTempoResposta',
            'engajamentosMes'
        ));
    }

    public function create()
    {
        $apoiadores = Apoiador::where('ativo', true)->get();
        
        return view('engajamentos.create', compact('apoiadores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'apoiador_id' => 'required|exists:apoiadores,id',
            'rede_social' => 'required|in:WhatsApp,Facebook,Instagram',
            'tipo_interacao' => 'required|string|max:255',
            'conteudo' => 'nullable|string',
            'tempo_resposta_minutos' => 'nullable|integer|min:0',
            'devolutiva' => 'nullable|string',
            'sentimento' => 'required|in:Positivo,Neutro,Negativo',
            'data_interacao' => 'required|date'
        ]);

        Engajamento::create($request->all());

        return redirect()->route('engajamentos.index')
            ->with('success', 'Engajamento registrado com sucesso!');
    }

    public function show(Engajamento $engajamento)
    {
        $engajamento->load('apoiador');
        
        // Buscar outros engajamentos do mesmo apoiador
        $engajamentosRelacionados = Engajamento::where('apoiador_id', $engajamento->apoiador_id)
            ->where('id', '!=', $engajamento->id)
            ->orderBy('data_interacao', 'desc')
            ->get();
        
        return view('engajamentos.show', compact('engajamento', 'engajamentosRelacionados'));
    }

    public function edit(Engajamento $engajamento)
    {
        $apoiadores = Apoiador::where('ativo', true)->get();
        
        return view('engajamentos.edit', compact('engajamento', 'apoiadores'));
    }

    public function update(Request $request, Engajamento $engajamento)
    {
        $request->validate([
            'apoiador_id' => 'required|exists:apoiadores,id',
            'rede_social' => 'required|in:WhatsApp,Facebook,Instagram',
            'tipo_interacao' => 'required|string|max:255',
            'conteudo' => 'nullable|string',
            'tempo_resposta_minutos' => 'nullable|integer|min:0',
            'devolutiva' => 'nullable|string',
            'sentimento' => 'required|in:Positivo,Neutro,Negativo',
            'data_interacao' => 'required|date'
        ]);

        $engajamento->update($request->all());

        return redirect()->route('engajamentos.index')
            ->with('success', 'Engajamento atualizado com sucesso!');
    }

    public function destroy(Engajamento $engajamento)
    {
        $engajamento->delete();

        return redirect()->route('engajamentos.index')
            ->with('success', 'Engajamento excluído com sucesso!');
    }

    public function relatorio()
    {
        $estatisticas = $this->getEstatisticas();
        $engajamentosPorRede = $this->getEngajamentosPorRede();
        $engajamentosPorPeriodo = $this->getEngajamentosPorPeriodo();
        $topApoiadores = $this->getTopApoiadores();

        return view('engajamentos.relatorio', compact(
            'estatisticas',
            'engajamentosPorRede',
            'engajamentosPorPeriodo',
            'topApoiadores'
        ));
    }

    public function porApoiador(Apoiador $apoiador)
    {
        $engajamentos = $apoiador->engajamentos()
            ->orderBy('data_interacao', 'desc')
            ->paginate(15);

        $estatisticas = $this->getEstatisticasApoiador($apoiador);

        return view('engajamentos.por-apoiador', compact('apoiador', 'engajamentos', 'estatisticas'));
    }

    private function getEstatisticas()
    {
        $total = Engajamento::count();
        $porRede = Engajamento::select('rede_social', DB::raw('count(*) as total'))
            ->groupBy('rede_social')
            ->pluck('total', 'rede_social')
            ->toArray();

        $porSentimento = Engajamento::select('sentimento', DB::raw('count(*) as total'))
            ->groupBy('sentimento')
            ->pluck('total', 'sentimento')
            ->toArray();

        $tempoMedio = Engajamento::whereNotNull('tempo_resposta_minutos')
            ->avg('tempo_resposta_minutos');

        return [
            'total' => $total,
            'por_rede' => $porRede,
            'por_sentimento' => $porSentimento,
            'tempo_medio' => round($tempoMedio ?? 0, 2)
        ];
    }

    private function getEngajamentosPorRede()
    {
        return Engajamento::select('rede_social', DB::raw('count(*) as total'))
            ->groupBy('rede_social')
            ->orderBy('total', 'desc')
            ->get();
    }

    private function getEngajamentosPorPeriodo()
    {
        return Engajamento::select(
                DB::raw('DATE(data_interacao) as data'),
                DB::raw('count(*) as total')
            )
            ->groupBy('data')
            ->orderBy('data', 'desc')
            ->limit(30)
            ->get();
    }

    private function getTopApoiadores()
    {
        return Apoiador::withCount('engajamentos')
            ->orderBy('engajamentos_count', 'desc')
            ->limit(10)
            ->get();
    }

    private function getEstatisticasApoiador($apoiador)
    {
        $total = $apoiador->engajamentos()->count();
        $porRede = $apoiador->engajamentos()
            ->select('rede_social', DB::raw('count(*) as total'))
            ->groupBy('rede_social')
            ->pluck('total', 'rede_social')
            ->toArray();

        $tempoMedio = $apoiador->engajamentos()
            ->whereNotNull('tempo_resposta_minutos')
            ->avg('tempo_resposta_minutos');

        return [
            'total' => $total,
            'por_rede' => $porRede,
            'tempo_medio' => round($tempoMedio ?? 0, 2)
        ];
    }
} 