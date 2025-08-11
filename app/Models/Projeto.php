<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Projeto extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo',
        'titulo',
        'descricao',
        'bairro',
        'endereco',
        'latitude',
        'longitude',
        'status',
        'responsavel',
        'anexos',
        'tags',
        'data_inicio',
        'data_fim',
        'data_agendamento',
        'orcamento',
        'percentual_conclusao',
        'pontuacao',
        'apoiador_id',
        'user_id',
    ];

    protected $casts = [
        'anexos' => 'array',
        'tags' => 'array',
        'data_inicio' => 'date',
        'data_fim' => 'date',
        'data_agendamento' => 'date',
        'orcamento' => 'decimal:2',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    // Relacionamentos
    public function apoiador(): BelongsTo
    {
        return $this->belongsTo(Apoiador::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Métodos auxiliares para tipos
    public function getTipoLabel(): string
    {
        return match($this->tipo) {
            'obra' => 'Obra',
            'impedimento' => 'Impedimento',
            'reclamacao' => 'Reclamação',
            'solicitacao' => 'Solicitação',
            'entrega' => 'Entrega',
            default => 'Projeto'
        };
    }

    public function getTipoIcon(): string
    {
        return match($this->tipo) {
            'obra' => 'fas fa-hard-hat',
            'impedimento' => 'fas fa-ban',
            'reclamacao' => 'fas fa-exclamation-triangle',
            'solicitacao' => 'fas fa-file-alt',
            'entrega' => 'fas fa-check-circle',
            default => 'fas fa-project-diagram'
        };
    }

    public function getTipoColor(): string
    {
        return match($this->tipo) {
            'obra' => 'info',
            'impedimento' => 'warning',
            'reclamacao' => 'danger',
            'solicitacao' => 'primary',
            'entrega' => 'success',
            default => 'secondary'
        };
    }

    // Métodos auxiliares para status
    public function getStatusLabel(): string
    {
        return match($this->status) {
            'pendente' => 'Pendente',
            'em_analise' => 'Em Análise',
            'aprovado' => 'Aprovado',
            'recusado' => 'Recusado',
            'em_andamento' => 'Em Andamento',
            'resolvido' => 'Resolvido',
            'cancelado' => 'Cancelado',
            default => 'Pendente'
        };
    }

    public function getStatusColor(): string
    {
        return match($this->status) {
            'pendente' => 'secondary',
            'em_analise' => 'info',
            'aprovado' => 'success',
            'recusado' => 'danger',
            'em_andamento' => 'warning',
            'resolvido' => 'success',
            'cancelado' => 'danger',
            default => 'secondary'
        };
    }

    public function getStatusIcon(): string
    {
        return match($this->status) {
            'pendente' => 'fas fa-clock',
            'em_analise' => 'fas fa-search',
            'aprovado' => 'fas fa-check',
            'recusado' => 'fas fa-times',
            'em_andamento' => 'fas fa-play',
            'resolvido' => 'fas fa-check-circle',
            'cancelado' => 'fas fa-ban',
            default => 'fas fa-clock'
        };
    }

    // Métodos de negócio
    public function isUrgente(): bool
    {
        return in_array($this->status, ['pendente', 'em_analise']) && 
               $this->created_at->diffInDays(now()) > 7;
    }

    public function isConcluido(): bool
    {
        return in_array($this->status, ['resolvido', 'cancelado']);
    }

    public function isEmAndamento(): bool
    {
        return in_array($this->status, ['aprovado', 'em_andamento']);
    }

    public function getDuracaoDias(): int
    {
        if (!$this->data_inicio) return 0;
        
        $dataFim = $this->data_fim ?? now();
        return $this->data_inicio->diffInDays($dataFim);
    }

    public function getProgressoPercentual(): int
    {
        if ($this->isConcluido()) return 100;
        if ($this->isEmAndamento()) return $this->percentual_conclusao;
        return 0;
    }

    // Scopes para filtros
    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopePorStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePorBairro($query, $bairro)
    {
        return $query->where('bairro', $bairro);
    }

    public function scopeUrgentes($query)
    {
        return $query->whereIn('status', ['pendente', 'em_analise'])
                    ->where('created_at', '<', now()->subDays(7));
    }

    public function scopeEmAndamento($query)
    {
        return $query->whereIn('status', ['aprovado', 'em_andamento']);
    }

    public function scopeConcluidos($query)
    {
        return $query->whereIn('status', ['resolvido', 'cancelado']);
    }

    // Acessors
    public function getFormattedOrcamentoAttribute(): string
    {
        if (!$this->orcamento) return 'N/A';
        return 'R$ ' . number_format($this->orcamento, 2, ',', '.');
    }

    public function getFormattedDataInicioAttribute(): string
    {
        return $this->data_inicio ? $this->data_inicio->format('d/m/Y') : 'N/A';
    }

    public function getFormattedDataFimAttribute(): string
    {
        return $this->data_fim ? $this->data_fim->format('d/m/Y') : 'N/A';
    }

    public function getFormattedDataAgendamentoAttribute(): string
    {
        return $this->data_agendamento ? $this->data_agendamento->format('d/m/Y') : 'N/A';
    }

    public function getTagsStringAttribute(): string
    {
        if (!$this->tags) return '';
        return implode(', ', $this->tags);
    }

    public function getAnexosCountAttribute(): int
    {
        if (!$this->anexos) return 0;
        return count($this->anexos);
    }
} 