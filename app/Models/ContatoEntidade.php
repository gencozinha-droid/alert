<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContatoEntidade extends Model
{
    use HasFactory;

    protected $table = 'contatos_entidades';

    protected $fillable = [
        'entidade_id',
        'nome',
        'cargo',
        'departamento',
        'telefone',
        'celular',
        'email',
        'whatsapp',
        'linkedin',
        'observacoes',
        'contato_principal',
        'ativo'
    ];

    protected $casts = [
        'contato_principal' => 'boolean',
        'ativo' => 'boolean'
    ];

    // Relacionamentos
    public function entidade()
    {
        return $this->belongsTo(Entidade::class);
    }

    // Scopes
    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }

    public function scopePrincipais($query)
    {
        return $query->where('contato_principal', true);
    }

    public function scopePorEntidade($query, $entidadeId)
    {
        return $query->where('entidade_id', $entidadeId);
    }

    // Accessors
    public function getTelefoneFormatadoAttribute()
    {
        if (!$this->telefone) return null;
        
        $telefone = preg_replace('/[^0-9]/', '', $this->telefone);
        
        if (strlen($telefone) === 11) {
            return '(' . substr($telefone, 0, 2) . ') ' . substr($telefone, 2, 5) . '-' . substr($telefone, 7);
        }
        
        if (strlen($telefone) === 10) {
            return '(' . substr($telefone, 0, 2) . ') ' . substr($telefone, 2, 4) . '-' . substr($telefone, 6);
        }
        
        return $this->telefone;
    }

    public function getCelularFormatadoAttribute()
    {
        if (!$this->celular) return null;
        
        $celular = preg_replace('/[^0-9]/', '', $this->celular);
        
        if (strlen($celular) === 11) {
            return '(' . substr($celular, 0, 2) . ') ' . substr($celular, 2, 5) . '-' . substr($celular, 7);
        }
        
        if (strlen($celular) === 10) {
            return '(' . substr($celular, 0, 2) . ') ' . substr($celular, 2, 4) . '-' . substr($celular, 6);
        }
        
        return $this->celular;
    }

    public function getWhatsappFormatadoAttribute()
    {
        if (!$this->whatsapp) return null;
        
        $whatsapp = preg_replace('/[^0-9]/', '', $this->whatsapp);
        
        if (strlen($whatsapp) === 11) {
            return '(' . substr($whatsapp, 0, 2) . ') ' . substr($whatsapp, 2, 5) . '-' . substr($whatsapp, 7);
        }
        
        if (strlen($whatsapp) === 10) {
            return '(' . substr($whatsapp, 0, 2) . ') ' . substr($whatsapp, 2, 4) . '-' . substr($whatsapp, 6);
        }
        
        return $this->whatsapp;
    }

    public function getNomeCompletoAttribute()
    {
        $nome = $this->nome;
        if ($this->cargo) {
            $nome .= ' - ' . $this->cargo;
        }
        if ($this->departamento) {
            $nome .= ' (' . $this->departamento . ')';
        }
        return $nome;
    }
}
