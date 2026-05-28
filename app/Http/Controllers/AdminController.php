<?php

namespace App\Http\Controllers;

use App\Models\AtividadeRecente;
use App\Models\LayoutConfig;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'usuarios'             => User::count(),
            'configs'              => LayoutConfig::count(),
            'atividades_total'     => AtividadeRecente::count(),
            'atividades_publicadas'=> AtividadeRecente::publicadas()->count(),
        ];

        $modulos = [
            [
                'titulo'    => 'Atividades Recentes',
                'descricao' => 'Gerencie os cards exibidos no dashboard principal com imagem e texto.',
                'icone'     => 'fa-stream',
                'cor'       => 'text-[#5E7C8D]',
                'bg'        => 'bg-[#5E7C8D]/10',
                'rota'      => route('admin.atividades.index'),
                'disponivel'=> true,
                'badge'     => $stats['atividades_publicadas'] . ' publicadas',
            ],
            [
                'titulo'    => 'Banner Principal',
                'descricao' => 'Faça upload da foto e edite os textos do banner do sistema.',
                'icone'     => 'fa-image',
                'cor'       => 'text-rose-600',
                'bg'        => 'bg-rose-50',
                'rota'      => route('banner.index'),
                'disponivel'=> true,
                'badge'     => null,
            ],
            [
                'titulo'    => 'Layout & Footer',
                'descricao' => 'Edite footer, contato, links úteis e redes sociais.',
                'icone'     => 'fa-palette',
                'cor'       => 'text-violet-600',
                'bg'        => 'bg-violet-50',
                'rota'      => route('layout-configs.edit'),
                'disponivel'=> true,
                'badge'     => null,
            ],
            [
                'titulo'    => 'Usuários',
                'descricao' => 'Gerencie usuários, perfis e permissões de acesso.',
                'icone'     => 'fa-users-cog',
                'cor'       => 'text-sky-600',
                'bg'        => 'bg-sky-50',
                'rota'      => route('usuarios.index'),
                'disponivel'=> true,
                'badge'     => $stats['usuarios'] . ' cadastrados',
            ],
            [
                'titulo'    => 'Configurações',
                'descricao' => 'Cache, logs e parâmetros gerais da aplicação.',
                'icone'     => 'fa-cogs',
                'cor'       => 'text-slate-600',
                'bg'        => 'bg-slate-50',
                'rota'      => route('configuracoes.index'),
                'disponivel'=> true,
                'badge'     => null,
            ],
            [
                'titulo'    => 'Backup',
                'descricao' => 'Gere e restaure backups do banco de dados.',
                'icone'     => 'fa-database',
                'cor'       => 'text-emerald-600',
                'bg'        => 'bg-emerald-50',
                'rota'      => route('backup.index'),
                'disponivel'=> true,
                'badge'     => null,
            ],
        ];

        return view('admin.index', compact('stats', 'modulos'));
    }
}
