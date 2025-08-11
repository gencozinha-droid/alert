<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Encontro extends Model
{
    use HasFactory;

    protected $table = 'encontros';

    protected $fillable = [
        'entidade_id',
        'user_id',
        'titulo',
        'descricao',
        'data_encontro',
        'hora_inicio',
        'hora_fim',
        'local',
        'tipo_encontro',
        'status',
        'resultados',
        'proximos_passos',
        'anexos',
        'participantes'
    ];

    protected $casts = [
        'data_encontro' => 'date',
        'hora_inicio' => 'datetime',
        'hora_fim' => 'datetime',
        'anexos' => 'array',
        'participantes' => 'array'
    ];

    // Relacionamentos
    public function entidade()
    {
        return $this->belongsTo(Entidade::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopePorEntidade($query, $entidadeId)
    {
        return $query->where('entidade_id', $entidadeId);
    }

    public function scopePorStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo_encontro', $tipo);
    }

    public function scopeFuturos($query)
    {
        return $query->where('data_encontro', '>=', now()->toDateString());
    }

    public function scopeRealizados($query)
    {
        return $query->where('status', 'realizado');
    }

    // Accessors
    public function getTipoLabelAttribute()
    {
        return match($this->tipo_encontro) {
            'reuniao' => 'Reunião',
            'evento' => 'Evento',
            'visita' => 'Visita',
            'parceria' => 'Parceria',
            'apresentacao' => 'Apresentação',
            default => ucfirst($this->tipo_encontro)
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'agendado' => 'primary',
            'realizado' => 'success',
            'cancelado' => 'danger',
            'adiado' => 'warning',
            default => 'secondary'
        };
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'agendado' => 'Agendado',
            'realizado' => 'Realizado',
            'cancelado' => 'Cancelado',
            'adiado' => 'Adiado',
            default => ucfirst($this->status)
        };
    }

    public function getDataFormatadaAttribute()
    {
        return $this->data_encontro->format('d/m/Y');
    }

    public function getHoraFormatadaAttribute()
    {
        if ($this->hora_inicio) {
            return $this->hora_inicio->format('H:i');
        }
        return null;
    }

    public function getDuracaoAttribute()
    {
        if ($this->hora_inicio && $this->hora_fim) {
            $inicio = $this->hora_inicio;
            $fim = $this->hora_fim;
            $diff = $inicio->diff($fim);
            return $diff->format('%Hh %Im');
        }
        return null;
    }
}
