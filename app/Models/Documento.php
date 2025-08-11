<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    use HasFactory;

    protected $table = 'documentos';

    protected $fillable = [
        'apoiador_id',
        'nome_original',
        'nome_arquivo',
        'caminho',
        'tipo_mime',
        'tamanho_bytes',
        'categoria',
        'descricao',
        'ativo'
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    // Relacionamentos
    public function apoiador()
    {
        return $this->belongsTo(Apoiador::class);
    }

    // Scopes
    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }

    public function scopePorCategoria($query, $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    // Accessors
    public function getTamanhoFormatadoAttribute()
    {
        $bytes = $this->tamanho_bytes;
        
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }

    public function getExtensaoAttribute()
    {
        return pathinfo($this->nome_original, PATHINFO_EXTENSION);
    }

    public function getIconeAttribute()
    {
        $extensao = strtolower($this->extensao);
        
        return match($extensao) {
            'pdf' => 'fas fa-file-pdf',
            'doc', 'docx' => 'fas fa-file-word',
            'xls', 'xlsx' => 'fas fa-file-excel',
            'ppt', 'pptx' => 'fas fa-file-powerpoint',
            'jpg', 'jpeg', 'png', 'gif' => 'fas fa-file-image',
            'txt' => 'fas fa-file-alt',
            default => 'fas fa-file'
        };
    }

    public function getUrlDownloadAttribute()
    {
        return route('documentos.download', $this->id);
    }
} 