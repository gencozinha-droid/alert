<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarefa extends Model
{
    use HasFactory;

    protected $table = 'tarefas';

    protected $fillable = [
        'titulo',
        'descricao',
        'status',
        'prioridade',
        'coluna_id',
        'responsavel_id',
        'criado_por',
        'data_limite',
        'data_conclusao',
        'ordem',
        'etiquetas',
        'anexos',
        'observacoes',
        'tipo'
    ];

    protected $casts = [
        'data_limite' => 'date',
        'data_conclusao' => 'date',
        'etiquetas' => 'array',
        'anexos' => 'array'
    ];

    // Relacionamentos
    public function coluna()
    {
        return $this->belongsTo(Coluna::class);
    }

    public function responsavel()
    {
        return $this->belongsTo(Apoiador::class, 'responsavel_id');
    }

    public function criadoPor()
    {
        return $this->belongsTo(Apoiador::class, 'criado_por');
    }

    // Accessors para labels
    public function getStatusLabelAttribute()
    {
        $status = [
            'a_fazer' => 'A Fazer',
            'em_andamento' => 'Em Andamento',
            'revisao' => 'Em Revisão',
            'concluida' => 'Concluída'
        ];

        return $status[$this->status] ?? $this->status;
    }

    public function getPrioridadeLabelAttribute()
    {
        $prioridades = [
            'baixa' => 'Baixa',
            'media' => 'Média',
            'alta' => 'Alta',
            'urgente' => 'Urgente'
        ];

        return $prioridades[$this->prioridade] ?? $this->prioridade;
    }

    // Accessors para cores
    public function getStatusColorAttribute()
    {
        $cores = [
            'a_fazer' => 'secondary',
            'em_andamento' => 'primary',
            'revisao' => 'warning',
            'concluida' => 'success'
        ];

        return $cores[$this->status] ?? 'secondary';
    }

    public function getPrioridadeColorAttribute()
    {
        $cores = [
            'baixa' => 'success',
            'media' => 'info',
            'alta' => 'warning',
            'urgente' => 'danger'
        ];

        return $cores[$this->prioridade] ?? 'info';
    }

    // Accessors para ícones
    public function getStatusIconAttribute()
    {
        $icones = [
            'a_fazer' => 'fas fa-clock',
            'em_andamento' => 'fas fa-play-circle',
            'revisao' => 'fas fa-eye',
            'concluida' => 'fas fa-check-circle'
        ];

        return $icones[$this->status] ?? 'fas fa-question-circle';
    }

    public function getPrioridadeIconAttribute()
    {
        $icones = [
            'baixa' => 'fas fa-arrow-down',
            'media' => 'fas fa-minus',
            'alta' => 'fas fa-arrow-up',
            'urgente' => 'fas fa-exclamation-triangle'
        ];

        return $icones[$this->prioridade] ?? 'fas fa-minus';
    }

    // Métodos auxiliares
    public function getDiasAtrasoAttribute()
    {
        if (!$this->data_limite || $this->status === 'concluida') {
            return 0;
        }
        
        $dias = now()->diffInDays($this->data_limite, false);
        return $dias < 0 ? abs($dias) : 0;
    }

    public function getDiasRestantesAttribute()
    {
        if (!$this->data_limite || $this->status === 'concluida') {
            return null;
        }
        
        $dias = now()->diffInDays($this->data_limite, false);
        return $dias > 0 ? $dias : 0;
    }

    public function getFormattedDataLimiteAttribute()
    {
        return $this->data_limite ? $this->data_limite->format('d/m/Y') : null;
    }

    public function getFormattedDataConclusaoAttribute()
    {
        return $this->data_conclusao ? $this->data_conclusao->format('d/m/Y') : null;
    }

    public function getIsAtrasadaAttribute()
    {
        return $this->dias_atraso > 0;
    }

    public function getIsUrgenteAttribute()
    {
        return $this->prioridade === 'urgente' || $this->dias_atraso > 0;
    }

    // Scopes para consultas
    public function scopePorStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePorPrioridade($query, $prioridade)
    {
        return $query->where('prioridade', $prioridade);
    }

    public function scopePorColuna($query, $colunaId)
    {
        return $query->where('coluna_id', $colunaId);
    }

    public function scopePorResponsavel($query, $responsavelId)
    {
        return $query->where('responsavel_id', $responsavelId);
    }

    public function scopeAtrasadas($query)
    {
        return $query->where('data_limite', '<', now())
                    ->where('status', '!=', 'concluida');
    }

    public function scopeUrgentes($query)
    {
        return $query->where('prioridade', 'urgente')
                    ->orWhere('prioridade', 'alta');
    }

    public function scopePorDataLimite($query, $data)
    {
        return $query->where('data_limite', $data);
    }

    // Accessors para tipos
    public function getTipoLabelAttribute()
    {
        return match($this->tipo) {
            'tarefa_interna' => 'Tarefa Interna',
            'demanda_apoiador' => 'Demanda de Apoiador',
            'obra' => 'Obra',
            'outro' => 'Outro',
            default => 'Tarefa'
        };
    }

    public function getTipoColorAttribute()
    {
        return match($this->tipo) {
            'tarefa_interna' => 'primary',
            'demanda_apoiador' => 'info',
            'obra' => 'warning',
            'outro' => 'secondary',
            default => 'primary'
        };
    }

    public function getTipoIconAttribute()
    {
        return match($this->tipo) {
            'tarefa_interna' => 'fas fa-tasks',
            'demanda_apoiador' => 'fas fa-handshake',
            'obra' => 'fas fa-hammer',
            'outro' => 'fas fa-ellipsis-h',
            default => 'fas fa-tasks'
        };
    }
}
