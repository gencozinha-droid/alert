<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AtividadeRecente extends Model
{
    protected $table = 'atividades_recentes';

    protected $fillable = [
        'titulo',
        'subtitulo',
        'descricao',
        'imagem',
        'tipo',
        'link_externo',
        'publicado',
        'ordem',
    ];

    protected $casts = [
        'publicado' => 'boolean',
        'ordem'     => 'integer',
    ];

    public static array $tiposDisponiveis = [
        'mandato'     => ['label' => 'Mandato',     'icon' => 'fas fa-star',          'badgeColor' => '#5E7C8D'],
        'reuniao'     => ['label' => 'Reunião',      'icon' => 'fas fa-handshake',     'badgeColor' => '#5E7C8D'],
        'visita'      => ['label' => 'Visita',       'icon' => 'fas fa-map-marker-alt','badgeColor' => '#7E9F8B'],
        'evento'      => ['label' => 'Evento',       'icon' => 'fas fa-calendar-star', 'badgeColor' => '#C89A62'],
        'obra'        => ['label' => 'Obra',         'icon' => 'fas fa-hard-hat',      'badgeColor' => '#B9786F'],
        'entrega'     => ['label' => 'Entrega',      'icon' => 'fas fa-truck',         'badgeColor' => '#7E9F8B'],
        'inauguracao' => ['label' => 'Inauguração',  'icon' => 'fas fa-ribbon',        'badgeColor' => '#C89A62'],
        'noticia'     => ['label' => 'Notícia',      'icon' => 'fas fa-newspaper',     'badgeColor' => '#6A7D8F'],
    ];

    public function getTipoInfoAttribute(): array
    {
        return self::$tiposDisponiveis[$this->tipo] ?? self::$tiposDisponiveis['noticia'];
    }

    public function getImagemUrlAttribute(): ?string
    {
        return $this->imagem ? Storage::disk('public')->url($this->imagem) : null;
    }

    public function scopePublicadas($query)
    {
        return $query->where('publicado', true);
    }

    public function scopeOrdenadas($query)
    {
        return $query->orderBy('ordem')->orderByDesc('created_at');
    }
}
