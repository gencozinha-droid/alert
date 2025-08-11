<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portal extends Model
{
    use HasFactory;

    protected $table = 'gov_links';

    protected $fillable = [
        'titulo',
        'url',
        'categoria',
        'descricao',
        'ativo',
        'ordem',
        'icone',
        'favorito'
    ];

    protected $casts = [
        'ativo' => 'boolean',
        'favorito' => 'boolean',
    ];

    // Scopes
    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }

    public function scopePorCategoria($query, $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    public function scopeOrdenados($query)
    {
        return $query->orderBy('ordem')->orderBy('titulo');
    }

    public function scopeFavoritos($query)
    {
        return $query->where('favorito', true);
    }

    // Accessors
    public function getCategoriaIconAttribute()
    {
        return match($this->categoria) {
            'Prefeitura' => 'fas fa-building',
            'Câmara Municipal' => 'fas fa-landmark',
            'Saúde' => 'fas fa-heartbeat',
            'Educação' => 'fas fa-graduation-cap',
            'Obras' => 'fas fa-hammer',
            'Assistência Social' => 'fas fa-hands-helping',
            'Transporte' => 'fas fa-bus',
            'Emprego e Renda' => 'fas fa-briefcase',
            'Justiça/Defesa Civil' => 'fas fa-shield-alt',
            default => 'fas fa-link'
        };
    }

    public function getCategoriaColorAttribute()
    {
        return match($this->categoria) {
            'Prefeitura' => 'primary',
            'Câmara Municipal' => 'info',
            'Saúde' => 'danger',
            'Educação' => 'success',
            'Obras' => 'warning',
            'Assistência Social' => 'secondary',
            'Transporte' => 'dark',
            'Emprego e Renda' => 'primary',
            'Justiça/Defesa Civil' => 'danger',
            default => 'secondary'
        };
    }

    public function getUrlFormatadaAttribute()
    {
        if (str_starts_with($this->url, 'http')) {
            return $this->url;
        }
        return 'https://' . $this->url;
    }
} 