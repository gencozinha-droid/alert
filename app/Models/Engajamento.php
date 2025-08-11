<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Engajamento extends Model
{
    use HasFactory;

    protected $table = 'engajamentos';

    protected $fillable = [
        'apoiador_id',
        'rede_social',
        'tipo_interacao',
        'conteudo',
        'tempo_resposta_minutos',
        'devolutiva',
        'sentimento',
        'data_interacao'
    ];

    protected $casts = [
        'data_interacao' => 'date',
    ];

    // Relacionamentos
    public function apoiador()
    {
        return $this->belongsTo(Apoiador::class);
    }

    // Scopes
    public function scopePorRedeSocial($query, $rede)
    {
        return $query->where('rede_social', $rede);
    }

    public function scopePorPeriodo($query, $inicio, $fim)
    {
        return $query->whereBetween('data_interacao', [$inicio, $fim]);
    }

    public function scopePositivos($query)
    {
        return $query->where('sentimento', 'Positivo');
    }

    public function scopeNegativos($query)
    {
        return $query->where('sentimento', 'Negativo');
    }

    // Accessors
    public function getSentimentoColorAttribute()
    {
        return match($this->sentimento) {
            'Positivo' => 'success',
            'Negativo' => 'danger',
            'Neutro' => 'secondary',
            default => 'secondary'
        };
    }

    public function getRedeSocialIconAttribute()
    {
        return match($this->rede_social) {
            'WhatsApp' => 'fab fa-whatsapp',
            'Facebook' => 'fab fa-facebook',
            'Instagram' => 'fab fa-instagram',
            default => 'fas fa-share-alt'
        };
    }

    public function getTempoRespostaFormatadoAttribute()
    {
        if (!$this->tempo_resposta_minutos) return 'N/A';
        
        if ($this->tempo_resposta_minutos < 60) {
            return $this->tempo_resposta_minutos . ' min';
        }
        
        $horas = floor($this->tempo_resposta_minutos / 60);
        $minutos = $this->tempo_resposta_minutos % 60;
        
        return $horas . 'h ' . $minutos . 'min';
    }
} 