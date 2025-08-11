<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Distrito extends Model
{
    use HasFactory;

    protected $table = 'distritos';

    protected $fillable = [
        'nome',
        'descricao',
        'ativo'
    ];

    protected $casts = [
        'ativo' => 'boolean'
    ];

    // Relacionamentos
    public function bairros()
    {
        return $this->hasMany(Bairro::class);
    }

    public function apoiadores()
    {
        return $this->hasManyThrough(Apoiador::class, Bairro::class);
    }

    public function reclamacoes()
    {
        return $this->hasManyThrough(Reclamacao::class, Bairro::class);
    }

    // Métodos auxiliares
    public function getTotalApoiadoresAttribute()
    {
        return $this->apoiadores()->count();
    }

    public function getApoiadoresAtivosAttribute()
    {
        return $this->apoiadores()->where('ativo', true)->count();
    }

    public function getTotalReclamacoesAttribute()
    {
        return $this->reclamacoes()->count();
    }

    public function getReclamacoesPendentesAttribute()
    {
        return $this->reclamacoes()->where('status', 'pendente')->count();
    }

    public function getReclamacoesResolvidasAttribute()
    {
        return $this->reclamacoes()->where('status', 'resolvida')->count();
    }
} 