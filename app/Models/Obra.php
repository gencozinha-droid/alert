<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obra extends Model
{
    use HasFactory;

    protected $table = 'obras';

    protected $fillable = [
        'titulo',
        'apoiador_id',
        'categoria',
        'descricao',
        'status',
        'data_inicio',
        'data_prevista_conclusao',
        'data_conclusao',
        'orcamento',
        'percentual_conclusao',
        'local',
        'observacoes'
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_prevista_conclusao' => 'date',
        'data_conclusao' => 'date',
        'orcamento' => 'decimal:2',
        'percentual_conclusao' => 'decimal:2'
    ];

    // Relacionamentos
    public function apoiador()
    {
        return $this->belongsTo(Apoiador::class);
    }

    // Métodos auxiliares
    public function getCategoriaLabelAttribute()
    {
        $categorias = [
            'infraestrutura' => 'Infraestrutura',
            'saude' => 'Saúde',
            'educacao' => 'Educação',
            'transporte' => 'Transporte',
            'seguranca' => 'Segurança',
            'outros' => 'Outros'
        ];

        return $categorias[$this->categoria] ?? $this->categoria;
    }

    public function getStatusLabelAttribute()
    {
        $status = [
            'prevista' => 'Prevista',
            'em_andamento' => 'Em Andamento',
            'pausada' => 'Pausada',
            'concluida' => 'Concluída'
        ];

        return $status[$this->status] ?? $this->status;
    }

    public function getCategoriaColorAttribute()
    {
        $cores = [
            'infraestrutura' => 'primary',
            'saude' => 'success',
            'educacao' => 'info',
            'transporte' => 'warning',
            'seguranca' => 'danger',
            'outros' => 'secondary'
        ];

        return $cores[$this->categoria] ?? 'secondary';
    }

    public function getStatusColorAttribute()
    {
        $cores = [
            'prevista' => 'secondary',
            'em_andamento' => 'primary',
            'pausada' => 'warning',
            'concluida' => 'success'
        ];

        return $cores[$this->status] ?? 'secondary';
    }

    public function getCategoriaIconAttribute()
    {
        $icones = [
            'infraestrutura' => 'fas fa-road',
            'saude' => 'fas fa-heartbeat',
            'educacao' => 'fas fa-graduation-cap',
            'transporte' => 'fas fa-bus',
            'seguranca' => 'fas fa-shield-alt',
            'outros' => 'fas fa-tools'
        ];

        return $icones[$this->categoria] ?? 'fas fa-tools';
    }

    public function getStatusIconAttribute()
    {
        $icones = [
            'prevista' => 'fas fa-calendar',
            'em_andamento' => 'fas fa-play-circle',
            'pausada' => 'fas fa-pause-circle',
            'concluida' => 'fas fa-check-circle'
        ];

        return $icones[$this->status] ?? 'fas fa-question-circle';
    }

    public function getDiasAtrasoAttribute()
    {
        if (!$this->data_prevista_conclusao || $this->status === 'concluida') {
            return 0;
        }
        
        $dias = now()->diffInDays($this->data_prevista_conclusao, false);
        return $dias < 0 ? abs($dias) : 0;
    }

    public function getDiasRestantesAttribute()
    {
        if (!$this->data_prevista_conclusao || $this->status === 'concluida') {
            return null;
        }
        
        $dias = now()->diffInDays($this->data_prevista_conclusao, false);
        return $dias > 0 ? $dias : 0;
    }

    public function getProgressoColorAttribute()
    {
        if ($this->percentual_conclusao >= 80) {
            return 'success';
        } elseif ($this->percentual_conclusao >= 50) {
            return 'warning';
        } else {
            return 'danger';
        }
    }

    public function getFormattedOrcamentoAttribute()
    {
        if (!$this->orcamento) {
            return 'Não informado';
        }
        
        return 'R$ ' . number_format($this->orcamento, 2, ',', '.');
    }

    public function getFormattedDataInicioAttribute()
    {
        return $this->data_inicio->format('d/m/Y');
    }

    public function getFormattedDataPrevistaAttribute()
    {
        return $this->data_prevista_conclusao ? $this->data_prevista_conclusao->format('d/m/Y') : null;
    }

    public function getFormattedDataConclusaoAttribute()
    {
        return $this->data_conclusao ? $this->data_conclusao->format('d/m/Y') : null;
    }

    public function getFormattedPercentualAttribute()
    {
        return number_format($this->percentual_conclusao, 1) . '%';
    }

    public function getDiasDuracaoAttribute()
    {
        if ($this->data_conclusao) {
            return $this->data_inicio->diffInDays($this->data_conclusao);
        }
        
        return $this->data_inicio->diffInDays(now());
    }

    public function getValorExecutadoAttribute()
    {
        if (!$this->orcamento) {
            return 0;
        }
        
        return ($this->orcamento * $this->percentual_conclusao) / 100;
    }

    public function getFormattedValorExecutadoAttribute()
    {
        return 'R$ ' . number_format($this->valor_executado, 2, ',', '.');
    }

    public function getValorRestanteAttribute()
    {
        if (!$this->orcamento) {
            return 0;
        }
        
        return $this->orcamento - $this->valor_executado;
    }

    public function getFormattedValorRestanteAttribute()
    {
        return 'R$ ' . number_format($this->valor_restante, 2, ',', '.');
    }

    // Scopes para consultas
    public function scopeEmAndamento($query)
    {
        return $query->where('status', 'em_andamento');
    }

    public function scopePausadas($query)
    {
        return $query->where('status', 'pausada');
    }

    public function scopeConcluidas($query)
    {
        return $query->where('status', 'concluida');
    }

    public function scopePrevistas($query)
    {
        return $query->where('status', 'prevista');
    }

    public function scopePorCategoria($query, $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    public function scopeAtrasadas($query)
    {
        return $query->where('data_prevista_conclusao', '<', now())
                    ->where('status', '!=', 'concluida');
    }

    public function scopePorOrcamento($query, $min, $max = null)
    {
        $query->where('orcamento', '>=', $min);
        
        if ($max) {
            $query->where('orcamento', '<=', $max);
        }
        
        return $query;
    }

    public function scopePorProgresso($query, $min, $max = null)
    {
        $query->where('percentual_conclusao', '>=', $min);
        
        if ($max) {
            $query->where('percentual_conclusao', '<=', $max);
        }
        
        return $query;
    }
} 