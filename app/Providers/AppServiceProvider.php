<?php

namespace App\Providers;

use App\Models\LayoutConfig;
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
    }
} 