<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Apoiador;
use App\Models\Bairro;
use App\Models\Engajamento;
use Illuminate\Support\Facades\DB;

class TerritorioController extends Controller
{
    /**
     * Display the territorial analysis.
     */
    public function analise(Request $request): View
    {
        // Filtros
        $bairroId = $request->get('bairro');
        $status = $request->get('status');
        $periodo = $request->get('periodo', 30);

        // Query base
        $query = Apoiador::with(['bairro', 'engajamentos']);

        // Aplicar filtros
        if ($bairroId) {
            $query->where('bairro_id', $bairroId);
        }

        if ($status) {
            $query->where('ativo', $status === 'ativo');
        }

        // Estatísticas gerais
        $estatisticas = [
            'total_apoiadores' => Apoiador::count(),
            'total_bairros' => Bairro::count(),
            'taxa_engajamento' => $this->calcularTaxaEngajamento(),
            'metas_alcançadas' => $this->calcularMetasAlcançadas(),
        ];

        // Dados por bairro
        $dadosTerritoriais = $this->obterDadosTerritoriais($periodo);

        // Lista de bairros para filtro
        $bairros = Bairro::orderBy('nome')->get();

        return view('territorio.analise', compact('estatisticas', 'dadosTerritoriais', 'bairros'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('territorio.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('territorio.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Implementar lógica de criação
        return redirect()->route('territorio.index')
            ->with('success', 'Análise territorial criada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        return view('territorio.show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        return view('territorio.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Implementar lógica de atualização
        return redirect()->route('territorio.index')
            ->with('success', 'Análise territorial atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Implementar lógica de exclusão
        return redirect()->route('territorio.index')
            ->with('success', 'Análise territorial excluída com sucesso!');
    }

    /**
     * Calcular taxa de engajamento geral
     */
    private function calcularTaxaEngajamento(): float
    {
        $totalApoiadores = Apoiador::count();
        if ($totalApoiadores === 0) {
            return 0;
        }

        $apoiadoresComInteracao = Apoiador::whereHas('engajamentos', function($query) {
            $query->where('data_interacao', '>=', now()->subDays(30));
        })->count();

        return round(($apoiadoresComInteracao / $totalApoiadores) * 100, 1);
    }

    /**
     * Calcular metas alcançadas
     */
    private function calcularMetasAlcançadas(): int
    {
        // Implementar lógica de metas baseada em critérios específicos
        return Apoiador::where('ativo', true)->count();
    }

    /**
     * Obter dados territoriais por bairro
     */
    private function obterDadosTerritoriais(int $periodo): array
    {
        $bairros = Bairro::with(['apoiadores.engajamentos'])->get();
        $dados = [];

        foreach ($bairros as $bairro) {
            $apoiadores = $bairro->apoiadores;
            $totalApoiadores = $apoiadores->count();
            
            if ($totalApoiadores === 0) {
                continue;
            }

            $apoiadoresComInteracao = $apoiadores->filter(function($apoiador) use ($periodo) {
                return $apoiador->engajamentos->where('data_interacao', '>=', now()->subDays($periodo))->count() > 0;
            })->count();

            $taxaEngajamento = round(($apoiadoresComInteracao / $totalApoiadores) * 100, 1);

            $ultimaInteracao = $apoiadores->flatMap(function($apoiador) {
                return $apoiador->engajamentos;
            })->sortByDesc('data_interacao')->first();

            $dados[] = [
                'bairro' => $bairro->nome,
                'apoiadores' => $totalApoiadores,
                'taxa_engajamento' => $taxaEngajamento,
                'ultima_interacao' => $ultimaInteracao && $ultimaInteracao->data_interacao ? $ultimaInteracao->data_interacao->format('d/m/Y') : null,
                'status' => $apoiadores->where('ativo', true)->count() > 0 ? 'ativo' : 'inativo',
            ];
        }

        return $dados;
    }
} 