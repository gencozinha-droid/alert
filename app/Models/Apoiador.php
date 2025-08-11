<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apoiador extends Model
{
    use HasFactory;

    protected $table = 'apoiadores';

    protected $fillable = [
        'nome',
        'email',
        'telefone',
        'endereco',
        'bairro_id',
        'bairro',
        'cidade',
        'estado',
        'cep',
        'data_nascimento',
        'genero',
        'responsavel_id',
        'observacoes',
        'ativo'
    ];

    protected $casts = [
        'data_nascimento' => 'date',
        'ativo' => 'boolean'
    ];

    public function documentos()
    {
        return $this->hasMany(Documento::class);
    }

    public function reclamacoes()
    {
        return $this->hasMany(Reclamacao::class);
    }

    public function engajamentos()
    {
        return $this->hasMany(Engajamento::class);
    }

    public function responsavel()
    {
        return $this->belongsTo(User::class, 'responsavel_id');
    }

    public function bairro()
    {
        return $this->belongsTo(Bairro::class);
    }

    public function tarefas()
    {
        return $this->hasMany(Tarefa::class, 'responsavel_id');
    }

    public function tarefasCriadas()
    {
        return $this->hasMany(Tarefa::class, 'criado_por');
    }

    public function registros()
    {
        return $this->belongsToMany(Registro::class, 'registro_apoiador');
    }

    public function obras()
    {
        return $this->hasMany(Obra::class);
    }

    public function solicitacoes()
    {
        return $this->hasMany(Solicitacao::class);
    }

    public function entregas()
    {
        return $this->hasMany(Entrega::class);
    }

    public function getPontuacaoTotalAttribute()
    {
        return $this->reclamacoes()->sum('pontuacao');
    }

    public function getReclamacoesResolvidasAttribute()
    {
        return $this->reclamacoes()->where('status', 'Feito')->count();
    }
} 