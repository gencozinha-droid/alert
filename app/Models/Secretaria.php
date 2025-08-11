<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Secretaria extends Model
{
    use HasFactory;

    protected $table = 'secretarias_orgaos';

    protected $fillable = [
        'nome',
        'categoria',
        'url',
        'telefone',
        'email',
        'descricao',
        'sub_orgao',
        'responsavel',
        'endereco',
        'ativo',
        'ordem',
        'api_url',
        'api_key',
        'ultima_sincronizacao'
    ];

    protected $casts = [
        'ativo' => 'boolean',
        'ultima_sincronizacao' => 'datetime',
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
        return $query->orderBy('ordem')->orderBy('nome');
    }

    // Accessors
    public function getCategoriaIconAttribute()
    {
        return match($this->categoria) {
            'Saúde' => 'fas fa-heartbeat',
            'Educação' => 'fas fa-graduation-cap',
            'Obras Públicas' => 'fas fa-hammer',
            'Assistência Social' => 'fas fa-hands-helping',
            'Meio Ambiente' => 'fas fa-leaf',
            'Transporte' => 'fas fa-bus',
            'Segurança' => 'fas fa-shield-alt',
            'Cultura' => 'fas fa-theater-masks',
            'Administração' => 'fas fa-cogs',
            default => 'fas fa-building'
        };
    }

    public function getCategoriaColorAttribute()
    {
        return match($this->categoria) {
            'Saúde' => 'danger',
            'Educação' => 'success',
            'Obras Públicas' => 'warning',
            'Assistência Social' => 'secondary',
            'Meio Ambiente' => 'success',
            'Transporte' => 'dark',
            'Segurança' => 'danger',
            'Cultura' => 'info',
            'Administração' => 'primary',
            default => 'secondary'
        };
    }

    public function getTelefoneFormatadoAttribute()
    {
        if (!$this->telefone) return 'N/A';
        
        $telefone = preg_replace('/[^0-9]/', '', $this->telefone);
        
        if (strlen($telefone) === 11) {
            return '(' . substr($telefone, 0, 2) . ') ' . substr($telefone, 2, 5) . '-' . substr($telefone, 7);
        }
        
        if (strlen($telefone) === 10) {
            return '(' . substr($telefone, 0, 2) . ') ' . substr($telefone, 2, 4) . '-' . substr($telefone, 6);
        }
        
        return $this->telefone;
    }

    public function getUrlFormatadaAttribute()
    {
        if (!$this->url) return null;
        
        if (str_starts_with($this->url, 'http')) {
            return $this->url;
        }
        return 'https://' . $this->url;
    }
} 