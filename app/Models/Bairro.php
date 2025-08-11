<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bairro extends Model
{
    use HasFactory;

    protected $table = 'bairros';

    protected $fillable = [
        'nome',
        'distrito_id',
        'descricao',
        'ativo',
        'habitantes',
        'coordenadas',
        'area_km2',
        'densidade_populacional',
        'regiao',
        'observacoes'
    ];

    protected $casts = [
        'coordenadas' => 'array',
        'habitantes' => 'integer',
        'area_km2' => 'float',
        'densidade_populacional' => 'float'
    ];

    // Relacionamentos
    public function distrito()
    {
        return $this->belongsTo(Distrito::class);
    }

    public function apoiadores()
    {
        return $this->hasMany(Apoiador::class);
    }

    public function reclamacoes()
    {
        return $this->hasMany(Reclamacao::class);
    }

    public function metaEleitoral()
    {
        return $this->hasOne(MetaEleitoral::class);
    }

    // Métodos auxiliares
    public function getDensidadeApoiadoresAttribute()
    {
        if ($this->habitantes > 0) {
            return ($this->apoiadores->count() / $this->habitantes) * 100;
        }
        return 0;
    }

    public function getProgressoMetaAttribute()
    {
        $meta = $this->metaEleitoral->meta_apoiadores ?? 0;
        if ($meta > 0) {
            return ($this->apoiadores->count() / $meta) * 100;
        }
        return 0;
    }

    public function getApoiadoresAtivosAttribute()
    {
        return $this->apoiadores->where('ativo', true)->count();
    }

    public function getCorDensidadeAttribute()
    {
        $densidade = $this->densidade_apoiadores;
        
        if ($densidade >= 10) return '#28a745'; // Verde - Alta densidade
        elseif ($densidade >= 5) return '#ffc107'; // Amarelo - Média densidade
        elseif ($densidade >= 1) return '#fd7e14'; // Laranja - Baixa densidade
        else return '#dc3545'; // Vermelho - Sem apoiadores
    }
} 