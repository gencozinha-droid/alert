<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GrupoAcao extends Model
{
    use HasFactory;

    protected $table = 'grupo_acoes';

    protected $fillable = [
        'nome',
        'categoria',
        'subcategoria',
        'descricao',
        'status',
        'data_solicitacao',
        'data_encaminhamento',
        'data_finalizacao',
        'observacoes',
        'arquivos'
    ];

    protected $casts = [
        'data_solicitacao' => 'date',
        'data_encaminhamento' => 'date',
        'data_finalizacao' => 'date',
        'arquivos' => 'array'
    ];

    // Constantes para categorias
    const CATEGORIA_SAUDE = 'saude';
    const CATEGORIA_EDUCACAO = 'educacao';
    const CATEGORIA_SOMAR = 'somar';
    const CATEGORIA_SANEMAR = 'sanemar';
    const CATEGORIA_BEM_ESTAR_ANIMAL = 'bem_estar_animal';
    const CATEGORIA_ASSISTENCIA_SOCIAL = 'assistencia_social';
    const CATEGORIA_EMPREGO = 'emprego';

    // Constantes para subcategorias de saúde
    const SUBCATEGORIA_BRENDA = 'brenda';
    const SUBCATEGORIA_ROBERTA = 'roberta';
    const SUBCATEGORIA_ERIKA = 'erika';
    const SUBCATEGORIA_ROSANGELA = 'rosangela';

    // Constantes para tipos de solicitação de saúde
    const TIPO_CONSULTA = 'consulta';
    const TIPO_EXAME = 'exame';

    // Constantes para tipos de bem-estar animal
    const TIPO_RACAO = 'racao';
    const TIPO_ADOCAO = 'adocao';
    const TIPO_CASTRACAO = 'castracao';
    const TIPO_DENUNCIA = 'denuncia';

    // Constantes para tipos de assistência social
    const TIPO_CESTA_BASICA = 'cesta_basica';
    const TIPO_ALUGUEL_SOCIAL = 'aluguel_social';
    const TIPO_MUMBUCA = 'mumbuca';
    const TIPO_ABRIGO = 'abrigo';

    // Constantes para tipos de emprego
    const TIPO_PEDIDO_EMPREGO = 'pedido_emprego';
    const TIPO_JA_EMPREGADO = 'ja_empregado';

    // Constantes para subcategorias de emprego
    const SUBCATEGORIA_PMM = 'pmm';
    const SUBCATEGORIA_ID = 'id';

    public function scopePorCategoria($query, $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    public function scopePorSubcategoria($query, $subcategoria)
    {
        return $query->where('subcategoria', $subcategoria);
    }

    public function scopePorStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function getCategoriaLabelAttribute()
    {
        $categorias = [
            self::CATEGORIA_SAUDE => 'Saúde',
            self::CATEGORIA_EDUCACAO => 'Educação',
            self::CATEGORIA_SOMAR => 'SOMAR',
            self::CATEGORIA_SANEMAR => 'SANEMAR',
            self::CATEGORIA_BEM_ESTAR_ANIMAL => 'Bem-Estar Animal',
            self::CATEGORIA_ASSISTENCIA_SOCIAL => 'Assistência Social',
            self::CATEGORIA_EMPREGO => 'Emprego'
        ];

        return $categorias[$this->categoria] ?? $this->categoria;
    }

    public function getSubcategoriaLabelAttribute()
    {
        $subcategorias = [
            self::SUBCATEGORIA_BRENDA => 'Brenda',
            self::SUBCATEGORIA_ROBERTA => 'Roberta',
            self::SUBCATEGORIA_ERIKA => 'Érika',
            self::SUBCATEGORIA_ROSANGELA => 'Rosângela',
            self::SUBCATEGORIA_PMM => 'PMM',
            self::SUBCATEGORIA_ID => 'ID'
        ];

        return $subcategorias[$this->subcategoria] ?? $this->subcategoria;
    }
} 