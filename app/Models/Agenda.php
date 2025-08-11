<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    use HasFactory;

    protected $fillable = [
        'horario',
        'nome',
        'telefone',
        'descricao',
        'data',
        'status',
        'observacoes'
    ];

    protected $casts = [
        'horario' => 'datetime',
        'data' => 'date',
    ];

    public function scopePorData($query, $data)
    {
        return $query->whereDate('data', $data);
    }

    public function scopeOrdenadoPorHorario($query)
    {
        return $query->orderBy('horario');
    }
} 