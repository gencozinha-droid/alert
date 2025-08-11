<?php

namespace App\Services;

use App\Models\Processo;
use App\Models\Projeto;
use App\Models\Apoiador;
use App\Models\Reclamacao;
use App\Models\Impedimento;
use App\Models\Obra;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GeradorDeRelatorioService
{
    /**
     * Gera relatório com base nos filtros fornecidos
     */
    public function gerar(array $filtros): array
    {
        $dados = [];

        foreach ($filtros['fontes'] as $fonte) {
            $dadosFonte = $this->gerarDadosFonte($fonte, $filtros);
            $dados = array_merge($dados, $dadosFonte);
        }

        // Aplicar filtros adicionais
        $dados = $this->aplicarFiltros($dados, $filtros);

        // Limitar resultados se necessário
        if (isset($filtros['limite']) && count($dados) > $filtros['limite']) {
            $dados = array_slice($dados, 0, $filtros['limite']);
        }

        return $dados;
    }

    /**
     * Gera dados para uma fonte específica
     */
    private function gerarDadosFonte(string $fonte, array $filtros): array
    {
        switch ($fonte) {
            case 'processos':
                return $this->gerarDadosProcessos($filtros);
            case 'projetos':
                return $this->gerarDadosProjetos($filtros);
            case 'apoiadores':
                return $this->gerarDadosApoiadores($filtros);
            case 'reclamacoes':
                return $this->gerarDadosReclamacoes($filtros);
            case 'impedimentos':
                return $this->gerarDadosImpedimentos($filtros);
            case 'obras':
                return $this->gerarDadosObras($filtros);
            case 'entregas':
                return $this->gerarDadosEntregas($filtros);
            case 'solicitacoes':
                return $this->gerarDadosSolicitacoes($filtros);
            default:
                return [];
        }
    }

    /**
     * Gera dados de processos
     */
    private function gerarDadosProcessos(array $filtros): array
    {
        $query = Processo::with(['apoiador', 'user']);

        // Aplicar filtros
        if (!empty($filtros['status'])) {
            $query->whereIn('status', $filtros['status']);
        }

        if (!empty($filtros['fases'])) {
            $query->whereIn('fase', $filtros['fases']);
        }

        if (!empty($filtros['bairros'])) {
            $query->whereIn('bairro', $filtros['bairros']);
        }

        if (!empty($filtros['apoiadores'])) {
            $query->whereIn('apoiador_id', $filtros['apoiadores']);
        }

        if (!empty($filtros['periodo_inicio'])) {
            $query->where('created_at', '>=', $filtros['periodo_inicio']);
        }

        if (!empty($filtros['periodo_fim'])) {
            $query->where('created_at', '<=', $filtros['periodo_fim']);
        }

        if (!empty($filtros['busca'])) {
            $query->where(function($q) use ($filtros) {
                $q->where('titulo', 'like', "%{$filtros['busca']}%")
                  ->orWhere('descricao', 'like', "%{$filtros['busca']}%")
                  ->orWhere('bairro', 'like', "%{$filtros['busca']}%");
            });
        }

        $processos = $query->get();

        return $processos->map(function($processo) {
            return [
                'id' => $processo->id,
                'fonte' => 'processos',
                'tipo' => $processo->subtipo,
                'titulo' => $processo->titulo,
                'descricao' => $processo->descricao,
                'status' => $processo->status,
                'fase' => $processo->fase,
                'bairro' => $processo->bairro,
                'responsavel' => $processo->responsavel,
                'apoiador' => $processo->apoiador ? $processo->apoiador->nome : null,
                'tags' => $processo->tags,
                'created_at' => $processo->created_at->format('d/m/Y H:i'),
                'updated_at' => $processo->updated_at->format('d/m/Y H:i'),
                'duracao_dias' => $processo->getDuracaoDias(),
                'progresso' => $processo->getProgressoPercentual(),
                'anexos_count' => $processo->anexos_count,
                'comentarios_count' => $processo->comentarios_count,
                'is_urgente' => $processo->isUrgente(),
                'status_label' => $processo->getStatusLabel(),
                'fase_label' => $processo->getFaseLabel(),
                'subtipo_label' => $processo->getSubtipoLabel()
            ];
        })->toArray();
    }

    /**
     * Gera dados de projetos
     */
    private function gerarDadosProjetos(array $filtros): array
    {
        $query = Projeto::with(['apoiador', 'user']);

        // Aplicar filtros específicos de projetos
        if (!empty($filtros['status'])) {
            $query->whereIn('status', $filtros['status']);
        }

        if (!empty($filtros['bairros'])) {
            $query->whereIn('bairro', $filtros['bairros']);
        }

        if (!empty($filtros['apoiadores'])) {
            $query->whereIn('apoiador_id', $filtros['apoiadores']);
        }

        if (!empty($filtros['periodo_inicio'])) {
            $query->where('created_at', '>=', $filtros['periodo_inicio']);
        }

        if (!empty($filtros['periodo_fim'])) {
            $query->where('created_at', '<=', $filtros['periodo_fim']);
        }

        $projetos = $query->get();

        return $projetos->map(function($projeto) {
            return [
                'id' => $projeto->id,
                'fonte' => 'projetos',
                'tipo' => $projeto->tipo,
                'titulo' => $projeto->titulo,
                'descricao' => $projeto->descricao,
                'status' => $projeto->status,
                'fase' => $projeto->fase ?? 'n/a',
                'bairro' => $projeto->bairro,
                'responsavel' => $projeto->responsavel,
                'apoiador' => $projeto->apoiador ? $projeto->apoiador->nome : null,
                'tags' => $projeto->tags,
                'created_at' => $projeto->created_at->format('d/m/Y H:i'),
                'updated_at' => $projeto->updated_at->format('d/m/Y H:i'),
                'duracao_dias' => $projeto->created_at->diffInDays(now()),
                'progresso' => $projeto->getProgressoPercentual(),
                'anexos_count' => $projeto->anexos_count ?? 0,
                'comentarios_count' => 0,
                'is_urgente' => false,
                'status_label' => $projeto->getStatusLabel(),
                'fase_label' => $projeto->getFaseLabel() ?? 'N/A',
                'subtipo_label' => $projeto->getTipoLabel()
            ];
        })->toArray();
    }

    /**
     * Gera dados de apoiadores
     */
    private function gerarDadosApoiadores(array $filtros): array
    {
        $query = Apoiador::with(['processos', 'projetos']);

        if (!empty($filtros['bairros'])) {
            $query->whereIn('bairro', $filtros['bairros']);
        }

        if (!empty($filtros['periodo_inicio'])) {
            $query->where('created_at', '>=', $filtros['periodo_inicio']);
        }

        if (!empty($filtros['periodo_fim'])) {
            $query->where('created_at', '<=', $filtros['periodo_fim']);
        }

        $apoiadores = $query->get();

        return $apoiadores->map(function($apoiador) {
            return [
                'id' => $apoiador->id,
                'fonte' => 'apoiadores',
                'tipo' => 'apoiador',
                'titulo' => $apoiador->nome,
                'descricao' => $apoiador->observacoes,
                'status' => $apoiador->status ?? 'ativo',
                'fase' => 'n/a',
                'bairro' => $apoiador->bairro,
                'responsavel' => $apoiador->responsavel,
                'apoiador' => null,
                'tags' => $apoiador->tags,
                'created_at' => $apoiador->created_at->format('d/m/Y H:i'),
                'updated_at' => $apoiador->updated_at->format('d/m/Y H:i'),
                'duracao_dias' => $apoiador->created_at->diffInDays(now()),
                'progresso' => 100,
                'anexos_count' => 0,
                'comentarios_count' => 0,
                'is_urgente' => false,
                'status_label' => ucfirst($apoiador->status ?? 'ativo'),
                'fase_label' => 'N/A',
                'subtipo_label' => 'Apoiador'
            ];
        })->toArray();
    }

    /**
     * Gera dados de reclamações
     */
    private function gerarDadosReclamacoes(array $filtros): array
    {
        $query = Reclamacao::with(['apoiador']);

        if (!empty($filtros['status'])) {
            $query->whereIn('status', $filtros['status']);
        }

        if (!empty($filtros['bairros'])) {
            $query->whereIn('bairro', $filtros['bairros']);
        }

        if (!empty($filtros['apoiadores'])) {
            $query->whereIn('apoiador_id', $filtros['apoiadores']);
        }

        if (!empty($filtros['periodo_inicio'])) {
            $query->where('created_at', '>=', $filtros['periodo_inicio']);
        }

        if (!empty($filtros['periodo_fim'])) {
            $query->where('created_at', '<=', $filtros['periodo_fim']);
        }

        $reclamacoes = $query->get();

        return $reclamacoes->map(function($reclamacao) {
            return [
                'id' => $reclamacao->id,
                'fonte' => 'reclamacoes',
                'tipo' => 'reclamacao',
                'titulo' => $reclamacao->titulo,
                'descricao' => $reclamacao->descricao,
                'status' => $reclamacao->status,
                'fase' => 'n/a',
                'bairro' => $reclamacao->bairro,
                'responsavel' => $reclamacao->responsavel,
                'apoiador' => $reclamacao->apoiador ? $reclamacao->apoiador->nome : null,
                'tags' => $reclamacao->tags ?? [],
                'created_at' => $reclamacao->created_at->format('d/m/Y H:i'),
                'updated_at' => $reclamacao->updated_at->format('d/m/Y H:i'),
                'duracao_dias' => $reclamacao->created_at->diffInDays(now()),
                'progresso' => 100,
                'anexos_count' => 0,
                'comentarios_count' => 0,
                'is_urgente' => false,
                'status_label' => ucfirst($reclamacao->status),
                'fase_label' => 'N/A',
                'subtipo_label' => 'Reclamação'
            ];
        })->toArray();
    }

    /**
     * Gera dados de impedimentos
     */
    private function gerarDadosImpedimentos(array $filtros): array
    {
        $query = Impedimento::with(['apoiador']);

        if (!empty($filtros['status'])) {
            $query->whereIn('status', $filtros['status']);
        }

        if (!empty($filtros['bairros'])) {
            $query->whereIn('bairro', $filtros['bairros']);
        }

        if (!empty($filtros['apoiadores'])) {
            $query->whereIn('apoiador_id', $filtros['apoiadores']);
        }

        if (!empty($filtros['periodo_inicio'])) {
            $query->where('created_at', '>=', $filtros['periodo_inicio']);
        }

        if (!empty($filtros['periodo_fim'])) {
            $query->where('created_at', '<=', $filtros['periodo_fim']);
        }

        $impedimentos = $query->get();

        return $impedimentos->map(function($impedimento) {
            return [
                'id' => $impedimento->id,
                'fonte' => 'impedimentos',
                'tipo' => 'impedimento',
                'titulo' => $impedimento->titulo,
                'descricao' => $impedimento->descricao,
                'status' => $impedimento->status,
                'fase' => 'n/a',
                'bairro' => $impedimento->bairro,
                'responsavel' => $impedimento->responsavel,
                'apoiador' => $impedimento->apoiador ? $impedimento->apoiador->nome : null,
                'tags' => $impedimento->tags ?? [],
                'created_at' => $impedimento->created_at->format('d/m/Y H:i'),
                'updated_at' => $impedimento->updated_at->format('d/m/Y H:i'),
                'duracao_dias' => $impedimento->created_at->diffInDays(now()),
                'progresso' => 100,
                'anexos_count' => 0,
                'comentarios_count' => 0,
                'is_urgente' => false,
                'status_label' => ucfirst($impedimento->status),
                'fase_label' => 'N/A',
                'subtipo_label' => 'Impedimento'
            ];
        })->toArray();
    }

    /**
     * Gera dados de obras
     */
    private function gerarDadosObras(array $filtros): array
    {
        $query = Obra::with(['apoiador']);

        if (!empty($filtros['status'])) {
            $query->whereIn('status', $filtros['status']);
        }

        if (!empty($filtros['bairros'])) {
            $query->whereIn('bairro', $filtros['bairros']);
        }

        if (!empty($filtros['apoiadores'])) {
            $query->whereIn('apoiador_id', $filtros['apoiadores']);
        }

        if (!empty($filtros['periodo_inicio'])) {
            $query->where('created_at', '>=', $filtros['periodo_inicio']);
        }

        if (!empty($filtros['periodo_fim'])) {
            $query->where('created_at', '<=', $filtros['periodo_fim']);
        }

        $obras = $query->get();

        return $obras->map(function($obra) {
            return [
                'id' => $obra->id,
                'fonte' => 'obras',
                'tipo' => 'obra',
                'titulo' => $obra->titulo,
                'descricao' => $obra->descricao,
                'status' => $obra->status,
                'fase' => 'n/a',
                'bairro' => $obra->bairro,
                'responsavel' => $obra->responsavel,
                'apoiador' => $obra->apoiador ? $obra->apoiador->nome : null,
                'tags' => $obra->tags ?? [],
                'created_at' => $obra->created_at->format('d/m/Y H:i'),
                'updated_at' => $obra->updated_at->format('d/m/Y H:i'),
                'duracao_dias' => $obra->created_at->diffInDays(now()),
                'progresso' => 100,
                'anexos_count' => 0,
                'comentarios_count' => 0,
                'is_urgente' => false,
                'status_label' => ucfirst($obra->status),
                'fase_label' => 'N/A',
                'subtipo_label' => 'Obra'
            ];
        })->toArray();
    }

    /**
     * Gera dados de entregas (processos do tipo entrega)
     */
    private function gerarDadosEntregas(array $filtros): array
    {
        $query = Processo::where('subtipo', 'entrega')->with(['apoiador', 'user']);

        if (!empty($filtros['status'])) {
            $query->whereIn('status', $filtros['status']);
        }

        if (!empty($filtros['fases'])) {
            $query->whereIn('fase', $filtros['fases']);
        }

        if (!empty($filtros['bairros'])) {
            $query->whereIn('bairro', $filtros['bairros']);
        }

        if (!empty($filtros['apoiadores'])) {
            $query->whereIn('apoiador_id', $filtros['apoiadores']);
        }

        if (!empty($filtros['periodo_inicio'])) {
            $query->where('created_at', '>=', $filtros['periodo_inicio']);
        }

        if (!empty($filtros['periodo_fim'])) {
            $query->where('created_at', '<=', $filtros['periodo_fim']);
        }

        $entregas = $query->get();

        return $entregas->map(function($entrega) {
            return [
                'id' => $entrega->id,
                'fonte' => 'entregas',
                'tipo' => 'entrega',
                'titulo' => $entrega->titulo,
                'descricao' => $entrega->descricao,
                'status' => $entrega->status,
                'fase' => $entrega->fase,
                'bairro' => $entrega->bairro,
                'responsavel' => $entrega->responsavel,
                'apoiador' => $entrega->apoiador ? $entrega->apoiador->nome : null,
                'tags' => $entrega->tags,
                'created_at' => $entrega->created_at->format('d/m/Y H:i'),
                'updated_at' => $entrega->updated_at->format('d/m/Y H:i'),
                'duracao_dias' => $entrega->getDuracaoDias(),
                'progresso' => $entrega->getProgressoPercentual(),
                'anexos_count' => $entrega->anexos_count,
                'comentarios_count' => $entrega->comentarios_count,
                'is_urgente' => $entrega->isUrgente(),
                'status_label' => $entrega->getStatusLabel(),
                'fase_label' => $entrega->getFaseLabel(),
                'subtipo_label' => 'Entrega'
            ];
        })->toArray();
    }

    /**
     * Gera dados de solicitações (processos do tipo solicitacao)
     */
    private function gerarDadosSolicitacoes(array $filtros): array
    {
        $query = Processo::where('subtipo', 'solicitacao')->with(['apoiador', 'user']);

        if (!empty($filtros['status'])) {
            $query->whereIn('status', $filtros['status']);
        }

        if (!empty($filtros['fases'])) {
            $query->whereIn('fase', $filtros['fases']);
        }

        if (!empty($filtros['bairros'])) {
            $query->whereIn('bairro', $filtros['bairros']);
        }

        if (!empty($filtros['apoiadores'])) {
            $query->whereIn('apoiador_id', $filtros['apoiadores']);
        }

        if (!empty($filtros['periodo_inicio'])) {
            $query->where('created_at', '>=', $filtros['periodo_inicio']);
        }

        if (!empty($filtros['periodo_fim'])) {
            $query->where('created_at', '<=', $filtros['periodo_fim']);
        }

        $solicitacoes = $query->get();

        return $solicitacoes->map(function($solicitacao) {
            return [
                'id' => $solicitacao->id,
                'fonte' => 'solicitacoes',
                'tipo' => 'solicitacao',
                'titulo' => $solicitacao->titulo,
                'descricao' => $solicitacao->descricao,
                'status' => $solicitacao->status,
                'fase' => $solicitacao->fase,
                'bairro' => $solicitacao->bairro,
                'responsavel' => $solicitacao->responsavel,
                'apoiador' => $solicitacao->apoiador ? $solicitacao->apoiador->nome : null,
                'tags' => $solicitacao->tags,
                'created_at' => $solicitacao->created_at->format('d/m/Y H:i'),
                'updated_at' => $solicitacao->updated_at->format('d/m/Y H:i'),
                'duracao_dias' => $solicitacao->getDuracaoDias(),
                'progresso' => $solicitacao->getProgressoPercentual(),
                'anexos_count' => $solicitacao->anexos_count,
                'comentarios_count' => $solicitacao->comentarios_count,
                'is_urgente' => $solicitacao->isUrgente(),
                'status_label' => $solicitacao->getStatusLabel(),
                'fase_label' => $solicitacao->getFaseLabel(),
                'subtipo_label' => 'Solicitação'
            ];
        })->toArray();
    }

    /**
     * Aplica filtros adicionais aos dados
     */
    private function aplicarFiltros(array $dados, array $filtros): array
    {
        $dados = collect($dados);

        // Filtro por busca geral
        if (!empty($filtros['busca'])) {
            $busca = $filtros['busca'];
            $dados = $dados->filter(function($item) use ($busca) {
                return stripos($item['titulo'], $busca) !== false ||
                       stripos($item['descricao'], $busca) !== false ||
                       stripos($item['bairro'], $busca) !== false ||
                       stripos($item['responsavel'], $busca) !== false;
            });
        }

        // Filtro por status
        if (!empty($filtros['status'])) {
            $dados = $dados->whereIn('status', $filtros['status']);
        }

        // Filtro por fase
        if (!empty($filtros['fases'])) {
            $dados = $dados->whereIn('fase', $filtros['fases']);
        }

        // Filtro por bairro
        if (!empty($filtros['bairros'])) {
            $dados = $dados->whereIn('bairro', $filtros['bairros']);
        }

        return $dados->values()->toArray();
    }
} 