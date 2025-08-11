<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MetaEleitoral extends Model
{
    use HasFactory;

    protected $table = 'metas_eleitorais';

    protected $fillable = [
        'bairro_id',
        'meta_apoiadores',
        'meta_percentual',
        'data_limite',
        'estrategia',
        'observacoes',
        'status'
    ];

    protected $casts = [
        'data_limite' => 'date',
        'meta_apoiadores' => 'integer',
        'meta_percentual' => 'float'
    ];

    // Relacionamentos
    public function bairro()
    {
        return $this->belongsTo(Bairro::class);
    }

    // Métodos auxiliares
    public function getProgressoAttribute()
    {
        $atual = $this->bairro->apoiadores->count();
        if ($this->meta_apoiadores > 0) {
            return ($atual / $this->meta_apoiadores) * 100;
        }
        return 0;
    }

    public function getApoiadoresFaltantesAttribute()
    {
        $atual = $this->bairro->apoiadores->count();
        return max(0, $this->meta_apoiadores - $atual);
    }

    public function getStatusMetaAttribute()
    {
        $progresso = $this->progresso;
        
        if ($progresso >= 100) return 'Concluída';
        elseif ($progresso >= 75) return 'Boa';
        elseif ($progresso >= 50) return 'Média';
        elseif ($progresso >= 25) return 'Baixa';
        else return 'Crítica';
    }

    public function getCorStatusAttribute()
    {
        $status = $this->status_meta;
        
        switch ($status) {
            case 'Concluída': return '#28a745';
            case 'Boa': return '#17a2b8';
            case 'Média': return '#ffc107';
            case 'Baixa': return '#fd7e14';
            case 'Crítica': return '#dc3545';
            default: return '#6c757d';
        }
    }
} 