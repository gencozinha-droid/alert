<?php

namespace App\Services;

use Illuminate\Http\Response;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class GeradorPDFService
{
    /**
     * Gera PDF com os dados fornecidos
     */
    public function gerar(array $dados, array $filtros): Response
    {
        // Preparar dados para a view
        $dadosView = [
            'dados' => $dados,
            'filtros' => $filtros,
            'estatisticas' => $this->calcularEstatisticas($dados),
            'dataGeracao' => now()->format('d/m/Y H:i:s'),
            'totalRegistros' => count($dados)
        ];

        // Gerar PDF
        $pdf = PDF::loadView('relatorios.personalizados.pdf', $dadosView);
        
        // Configurar PDF
        $pdf->setPaper('A4', 'landscape');
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'defaultFont' => 'sans-serif'
        ]);

        // Gerar nome do arquivo
        $filename = $this->gerarNomeArquivo($filtros);

        return $pdf->download($filename);
    }

    /**
     * Calcula estatísticas dos dados
     */
    private function calcularEstatisticas(array $dados): array
    {
        $total = count($dados);
        
        // Estatísticas por fonte
        $porFonte = collect($dados)->groupBy('fonte')->map->count();
        
        // Estatísticas por status
        $porStatus = collect($dados)->groupBy('status')->map->count();
        
        // Estatísticas por bairro
        $porBairro = collect($dados)
            ->filter(function($item) {
                return !empty($item['bairro']);
            })
            ->groupBy('bairro')
            ->map->count()
            ->sortDesc()
            ->take(10);

        // Estatísticas por fase
        $porFase = collect($dados)
            ->filter(function($item) {
                return !empty($item['fase']) && $item['fase'] !== 'n/a';
            })
            ->groupBy('fase')
            ->map->count();

        // Itens urgentes
        $urgentes = collect($dados)->where('is_urgente', true)->count();

        // Média de duração
        $duracaoMedia = collect($dados)->avg('duracao_dias');

        return [
            'total' => $total,
            'por_fonte' => $porFonte,
            'por_status' => $porStatus,
            'por_bairro' => $porBairro,
            'por_fase' => $porFase,
            'urgentes' => $urgentes,
            'duracao_media' => round($duracaoMedia, 1)
        ];
    }

    /**
     * Gera nome do arquivo
     */
    private function gerarNomeArquivo(array $filtros): string
    {
        $fontes = implode('_', $filtros['fontes']);
        $data = now()->format('Y-m-d_H-i-s');
        
        return "relatorio_{$fontes}_{$data}.pdf";
    }
} 