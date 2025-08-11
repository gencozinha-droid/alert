<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reclamacao extends Model
{
    use HasFactory;

    protected $table = 'reclamacoes';

    protected $fillable = [
        'apoiador_id',
        'titulo',
        'descricao',
        'status',
        'descricao_atendimento',
        'responsavel',
        'comentario_status',
        'pontuacao'
    ];

    protected $casts = [
        'pontuacao' => 'integer'
    ];

    public function apoiador()
    {
        return $this->belongsTo(Apoiador::class);
    }

    public function statusLogs()
    {
        return $this->hasMany(ReclamacaoStatusLog::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::updating(function ($reclamacao) {
            // Atualizar pontuação baseada no status
            $pontuacao = match($reclamacao->status) {
                'Feito' => 10,
                'Impossível' => 0,
                'Cancelado' => -5,
                default => 0
            };
            
            $reclamacao->pontuacao = $pontuacao;
        });
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'Aberto' => 'primary',
            'Em Andamento' => 'warning',
            'Feito' => 'success',
            'Impossível' => 'secondary',
            'Cancelado' => 'danger',
            default => 'light'
        };
    }
} 