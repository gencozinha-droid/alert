<?php

namespace App\Http\Controllers;

use App\Models\Impedimento;
use App\Models\Apoiador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ImpedimentoController extends Controller
{
    public function index()
    {
        $impedimentos = Impedimento::with('apoiador')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $totalImpedimentos = Impedimento::count();
        $impedimentosAtivos = Impedimento::where('status', 'ativo')->count();
        $impedimentosPendentes = Impedimento::where('status', 'pendente')->count();
        $impedimentosResolvidos = Impedimento::where('status', 'resolvido')
            ->whereRaw('strftime("%m", updated_at) = ?', [str_pad(now()->month, 2, '0', STR_PAD_LEFT)])
            ->count();

        // Estatísticas por tipo
        $impedimentosInfraestrutura = Impedimento::where('tipo', 'infraestrutura')->count();
        $impedimentosLicenciamento = Impedimento::where('tipo', 'licenciamento')->count();
        $impedimentosRecursos = Impedimento::where('tipo', 'recursos')->count();
        $impedimentosOutros = Impedimento::where('tipo', 'outros')->count();

        return view('impedimentos.index', compact(
            'impedimentos',
            'totalImpedimentos',
            'impedimentosAtivos',
            'impedimentosPendentes',
            'impedimentosResolvidos',
            'impedimentosInfraestrutura',
            'impedimentosLicenciamento',
            'impedimentosRecursos',
            'impedimentosOutros'
        ));
    }

    public function create()
    {
        $apoiadores = Apoiador::where('ativo', true)->get();
        return view('impedimentos.create', compact('apoiadores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'apoiador_id' => 'required|exists:apoiadores,id',
            'tipo' => 'required|in:infraestrutura,licenciamento,recursos,outros',
            'descricao' => 'required|string',
            'prioridade' => 'required|in:baixa,media,alta,urgente',
            'status' => 'required|in:ativo,pendente,resolvido',
            'data_inicio' => 'required|date',
            'data_prevista_resolucao' => 'nullable|date|after:data_inicio',
            'impacto' => 'required|in:baixo,medio,alto,muito_alto',
            'observacoes' => 'nullable|string'
        ]);

        $impedimento = Impedimento::create($request->all());

        return redirect()->route('impedimentos.index')
            ->with('success', 'Impedimento registrado com sucesso!');
    }

    public function show(Impedimento $impedimento)
    {
        $impedimento->load('apoiador');
        
        $mediaPontuacao = $impedimento->apoiador->impedimentos()->avg('impacto_numerico') ?? 0;
        $impedimentosResolvidos = $impedimento->apoiador->impedimentos()->where('status', 'resolvido')->count();
        $impedimentosRelacionados = $impedimento->apoiador->impedimentos()
            ->where('id', '!=', $impedimento->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('impedimentos.show', compact(
            'impedimento',
            'mediaPontuacao',
            'impedimentosResolvidos',
            'impedimentosRelacionados'
        ));
    }

    public function edit(Impedimento $impedimento)
    {
        $apoiadores = Apoiador::where('ativo', true)->get();
        return view('impedimentos.edit', compact('impedimento', 'apoiadores'));
    }

    public function update(Request $request, Impedimento $impedimento)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'apoiador_id' => 'required|exists:apoiadores,id',
            'tipo' => 'required|in:infraestrutura,licenciamento,recursos,outros',
            'descricao' => 'required|string',
            'prioridade' => 'required|in:baixa,media,alta,urgente',
            'status' => 'required|in:ativo,pendente,resolvido',
            'data_inicio' => 'required|date',
            'data_prevista_resolucao' => 'nullable|date|after:data_inicio',
            'impacto' => 'required|in:baixo,medio,alto,muito_alto',
            'observacoes' => 'nullable|string'
        ]);

        $impedimento->update($request->all());

        return redirect()->route('impedimentos.index')
            ->with('success', 'Impedimento atualizado com sucesso!');
    }

    public function destroy(Impedimento $impedimento)
    {
        $impedimento->delete();

        return redirect()->route('impedimentos.index')
            ->with('success', 'Impedimento excluído com sucesso!');
    }

    public function relatorio()
    {
        $impedimentos = Impedimento::with('apoiador')
            ->orderBy('created_at', 'desc')
            ->get();

        $estatisticas = [
            'total' => $impedimentos->count(),
            'ativos' => $impedimentos->where('status', 'ativo')->count(),
            'pendentes' => $impedimentos->where('status', 'pendente')->count(),
            'resolvidos' => $impedimentos->where('status', 'resolvido')->count(),
            'por_tipo' => $impedimentos->groupBy('tipo')->map->count(),
            'por_prioridade' => $impedimentos->groupBy('prioridade')->map->count(),
            'por_impacto' => $impedimentos->groupBy('impacto')->map->count()
        ];

        return view('impedimentos.relatorio', compact('impedimentos', 'estatisticas'));
    }
} 