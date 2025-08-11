<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registro extends Model
{
    use HasFactory;

    protected $table = 'registros';

    protected $fillable = [
        'titulo',
        'bairro_id',
        'tipo_atividade',
        'data_atividade',
        'hora_inicio',
        'hora_fim',
        'descricao',
        'local',
        'endereco',
        'zona_eleitoral',
        'numero_titulo',
        'foto_perfil',
        'participantes',
        'resultados',
        'observacoes',
        'fotos',
        'documentos',
        'user_id'
    ];

    protected $casts = [
        'data_atividade' => 'date',
        'hora_inicio' => 'datetime',
        'hora_fim' => 'datetime',
        'fotos' => 'array',
        'documentos' => 'array'
    ];

    // Relacionamentos
    public function bairro()
    {
        return $this->belongsTo(Bairro::class);
    }

    public function apoiadores()
    {
        return $this->belongsToMany(Apoiador::class, 'registro_apoiador');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Métodos auxiliares
    public function getTipoAtividadeLabelAttribute()
    {
        $tipos = [
            'visita' => 'Visita',
            'evento' => 'Evento',
            'reuniao' => 'Reunião',
            'campanha' => 'Campanha',
            'outro' => 'Outro'
        ];

        return $tipos[$this->tipo_atividade] ?? $this->tipo_atividade;
    }

    public function getTipoAtividadeIconAttribute()
    {
        $icones = [
            'visita' => 'fas fa-home',
            'evento' => 'fas fa-calendar-alt',
            'reuniao' => 'fas fa-users',
            'campanha' => 'fas fa-bullhorn',
            'outro' => 'fas fa-clipboard'
        ];

        return $icones[$this->tipo_atividade] ?? 'fas fa-clipboard';
    }

    public function getTipoAtividadeColorAttribute()
    {
        $cores = [
            'visita' => 'primary',
            'evento' => 'success',
            'reuniao' => 'info',
            'campanha' => 'warning',
            'outro' => 'secondary'
        ];

        return $cores[$this->tipo_atividade] ?? 'secondary';
    }

    public function getDuracaoAttribute()
    {
        if ($this->hora_inicio && $this->hora_fim) {
            $inicio = \Carbon\Carbon::parse($this->hora_inicio);
            $fim = \Carbon\Carbon::parse($this->hora_fim);
            $duracao = $inicio->diffInMinutes($fim);
            
            if ($duracao < 60) {
                return $duracao . ' min';
            } else {
                $horas = floor($duracao / 60);
                $minutos = $duracao % 60;
                return $horas . 'h ' . $minutos . 'min';
            }
        }
        
        return null;
    }

    public function getFotosCountAttribute()
    {
        return $this->fotos ? count($this->fotos) : 0;
    }

    public function getDocumentosCountAttribute()
    {
        return $this->documentos ? count($this->documentos) : 0;
    }

    public function getApoiadoresCountAttribute()
    {
        return $this->apoiadores->count();
    }

    public function getFormattedDataAttribute()
    {
        return $this->data_atividade->format('d/m/Y');
    }

    public function getFormattedHoraInicioAttribute()
    {
        return $this->hora_inicio ? \Carbon\Carbon::parse($this->hora_inicio)->format('H:i') : null;
    }

    public function getFormattedHoraFimAttribute()
    {
        return $this->hora_fim ? \Carbon\Carbon::parse($this->hora_fim)->format('H:i') : null;
    }

    public function getTamanhoTotalDocumentosAttribute()
    {
        if (!$this->documentos) return 0;
        
        $total = 0;
        foreach ($this->documentos as $documento) {
            $total += $documento['tamanho'] ?? 0;
        }
        
        return $this->formatBytes($total);
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
} 