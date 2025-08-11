<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coluna extends Model
{
    use HasFactory;

    protected $table = 'colunas';

    protected $fillable = [
        'nome',
        'descricao',
        'cor',
        'icone',
        'ordem',
        'ativa',
        'limite_tarefas'
    ];

    protected $casts = [
        'ativa' => 'boolean'
    ];

    // Relacionamentos
    public function tarefas()
    {
        return $this->hasMany(Tarefa::class)->orderBy('ordem');
    }

    // Accessors
    public function getTarefasCountAttribute()
    {
        return $this->tarefas()->count();
    }

    public function getIsLimitadaAttribute()
    {
        return $this->limite_tarefas && $this->tarefas_count >= $this->limite_tarefas;
    }

    public function getProgressoAttribute()
    {
        if ($this->limite_tarefas) {
            return round(($this->tarefas_count / $this->limite_tarefas) * 100);
        }
        return 0;
    }

    // Scopes
    public function scopeAtivas($query)
    {
        return $query->where('ativa', true);
    }

    public function scopeOrdenadas($query)
    {
        return $query->orderBy('ordem');
    }

    // Métodos auxiliares
    public function getTarefasPorStatus($status)
    {
        return $this->tarefas()->where('status', $status)->get();
    }

    public function getTarefasUrgentes()
    {
        return $this->tarefas()->whereIn('prioridade', ['urgente', 'alta'])->get();
    }

    public function getTarefasAtrasadas()
    {
        return $this->tarefas()->where('data_limite', '<', now())
                               ->where('status', '!=', 'concluida')
                               ->get();
    }
}
