<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Solicitacao extends Model
{
    use HasFactory;

    protected $table = 'solicitacoes';

    protected $fillable = [
        'apoiador_id',
        'user_id',
        'tipo',
        'titulo',
        'descricao',
        'prioridade',
        'data_limite',
        'status',
        'observacoes',
        'data_conclusao',
    ];

    protected $casts = [
        'data_limite' => 'date',
        'data_conclusao' => 'date',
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

    // Scopes
    public function scopePorStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopePorPrioridade($query, $prioridade)
    {
        return $query->where('prioridade', $prioridade);
    }

    public function scopePendentes($query)
    {
        return $query->where('status', 'pendente');
    }

    public function scopeEmAndamento($query)
    {
        return $query->where('status', 'em_andamento');
    }

    public function scopeConcluidas($query)
    {
        return $query->where('status', 'concluida');
    }

    public function scopeCanceladas($query)
    {
        return $query->where('status', 'cancelada');
    }

    public function scopeUrgentes($query)
    {
        return $query->where('prioridade', 'urgente');
    }

    public function scopeComLimite($query)
    {
        return $query->whereNotNull('data_limite');
    }

    public function scopeVencidas($query)
    {
        return $query->where('data_limite', '<', now())
                    ->where('status', '!=', 'concluida');
    }

    // Accessors
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'pendente' => 'warning',
            'em_andamento' => 'info',
            'concluida' => 'success',
            'cancelada' => 'danger',
            default => 'secondary'
        };
    }

    public function getStatusTextAttribute()
    {
        return match($this->status) {
            'pendente' => 'Pendente',
            'em_andamento' => 'Em Andamento',
            'concluida' => 'Concluída',
            'cancelada' => 'Cancelada',
            default => 'Não definido'
        };
    }

    public function getPrioridadeColorAttribute()
    {
        return match($this->prioridade) {
            'baixa' => 'success',
            'media' => 'info',
            'alta' => 'warning',
            'urgente' => 'danger',
            default => 'secondary'
        };
    }

    public function getPrioridadeTextAttribute()
    {
        return match($this->prioridade) {
            'baixa' => 'Baixa',
            'media' => 'Média',
            'alta' => 'Alta',
            'urgente' => 'Urgente',
            default => 'Não definida'
        };
    }

    public function getTipoTextAttribute()
    {
        return match($this->tipo) {
            'documento' => 'Documento',
            'informacao' => 'Informação',
            'ajuda' => 'Ajuda',
            'orientacao' => 'Orientação',
            'outro' => 'Outro',
            default => 'Não definido'
        };
    }

    public function getDiasRestantesAttribute()
    {
        if (!$this->data_limite) {
            return null;
        }

        $dias = now()->diffInDays($this->data_limite, false);
        
        if ($dias < 0) {
            return 'Vencida há ' . abs($dias) . ' dias';
        } elseif ($dias == 0) {
            return 'Vence hoje';
        } else {
            return $dias . ' dias restantes';
        }
    }

    public function getDiasRestantesColorAttribute()
    {
        if (!$this->data_limite) {
            return 'secondary';
        }

        $dias = now()->diffInDays($this->data_limite, false);
        
        if ($dias < 0) {
            return 'danger';
        } elseif ($dias <= 3) {
            return 'warning';
        } else {
            return 'success';
        }
    }

    public function getIsVencidaAttribute()
    {
        return $this->data_limite && now()->isAfter($this->data_limite) && $this->status !== 'concluida';
    }

    public function getIsUrgenteAttribute()
    {
        return $this->prioridade === 'urgente' || $this->is_vencida;
    }
} 