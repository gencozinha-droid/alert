<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entidade extends Model
{
    use HasFactory;

    protected $table = 'entidades';

    protected $fillable = [
        'nome',
        'tipo',
        'cnpj',
        'inscricao_estadual',
        'descricao',
        'endereco',
        'bairro',
        'cidade',
        'estado',
        'cep',
        'telefone',
        'email',
        'website',
        'responsavel_nome',
        'responsavel_cargo',
        'responsavel_telefone',
        'responsavel_email',
        'status',
        'observacoes',
        'anexos',
        'links_uteis',
        'data_fundacao',
        'numero_associados',
        'area_atuacao',
        'parceiro_strategico'
    ];

    protected $casts = [
        'anexos' => 'array',
        'links_uteis' => 'array',
        'data_fundacao' => 'date',
        'parceiro_strategico' => 'boolean',
    ];

    // Scopes
    public function scopeAtivos($query)
    {
        return $query->where('status', 'ativo');
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopeParceirosEstrategicos($query)
    {
        return $query->where('parceiro_strategico', true);
    }

    // Accessors
    public function getTipoLabelAttribute()
    {
        return match($this->tipo) {
            'associacao' => 'Associação',
            'empresa' => 'Empresa',
            'orgao_publico' => 'Órgão Público',
            'ong' => 'ONG',
            'sindicato' => 'Sindicato',
            default => ucfirst($this->tipo)
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'ativo' => 'success',
            'inativo' => 'danger',
            'pendente' => 'warning',
            default => 'secondary'
        };
    }

    // Relacionamentos
    public function encontros()
    {
        return $this->hasMany(Encontro::class);
    }

    public function contatos()
    {
        return $this->hasMany(ContatoEntidade::class);
    }

    public function contatoPrincipal()
    {
        return $this->hasOne(ContatoEntidade::class)->where('contato_principal', true);
    }

    public function encontrosFuturos()
    {
        return $this->encontros()->where('data_encontro', '>=', now()->toDateString());
    }

    public function encontrosRealizados()
    {
        return $this->encontros()->where('status', 'realizado');
    }
}
