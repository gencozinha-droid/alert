<?php

namespace App\Http\Controllers;

use App\Models\Bairro;
use Illuminate\Http\Request;

class DistritoController extends Controller
{
    public function index()
    {
        // Agrupar bairros por distrito
        $distritos = [
            '1º Distrito - Centro (Sede)' => Bairro::where('regiao', '1º Distrito - Centro (Sede)')->get(),
            '2º Distrito - Ponta Negra' => Bairro::where('regiao', '2º Distrito - Ponta Negra')->get(),
            '3º Distrito - Inoã' => Bairro::where('regiao', '3º Distrito - Inoã')->get(),
            '4º Distrito - Itaipuaçu' => Bairro::where('regiao', '4º Distrito - Itaipuaçu')->get(),
        ];

        // Estatísticas por distrito
        $estatisticasDistritos = [];
        foreach ($distritos as $nomeDistrito => $bairros) {
            $totalHabitantes = $bairros->sum('habitantes');
            $totalApoiadores = $bairros->sum(function ($bairro) {
                return $bairro->apoiadores->count();
            });
            $densidade = $totalHabitantes > 0 ? ($totalApoiadores / $totalHabitantes) * 100 : 0;

            $estatisticasDistritos[$nomeDistrito] = [
                'total_bairros' => $bairros->count(),
                'total_habitantes' => $totalHabitantes,
                'total_apoiadores' => $totalApoiadores,
                'densidade' => $densidade,
                'bairros' => $bairros
            ];
        }

        return view('distritos.index', compact('distritos', 'estatisticasDistritos'));
    }

    public function show($distrito)
    {
        // Decodificar o nome do distrito da URL
        $nomeDistrito = urldecode($distrito);
        
        $bairros = Bairro::where('regiao', $nomeDistrito)
            ->with(['apoiadores', 'metaEleitoral'])
            ->get();

        if ($bairros->isEmpty()) {
            abort(404, 'Distrito não encontrado');
        }

        // Estatísticas do distrito
        $totalHabitantes = $bairros->sum('habitantes');
        $totalApoiadores = $bairros->sum(function ($bairro) {
            return $bairro->apoiadores->count();
        });
        $densidade = $totalHabitantes > 0 ? ($totalApoiadores / $totalHabitantes) * 100 : 0;

        // Bairros com maior densidade
        $bairrosComMaiorDensidade = $bairros->sortByDesc(function ($bairro) {
            return $bairro->habitantes > 0 ? ($bairro->apoiadores->count() / $bairro->habitantes) * 100 : 0;
        })->take(5);

        // Bairros com menor densidade
        $bairrosComMenorDensidade = $bairros->sortBy(function ($bairro) {
            return $bairro->habitantes > 0 ? ($bairro->apoiadores->count() / $bairro->habitantes) * 100 : 0;
        })->take(5);

        return view('distritos.show', compact(
            'nomeDistrito',
            'bairros',
            'totalHabitantes',
            'totalApoiadores',
            'densidade',
            'bairrosComMaiorDensidade',
            'bairrosComMenorDensidade'
        ));
    }
} 