<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Impedimento extends Model
{
    use HasFactory;

    protected $table = 'impedimentos';

    protected $fillable = [
        'titulo',
        'apoiador_id',
        'tipo',
        'descricao',
        'prioridade',
        'status',
        'data_inicio',
        'data_prevista_resolucao',
        'data_resolucao',
        'impacto',
        'observacoes'
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_prevista_resolucao' => 'date',
        'data_resolucao' => 'date'
    ];

    // Relacionamentos
    public function apoiador()
    {
        return $this->belongsTo(Apoiador::class);
    }

    // Métodos auxiliares
    public function getTipoLabelAttribute()
    {
        $tipos = [
            'infraestrutura' => 'Infraestrutura',
            'licenciamento' => 'Licenciamento',
            'recursos' => 'Recursos',
            'outros' => 'Outros'
        ];

        return $tipos[$this->tipo] ?? $this->tipo;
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

    public function getStatusLabelAttribute()
    {
        $status = [
            'ativo' => 'Ativo',
            'pendente' => 'Pendente',
            'resolvido' => 'Resolvido'
        ];

        return $status[$this->status] ?? $this->status;
    }

    public function getImpactoLabelAttribute()
    {
        $impactos = [
            'baixo' => 'Baixo',
            'medio' => 'Médio',
            'alto' => 'Alto',
            'muito_alto' => 'Muito Alto'
        ];

        return $impactos[$this->impacto] ?? $this->impacto;
    }

    public function getImpactoNumericoAttribute()
    {
        $impactos = [
            'baixo' => 1,
            'medio' => 2,
            'alto' => 3,
            'muito_alto' => 4
        ];

        return $impactos[$this->impacto] ?? 1;
    }

    public function getTipoColorAttribute()
    {
        $cores = [
            'infraestrutura' => 'primary',
            'licenciamento' => 'warning',
            'recursos' => 'info',
            'outros' => 'secondary'
        ];

        return $cores[$this->tipo] ?? 'secondary';
    }

    public function getPrioridadeColorAttribute()
    {
        $cores = [
            'baixa' => 'success',
            'media' => 'warning',
            'alta' => 'danger',
            'urgente' => 'dark'
        ];

        return $cores[$this->prioridade] ?? 'secondary';
    }

    public function getStatusColorAttribute()
    {
        $cores = [
            'ativo' => 'danger',
            'pendente' => 'warning',
            'resolvido' => 'success'
        ];

        return $cores[$this->status] ?? 'secondary';
    }

    public function getImpactoColorAttribute()
    {
        $cores = [
            'baixo' => 'success',
            'medio' => 'warning',
            'alto' => 'danger',
            'muito_alto' => 'dark'
        ];

        return $cores[$this->impacto] ?? 'secondary';
    }

    public function getDiasAbertoAttribute()
    {
        if ($this->data_resolucao) {
            return $this->data_inicio->diffInDays($this->data_resolucao);
        }
        
        return $this->data_inicio->diffInDays(now());
    }

    public function getDiasRestantesAttribute()
    {
        if (!$this->data_prevista_resolucao || $this->status === 'resolvido') {
            return null;
        }
        
        $dias = now()->diffInDays($this->data_prevista_resolucao, false);
        return $dias > 0 ? $dias : 0;
    }

    public function getFormattedDataInicioAttribute()
    {
        return $this->data_inicio->format('d/m/Y');
    }

    public function getFormattedDataPrevistaAttribute()
    {
        return $this->data_prevista_resolucao ? $this->data_prevista_resolucao->format('d/m/Y') : null;
    }

    public function getFormattedDataResolucaoAttribute()
    {
        return $this->data_resolucao ? $this->data_resolucao->format('d/m/Y') : null;
    }

    public function getStatusIconAttribute()
    {
        $icones = [
            'ativo' => 'fas fa-exclamation-circle',
            'pendente' => 'fas fa-clock',
            'resolvido' => 'fas fa-check-circle'
        ];

        return $icones[$this->status] ?? 'fas fa-question-circle';
    }

    public function getTipoIconAttribute()
    {
        $icones = [
            'infraestrutura' => 'fas fa-road',
            'licenciamento' => 'fas fa-file-contract',
            'recursos' => 'fas fa-dollar-sign',
            'outros' => 'fas fa-question'
        ];

        return $icones[$this->tipo] ?? 'fas fa-question';
    }

    // Scopes para consultas
    public function scopeAtivos($query)
    {
        return $query->where('status', 'ativo');
    }

    public function scopePendentes($query)
    {
        return $query->where('status', 'pendente');
    }

    public function scopeResolvidos($query)
    {
        return $query->where('status', 'resolvido');
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopePorPrioridade($query, $prioridade)
    {
        return $query->where('prioridade', $prioridade);
    }

    public function scopeUrgentes($query)
    {
        return $query->where('prioridade', 'urgente');
    }

    public function scopeVencidos($query)
    {
        return $query->where('data_prevista_resolucao', '<', now())
                    ->where('status', '!=', 'resolvido');
    }
} 