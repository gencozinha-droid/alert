<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class BannerImagem extends Model
{
    protected $table = 'banner_imagens';

    protected $fillable = [
        'path',
        'modo_exibicao',
        'ordem',
        'ativo',
    ];

    protected $casts = [
        'ativo'  => 'boolean',
        'ordem'  => 'integer',
    ];

    public function getUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->path);
    }

    public function getObjectFitAttribute(): string
    {
        return $this->modo_exibicao === 'full' ? 'contain' : 'cover';
    }

    public function scopeAtivas($query)
    {
        return $query->where('ativo', true);
    }

    public function scopeOrdenadas($query)
    {
        return $query->orderBy('ordem')->orderBy('id');
    }
}
