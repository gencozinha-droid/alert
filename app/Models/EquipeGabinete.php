<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EquipeGabinete extends Model
{
    use HasFactory;
    
    protected $table = 'equipe_gabinete';

    protected $fillable = [
        'nome',
        'telefone',
        'funcao',
        'data_admissao',
        'salario',
        'status',
        'observacoes'
    ];

    protected $casts = [
        'data_admissao' => 'date',
        'salario' => 'decimal:2'
    ];

    public function scopeAtivos($query)
    {
        return $query->where('status', 'ativo');
    }

    public function scopePorFuncao($query, $funcao)
    {
        return $query->where('funcao', $funcao);
    }

    public function getSalarioFormatadoAttribute()
    {
        return 'R$ ' . number_format($this->salario, 2, ',', '.');
    }

    public function getDataAdmissaoFormatadaAttribute()
    {
        return $this->data_admissao ? $this->data_admissao->format('d/m/Y') : '';
    }
} 