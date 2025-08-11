<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Entrega extends Model
{
    use HasFactory;

    protected $table = 'entregas';

    protected $fillable = [
        'apoiador_id',
        'user_id',
        'tipo',
        'titulo',
        'descricao',
        'data_entrega',
        'local',
        'status',
        'impacto',
        'observacoes',
    ];

    protected $casts = [
        'data_entrega' => 'date',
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

    public function scopePendentes($query)
    {
        return $query->where('status', 'pendente');
    }

    public function scopeEmAndamento($query)
    {
        return $query->where('status', 'em_andamento');
    }

    public function scopeRealizadas($query)
    {
        return $query->where('status', 'realizada');
    }

    public function scopeCanceladas($query)
    {
        return $query->where('status', 'cancelada');
    }

    // Accessors
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'pendente' => 'warning',
            'em_andamento' => 'info',
            'realizada' => 'success',
            'cancelada' => 'danger',
            default => 'secondary'
        };
    }

    public function getStatusTextAttribute()
    {
        return match($this->status) {
            'pendente' => 'Pendente',
            'em_andamento' => 'Em Andamento',
            'realizada' => 'Realizada',
            'cancelada' => 'Cancelada',
            default => 'Não definido'
        };
    }

    public function getTipoTextAttribute()
    {
        return match($this->tipo) {
            'evento' => 'Evento',
            'obra' => 'Obra',
            'servico' => 'Serviço',
            'documento' => 'Documento',
            'outro' => 'Outro',
            default => 'Não definido'
        };
    }

    public function getImpactoColorAttribute()
    {
        return match($this->impacto) {
            'alto' => 'danger',
            'medio' => 'warning',
            'baixo' => 'success',
            default => 'secondary'
        };
    }

    public function getImpactoTextAttribute()
    {
        return match($this->impacto) {
            'alto' => 'Alto',
            'medio' => 'Médio',
            'baixo' => 'Baixo',
            default => 'Não definido'
        };
    }
} 