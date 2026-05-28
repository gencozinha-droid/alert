<?php

namespace App\Http\Controllers;

use App\Models\LayoutConfig;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'usuarios'   => User::count(),
            'configs'    => LayoutConfig::count(),
        ];

        $modulos = [
            [
                'titulo'    => 'Layout do Sistema',
                'descricao' => 'Edite footer, contato, links úteis e redes sociais.',
                'icone'     => 'fa-palette',
                'cor'       => 'text-violet-600',
                'bg'        => 'bg-violet-50',
                'rota'      => route('area-administrativa'),
                'disponivel'=> true,
            ],
            [
                'titulo'    => 'Usuários',
                'descricao' => 'Gerencie usuários, perfis e permissões de acesso.',
                'icone'     => 'fa-users-cog',
                'cor'       => 'text-sky-600',
                'bg'        => 'bg-sky-50',
                'rota'      => route('usuarios.index'),
                'disponivel'=> true,
            ],
            [
                'titulo'    => 'Configurações do Sistema',
                'descricao' => 'Cache, logs e parâmetros gerais da aplicação.',
                'icone'     => 'fa-cogs',
                'cor'       => 'text-slate-600',
                'bg'        => 'bg-slate-50',
                'rota'      => route('configuracoes.index'),
                'disponivel'=> true,
            ],
            [
                'titulo'    => 'Backup',
                'descricao' => 'Gere e restaure backups do banco de dados.',
                'icone'     => 'fa-database',
                'cor'       => 'text-emerald-600',
                'bg'        => 'bg-emerald-50',
                'rota'      => route('backup.index'),
                'disponivel'=> true,
            ],
            [
                'titulo'    => 'Menu e Navegação',
                'descricao' => 'Personalize tópicos e itens do menu lateral.',
                'icone'     => 'fa-bars',
                'cor'       => 'text-amber-600',
                'bg'        => 'bg-amber-50',
                'rota'      => '#',
                'disponivel'=> false,
            ],
            [
                'titulo'    => 'Banner',
                'descricao' => 'Faça upload da foto e edite os textos do banner principal.',
                'icone'     => 'fa-image',
                'cor'       => 'text-rose-600',
                'bg'        => 'bg-rose-50',
                'rota'      => route('banner.index'),
                'disponivel'=> true,
            ],
        ];

        return view('admin.index', compact('stats', 'modulos'));
    }
}
