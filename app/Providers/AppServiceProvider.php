<?php

namespace App\Providers;

use App\Models\LayoutConfig;
use App\Models\Apoiador;
use App\Models\Tarefa;
use App\Models\Solicitacao;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Paginator::useTailwind();

        // Compartilha dados do banner em todos os layouts
        View::composer('layouts.app', function ($view) {
            $view->with([
                'globalBannerFoto'      => LayoutConfig::getValue('banner_foto', ''),
                'globalBannerNome'      => LayoutConfig::getValue('banner_nome', ''),
                'globalBannerSubtitulo' => LayoutConfig::getValue('banner_subtitulo', ''),
            ]);
        });

        // Compartilha stats resumidas com o sidebar (somente para usuários autenticados)
        View::composer('components.sidebar', function ($view) {
            if (! Auth::check()) {
                $view->with('sidebarStats', null);
                return;
            }

            $view->with('sidebarStats', [
                'apoiadores'       => Apoiador::count(),
                'tarefas_urgentes' => Tarefa::where('prioridade', 'urgente')->count(),
                'demandas_urgentes'=> Solicitacao::urgentes()->count(),
                'engajamentos'     => \App\Models\Engajamento::count(),
            ]);
        });
    }
} 