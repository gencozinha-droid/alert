<?php

namespace App\Http\Controllers;

use App\Models\Bairro;
use App\Models\Apoiador;
use App\Models\MetaEleitoral;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MapeamentoController extends Controller
{
    public function index()
    {
        // Dados dos bairros de Maricá
        $bairros = Bairro::with(['apoiadores', 'metaEleitoral'])->get();
        
        // Estatísticas gerais
        $totalHabitantes = $bairros->sum('habitantes');
        $totalApoiadores = Apoiador::count();
        $totalMetas = MetaEleitoral::sum('meta_apoiadores');
        $apoiadoresAtivos = Apoiador::where('ativo', true)->count();
        
        // Cálculo de densidade eleitoral
        $densidadeEleitoral = $totalHabitantes > 0 ? ($totalApoiadores / $totalHabitantes) * 100 : 0;
        
        // Bairros com maior potencial
        $bairrosComPotencial = $bairros->filter(function ($bairro) {
            $densidade = $bairro->habitantes > 0 ? ($bairro->apoiadores->count() / $bairro->habitantes) * 100 : 0;
            return $densidade < 5; // Menos de 5% de apoiadores
        })->take(5);
        
        // Bairros com maior densidade
        $bairrosComMaiorDensidade = $bairros->filter(function ($bairro) {
            $densidade = $bairro->habitantes > 0 ? ($bairro->apoiadores->count() / $bairro->habitantes) * 100 : 0;
            return $densidade > 10; // Mais de 10% de apoiadores
        })->take(5);
        
        // Progresso das metas por bairro
        $progressoMetas = $bairros->map(function ($bairro) {
            $meta = $bairro->metaEleitoral->meta_apoiadores ?? 0;
            $atual = $bairro->apoiadores->count();
            $progresso = $meta > 0 ? ($atual / $meta) * 100 : 0;
            
            return [
                'bairro' => $bairro->nome,
                'meta' => $meta,
                'atual' => $atual,
                'progresso' => $progresso,
                'habitantes' => $bairro->habitantes
            ];
        });
        
        return view('mapeamento.index', compact(
            'bairros',
            'totalHabitantes',
            'totalApoiadores',
            'totalMetas',
            'apoiadoresAtivos',
            'densidadeEleitoral',
            'bairrosComPotencial',
            'bairrosComMaiorDensidade',
            'progressoMetas'
        ));
    }

    public function bairro($id)
    {
        $bairro = Bairro::with(['apoiadores', 'metaEleitoral'])->findOrFail($id);
        
        // Estatísticas do bairro
        $totalApoiadores = $bairro->apoiadores->count();
        $apoiadoresAtivos = $bairro->apoiadores->where('ativo', true)->count();
        $meta = $bairro->metaEleitoral->meta_apoiadores ?? 0;
        $progresso = $meta > 0 ? ($totalApoiadores / $meta) * 100 : 0;
        $densidade = $bairro->habitantes > 0 ? ($totalApoiadores / $bairro->habitantes) * 100 : 0;
        
        // Apoiadores por faixa etária
        $apoiadoresPorIdade = $bairro->apoiadores->groupBy(function ($apoiador) {
            $idade = now()->diffInYears($apoiador->data_nascimento);
            if ($idade < 25) return '18-24';
            elseif ($idade < 35) return '25-34';
            elseif ($idade < 45) return '35-44';
            elseif ($idade < 55) return '45-54';
            else return '55+';
        });
        
        // Apoiadores por gênero
        $apoiadoresPorGenero = $bairro->apoiadores->groupBy('genero');
        
        return view('mapeamento.bairro', compact(
            'bairro',
            'totalApoiadores',
            'apoiadoresAtivos',
            'meta',
            'progresso',
            'densidade',
            'apoiadoresPorIdade',
            'apoiadoresPorGenero'
        ));
    }

    public function metas()
    {
        $metas = MetaEleitoral::with('bairro')->get();
        
        $totalMetas = $metas->sum('meta_apoiadores');
        $totalAtual = $metas->sum(function ($meta) {
            return $meta->bairro->apoiadores->count();
        });
        $progressoGeral = $totalMetas > 0 ? ($totalAtual / $totalMetas) * 100 : 0;
        
        return view('mapeamento.metas', compact('metas', 'totalMetas', 'totalAtual', 'progressoGeral'));
    }

    public function relatorio()
    {
        $bairros = Bairro::with(['apoiadores', 'metaEleitoral'])->get();
        
        $estatisticas = [
            'total_bairros' => $bairros->count(),
            'total_habitantes' => $bairros->sum('habitantes'),
            'total_apoiadores' => $bairros->sum(function ($bairro) {
                return $bairro->apoiadores->count();
            }),
            'densidade_media' => $bairros->avg(function ($bairro) {
                return $bairro->habitantes > 0 ? ($bairro->apoiadores->count() / $bairro->habitantes) * 100 : 0;
            }),
            'bairros_sem_apoiadores' => $bairros->filter(function ($bairro) {
                return $bairro->apoiadores->count() == 0;
            })->count(),
            'bairros_com_meta' => $bairros->filter(function ($bairro) {
                return $bairro->metaEleitoral && $bairro->metaEleitoral->meta_apoiadores > 0;
            })->count()
        ];
        
        return view('mapeamento.relatorio', compact('bairros', 'estatisticas'));
    }

    public function mapa()
    {
        $bairros = Bairro::with(['apoiadores', 'metaEleitoral'])->get();
        
        // Dados para o mapa
        $dadosMapa = $bairros->map(function ($bairro) {
            $apoiadores = $bairro->apoiadores->count();
            $meta = $bairro->metaEleitoral->meta_apoiadores ?? 0;
            $progresso = $meta > 0 ? ($apoiadores / $meta) * 100 : 0;
            $densidade = $bairro->habitantes > 0 ? ($apoiadores / $bairro->habitantes) * 100 : 0;
            
            return [
                'id' => $bairro->id,
                'nome' => $bairro->nome,
                'habitantes' => $bairro->habitantes,
                'apoiadores' => $apoiadores,
                'meta' => $meta,
                'progresso' => $progresso,
                'densidade' => $densidade,
                'coordenadas' => $bairro->coordenadas,
                'cor' => $this->getCorPorDensidade($densidade)
            ];
        });
        
        return view('mapeamento.mapa', compact('dadosMapa'));
    }

    private function getCorPorDensidade($densidade)
    {
        if ($densidade >= 10) return '#28a745'; // Verde - Alta densidade
        elseif ($densidade >= 5) return '#ffc107'; // Amarelo - Média densidade
        elseif ($densidade >= 1) return '#fd7e14'; // Laranja - Baixa densidade
        else return '#dc3545'; // Vermelho - Sem apoiadores
    }
} 