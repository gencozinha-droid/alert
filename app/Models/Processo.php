<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Processo extends Model
{
    use HasFactory;

    protected $fillable = [
        'subtipo',
        'titulo',
        'descricao',
        'bairro',
        'status',
        'prioridade',
        'fase',
        'tags',
        'responsavel',
        'anexos',
        'latitude',
        'longitude',
        'comentarios',
        'historico_fases',
        'apoiador_id',
        'user_id',
    ];

    protected $casts = [
        'tags' => 'array',
        'anexos' => 'array',
        'comentarios' => 'array',
        'historico_fases' => 'array',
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

    // Métodos auxiliares para subtipos
    public function getSubtipoLabel(): string
    {
        return match($this->subtipo) {
            'obra' => 'Obra',
            'impedimento' => 'Impedimento',
            'reclamacao' => 'Reclamação',
            'solicitacao' => 'Solicitação',
            'entrega' => 'Entrega',
            default => 'Processo'
        };
    }

    public function getSubtipoIcon(): string
    {
        return match($this->subtipo) {
            'obra' => 'fas fa-hard-hat',
            'impedimento' => 'fas fa-ban',
            'reclamacao' => 'fas fa-exclamation-triangle',
            'solicitacao' => 'fas fa-file-alt',
            'entrega' => 'fas fa-check-circle',
            default => 'fas fa-project-diagram'
        };
    }

    public function getSubtipoColor(): string
    {
        return match($this->subtipo) {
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
            'em_andamento' => 'Em Andamento',
            'concluido' => 'Concluído',
            'recusado' => 'Recusado',
            'cancelado' => 'Cancelado',
            default => 'Pendente'
        };
    }

    // Métodos auxiliares para prioridade
    public function getPrioridadeLabel(): string
    {
        return match($this->prioridade) {
            'baixa' => 'Baixa',
            'media' => 'Média',
            'alta' => 'Alta',
            'urgente' => 'Urgente',
            default => 'Média'
        };
    }

    public function getPrioridadeColor(): string
    {
        return match($this->prioridade) {
            'baixa' => 'success',
            'media' => 'info',
            'alta' => 'warning',
            'urgente' => 'danger',
            default => 'info'
        };
    }

    public function getPrioridadeIcon(): string
    {
        return match($this->prioridade) {
            'baixa' => 'fas fa-arrow-down',
            'media' => 'fas fa-minus',
            'alta' => 'fas fa-arrow-up',
            'urgente' => 'fas fa-exclamation-triangle',
            default => 'fas fa-minus'
        };
    }

    public function getStatusColor(): string
    {
        return match($this->status) {
            'pendente' => 'secondary',
            'em_andamento' => 'warning',
            'concluido' => 'success',
            'recusado' => 'danger',
            'cancelado' => 'danger',
            default => 'secondary'
        };
    }

    public function getStatusIcon(): string
    {
        return match($this->status) {
            'pendente' => 'fas fa-clock',
            'em_andamento' => 'fas fa-play',
            'concluido' => 'fas fa-check-circle',
            'recusado' => 'fas fa-times',
            'cancelado' => 'fas fa-ban',
            default => 'fas fa-clock'
        };
    }

    // Métodos auxiliares para fases
    public function getFaseLabel(): string
    {
        return match($this->fase) {
            'proposto' => 'Proposto',
            'analisado' => 'Analisado',
            'aprovado' => 'Aprovado',
            'em_execucao' => 'Em Execução',
            'finalizado' => 'Finalizado',
            default => 'Proposto'
        };
    }

    public function getFaseColor(): string
    {
        return match($this->fase) {
            'proposto' => 'secondary',
            'analisado' => 'info',
            'aprovado' => 'success',
            'em_execucao' => 'warning',
            'finalizado' => 'success',
            default => 'secondary'
        };
    }

    public function getFaseIcon(): string
    {
        return match($this->fase) {
            'proposto' => 'fas fa-lightbulb',
            'analisado' => 'fas fa-search',
            'aprovado' => 'fas fa-check',
            'em_execucao' => 'fas fa-cogs',
            'finalizado' => 'fas fa-flag-checkered',
            default => 'fas fa-lightbulb'
        };
    }

    // Métodos de negócio
    public function isUrgente(): bool
    {
        return in_array($this->status, ['pendente']) && 
               $this->created_at->diffInDays(now()) > 7;
    }

    public function isConcluido(): bool
    {
        return in_array($this->status, ['concluido', 'cancelado']);
    }

    public function isEmAndamento(): bool
    {
        return in_array($this->status, ['em_andamento']);
    }

    public function getDuracaoDias(): int
    {
        return $this->created_at->diffInDays(now());
    }

    public function getProgressoPercentual(): int
    {
        return match($this->fase) {
            'proposto' => 20,
            'analisado' => 40,
            'aprovado' => 60,
            'em_execucao' => 80,
            'finalizado' => 100,
            default => 0
        };
    }

    // Métodos para comentários e histórico
    public function addComentario(string $comentario, string $autor = null): void
    {
        $comentarios = $this->comentarios ?? [];
        $comentarios[] = [
            'texto' => $comentario,
            'autor' => $autor ?? auth()->user()->name,
            'data' => now()->toISOString(),
        ];
        $this->update(['comentarios' => $comentarios]);
    }

    public function addHistoricoFase(string $faseAnterior, string $novaFase, string $comentario = null): void
    {
        $historico = $this->historico_fases ?? [];
        $historico[] = [
            'fase_anterior' => $faseAnterior,
            'nova_fase' => $novaFase,
            'comentario' => $comentario,
            'usuario' => auth()->user()->name,
            'data' => now()->toISOString(),
        ];
        $this->update(['historico_fases' => $historico]);
    }

    // Scopes para filtros
    public function scopePorSubtipo($query, $subtipo)
    {
        return $query->where('subtipo', $subtipo);
    }

    public function scopePorStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePorFase($query, $fase)
    {
        return $query->where('fase', $fase);
    }

    public function scopePorBairro($query, $bairro)
    {
        return $query->where('bairro', $bairro);
    }

    public function scopeUrgentes($query)
    {
        return $query->where('status', 'pendente')
                    ->where('created_at', '<', now()->subDays(7));
    }

    public function scopeEmAndamento($query)
    {
        return $query->where('status', 'em_andamento');
    }

    public function scopeConcluidos($query)
    {
        return $query->whereIn('status', ['concluido', 'cancelado']);
    }

    // Acessors
    public function getFormattedCreatedAtAttribute(): string
    {
        return $this->created_at->format('d/m/Y H:i');
    }

    public function getFormattedUpdatedAtAttribute(): string
    {
        return $this->updated_at->format('d/m/Y H:i');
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

    public function getComentariosCountAttribute(): int
    {
        if (!$this->comentarios) return 0;
        return count($this->comentarios);
    }

    // Métodos para próximas fases
    public function getProximaFase(): ?string
    {
        return match($this->fase) {
            'proposto' => 'analisado',
            'analisado' => 'aprovado',
            'aprovado' => 'em_execucao',
            'em_execucao' => 'finalizado',
            'finalizado' => null,
            default => null
        };
    }

    public function podeAvancarFase(): bool
    {
        return $this->getProximaFase() !== null;
    }

    public function avancarFase(string $comentario = null): bool
    {
        $proximaFase = $this->getProximaFase();
        if (!$proximaFase) return false;

        $faseAnterior = $this->fase;
        $this->update(['fase' => $proximaFase]);
        $this->addHistoricoFase($faseAnterior, $proximaFase, $comentario);
        
        return true;
    }
}
