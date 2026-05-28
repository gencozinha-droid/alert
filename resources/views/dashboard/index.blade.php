@extends('layouts.app')

@section('title', 'Dashboard - ALERT')
@section('page-title', 'Dashboard')

@section('content')
<style>
/* ══════════════════════════════════════════════════════
   OVERRIDE GLOBAL INSTITUCIONAL — Dashboard
   Converte todos os blocos dark para visual govtech premium
══════════════════════════════════════════════════════ */

/* Painéis dos blocos (ar, ec, gim, gi) */
#ar-block .ar-panel,
#ec-block .ec-panel,
#gim-block .gim-panel,
#gi-block .gi-panel {
    background: rgba(255,255,255,0.72) !important;
    border: 1px solid rgba(255,255,255,0.55) !important;
    box-shadow: 0 4px 20px rgba(0,0,0,0.07) !important;
    backdrop-filter: blur(10px) !important;
    -webkit-backdrop-filter: blur(10px) !important;
}
#ar-block .ar-panel::before,
#ar-block .ar-panel::after,
#ec-block .ec-panel::before,
#ec-block .ec-panel::after,
#gim-block .gim-panel::before,
#gim-block .gim-panel::after,
#gi-block .gi-panel::before,
#gi-block .gi-panel::after {
    display: none !important;
}

/* Divisores laterais */
#ar-block .ar-side-right,
#ec-block .ec-side-right {
    border-top: 1px solid rgba(0,0,0,0.07) !important;
}
@media (min-width: 1024px) {
    #ar-block .ar-side-right,
    #ec-block .ec-side-right {
        border-top: none !important;
        border-left: 1px solid rgba(0,0,0,0.07) !important;
    }
}

/* Headers dos blocos */
#ar-block .ar-header,
#ec-block .ec-header,
#gim-block .gim-header,
#gi-block .gi-header {
    border-bottom: 1px solid rgba(0,0,0,0.08) !important;
}
#ar-block .ar-header-title,
#ec-block .ec-header-title,
#gim-block .gim-header-title,
#gi-block .gi-header-title {
    color: #4A4744 !important;
    text-shadow: none !important;
}
#ar-block .ar-header-line,
#ec-block .ec-header-line,
#gim-block .gim-header-line,
#gi-block .gi-header-line {
    background: linear-gradient(90deg, rgba(94,124,141,0.25), transparent) !important;
}
#ar-block .ar-header-icon,
#ec-block .ec-header-icon,
#gim-block .gim-header-icon,
#gi-block .gi-header-icon {
    background: rgba(94,124,141,0.14) !important;
    border: 1px solid rgba(94,124,141,0.22) !important;
}
#ar-block .ar-header-icon i,
#ec-block .ec-header-icon i,
#gim-block .gim-header-icon i,
#gi-block .gi-header-icon i {
    color: #5E7C8D !important;
}
#ar-block .ar-nav-btn,
#ec-block .ec-nav-btn,
#gim-block .gim-nav-btn {
    background: rgba(94,124,141,0.08) !important;
    border: 1px solid rgba(94,124,141,0.18) !important;
    color: #6A7D8F !important;
}
#ar-block .ar-nav-btn:hover,
#ec-block .ec-nav-btn:hover,
#gim-block .gim-nav-btn:hover {
    background: rgba(94,124,141,0.18) !important;
    color: #3d6070 !important;
    border-color: rgba(94,124,141,0.3) !important;
}

/* Cards de atividades */
#ar-block .ar-card {
    background: rgba(244,241,236,0.65) !important;
    border: 1px solid rgba(0,0,0,0.07) !important;
}
#ar-block .ar-card:hover {
    background: rgba(255,255,255,0.85) !important;
    border-color: rgba(94,124,141,0.22) !important;
    box-shadow: 0 6px 20px rgba(0,0,0,0.07) !important;
}
#ar-block .ar-img-farm {
    background: linear-gradient(135deg, rgba(126,159,139,0.4), rgba(90,125,100,0.5)) !important;
    background-color: #c5d9cd !important;
}
#ar-block .ar-img-meeting {
    background: linear-gradient(135deg, rgba(94,124,141,0.4), rgba(77,105,119,0.5)) !important;
    background-color: #c0cdd5 !important;
}
#ar-block .ar-card-img-overlay {
    background: linear-gradient(to bottom, transparent 40%, rgba(236,231,225,0.75) 100%) !important;
}
#ar-block .ar-card-img-icon { opacity: .55 !important; }
#ar-block .ar-card-title { color: #3A3735 !important; }
#ar-block .ar-card-desc { color: #7A7269 !important; }
#ar-block .ar-card-meta { color: #8A8178 !important; }
#ar-block .ar-card-badge {
    background: rgba(94,124,141,0.18) !important;
    color: #3d6070 !important;
    border: 1px solid rgba(94,124,141,0.25) !important;
}

/* Donut */
#ar-block .ar-donut-value,
#ec-block .ec-donut-value { color: #3A3735 !important; text-shadow: none !important; }
#ar-block .ar-donut-label,
#ec-block .ec-donut-label { color: #7A7269 !important; }
#ar-block svg circle[stroke="rgba(255,255,255,.05)"] { stroke: rgba(0,0,0,.08) !important; }
#ar-block svg circle[stroke="rgba(255,255,255,.16)"] { stroke: rgba(0,0,0,.12) !important; }
#ar-block svg circle[stroke="#0088ff"] { stroke: #7A97A8 !important; filter: none !important; }
#ar-block svg circle[stroke="#00c878"] { stroke: #7E9F8B !important; }
#ar-block svg circle[stroke="#ffa726"] { stroke: #C89A62 !important; }

/* Legenda */
#ar-block .ar-legend-text { color: #5B5752 !important; }
#ar-block .ar-legend-pct  { color: #8A8178 !important; }

/* Quick stats bar */
#ar-block .ar-stats-bar {
    background: rgba(244,241,236,0.65) !important;
    border: 1px solid rgba(0,0,0,0.07) !important;
}
#ar-block .ar-stat-label { color: #8A8178 !important; }
#ar-block .ar-stat-value[style*="0088ff"] { color: #7A97A8 !important; }
#ar-block .ar-stat-value[style*="00c878"] { color: #7E9F8B !important; }
#ar-block .ar-stat-value[style*="ffa726"] { color: #C89A62 !important; }
#ar-block [style*="rgba(255,255,255,.07)"] { background: rgba(0,0,0,0.07) !important; }

/* ── EC BLOCK (Engajamento + Calendário) ── */
#ec-block .ec-stat-card,
#gim-block .gim-stat-card {
    background: rgba(244,241,236,0.65) !important;
    border: 1px solid rgba(0,0,0,0.07) !important;
}
#ec-block .ec-stat-value,
#gim-block .gim-stat-value { color: #3A3735 !important; text-shadow: none !important; }
#ec-block .ec-stat-label,
#gim-block .gim-stat-label { color: #7A7269 !important; }

/* Calendário */
#ec-block .ec-cal-day { color: #4A4744 !important; }
#ec-block .ec-cal-head { color: #7A7269 !important; }
#ec-block .ec-cal-today {
    background: #7A97A8 !important;
    color: #fff !important;
}
#ec-block .ec-cal-has-event { background: rgba(94,124,141,0.14) !important; }
#ec-block .ec-cal-grid { border-color: rgba(0,0,0,0.07) !important; }
#ec-block .ec-event-dot { box-shadow: none !important; }

/* Barras de progresso */
#ar-block [class*="bg-green-600"],
#ec-block [class*="bg-green-600"],
#gim-block [class*="bg-green-600"],
#gi-block [class*="bg-green-600"] {
    background: linear-gradient(90deg, #7E9F8B, #8EAF9A) !important;
    box-shadow: none !important;
}

/* Textos gerais remanescentes */
#ar-block [style*="rgba(255,255,255,."],
#ec-block [style*="rgba(255,255,255,."],
#gim-block [style*="rgba(255,255,255,."],
#gi-block [style*="rgba(255,255,255,."] {
    color: #5B5752;
}

/* Itens de lista / rows */
#ec-block .ec-list-item,
#gim-block .gim-list-item,
#gi-block .gi-list-item {
    border-bottom: 1px solid rgba(0,0,0,0.06) !important;
}
#ec-block .ec-list-item:hover,
#gim-block .gim-list-item:hover,
#gi-block .gi-list-item:hover {
    background: rgba(94,124,141,0.06) !important;
}

/* Gráficos de barras e linhas — paleta institucional */
.chartjs-render-monitor canvas,
canvas.chart-inst { filter: none !important; }
</style>

{{-- ═══════════════════════════════════════════════════════
     HERO BANNER + METRIC CARDS
     Break-out full-width — escopo isolado #hero-block
═══════════════════════════════════════════════════════ --}}
<div id="hero-block" class="-mx-4 -mt-4 lg:-mx-6 lg:-mt-6 mb-6">

<style>
/* ══════════════════════════════════════════════════════
   HERO BANNER INSTITUCIONAL — #hero-block
   Govtech Premium — Clean Futurista
══════════════════════════════════════════════════════ */

/* ── HERO SECTION ── */
#hero-block .hb-hero {
    position: relative;
    overflow: hidden;
    padding: 2.5rem 2rem 2.25rem;
    background: linear-gradient(160deg, #F7F3EE 0%, #F0EAE2 45%, #EBE4DB 75%, #F4F0EA 100%);
}
#hero-block .hb-hero::before {
    content: '';
    position: absolute; inset: 0;
    background:
        radial-gradient(ellipse 60% 80% at 8%  50%, rgba(94,124,141,.07) 0%, transparent 60%),
        radial-gradient(ellipse 40% 55% at 90% 15%, rgba(126,159,139,.05) 0%, transparent 55%),
        radial-gradient(ellipse 30% 45% at 65% 88%, rgba(200,154,98,.04)  0%, transparent 55%);
    pointer-events: none;
}
#hero-block .hb-hero::after {
    content: '';
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(94,124,141,.025) 1px, transparent 1px),
        linear-gradient(90deg, rgba(94,124,141,.025) 1px, transparent 1px);
    background-size: 48px 48px;
    pointer-events: none;
}

/* ── HERO INNER ── */
#hero-block .hb-inner {
    position: relative; z-index: 2;
    max-width: 80rem; margin: 0 auto;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 2rem;
}
@media (min-width: 1024px) {
    #hero-block .hb-inner {
        flex-direction: row;
        justify-content: space-between;
        align-items: stretch;
        gap: 2.5rem;
    }
    #hero-block .hb-inner > div:first-child {
        flex: 1 1 0;
        min-width: 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    #hero-block .hb-photo-wrap {
        align-self: center;
    }
}

/* ── META BADGES ── */
#hero-block .hb-badges {
    display: flex; flex-wrap: wrap; gap: .55rem;
    margin-bottom: 1.4rem;
}
#hero-block .hb-badge {
    display: inline-flex; align-items: center; gap: .35rem;
    padding: .25rem .8rem; border-radius: 20px;
    font-size: .72rem; font-weight: 600;
}

/* ── NOME / TEXTO ── */
#hero-block .hb-name {
    font-size: clamp(1.8rem, 4vw, 2.8rem);
    font-weight: 900;
    color: #3A3735;
    letter-spacing: -.03em;
    line-height: 1;
    margin-bottom: .5rem;
}
#hero-block .hb-subtitle {
    font-size: 1rem; font-weight: 600;
    color: #5E7C8D;
    margin-bottom: .3rem;
}
#hero-block .hb-desc {
    font-size: .875rem;
    color: #7A7269;
    margin-bottom: 1.25rem;
}

/* ── BOTÕES ── */
#hero-block .hb-btn-primary {
    display: inline-flex; align-items: center; gap: .5rem;
    padding: .75rem 1.6rem; border-radius: 10px;
    font-size: .875rem; font-weight: 700;
    color: #fff; text-decoration: none; border: none; cursor: pointer;
    background: linear-gradient(135deg, #5E7C8D, #4D6977);
    box-shadow: 0 4px 16px rgba(94,124,141,.32);
    transition: transform .2s, box-shadow .2s, filter .2s;
}
#hero-block .hb-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(94,124,141,.42);
    filter: brightness(1.06); color: #fff;
}
#hero-block .hb-btn-ghost {
    display: inline-flex; align-items: center; gap: .5rem;
    padding: .75rem 1.6rem; border-radius: 10px;
    font-size: .875rem; font-weight: 700;
    color: #5B5752; text-decoration: none; cursor: pointer;
    background: rgba(255,255,255,.65);
    border: 1px solid rgba(0,0,0,.10);
    transition: background .2s, border-color .2s, transform .2s, color .2s;
    box-shadow: 0 2px 8px rgba(0,0,0,.05);
}
#hero-block .hb-btn-ghost:hover {
    background: rgba(255,255,255,.88);
    border-color: rgba(94,124,141,.25);
    color: #3A3735; transform: translateY(-2px);
}

/* ── BANNER LATERAL (carousel) ── */
#hero-block .hb-photo-wrap {
    position: relative;
    flex-shrink: 0;
    width: clamp(300px, 44%, 540px);
}
#hero-block .hb-photo-glow {
    position: absolute; inset: -20px;
    background: radial-gradient(ellipse, rgba(94,124,141,.12) 0%, transparent 68%);
    filter: blur(24px);
    border-radius: 50%;
    pointer-events: none;
}
#hero-block .hb-photo-frame {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 10;
    border-radius: 18px; overflow: hidden;
    background: linear-gradient(145deg, rgba(255,255,255,.55), rgba(236,231,225,.7));
    border: 2.5px solid rgba(185,120,111,.55);
    box-shadow: 0 8px 32px rgba(0,0,0,.10), 0 0 0 4px rgba(185,120,111,.10);
}
/* Setas de navegação do carousel */
#hero-block .hb-banner-arrow {
    position: absolute;
    top: 50%; transform: translateY(-50%);
    z-index: 10;
    width: 32px; height: 32px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.55);
    background: rgba(255,255,255,.82);
    color: #5E7C8D;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    box-shadow: 0 2px 10px rgba(0,0,0,.12);
    transition: background .18s, box-shadow .18s, transform .18s;
    padding: 0;
    backdrop-filter: blur(6px);
}
#hero-block .hb-banner-arrow:hover {
    background: #fff;
    box-shadow: 0 4px 16px rgba(0,0,0,.16);
    transform: translateY(-50%) scale(1.08);
    color: #4D6977;
}
#hero-block .hb-banner-arrow-left  { left: .65rem; }
#hero-block .hb-banner-arrow-right { right: .65rem; }
/* Dots de paginação */
#hero-block .hb-banner-dots {
    position: absolute;
    bottom: .65rem; left: 50%; transform: translateX(-50%);
    z-index: 10;
    display: flex; gap: .35rem;
    align-items: center;
}
#hero-block .hb-banner-dot {
    width: 7px; height: 7px;
    border-radius: 50%;
    background: rgba(255,255,255,.55);
    border: 1px solid rgba(255,255,255,.7);
    cursor: pointer;
    transition: background .2s, transform .2s;
}
#hero-block .hb-banner-dot.active {
    background: #fff;
    transform: scale(1.25);
}
#hero-block .hb-photo-inner {
    position: absolute; inset: 0;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center; gap: .65rem;
}
#hero-block .hb-photo-avatar {
    width: 78px; height: 78px; border-radius: 50%;
    background: linear-gradient(135deg, #7A97A8, #5E7C8D);
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 4px 18px rgba(94,124,141,.25);
}
#hero-block .hb-photo-label {
    font-size: .72rem; color: #8A8178;
}
#hero-block .hb-photo-fade {
    position: absolute; bottom: 0; left: 0; right: 0; height: 35%;
    background: linear-gradient(to top, rgba(0,0,0,.18), transparent);
}

/* ══ METRIC CARDS — dentro da coluna esquerda ══ */
#hero-block .hb-metrics {
    position: relative;
    overflow: hidden;
    padding: 0 1.6rem;
}
#hero-block .hb-metrics-inner {
    display: flex;
    flex-wrap: nowrap;
    gap: .5rem;
    overflow-x: auto;
    overflow-y: hidden;
    scroll-snap-type: x mandatory;
    -webkit-overflow-scrolling: touch;
    padding-bottom: .2rem;
    scrollbar-width: thin;
    scrollbar-color: rgba(94,124,141,0.3) transparent;
}
#hero-block .hb-metrics-inner::-webkit-scrollbar {
    height: 3px;
}
#hero-block .hb-metrics-inner::-webkit-scrollbar-track {
    background: transparent;
}
#hero-block .hb-metrics-inner::-webkit-scrollbar-thumb {
    background: rgba(94,124,141,0.25);
    border-radius: 2px;
}
/* Botões de navegação do scroll */
#hero-block .hb-scroll-btn {
    position: absolute;
    top: 50%; transform: translateY(-50%);
    z-index: 10;
    width: 26px; height: 26px;
    border-radius: 50%;
    border: 1px solid rgba(0,0,0,0.12);
    background: rgba(255,255,255,0.9);
    color: #5E7C8D;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(0,0,0,0.10);
    transition: background .18s, box-shadow .18s;
    padding: 0;
}
#hero-block .hb-scroll-btn:hover {
    background: #fff;
    box-shadow: 0 4px 14px rgba(0,0,0,0.14);
    color: #4D6977;
}
#hero-block .hb-scroll-btn-left  { left: .15rem; }
#hero-block .hb-scroll-btn-right { right: .15rem; }

/* Fade nas bordas laterais */
#hero-block .hb-metrics::before,
#hero-block .hb-metrics::after {
    content: '';
    position: absolute;
    top: 0; bottom: 0;
    width: 32px;
    z-index: 5;
    pointer-events: none;
}
#hero-block .hb-metrics::before {
    left: 0;
    background: linear-gradient(to right, rgba(247,243,238,0.85), transparent);
}
#hero-block .hb-metrics::after {
    right: 0;
    background: linear-gradient(to left, rgba(247,243,238,0.85), transparent);
}

/* Cards — flex item + visual */
#hero-block .hb-card {
    flex: 0 0 auto;
    min-width: 120px;
    scroll-snap-align: start;
    display: flex; align-items: center; gap: .55rem;
    padding: .55rem .7rem;
    border-radius: 10px;
    background: rgba(255,255,255,.62);
    border: 1px solid rgba(255,255,255,.55);
    backdrop-filter: blur(10px);
    cursor: pointer;
    transition: background .25s, border-color .25s, box-shadow .25s, transform .25s;
    box-shadow: 0 2px 8px rgba(0,0,0,.04);
}
@media (max-width: 1400px) {
    #hero-block .hb-card { min-width: 110px; }
}
@media (max-width: 1100px) {
    #hero-block .hb-card { min-width: 100px; gap: .45rem; }
}
#hero-block .hb-card:hover {
    background: rgba(255,255,255,.85);
    border-color: rgba(94,124,141,.22);
    box-shadow: 0 6px 20px rgba(0,0,0,.07);
    transform: translateY(-2px);
}
#hero-block .hb-card-icon {
    width: 36px; height: 36px; border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    font-size: .88rem; flex-shrink: 0;
}
#hero-block .hb-card-info { min-width: 0; flex: 1; }
#hero-block .hb-card-value {
    font-size: 1.35rem; font-weight: 800; color: #3A3735;
    line-height: 1; letter-spacing: -.02em;
    white-space: nowrap;
}
#hero-block .hb-card-label {
    font-size: .62rem; font-weight: 600;
    text-transform: uppercase; letter-spacing: .05em;
    color: #8A8178; margin-top: .04rem;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
#hero-block .hb-card-sub {
    font-size: .58rem; margin-top: .08rem;
    font-weight: 500;
    white-space: nowrap;
}

/* Indicador de alerta suave */
#hero-block .hb-alert-dot {
    width: 7px; height: 7px; border-radius: 50%;
    background: #B9786F;
    flex-shrink: 0;
    animation: hb-pulse 2.5s infinite;
}
@keyframes hb-pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50%       { opacity: .55; transform: scale(.72); }
}
</style>

@php
    $bannerFoto      = \App\Models\LayoutConfig::getValue('banner_foto', '');
    $bannerNome      = \App\Models\LayoutConfig::getValue('banner_nome', 'JOSÉ OLIVEIRA');
    $bannerSubtitulo = \App\Models\LayoutConfig::getValue('banner_subtitulo', 'Organização, transparência e resultado.');
    $bannerDescricao = \App\Models\LayoutConfig::getValue('banner_descricao', 'Gestão pública eficiente e integrada.');
@endphp

{{-- ═══ HERO SECTION ═══ --}}
<div class="hb-hero">
    <div class="hb-inner px-4 lg:px-6">

        {{-- TEXTO + CTAs --}}
        <div style="flex:1;min-width:0;">

            {{-- Nome e textos configuráveis --}}
            <h1 class="hb-name">{{ $bannerNome }}</h1>
            @if($bannerSubtitulo)
                <p class="hb-subtitle">{{ $bannerSubtitulo }}</p>
            @endif
            @if($bannerDescricao)
                <p class="hb-desc">{{ $bannerDescricao }}</p>
            @endif

            {{-- Botões --}}
            <div style="display:flex;flex-wrap:wrap;gap:.75rem;margin-bottom:1.5rem;">
                <a href="{{ route('solicitacoes.create') }}" class="hb-btn-primary">
                    <i class="fas fa-plus-circle"></i>
                    Nova Demanda
                </a>
                <a href="{{ route('relatorios.index') }}" class="hb-btn-ghost">
                    <i class="fas fa-chart-bar"></i>
                    Ver Relatórios
                </a>
            </div>

            {{-- METRIC CARDS — dentro da coluna esquerda --}}
            <div class="hb-metrics" x-data="{ canScrollLeft: false, canScrollRight: true }"
                 x-init="
                    const el = $refs.metricsScroll;
                    const update = () => {
                        canScrollLeft  = el.scrollLeft > 4;
                        canScrollRight = el.scrollLeft < (el.scrollWidth - el.clientWidth - 4);
                    };
                    el.addEventListener('scroll', update, { passive: true });
                    update();
                    new ResizeObserver(update).observe(el);
                 ">

                {{-- Seta esquerda --}}
                <button
                    x-show="canScrollLeft"
                    x-cloak
                    @click="$refs.metricsScroll.scrollBy({ left: -280, behavior: 'smooth' })"
                    class="hb-scroll-btn hb-scroll-btn-left"
                    aria-label="Rolar para esquerda"
                >
                    <i class="fas fa-chevron-left" style="font-size:.7rem;"></i>
                </button>

                <div class="hb-metrics-inner" x-ref="metricsScroll">

                    {{-- TAREFAS --}}
                    <div class="hb-card">
                        <div class="hb-card-icon"
                             style="background:rgba(122,151,168,.18);border:1px solid rgba(122,151,168,.22);">
                            <i class="fas fa-tasks" style="color:#5E7C8D;"></i>
                        </div>
                        <div class="hb-card-info">
                            <div class="hb-card-value">25</div>
                            <div class="hb-card-label">Tarefas</div>
                            <div class="hb-card-sub" style="color:#5E7C8D;">pendentes</div>
                        </div>
                    </div>

                    {{-- AGENDA --}}
                    <div class="hb-card">
                        <div class="hb-card-icon"
                             style="background:rgba(200,154,98,.18);border:1px solid rgba(200,154,98,.22);">
                            <i class="fas fa-calendar-check" style="color:#B78652;"></i>
                        </div>
                        <div class="hb-card-info">
                            <div class="hb-card-value">5</div>
                            <div class="hb-card-label">Agenda</div>
                            <div class="hb-card-sub" style="color:#B78652;">próx. eventos</div>
                        </div>
                    </div>

                    {{-- ENGAJAMENTO --}}
                    <div class="hb-card">
                        <div class="hb-card-icon"
                             style="background:rgba(126,159,139,.18);border:1px solid rgba(126,159,139,.22);">
                            <i class="fas fa-users" style="color:#5a8a6e;"></i>
                        </div>
                        <div class="hb-card-info">
                            <div class="hb-card-value">3.572</div>
                            <div class="hb-card-label">Engajamento</div>
                            <div class="hb-card-sub" style="color:#5a8a6e;">apoiadores</div>
                        </div>
                    </div>

                    {{-- DEMANDAS --}}
                    <div class="hb-card">
                        <div class="hb-card-icon"
                             style="background:rgba(122,151,168,.18);border:1px solid rgba(122,151,168,.22);">
                            <i class="fas fa-inbox" style="color:#5E7C8D;"></i>
                        </div>
                        <div class="hb-card-info">
                            <div class="hb-card-value">48</div>
                            <div class="hb-card-label">Demandas</div>
                            <div class="hb-card-sub" style="color:#5E7C8D;">abertas</div>
                        </div>
                    </div>

                    {{-- PROCESSOS --}}
                    <div class="hb-card">
                        <div class="hb-card-icon"
                             style="background:rgba(126,159,139,.18);border:1px solid rgba(126,159,139,.22);">
                            <i class="fas fa-project-diagram" style="color:#5a8a6e;"></i>
                        </div>
                        <div class="hb-card-info">
                            <div class="hb-card-value">17</div>
                            <div class="hb-card-label">Processos</div>
                            <div class="hb-card-sub" style="color:#5a8a6e;">em andamento</div>
                        </div>
                    </div>

                    {{-- RECLAMAÇÕES --}}
                    <div class="hb-card" style="border-color:rgba(185,120,111,.22);">
                        <div class="hb-card-icon"
                             style="background:rgba(185,120,111,.16);border:1px solid rgba(185,120,111,.22);">
                            <i class="fas fa-exclamation-circle" style="color:#A5665D;"></i>
                        </div>
                        <div class="hb-card-info">
                            <div style="display:flex;align-items:center;gap:.4rem;">
                                <div class="hb-card-value">9</div>
                                <div class="hb-alert-dot"></div>
                            </div>
                            <div class="hb-card-label">Reclamações</div>
                            <div class="hb-card-sub" style="color:#A5665D;">pendentes</div>
                        </div>
                    </div>

                    {{-- ENTIDADES --}}
                    <div class="hb-card">
                        <div class="hb-card-icon"
                             style="background:rgba(126,159,139,.18);border:1px solid rgba(126,159,139,.22);">
                            <i class="fas fa-building" style="color:#5a8a6e;"></i>
                        </div>
                        <div class="hb-card-info">
                            <div class="hb-card-value">62</div>
                            <div class="hb-card-label">Entidades</div>
                            <div class="hb-card-sub" style="color:#5a8a6e;">cadastradas</div>
                        </div>
                    </div>

                    {{-- FINANÇAS --}}
                    <div class="hb-card">
                        <div class="hb-card-icon"
                             style="background:rgba(200,154,98,.18);border:1px solid rgba(200,154,98,.22);">
                            <i class="fas fa-wallet" style="color:#B78652;"></i>
                        </div>
                        <div class="hb-card-info">
                            <div class="hb-card-value">72%</div>
                            <div class="hb-card-label">Finanças</div>
                            <div class="hb-card-sub" style="color:#B78652;">monitorado</div>
                        </div>
                    </div>

                </div>

                {{-- Seta direita --}}
                <button
                    x-show="canScrollRight"
                    x-cloak
                    @click="$refs.metricsScroll.scrollBy({ left: 280, behavior: 'smooth' })"
                    class="hb-scroll-btn hb-scroll-btn-right"
                    aria-label="Rolar para direita"
                >
                    <i class="fas fa-chevron-right" style="font-size:.7rem;"></i>
                </button>

            </div>
            {{-- END hb-metrics --}}

        </div>

        {{-- BANNER LATERAL (carousel) --}}
        <div class="hb-photo-wrap" style="display:none;" id="hb-photo-lg"
             x-data="hbBannerCarousel()" x-init="init()">
            <div class="hb-photo-glow"></div>
            <div class="hb-photo-frame">
                @if($bannerFoto)
                    <img :src="slides[current]"
                         alt="{{ $bannerNome }}"
                         style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:opacity .45s ease;">
                @else
                    <div class="hb-photo-inner">
                        <div class="hb-photo-avatar">
                            <i class="fas fa-image" style="color:#fff;font-size:2rem;"></i>
                        </div>
                        <span class="hb-photo-label">Imagem do Banner</span>
                    </div>
                @endif
                <div class="hb-photo-fade"></div>

                {{-- Setas --}}
                @if($bannerFoto)
                <button class="hb-banner-arrow hb-banner-arrow-left"
                        @click="prev()" aria-label="Anterior">
                    <i class="fas fa-chevron-left" style="font-size:.7rem;"></i>
                </button>
                <button class="hb-banner-arrow hb-banner-arrow-right"
                        @click="next()" aria-label="Próximo">
                    <i class="fas fa-chevron-right" style="font-size:.7rem;"></i>
                </button>

                {{-- Dots --}}
                <div class="hb-banner-dots">
                    <template x-for="(s, i) in slides" :key="i">
                        <span class="hb-banner-dot"
                              :class="{ active: current === i }"
                              @click="current = i"></span>
                    </template>
                </div>
                @endif
            </div>
        </div>
        <style>
            @media (min-width: 1024px) { #hb-photo-lg { display: block !important; } }
        </style>
        <script>
        function hbBannerCarousel() {
            return {
                slides: [
                    @if($bannerFoto)
                        '{{ asset('storage/' . $bannerFoto) }}'
                    @endif
                ],
                current: 0,
                timer: null,
                init() {
                    if (this.slides.length > 1) {
                        this.timer = setInterval(() => this.next(), 4500);
                    }
                },
                next() { this.current = (this.current + 1) % this.slides.length; },
                prev() { this.current = (this.current - 1 + this.slides.length) % this.slides.length; },
            };
        }
        </script>

    </div>
</div>


</div>
{{-- FIM DO HERO BANNER --}}

{{-- ═══════════════════════════════════════════════════════
     BLOCO LEGADO — conteúdo preservado com dark theme
     Escopo isolado #legacy-section
═══════════════════════════════════════════════════════ --}}
<div id="legacy-section" class="mx-auto max-w-7xl px-4 pb-2">

<style>
/* ══════════════════════════════════════════════════════
   LIGHT OVERRIDE — bloco principal (escopo #legacy-section)
   Visual institucional sofisticado govtech premium
══════════════════════════════════════════════════════ */

/* ── CONTAINER GERAL ── */
#legacy-section {
    background: transparent;
    border-radius: 0;
    padding: 0;
    border: none;
    box-shadow: none;
}
#legacy-section::before { display: none; }

/* ── CARDS ── */
#legacy-section .overflow-hidden.rounded-xl {
    border-radius: 14px !important;
    background: rgba(255,255,255,0.72) !important;
    border: 1px solid rgba(255,255,255,0.55) !important;
    box-shadow: 0 4px 16px rgba(0,0,0,0.06) !important;
    backdrop-filter: blur(8px) !important;
}
#legacy-section [class*="bg-white"]:not([class*="bg-white/"]):not(.hb-card) {
    background: rgba(255,255,255,0.72) !important;
}
#legacy-section [class*="bg-gray-50"] {
    background: rgba(244,241,236,0.65) !important;
}
#legacy-section [class*="border-gray-200"] {
    border-color: rgba(0,0,0,0.07) !important;
}
#legacy-section [class*="shadow-sm"] {
    box-shadow: 0 4px 16px rgba(0,0,0,0.06) !important;
}

/* ── TEXTOS ── */
#legacy-section [class*="text-gray-900"] { color: #3A3735 !important; }
#legacy-section [class*="text-gray-800"] { color: #4A4744 !important; }
#legacy-section [class*="text-gray-700"] { color: #5B5752 !important; }
#legacy-section [class*="text-gray-600"] { color: #7A7269 !important; }
#legacy-section [class*="text-gray-500"] { color: #8A8178 !important; }
#legacy-section [class*="text-gray-400"] { color: #9A9188 !important; }

/* ── TÍTULOS ── */
#legacy-section h1, #legacy-section h2, #legacy-section h3,
#legacy-section h4, #legacy-section h5, #legacy-section h6 {
    color: #3A3735 !important;
}

/* ── BADGES institucional ── */
#legacy-section [class*="bg-blue-100"]   { background: rgba(94,124,141,.14)  !important; color: #3d6070 !important; border: 1px solid rgba(94,124,141,.22)  !important; }
#legacy-section [class*="bg-green-100"]  { background: rgba(126,159,139,.14) !important; color: #4a7a5e !important; border: 1px solid rgba(126,159,139,.22) !important; }
#legacy-section [class*="bg-red-100"]    { background: rgba(185,120,111,.14) !important; color: #7a3e35 !important; border: 1px solid rgba(185,120,111,.22) !important; }
#legacy-section [class*="bg-amber-100"]  { background: rgba(200,154,98,.14)  !important; color: #8a6030 !important; border: 1px solid rgba(200,154,98,.22)  !important; }
#legacy-section [class*="bg-cyan-100"]   { background: rgba(94,124,141,.14)  !important; color: #3d6070 !important; border: 1px solid rgba(94,124,141,.22)  !important; }
#legacy-section [class*="bg-purple-100"] { background: rgba(122,125,141,.14) !important; color: #4a4d6a !important; border: 1px solid rgba(122,125,141,.22) !important; }

/* ── ALERTAS ── */
#legacy-section [class*="bg-blue-50"]  { background: rgba(94,124,141,.08)  !important; border-color: rgba(94,124,141,.22)  !important; }
#legacy-section [class*="bg-green-50"] { background: rgba(126,159,139,.08) !important; border-color: rgba(126,159,139,.22) !important; }
#legacy-section [class*="bg-red-50"]   { background: rgba(185,120,111,.08) !important; border-color: rgba(185,120,111,.22) !important; }
#legacy-section [class*="bg-amber-50"] { background: rgba(200,154,98,.08)  !important; border-color: rgba(200,154,98,.22)  !important; }
#legacy-section [class*="border-blue-200"]  { border-color: rgba(94,124,141,.25)  !important; }
#legacy-section [class*="border-green-200"] { border-color: rgba(126,159,139,.25) !important; }
#legacy-section [class*="border-red-200"]   { border-color: rgba(185,120,111,.25) !important; }
#legacy-section [class*="text-blue-700"]    { color: #3d6070 !important; }
#legacy-section [class*="text-green-700"]   { color: #4a7a5e !important; }
#legacy-section [class*="text-red-700"]     { color: #7a3e35 !important; }
#legacy-section [class*="text-amber-700"]   { color: #8a6030 !important; }

/* ── BORDAS COLORIDAS ── */
#legacy-section [class*="border-red-500"]  { border-color: rgba(185,120,111,.45) !important; }
#legacy-section [class*="border-blue-500"] { border-color: rgba(94,124,141,.45)  !important; }
#legacy-section [class*="text-red-600"]    { color: #A5665D !important; }
#legacy-section [class*="text-green-600"]  { color: #5a8a6e !important; }
#legacy-section [class*="text-blue-600"]   { color: #5E7C8D !important; }
#legacy-section [class*="text-cyan-600"]   { color: #5E7C8D !important; }
#legacy-section [class*="text-amber-500"]  { color: #B78652 !important; }

/* ── PROGRESS BAR ── */
#legacy-section [class*="bg-gray-200"] { background: rgba(0,0,0,.08) !important; }
#legacy-section [class*="bg-green-600"] { background: linear-gradient(90deg, #5a8a6e, #7E9F8B) !important; }

/* ── LISTAS ── */
#legacy-section li { color: #5B5752 !important; }

/* ── SEPARADORES ── */
#legacy-section hr { border-color: rgba(0,0,0,.07) !important; }

/* ── DIVISORES INTERNOS ── */
#legacy-section [class*="border-b"] { border-color: rgba(0,0,0,.07) !important; }
</style>

<div class="p-0">
    <div class="text-center">
            <h1 class="mb-4 text-3xl font-bold text-gray-900">Dashboard ALERT</h1>
            <p class="mb-4 text-lg text-gray-600">Bem-vindo, {{ optional(auth()->user())->name ?? 'Visitante' }}!</p>

            {{-- Aba Rápida --}}
            <x-card class="mt-4 overflow-hidden p-0">
                <div class="px-4 py-3" style="background: linear-gradient(135deg, rgba(94,124,141,0.12), rgba(77,105,119,0.08)); border-bottom: 1px solid rgba(94,124,141,0.15);">
                    <h3 class="flex items-center justify-center gap-2 text-base font-semibold" style="color:#3d6070;">
                        <i class="fas fa-bolt" style="color:#5E7C8D;"></i>
                        Aba Rápida - Links Úteis
                    </h3>
                </div>
                <div class="p-4">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                        <a href="https://www.marica.rj.gov.br/orgao/ictim/" target="_blank" class="quick-link-btn">
                            <i class="fas fa-microchip fa-2x mb-2" style="opacity:.85;"></i>
                            <span class="font-semibold">ICTIM</span>
                            <small class="text-center" style="opacity:.8;">Instituto de Ciência, Tecnologia e Inovação</small>
                        </a>
                        <a href="https://www.marica.rj.gov.br/" target="_blank" class="quick-link-btn">
                            <i class="fas fa-city fa-2x mb-2" style="opacity:.85;"></i>
                            <span class="font-semibold">Prefeitura</span>
                            <small class="text-center" style="opacity:.8;">Site Oficial de Maricá</small>
                        </a>
                        <a href="https://www.marica.rj.gov.br/transparencia/" target="_blank" class="quick-link-btn">
                            <i class="fas fa-chart-bar fa-2x mb-2" style="opacity:.85;"></i>
                            <span class="font-semibold">Transparência</span>
                            <small class="text-center" style="opacity:.8;">Portal da Transparência</small>
                        </a>
                        <a href="https://www.eptmarica.rj.gov.br/" target="_blank" class="quick-link-btn">
                            <i class="fas fa-bus fa-2x mb-2" style="opacity:.85;"></i>
                            <span class="font-semibold">EPT</span>
                            <small class="text-center" style="opacity:.8;">Empresa Pública de Transportes</small>
                        </a>
                    </div>

                    <div class="mt-3 grid grid-cols-1 md:grid-cols-3 gap-3">
                        <a href="https://www.marica.rj.gov.br/noticias/" target="_blank" class="quick-link-btn">
                            <i class="fas fa-newspaper fa-2x mb-2" style="opacity:.85;"></i>
                            <span class="font-semibold">Notícias</span>
                            <small class="text-center" style="opacity:.8;">Últimas Notícias</small>
                        </a>
                        <a href="https://marica.rj.leg.br/" target="_blank" class="quick-link-btn">
                            <i class="fas fa-landmark fa-2x mb-2" style="opacity:.85;"></i>
                            <span class="font-semibold">Câmara</span>
                            <small class="text-center" style="opacity:.8;">Câmara Municipal de Maricá</small>
                        </a>
                        <a href="https://www.marica.rj.gov.br/fale-conosco/" target="_blank" class="quick-link-btn">
                            <i class="fas fa-phone fa-2x mb-2" style="opacity:.85;"></i>
                            <span class="font-semibold">Fale Conosco</span>
                            <small class="text-center" style="opacity:.8;">Central 156</small>
                        </a>
                    </div>
                </div>
            </x-card>
            <style>
            .quick-link-btn {
                display: flex; flex-direction: column; align-items: center; justify-content: center;
                border-radius: 10px; padding: 1rem .75rem;
                background: linear-gradient(135deg, #5E7C8D, #4D6977);
                color: #fff; text-decoration: none;
                transition: all .2s ease;
                box-shadow: 0 3px 10px rgba(94,124,141,.22);
            }
            .quick-link-btn:hover {
                background: linear-gradient(135deg, #4D6977, #3C5864);
                transform: translateY(-2px);
                box-shadow: 0 6px 18px rgba(94,124,141,.32);
                color: #fff;
            }
            </style>

            {{-- Estatísticas Principais --}}
            <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <x-card>
                    <div class="flex items-center">
                        <div class="shrink-0">
                            <i class="fas fa-users fa-2x text-alert-primary"></i>
                        </div>
                        <div class="ml-3 grow">
                            <h5 class="mb-1 text-sm font-medium text-gray-600">Total Apoiadores</h5>
                            <h2 class="mb-0 text-2xl font-bold text-gray-900">{{ $totalApoiadores ?? 0 }}</h2>
                        </div>
                    </div>
                </x-card>

                <x-card>
                    <div class="flex justify-between">
                        <div>
                            <h5 class="mb-1 text-sm font-medium text-gray-600">Tarefas Urgentes</h5>
                            <h2 class="mb-0 text-2xl font-bold text-gray-900">{{ $estatisticas['tarefas_urgentes'] ?? 0 }}</h2>
                        </div>
                        <div class="self-center">
                            <i class="fas fa-exclamation-triangle fa-3x text-amber-500"></i>
                        </div>
                    </div>
                </x-card>

                <x-card>
                    <div class="flex items-center">
                        <div class="shrink-0">
                            <i class="fas fa-tasks fa-2x text-alert-primary"></i>
                        </div>
                        <div class="ml-3 grow">
                            <h5 class="mb-1 text-sm font-medium text-gray-600">Demandas Urgentes</h5>
                            <h2 class="mb-0 text-2xl font-bold text-gray-900">{{ $demandasUrgentes ?? 0 }}</h2>
                        </div>
                    </div>
                </x-card>

                <x-card>
                    <div class="flex items-center">
                        <div class="shrink-0">
                            <i class="fas fa-comments fa-2x text-alert-primary"></i>
                        </div>
                        <div class="ml-3 grow">
                            <h5 class="mb-1 text-sm font-medium text-gray-600">Engajamentos</h5>
                            <h2 class="mb-0 text-2xl font-bold text-gray-900">{{ $totalEngajamentos ?? 0 }}</h2>
                        </div>
                    </div>
                </x-card>
            </div>

            {{-- Área de Impedimentos --}}
            <x-card class="mt-4 border-l-4 border-red-500">
                <x-slot:header>
                    <h3 class="flex items-center gap-2 text-lg font-semibold text-red-700">
                        <i class="fas fa-ban"></i>
                        Área de Impedimentos
                    </h3>
                </x-slot:header>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <x-card class="bg-gray-50 text-center">
                        <i class="fas fa-exclamation-circle fa-3x mb-3 text-red-600"></i>
                        <h4 class="text-2xl font-bold text-red-600">{{ $impedimentosAtivos ?? 0 }}</h4>
                        <p class="mb-0 text-gray-600">Impedimentos Ativos</p>
                    </x-card>
                    <x-card class="bg-gray-50 text-center">
                        <i class="fas fa-clock fa-3x mb-3 text-amber-500"></i>
                        <h4 class="text-2xl font-bold text-amber-500">{{ $impedimentosPendentes ?? 0 }}</h4>
                        <p class="mb-0 text-gray-600">Pendentes de Resolução</p>
                    </x-card>
                    <x-card class="bg-gray-50 text-center">
                        <i class="fas fa-check-circle fa-3x mb-3 text-green-600"></i>
                        <h4 class="text-2xl font-bold text-green-600">{{ $impedimentosResolvidos ?? 0 }}</h4>
                        <p class="mb-0 text-gray-600">Resolvidos este Mês</p>
                    </x-card>
                </div>

                <div class="mt-4">
                    <h6 class="mb-3 text-sm font-medium text-gray-500">Tipos de Impedimentos:</h6>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="flex items-center gap-2">
                            <x-badge variant="danger">Infraestrutura</x-badge>
                            <small class="text-gray-600">{{ $impedimentosInfraestrutura ?? 0 }}</small>
                        </div>
                        <div class="flex items-center gap-2">
                            <x-badge variant="warning">Licenciamento</x-badge>
                            <small class="text-gray-600">{{ $impedimentosLicenciamento ?? 0 }}</small>
                        </div>
                        <div class="flex items-center gap-2">
                            <x-badge variant="info">Recursos</x-badge>
                            <small class="text-gray-600">{{ $impedimentosRecursos ?? 0 }}</small>
                        </div>
                        <div class="flex items-center gap-2">
                            <x-badge variant="secondary">Outros</x-badge>
                            <small class="text-gray-600">{{ $impedimentosOutros ?? 0 }}</small>
                        </div>
                    </div>
                </div>
            </x-card>

            {{-- Área de Obras --}}
            <x-card class="mt-4 border-l-4 border-blue-500">
                <x-slot:header>
                    <h3 class="flex items-center gap-2 text-lg font-semibold text-blue-700">
                        <i class="fas fa-hard-hat"></i>
                        Área de Obras
                    </h3>
                </x-slot:header>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <x-card class="bg-gray-50 text-center">
                        <i class="fas fa-play-circle fa-3x mb-3 text-blue-600"></i>
                        <h4 class="text-2xl font-bold text-blue-600">{{ $obrasEmAndamento ?? 0 }}</h4>
                        <p class="mb-0 text-gray-600">Em Andamento</p>
                    </x-card>
                    <x-card class="bg-gray-50 text-center">
                        <i class="fas fa-pause-circle fa-3x mb-3 text-amber-500"></i>
                        <h4 class="text-2xl font-bold text-amber-500">{{ $obrasPausadas ?? 0 }}</h4>
                        <p class="mb-0 text-gray-600">Pausadas</p>
                    </x-card>
                    <x-card class="bg-gray-50 text-center">
                        <i class="fas fa-check-circle fa-3x mb-3 text-green-600"></i>
                        <h4 class="text-2xl font-bold text-green-600">{{ $obrasConcluidas ?? 0 }}</h4>
                        <p class="mb-0 text-gray-600">Concluídas</p>
                    </x-card>
                    <x-card class="bg-gray-50 text-center">
                        <i class="fas fa-calendar-alt fa-3x mb-3 text-cyan-600"></i>
                        <h4 class="text-2xl font-bold text-cyan-600">{{ $obrasPrevistas ?? 0 }}</h4>
                        <p class="mb-0 text-gray-600">Previstas</p>
                    </x-card>
                </div>

                <div class="mt-4">
                    <h6 class="mb-3 text-sm font-medium text-gray-500">Categorias de Obras:</h6>
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                        <div class="flex items-center gap-2">
                            <x-badge variant="primary">Infraestrutura</x-badge>
                            <small class="text-gray-600">{{ $obrasInfraestrutura ?? 0 }}</small>
                        </div>
                        <div class="flex items-center gap-2">
                            <x-badge variant="success">Saúde</x-badge>
                            <small class="text-gray-600">{{ $obrasSaude ?? 0 }}</small>
                        </div>
                        <div class="flex items-center gap-2">
                            <x-badge variant="info">Educação</x-badge>
                            <small class="text-gray-600">{{ $obrasEducacao ?? 0 }}</small>
                        </div>
                        <div class="flex items-center gap-2">
                            <x-badge variant="warning">Transporte</x-badge>
                            <small class="text-gray-600">{{ $obrasTransporte ?? 0 }}</small>
                        </div>
                        <div class="flex items-center gap-2">
                            <x-badge variant="secondary">Segurança</x-badge>
                            <small class="text-gray-600">{{ $obrasSeguranca ?? 0 }}</small>
                        </div>
                        <div class="flex items-center gap-2">
                            <x-badge variant="secondary">Outros</x-badge>
                            <small class="text-gray-600">{{ $obrasOutros ?? 0 }}</small>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <h6 class="mb-2 text-sm font-medium text-gray-500">Progresso Geral das Obras:</h6>
                    <div class="h-6 w-full overflow-hidden rounded-full bg-gray-200">
                        <div class="flex h-full items-center justify-center rounded-full bg-green-600 text-xs font-semibold text-white" style="width: {{ $progressoObras ?? 0 }}%">
                            {{ $progressoObras ?? 0 }}% Concluído
                        </div>
                    </div>
                    <small class="mt-1 block text-gray-500">Meta: 85% de conclusão até o final do ano</small>
                </div>
            </x-card>

        </div>
    </div>
</div>
{{-- FIM BLOCO LEGADO --}}

{{-- ═══════════════════════════════════════════════════════
     BLOCO: ATIVIDADES RECENTES + DEMANDAS E PROCESSOS
     Painel panorâmico — escopo isolado #ar-block
═══════════════════════════════════════════════════════ --}}
<div id="ar-block" class="mt-6 px-4 mx-auto max-w-7xl">

<style>
/* ══════════════════════════════════════════════════════
   ATIVIDADES RECENTES + DEMANDAS — #ar-block
   CSS completamente isolado
══════════════════════════════════════════════════════ */

/* ── PANEL CONTAINER ── */
#ar-block .ar-panel {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    background: rgba(255,255,255,0.72);
    border: 1px solid rgba(255,255,255,0.55);
    box-shadow: 0 4px 20px rgba(0,0,0,0.07);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}
#ar-block .ar-panel::before { display: none; }
#ar-block .ar-panel::after  { display: none; }

/* ── LAYOUT ── */
#ar-block .ar-layout {
    display: flex;
    flex-direction: column;
    position: relative; z-index: 1;
}
@media (min-width: 1024px) { #ar-block .ar-layout { flex-direction: row; } }

/* ── SIDES ── */
#ar-block .ar-side {
    padding: 1.35rem 1.5rem;
    display: flex;
    flex-direction: column;
    gap: .9rem;
}
#ar-block .ar-side-left  { flex: 1.55; min-width: 0; }
#ar-block .ar-side-right {
    flex: 1; min-width: 0;
    border-top: 1px solid rgba(0,0,0,0.07);
}
@media (min-width: 1024px) {
    #ar-block .ar-side-right { border-top: none; border-left: 1px solid rgba(0,0,0,0.07); }
}

/* ── BLOCK HEADER ── */
#ar-block .ar-header {
    display: flex; align-items: center; gap: .6rem;
    padding-bottom: .7rem;
    border-bottom: 1px solid rgba(0,0,0,0.08);
}
#ar-block .ar-header-icon {
    width: 28px; height: 28px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: .75rem; flex-shrink: 0;
    background: rgba(94,124,141,0.14); border: 1px solid rgba(94,124,141,0.22);
}
#ar-block .ar-header-title {
    font-size: .76rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: .09em;
    color: #4A4744;
    text-shadow: none;
}
#ar-block .ar-header-line {
    flex: 1; height: 1px;
    background: linear-gradient(90deg, rgba(94,124,141,0.25), transparent);
}
#ar-block .ar-header-nav {
    display: flex; align-items: center; gap: .3rem;
}
#ar-block .ar-nav-btn {
    width: 22px; height: 22px; border-radius: 6px;
    display: flex; align-items: center; justify-content: center;
    background: rgba(94,124,141,0.08); border: 1px solid rgba(94,124,141,0.18);
    color: #6A7D8F; font-size: .6rem; cursor: pointer;
    transition: background .2s, color .2s;
}
#ar-block .ar-nav-btn:hover { background: rgba(94,124,141,0.18); color: #3d6070; border-color: rgba(94,124,141,0.3); }

/* ══ ACTIVITY CARDS ══ */
#ar-block .ar-cards-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: .65rem;
}
#ar-block .ar-card {
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid rgba(0,0,0,0.07);
    background: rgba(244,241,236,0.65);
    transition: border-color .25s, transform .25s, box-shadow .25s;
    cursor: pointer;
}
#ar-block .ar-card:hover {
    border-color: rgba(94,124,141,0.22);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.07);
    background: rgba(255,255,255,0.85);
}

/* Imagem / área visual */
#ar-block .ar-card-img {
    height: 100px;
    position: relative;
    overflow: hidden;
    display: flex; align-items: center; justify-content: center;
}
#ar-block .ar-card-img-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(to bottom, transparent 40%, rgba(236,231,225,0.75) 100%);
    z-index: 1;
}
#ar-block .ar-img-farm {
    background: linear-gradient(135deg, rgba(126,159,139,0.45), rgba(90,125,100,0.55));
    background-color: #c5d9cd;
}
#ar-block .ar-img-meeting {
    background: linear-gradient(135deg, rgba(94,124,141,0.45), rgba(77,105,119,0.55));
    background-color: #c0cdd5;
}

/* Ícone central na imagem */
#ar-block .ar-card-img-icon {
    font-size: 2.6rem;
    position: relative; z-index: 2;
    opacity: .55;
}

/* Badge no topo da imagem */
#ar-block .ar-card-badge {
    position: absolute; top: .55rem; left: .55rem; z-index: 3;
    display: inline-flex; align-items: center; gap: .3rem;
    padding: .18rem .55rem; border-radius: 20px;
    font-size: .62rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: .05em;
    background: rgba(94,124,141,0.18); color: #3d6070;
    border: 1px solid rgba(94,124,141,0.25);
}

/* Corpo do card */
#ar-block .ar-card-body { padding: .65rem .75rem; }
#ar-block .ar-card-title {
    font-size: .82rem; font-weight: 700;
    color: #3A3735; margin-bottom: .25rem;
}
#ar-block .ar-card-desc {
    font-size: .68rem; color: #7A7269;
    margin-bottom: .3rem; line-height: 1.4;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
#ar-block .ar-card-meta {
    font-size: .62rem; color: #8A8178;
    display: flex; align-items: center; gap: .3rem;
}
#ar-block .ar-card-meta i { font-size: .55rem; }

/* ══ DONUT CHART ══ */
#ar-block .ar-donut-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    margin: .25rem auto;
    width: 150px; height: 150px;
}
#ar-block .ar-donut-center {
    position: absolute;
    text-align: center;
    pointer-events: none;
}
#ar-block .ar-donut-value {
    font-size: 2.2rem; font-weight: 800; color: #3A3735; line-height: 1;
    text-shadow: none;
}
#ar-block .ar-donut-label {
    font-size: .62rem; color: #7A7269;
    text-transform: uppercase; letter-spacing: .06em; margin-top: .15rem;
}

/* ── LEGENDA ── */
#ar-block .ar-legend {
    display: flex; flex-direction: column; gap: .35rem;
}
#ar-block .ar-legend-item {
    display: flex; align-items: center; justify-content: space-between;
}
#ar-block .ar-legend-left {
    display: flex; align-items: center; gap: .45rem;
}
#ar-block .ar-legend-dot {
    width: 10px; height: 10px; border-radius: 3px; flex-shrink: 0;
}
#ar-block .ar-legend-text {
    font-size: .7rem; color: #5B5752;
}
#ar-block .ar-legend-pct {
    font-size: .65rem; color: #8A8178;
}

/* ── QUICK STATS BAR ── */
#ar-block .ar-stats-bar {
    display: flex; justify-content: space-around;
    padding: .6rem .5rem;
    border-radius: 10px;
    background: rgba(244,241,236,0.65);
    border: 1px solid rgba(0,0,0,0.07);
}
#ar-block .ar-stat { text-align: center; }
#ar-block .ar-stat-value { font-size: .85rem; font-weight: 700; }
#ar-block .ar-stat-label { font-size: .58rem; color: #8A8178; text-transform: uppercase; letter-spacing: .04em; }
</style>

<div class="ar-panel">
    <div class="ar-layout">

        {{-- ══════════════════════════════════
             ESQUERDO: ATIVIDADES RECENTES
        ══════════════════════════════════ --}}
        <div class="ar-side ar-side-left">

            <div class="ar-header">
                <div class="ar-header-icon">
                    <i class="fas fa-stream" style="color:#5E7C8D;"></i>
                </div>
                <span class="ar-header-title">Atividades Recentes</span>
                <span class="ar-header-line"></span>
                <div class="ar-header-nav">
                    <button class="ar-nav-btn"><i class="fas fa-chevron-left"></i></button>
                    <button class="ar-nav-btn"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>

            <div class="ar-cards-grid">

                {{-- CARD 1: Fazendinha --}}
                <div class="ar-card">
                    <div class="ar-card-img ar-img-farm">
                        <div class="ar-card-img-overlay"></div>
                        <i class="fas fa-mountain ar-card-img-icon" style="color:rgba(120,200,100,.8);"></i>
                        <span class="ar-card-badge"
                              style="background:rgba(0,180,255,.2);color:#00d4ff;border:1px solid rgba(0,180,255,.25);">
                            Mandato
                        </span>
                    </div>
                    <div class="ar-card-body">
                        <div class="ar-card-title">Fazendinha</div>
                        <div class="ar-card-desc">Confira gan hibolore Esperança</div>
                        <div class="ar-card-meta">
                            <i class="fas fa-file-alt"></i>
                            Relatório &nbsp;·&nbsp; 28 de Abril de 2026
                        </div>
                    </div>
                </div>

                {{-- CARD 2: Reunião com empresários --}}
                <div class="ar-card">
                    <div class="ar-card-img ar-img-meeting">
                        <div class="ar-card-img-overlay"></div>
                        <i class="fas fa-handshake ar-card-img-icon" style="color:rgba(100,160,220,.8);"></i>
                        <span class="ar-card-badge"
                              style="background:rgba(0,200,120,.2);color:#34d399;border:1px solid rgba(0,200,120,.25);">
                            Encontro
                        </span>
                    </div>
                    <div class="ar-card-body">
                        <div class="ar-card-title">Reunião com empresários</div>
                        <div class="ar-card-desc">Proposta já sé respeto</div>
                        <div class="ar-card-meta">
                            <i class="fas fa-calendar-check"></i>
                            Agenda &nbsp;·&nbsp; 26 de Abril de 2026
                        </div>
                    </div>
                </div>

            </div>
        </div>
        {{-- END esquerdo --}}

        {{-- ══════════════════════════════════
             DIREITO: DEMANDAS E PROCESSOS
        ══════════════════════════════════ --}}
        <div class="ar-side ar-side-right">

            <div class="ar-header">
                <div class="ar-header-icon">
                    <i class="fas fa-chart-pie" style="color:#5E7C8D;"></i>
                </div>
                <span class="ar-header-title">Demandas e Processos</span>
                <span class="ar-header-line"></span>
                <span style="font-size:.65rem;color:#8A8178;cursor:pointer;">
                    <i class="fas fa-expand-alt"></i>
                </span>
            </div>

            {{-- Donut SVG --}}
            <div class="ar-donut-wrap">
                <svg viewBox="0 0 130 130" width="150" height="150">
                    <defs>
                        <filter id="ar-glow-blue">
                            <feGaussianBlur stdDeviation="2" result="b"/>
                            <feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge>
                        </filter>
                    </defs>
                    {{-- Track --}}
                    <circle cx="65" cy="65" r="50"
                        fill="none" stroke="rgba(0,0,0,.08)" stroke-width="17"/>
                    {{-- Azul petróleo: 18 novas --}}
                    <circle cx="65" cy="65" r="50" fill="none"
                        stroke="#7A97A8" stroke-width="17"
                        stroke-dasharray="113 188" stroke-dashoffset="0"
                        transform="rotate(-90 65 65)" stroke-linecap="round"/>
                    {{-- Verde institucional: 12 qualificadas --}}
                    <circle cx="65" cy="65" r="50" fill="none"
                        stroke="#7E9F8B" stroke-width="17"
                        stroke-dasharray="75 226" stroke-dashoffset="-113"
                        transform="rotate(-90 65 65)" stroke-linecap="round"/>
                    {{-- Âmbar queimado: 7 encaminhadas --}}
                    <circle cx="65" cy="65" r="50" fill="none"
                        stroke="#C89A62" stroke-width="17"
                        stroke-dasharray="44 257" stroke-dashoffset="-188"
                        transform="rotate(-90 65 65)" stroke-linecap="round"/>
                    {{-- Muted: 11 concluídas --}}
                    <circle cx="65" cy="65" r="50" fill="none"
                        stroke="rgba(0,0,0,.14)" stroke-width="17"
                        stroke-dasharray="69 232" stroke-dashoffset="-232"
                        transform="rotate(-90 65 65)" stroke-linecap="round"/>
                </svg>
                <div class="ar-donut-center">
                    <div class="ar-donut-value">48</div>
                    <div class="ar-donut-label">Demandas</div>
                </div>
            </div>

            {{-- Legenda --}}
            <div class="ar-legend">
                @foreach([
                    ['#7A97A8', '18 novas',        '37.5%'],
                    ['#7E9F8B', '12 qualificadas', '25.0%'],
                    ['#C89A62', '7 encaminhadas',  '14.6%'],
                    ['rgba(0,0,0,.18)', '11 concluídas', '22.9%'],
                ] as [$color, $label, $pct])
                <div class="ar-legend-item">
                    <div class="ar-legend-left">
                        <span class="ar-legend-dot" style="background:{{ $color }};"></span>
                        <span class="ar-legend-text">{{ $label }}</span>
                    </div>
                    <span class="ar-legend-pct">{{ $pct }}</span>
                </div>
                @endforeach
            </div>

            {{-- Quick stats bar --}}
            <div class="ar-stats-bar">
                <div class="ar-stat">
                    <div class="ar-stat-value" style="color:#7A97A8;">18</div>
                    <div class="ar-stat-label">novas</div>
                </div>
                <div style="width:1px;background:rgba(0,0,0,0.07);"></div>
                <div class="ar-stat">
                    <div class="ar-stat-value" style="color:#7E9F8B;">12</div>
                    <div class="ar-stat-label">em análise</div>
                </div>
                <div style="width:1px;background:rgba(0,0,0,0.07);"></div>
                <div class="ar-stat">
                    <div class="ar-stat-value" style="color:#C89A62;">7</div>
                    <div class="ar-stat-label">em enc.</div>
                </div>
            </div>

        </div>
        {{-- END direito --}}

    </div>
</div>
{{-- END ar-panel --}}

</div>
{{-- FIM DO BLOCO ATIVIDADES RECENTES + DEMANDAS --}}

{{-- ═══════════════════════════════════════════════════════
     BLOCO: ENGAJAMENTO E COMUNICAÇÃO + CALENDÁRIO
     Painel panorâmico — escopo isolado #ec-block
═══════════════════════════════════════════════════════ --}}
<div id="ec-block" class="mt-6 px-4 mx-auto max-w-7xl">

<style>
/* ══════════════════════════════════════════════════════
   ENGAJAMENTO & COMUNICAÇÃO + CALENDÁRIO — #ec-block
   CSS totalmente isolado
══════════════════════════════════════════════════════ */

/* ── PANEL CONTAINER ── */
#ec-block .ec-panel {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    background: rgba(255,255,255,0.72);
    border: 1px solid rgba(255,255,255,0.55);
    box-shadow: 0 4px 20px rgba(0,0,0,0.07);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}
#ec-block .ec-panel::before { display: none; }
#ec-block .ec-panel::after  { display: none; }

/* ── LAYOUT HORIZONTAL ── */
#ec-block .ec-layout {
    display: flex;
    flex-direction: column;
    position: relative;
    z-index: 1;
}
@media (min-width: 1024px) {
    #ec-block .ec-layout { flex-direction: row; }
}

/* ── SIDE PANELS ── */
#ec-block .ec-side {
    padding: 1.35rem 1.5rem;
    display: flex;
    flex-direction: column;
    gap: .95rem;
}
#ec-block .ec-side-left  { flex: 1.55; min-width: 0; }
#ec-block .ec-side-right { flex: 1; min-width: 0; border-top: 1px solid rgba(0,0,0,0.07); }
@media (min-width: 1024px) {
    #ec-block .ec-side-right { border-top: none; border-left: 1px solid rgba(0,0,0,0.07); }
}

/* ── BLOCK HEADER ── */
#ec-block .ec-header {
    display: flex;
    align-items: center;
    gap: .6rem;
    padding-bottom: .7rem;
    border-bottom: 1px solid rgba(0,0,0,0.08);
}
#ec-block .ec-header-icon {
    width: 28px; height: 28px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: .75rem;
    flex-shrink: 0;
    background: rgba(94,124,141,0.14);
    border: 1px solid rgba(94,124,141,0.22);
}
#ec-block .ec-header-title {
    font-size: .76rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .09em;
    color: #4A4744;
    text-shadow: none;
}
#ec-block .ec-header-line {
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, rgba(94,124,141,0.25), transparent);
}
#ec-block .ec-header-nav {
    font-size: .68rem;
    color: #7A7269;
    font-weight: 600;
    letter-spacing: .05em;
    cursor: pointer;
    transition: color .2s;
}
#ec-block .ec-header-nav:hover { color: #3d6070; }

/* ══ ENGAGE CARDS — 3 colunas ══ */
#ec-block .ec-cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: .6rem;
}
#ec-block .ec-card {
    border-radius: 14px;
    padding: 1rem .95rem;
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    gap: .3rem;
    cursor: pointer;
    transition: transform .22s, filter .22s;
}
#ec-block .ec-card:hover { transform: translateY(-3px); filter: brightness(1.1); }
#ec-block .ec-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 38%;
    background: linear-gradient(to bottom, rgba(255,255,255,.055), transparent);
    border-radius: 14px 14px 0 0;
    pointer-events: none;
}

/* Card azul — Apoiadores */
#ec-block .ec-card-blue {
    background: linear-gradient(145deg, #7A97A8, #6E8797);
    border: 1px solid rgba(122,151,168,.3);
    box-shadow: 0 4px 14px rgba(122,151,168,.22);
}
/* Card verde — Interações */
#ec-block .ec-card-green {
    background: linear-gradient(145deg, #7E9F8B, #6F907B);
    border: 1px solid rgba(126,159,139,.3);
    box-shadow: 0 4px 14px rgba(126,159,139,.22);
}
/* Card laranja — Tarefas */
#ec-block .ec-card-orange {
    background: linear-gradient(145deg, #C89A62, #B78652);
    border: 1px solid rgba(200,154,98,.3);
    box-shadow: 0 4px 14px rgba(200,154,98,.22);
}

/* ── CARD ICON CIRCLE ── */
#ec-block .ec-icon-wrap {
    width: 38px; height: 38px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: .95rem;
    margin-bottom: .25rem;
    flex-shrink: 0;
}

/* ── CARD NUMBERS ── */
#ec-block .ec-card-big {
    font-size: 1.8rem;
    font-weight: 800;
    line-height: 1;
    letter-spacing: -.02em;
    color: #fff;
}
#ec-block .ec-card-label {
    font-size: .7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .07em;
    color: rgba(255,255,255,0.75);
}
#ec-block .ec-card-sub {
    font-size: .62rem;
    color: rgba(255,255,255,0.65);
    margin-top: .1rem;
    letter-spacing: .02em;
}

/* ══ CALENDÁRIO ══ */
#ec-block .ec-cal-header {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 2px;
    margin-bottom: 2px;
}
#ec-block .ec-cal-dow {
    text-align: center;
    font-size: .62rem;
    font-weight: 600;
    color: #8A8178;
    padding: .2rem 0;
    letter-spacing: .04em;
}
#ec-block .ec-cal-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 2px;
}
#ec-block .ec-cal-day {
    aspect-ratio: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    font-size: .68rem;
    color: #5B5752;
    cursor: pointer;
    transition: background .18s, color .18s;
    position: relative;
}
#ec-block .ec-cal-day:hover { background: rgba(94,124,141,0.12); color: #3d6070; }
#ec-block .ec-cal-day.today {
    background: linear-gradient(135deg, #7A97A8, #6E8797);
    color: #fff;
    font-weight: 700;
    box-shadow: 0 2px 8px rgba(122,151,168,0.28);
}
#ec-block .ec-cal-day.has-dot::after {
    content: '';
    position: absolute;
    bottom: 2px;
    left: 50%;
    transform: translateX(-50%);
    width: 3px; height: 3px;
    border-radius: 50%;
    background: #C89A62;
}
#ec-block .ec-cal-day.today.has-dot::after { background: rgba(255,255,255,.8); }

/* ══ AGENDA ══ */
#ec-block .ec-agenda-title {
    font-size: .68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .07em;
    color: #7A7269;
    margin-bottom: .45rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
#ec-block .ec-agenda-sub { font-size: .6rem; color: #8A8178; font-weight: 400; }
#ec-block .ec-agenda-item {
    display: flex;
    align-items: flex-start;
    gap: .6rem;
    padding: .5rem .55rem;
    border-radius: 9px;
    transition: background .18s;
    margin-bottom: .25rem;
}
#ec-block .ec-agenda-item:hover { background: rgba(94,124,141,0.06); }
#ec-block .ec-agenda-time {
    font-size: .62rem;
    color: #7A7269;
    width: 36px;
    flex-shrink: 0;
    padding-top: .1rem;
    letter-spacing: .02em;
}
#ec-block .ec-agenda-body { flex: 1; min-width: 0; }
#ec-block .ec-agenda-name {
    font-size: .75rem;
    font-weight: 600;
    color: #3A3735;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
#ec-block .ec-agenda-dot-row {
    display: flex;
    align-items: center;
    gap: .3rem;
    margin-top: .15rem;
}
#ec-block .ec-agenda-dot {
    width: 5px; height: 5px;
    border-radius: 50%;
    flex-shrink: 0;
}
#ec-block .ec-agenda-score {
    font-size: .6rem;
    color: #8A8178;
}
</style>

<div class="ec-panel">
    <div class="ec-layout">

        {{-- ══════════════════════════════════
             ESQUERDO: ENGAJAMENTO E COMUNICAÇÃO
        ══════════════════════════════════ --}}
        <div class="ec-side ec-side-left">

            <div class="ec-header">
                <div class="ec-header-icon">
                    <i class="fas fa-comments" style="color:#5E7C8D;"></i>
                </div>
                <span class="ec-header-title">Engajamento e Comunicação</span>
                <span class="ec-header-line"></span>
            </div>

            <div class="ec-cards">

                {{-- APOIADORES — azul petróleo --}}
                <div class="ec-card ec-card-blue">
                    <div class="ec-icon-wrap"
                         style="background:rgba(255,255,255,0.22);">
                        <i class="fas fa-users" style="color:#fff;"></i>
                    </div>
                    <div class="ec-card-big">3.572</div>
                    <div class="ec-card-label">apoiadores</div>
                    <div class="ec-card-sub">3.572 Ativos &nbsp;·&nbsp; 63 Novos</div>
                </div>

                {{-- INTERAÇÕES — verde institucional --}}
                <div class="ec-card ec-card-green">
                    <div class="ec-icon-wrap"
                         style="background:rgba(255,255,255,0.22);">
                        <i class="fas fa-handshake" style="color:#fff;"></i>
                    </div>
                    <div style="display:flex;align-items:baseline;gap:.3rem;">
                        <div class="ec-card-big">7</div>
                        <span style="font-size:.8rem;font-weight:700;color:rgba(255,255,255,0.75);">novas</span>
                    </div>
                    <div class="ec-card-label">interações</div>
                    <div class="ec-card-sub">7 Encontros &nbsp;·&nbsp; 62 Dados</div>
                </div>

                {{-- TAREFAS ENCERRADAS — âmbar queimado --}}
                <div class="ec-card ec-card-orange">
                    <div class="ec-icon-wrap"
                         style="background:rgba(255,255,255,0.22);">
                        <i class="fas fa-bolt" style="color:#fff;"></i>
                    </div>
                    <div class="ec-card-big">473</div>
                    <div class="ec-card-label">tarefas encerradas</div>
                    <div class="ec-card-sub">6 por mês &nbsp;·&nbsp; média</div>
                </div>

            </div>
        </div>
        {{-- END esquerdo --}}

        {{-- ══════════════════════════════════
             DIREITO: CALENDÁRIO + AGENDA
        ══════════════════════════════════ --}}
        <div class="ec-side ec-side-right">

            {{-- Header --}}
            <div class="ec-header">
                <div class="ec-header-icon">
                    <i class="fas fa-calendar-alt" style="color:#C89A62;"></i>
                </div>
                <span class="ec-header-title">Calendário</span>
                <span class="ec-header-line" style="background:linear-gradient(90deg,rgba(255,160,50,.28),transparent);"></span>
                <span class="ec-header-nav">ABR &rsaquo;</span>
            </div>

            {{-- Calendário Abril 2026 --}}
            {{-- Abril 1 = Quarta-feira (coluna 3 base-0, ordem: D S T Q Q S S) --}}
            @php
            $calEc = [
                [null,null],[null,null],[null,null],
                [1,'has-dot'],[2,''],[3,''],[4,''],
                [5,''],[6,'has-dot'],[7,''],[8,''],[9,''],[10,''],[11,''],
                [12,''],[13,''],[14,''],[15,'has-dot'],[16,''],[17,''],[18,''],
                [19,''],[20,''],[21,''],[22,''],[23,'has-dot'],[24,'today has-dot'],[25,''],
                [26,''],[27,'has-dot'],[28,''],[29,''],[30,''],[null,null],[null,null],
            ];
            @endphp

            <div class="ec-cal-header">
                @foreach(['D','S','T','Q','Q','S','S'] as $dow)
                <div class="ec-cal-dow">{{ $dow }}</div>
                @endforeach
            </div>
            <div class="ec-cal-grid">
                @foreach($calEc as [$day, $cls])
                <div class="ec-cal-day {{ $cls }}">{{ $day }}</div>
                @endforeach
            </div>

            {{-- Agenda de Hoje --}}
            <div>
                <div class="ec-agenda-title">
                    Agenda de Hoje
                    <span class="ec-agenda-sub">6 itens deste dia</span>
                </div>

                <div class="ec-agenda-item"
                     style="border-left:2.5px solid #f87171;background:rgba(248,113,113,.06);">
                    <span class="ec-agenda-time">09:00</span>
                    <div class="ec-agenda-body">
                        <div class="ec-agenda-name">Reunião de Assessores</div>
                        <div class="ec-agenda-dot-row">
                            <span class="ec-agenda-dot" style="background:#f87171;box-shadow:0 0 4px rgba(248,113,113,.5);"></span>
                            <span class="ec-agenda-score">0.0</span>
                        </div>
                    </div>
                </div>

                <div class="ec-agenda-item"
                     style="border-left:2.5px solid #ffa726;background:rgba(255,167,38,.06);">
                    <span class="ec-agenda-time">11:30</span>
                    <div class="ec-agenda-body">
                        <div class="ec-agenda-name">Atendimento a Cidadãos</div>
                        <div class="ec-agenda-dot-row">
                            <span class="ec-agenda-dot" style="background:#ffa726;box-shadow:0 0 4px rgba(255,167,38,.5);"></span>
                            <span class="ec-agenda-score">0.34</span>
                        </div>
                    </div>
                </div>

                <div class="ec-agenda-item"
                     style="border-left:2.5px solid #00d4ff;background:rgba(0,212,255,.06);">
                    <span class="ec-agenda-time">12:30</span>
                    <div class="ec-agenda-body">
                        <div class="ec-agenda-name">Briefing Comunicação</div>
                        <div class="ec-agenda-dot-row">
                            <span class="ec-agenda-dot" style="background:#00d4ff;box-shadow:0 0 4px rgba(0,212,255,.5);"></span>
                            <span class="ec-agenda-score">5.6</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        {{-- END direito --}}

    </div>
</div>
{{-- END ec-panel --}}

</div>
{{-- FIM DO BLOCO ENGAJAMENTO + CALENDÁRIO --}}

{{-- ═══════════════════════════════════════════════════════
     BLOCO: GESTÃO INTERNA — visão compact (mini cards)
     Escopo isolado #gim-block
═══════════════════════════════════════════════════════ --}}
<div id="gim-block" class="mt-6 px-4 mx-auto max-w-7xl">

<style>
/* ══════════════════════════════════════════════════════
   GESTÃO INTERNA MINI — #gim-block (CSS isolado)
══════════════════════════════════════════════════════ */

#gim-block .gim-panel {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    background: rgba(255,255,255,0.72);
    border: 1px solid rgba(255,255,255,0.55);
    box-shadow: 0 4px 20px rgba(0,0,0,0.07);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    padding: 1.4rem 1.6rem 1.2rem;
}
#gim-block .gim-panel::before { display: none; }

/* ── HEADER ── */
#gim-block .gim-header {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 1rem; position: relative; z-index: 1;
}
#gim-block .gim-header-left {
    display: flex; align-items: center; gap: .65rem;
}
#gim-block .gim-header-icon {
    width: 34px; height: 34px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: .85rem; flex-shrink: 0;
    background: rgba(94,124,141,0.14); border: 1px solid rgba(94,124,141,0.22);
}
#gim-block .gim-header-title {
    font-size: .8rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: .07em;
    color: #4A4744;
}
#gim-block .gim-ver-mais {
    font-size: .72rem; font-weight: 600;
    color: #5E7C8D;
    text-decoration: none; opacity: .85;
    transition: opacity .2s;
    display: flex; align-items: center; gap: .3rem;
}
#gim-block .gim-ver-mais:hover { opacity: 1; color: #3d6070; }

/* ── GRID DE MINI CARDS ── */
#gim-block .gim-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: .75rem;
    position: relative; z-index: 1;
}
@media (min-width: 640px)  { #gim-block .gim-grid { grid-template-columns: repeat(2, 1fr); } }
@media (min-width: 1024px) { #gim-block .gim-grid { grid-template-columns: repeat(4, 1fr); } }

/* ── MINI CARD BASE ── */
#gim-block .gim-card {
    border-radius: 16px;
    padding: 1rem 1.1rem 1rem;
    display: flex; flex-direction: column; gap: .55rem;
    transition: transform .25s, box-shadow .25s;
    cursor: pointer;
}
#gim-block .gim-card:hover { transform: translateY(-3px); }

/* ── CARD AZUL — Tarefas ── */
#gim-block .gim-card-blue {
    background: linear-gradient(145deg, #7A97A8, #6E8797);
    border: 1px solid rgba(122,151,168,.3);
    box-shadow: 0 4px 16px rgba(122,151,168,.22);
}
#gim-block .gim-card-blue:hover { box-shadow: 0 8px 24px rgba(122,151,168,.32); }

/* ── CARD LARANJA — Solicitações ── */
#gim-block .gim-card-orange {
    background: linear-gradient(145deg, #C89A62, #B78652);
    border: 1px solid rgba(200,154,98,.3);
    box-shadow: 0 4px 16px rgba(200,154,98,.22);
}
#gim-block .gim-card-orange:hover { box-shadow: 0 8px 24px rgba(200,154,98,.32); }

/* ── CARD VERMELHO — Reclamações ── */
#gim-block .gim-card-red {
    background: linear-gradient(145deg, #B9786F, #A5665D);
    border: 1px solid rgba(185,120,111,.3);
    box-shadow: 0 4px 16px rgba(185,120,111,.22);
}
#gim-block .gim-card-red:hover { box-shadow: 0 8px 24px rgba(185,120,111,.32); }

/* ── CARD VERDE — Finanças ── */
#gim-block .gim-card-green {
    background: linear-gradient(145deg, #7E9F8B, #6F907B);
    border: 1px solid rgba(126,159,139,.3);
    box-shadow: 0 4px 16px rgba(126,159,139,.22);
}
#gim-block .gim-card-green:hover { box-shadow: 0 8px 24px rgba(126,159,139,.32); }

/* ── ESTRUTURA INTERNA DO CARD ── */
#gim-block .gim-card-top {
    display: flex; align-items: flex-start; justify-content: space-between;
}
#gim-block .gim-card-icon {
    width: 40px; height: 40px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem; flex-shrink: 0;
}
#gim-block .gim-card-count {
    font-size: 1.55rem; font-weight: 800; line-height: 1;
    letter-spacing: -.02em;
}
#gim-block .gim-card-title {
    font-size: .75rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: .06em;
    color: rgba(255,255,255,0.85);
}
#gim-block .gim-card-meta {
    font-size: .68rem; color: rgba(255,255,255,0.7);
    display: flex; flex-wrap: wrap; gap: .3rem;
}
#gim-block .gim-tag {
    display: inline-flex; align-items: center; gap: .25rem;
    padding: .15rem .55rem; border-radius: 20px;
    font-size: .6rem; font-weight: 600;
    border: 1px solid transparent;
}
</style>

<div class="gim-panel">

    <div class="gim-header">
        <div class="gim-header-left">
            <div class="gim-header-icon">
                <i class="fas fa-cogs" style="color:#5E7C8D;"></i>
            </div>
            <span class="gim-header-title">Gestão Interna</span>
        </div>
        <a href="{{ route('tarefas.index') }}" class="gim-ver-mais">
            Ver mais <i class="fas fa-chevron-right" style="font-size:.6rem;"></i>
        </a>
    </div>

    <div class="gim-grid">

        {{-- TAREFAS --}}
        <a href="{{ route('tarefas.index') }}" class="gim-card gim-card-blue" style="text-decoration:none;">
            <div class="gim-card-top">
                <div class="gim-card-icon"
                     style="background:rgba(40,120,255,.2);border:1px solid rgba(40,120,255,.3);">
                    <i class="fas fa-tasks" style="color:#7eb8ff;"></i>
                </div>
                <div class="gim-card-count" style="color:#7eb8ff;text-shadow:0 0 16px rgba(80,160,255,.7);">
                    {{ $estatisticas['tarefas_urgentes'] ?? 18 }}
                </div>
            </div>
            <div class="gim-card-title">Tarefas</div>
            <div class="gim-card-meta">
                <span class="gim-tag" style="background:rgba(40,120,255,.15);border-color:rgba(40,120,255,.25);color:#93c5fd;">
                    <i class="fas fa-circle" style="font-size:.45rem;"></i> Pendentes
                </span>
                <span class="gim-tag" style="background:rgba(255,255,255,.05);border-color:rgba(255,255,255,.1);color:rgba(255,255,255,.45);">
                    Candidatos
                </span>
            </div>
        </a>

        {{-- SOLICITAÇÕES --}}
        <a href="{{ route('solicitacoes.index') }}" class="gim-card gim-card-orange" style="text-decoration:none;">
            <div class="gim-card-top">
                <div class="gim-card-icon"
                     style="background:rgba(255,120,30,.2);border:1px solid rgba(255,120,30,.3);">
                    <i class="fas fa-file-alt" style="color:#fb923c;"></i>
                </div>
                <div class="gim-card-count" style="color:#fb923c;text-shadow:0 0 16px rgba(255,120,30,.6);">
                    {{ $estatisticas['demandas_urgentes'] ?? 5 }}
                </div>
            </div>
            <div class="gim-card-title">Solicitações</div>
            <div class="gim-card-meta">
                <span class="gim-tag" style="background:rgba(255,120,30,.15);border-color:rgba(255,120,30,.25);color:#fdba74;">
                    <i class="fas fa-circle" style="font-size:.45rem;"></i> Em aberto
                </span>
                <span class="gim-tag" style="background:rgba(255,255,255,.05);border-color:rgba(255,255,255,.1);color:rgba(255,255,255,.45);">
                    Fornecedores
                </span>
            </div>
        </a>

        {{-- RECLAMAÇÕES --}}
        <a href="{{ route('reclamacoes.index') }}" class="gim-card gim-card-red" style="text-decoration:none;">
            <div class="gim-card-top">
                <div class="gim-card-icon"
                     style="background:rgba(220,60,60,.2);border:1px solid rgba(220,60,60,.3);">
                    <i class="fas fa-exclamation-circle" style="color:#f87171;"></i>
                </div>
                <div class="gim-card-count" style="color:#f87171;text-shadow:0 0 16px rgba(248,113,113,.6);">
                    {{ $estatisticas['tarefas_urgentes'] ?? 5 }}
                </div>
            </div>
            <div class="gim-card-title">Reclamações</div>
            <div class="gim-card-meta">
                <span class="gim-tag" style="background:rgba(220,60,60,.15);border-color:rgba(220,60,60,.25);color:#fca5a5;">
                    <i class="fas fa-circle" style="font-size:.45rem;"></i> Benefícios
                </span>
                <span class="gim-tag" style="background:rgba(255,255,255,.05);border-color:rgba(255,255,255,.1);color:rgba(255,255,255,.45);">
                    Serviços
                </span>
            </div>
        </a>

        {{-- FINANÇAS --}}
        <a href="{{ route('financas.index') }}" class="gim-card gim-card-green" style="text-decoration:none;">
            <div class="gim-card-top">
                <div class="gim-card-icon"
                     style="background:rgba(40,200,100,.18);border:1px solid rgba(40,200,100,.28);">
                    <i class="fas fa-coins" style="color:#4ade80;"></i>
                </div>
                <div class="gim-card-count" style="color:#4ade80;text-shadow:0 0 16px rgba(74,222,128,.5);">
                    72
                </div>
            </div>
            <div class="gim-card-title">Finanças</div>
            <div class="gim-card-meta">
                <span class="gim-tag" style="background:rgba(40,200,100,.12);border-color:rgba(40,200,100,.22);color:#86efac;">
                    <i class="fas fa-circle" style="font-size:.45rem;"></i> Beneficiário
                </span>
                <span class="gim-tag" style="background:rgba(255,255,255,.05);border-color:rgba(255,255,255,.1);color:rgba(255,255,255,.45);">
                    Interetos
                </span>
            </div>
        </a>

    </div>
</div>

</div>
{{-- FIM DO BLOCO GESTÃO INTERNA MINI --}}

{{-- ═══════════════════════════════════════════════════════
     BLOCO: GESTÃO INTERNA + ANÁLISE TERRITORIAL
     Painel panorâmico estratégico — escopo isolado #gi-block
═══════════════════════════════════════════════════════ --}}
<div id="gi-block" class="mt-6 px-4 pb-8 mx-auto max-w-7xl">

<style>
/* ══════════════════════════════════════════════════════════
   PAINEL PANORÂMICO ESTRATÉGICO — #gi-block
   Escopo isolado: todos os seletores prefixados com #gi-block
══════════════════════════════════════════════════════════ */

/* ── CONTAINER PANORÂMICO PRINCIPAL ── */
#gi-block .gp-panel {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    background: rgba(255,255,255,0.72);
    border: 1px solid rgba(255,255,255,0.55);
    box-shadow: 0 4px 20px rgba(0,0,0,0.07);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

#gi-block .gp-panel::before { display: none; }
#gi-block .gp-panel::after  { display: none; }

/* ── SEPARADOR VERTICAL ENTRE BLOCOS ── */
#gi-block .gp-divider {
    width: 1px;
    background: linear-gradient(
        to bottom,
        transparent 0%,
        rgba(0,0,0,0.1) 20%,
        rgba(0,0,0,0.12) 50%,
        rgba(0,0,0,0.1) 80%,
        transparent 100%
    );
    flex-shrink: 0;
    align-self: stretch;
}

/* ── BLOCO INTERNO (lado esq/dir) ── */
#gi-block .gp-side {
    padding: 1.35rem 1.5rem;
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

/* ── CABEÇALHO DO BLOCO ── */
#gi-block .gp-header {
    display: flex;
    align-items: center;
    gap: .6rem;
    padding-bottom: .75rem;
    border-bottom: 1px solid rgba(0,0,0,0.08);
}
#gi-block .gp-header-icon {
    width: 30px; height: 30px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: .8rem;
    flex-shrink: 0;
    background: rgba(94,124,141,0.14);
    border: 1px solid rgba(94,124,141,0.22);
}
#gi-block .gp-header-title {
    font-size: .78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .1em;
    color: #4A4744;
    text-shadow: none;
}
#gi-block .gp-header-line {
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, rgba(94,124,141,0.25), transparent);
}

/* ══ CARDS DE MÉTRICAS ══ */
#gi-block .gp-cards-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: .6rem;
}
#gi-block .gp-card {
    border-radius: 12px;
    padding: .85rem .9rem;
    position: relative;
    overflow: hidden;
    cursor: pointer;
    transition: transform .22s ease, box-shadow .22s ease, filter .22s ease;
    display: flex;
    flex-direction: column;
    gap: .35rem;
}
#gi-block .gp-card:hover {
    transform: translateY(-3px) scale(1.01);
    filter: brightness(1.12);
}
/* Reflexo superior interno (efeito metálico) */
#gi-block .gp-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 40%;
    background: linear-gradient(to bottom, rgba(255,255,255,.06), transparent);
    border-radius: 12px 12px 0 0;
    pointer-events: none;
}

/* ── CARD AZUL PETRÓLEO (Tarefas, Finanças) ── */
#gi-block .gp-card-blue {
    background: linear-gradient(145deg, #7A97A8, #6E8797);
    border: 1px solid rgba(122,151,168,.3);
    box-shadow: 0 4px 12px rgba(122,151,168,.22);
}
#gi-block .gp-card-blue .gp-card-value {
    color: #fff;
    text-shadow: none;
}

/* ── CARD VERMELHO QUEIMADO (Solicitações) ── */
#gi-block .gp-card-red {
    background: linear-gradient(145deg, #B9786F, #A5665D);
    border: 1px solid rgba(185,120,111,.3);
    box-shadow: 0 4px 12px rgba(185,120,111,.22);
}
#gi-block .gp-card-red .gp-card-value {
    color: #fff;
    text-shadow: none;
}

/* ── CARD ÂMBAR (Reclamações) ── */
#gi-block .gp-card-orange {
    background: linear-gradient(145deg, #C89A62, #B78652);
    border: 1px solid rgba(200,154,98,.3);
    box-shadow: 0 4px 12px rgba(200,154,98,.22);
}
#gi-block .gp-card-orange .gp-card-value {
    color: #fff;
    text-shadow: none;
}

/* ── CARD GLASS (Secretarias, link territorial) ── */
#gi-block .gp-card-glass {
    background: rgba(244,241,236,0.72);
    border: 1px solid rgba(0,0,0,0.09);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    box-shadow: 0 4px 12px rgba(0,0,0,.05);
}
#gi-block .gp-card-glass .gp-card-value {
    color: #5E7C8D;
    text-shadow: none;
}

/* ── ELEMENTOS INTERNOS DO CARD ── */
#gi-block .gp-card-top {
    display: flex;
    align-items: center;
    gap: .45rem;
}
#gi-block .gp-card-icon {
    width: 26px; height: 26px;
    border-radius: 7px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: .72rem;
    flex-shrink: 0;
}
#gi-block .gp-card-label {
    font-size: .72rem;
    font-weight: 600;
    color: rgba(255,255,255,0.82);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    letter-spacing: .02em;
}
#gi-block .gp-card-glass .gp-card-label { color: #5B5752; }
#gi-block .gp-card-value {
    font-size: 1.75rem;
    font-weight: 800;
    line-height: 1;
    letter-spacing: -.02em;
}
#gi-block .gp-card-footer {
    font-size: .62rem;
    color: rgba(255,255,255,0.65);
    letter-spacing: .03em;
    line-height: 1.5;
}
#gi-block .gp-card-glass .gp-card-footer { color: #7A7269; }
#gi-block .gp-card-footer .gp-sep {
    color: rgba(255,255,255,0.35);
    margin: 0 .3em;
}
/* Barra de progresso interna */
#gi-block .gp-mini-bar {
    height: 3px;
    border-radius: 2px;
    background: rgba(255,255,255,0.22);
    overflow: hidden;
    margin-top: .25rem;
}
#gi-block .gp-mini-bar-fill {
    height: 100%;
    border-radius: 2px;
}

/* ══ BLOCO ANÁLISE TERRITORIAL ══ */
#gi-block .gp-map-container {
    border-radius: 12px;
    overflow: hidden;
    position: relative;
    background: linear-gradient(145deg, #E7E2DB, #DDD6CE);
    border: 1px solid rgba(0,0,0,0.08);
    box-shadow: 0 4px 14px rgba(0,0,0,0.06);
    flex: 1;
}
#gi-block .gp-map-container::before { display: none; }
#gi-block .gp-map-container::after  { display: none; }

/* ── LEGENDA DO MAPA ── */
#gi-block .gp-legend {
    display: flex;
    flex-direction: column;
    gap: .4rem;
}
#gi-block .gp-legend-item {
    display: flex;
    align-items: center;
    gap: .5rem;
    font-size: .68rem;
    color: #5B5752;
    letter-spacing: .03em;
}
#gi-block .gp-legend-dot {
    width: 10px; height: 10px;
    border-radius: 3px;
    flex-shrink: 0;
}

/* ── STAT BADGE ── */
#gi-block .gp-stat {
    display: flex;
    align-items: center;
    gap: .5rem;
    padding: .45rem .7rem;
    border-radius: 8px;
    background: rgba(244,241,236,0.65);
    border: 1px solid rgba(0,0,0,0.07);
}
#gi-block .gp-stat-value {
    font-size: .95rem;
    font-weight: 700;
    color: #3A3735;
    line-height: 1;
}
#gi-block .gp-stat-label {
    font-size: .6rem;
    color: #7A7269;
    letter-spacing: .04em;
    text-transform: uppercase;
}
</style>

{{-- ════ PAINEL PANORÂMICO ════ --}}
<div class="gp-panel">
    <div style="display:flex;flex-direction:column;gap:0;position:relative;z-index:1;">

        {{-- Layout horizontal: Gestão Interna | divider | Análise Territorial --}}
        <div style="display:flex;flex-direction:row;min-height:220px;">

            {{-- ══════════════════════════════════
                 BLOCO ESQUERDO: GESTÃO INTERNA
            ══════════════════════════════════ --}}
            <div class="gp-side" style="flex:1.7;min-width:0;">

                {{-- Header --}}
                <div class="gp-header">
                    <div class="gp-header-icon">
                        <i class="fas fa-layer-group" style="color:#5E7C8D;"></i>
                    </div>
                    <span class="gp-header-title">Gestão Interna</span>
                    <span class="gp-header-line"></span>
                </div>

                {{-- Grid de 6 cards: 3 colunas × 2 linhas --}}
                <div class="gp-cards-grid">

                    {{-- TAREFAS — azul petróleo --}}
                    <div class="gp-card gp-card-blue">
                        <div class="gp-card-top">
                            <div class="gp-card-icon" style="background:rgba(255,255,255,0.22);">
                                <i class="fas fa-tasks" style="color:#fff;"></i>
                            </div>
                            <span class="gp-card-label">Tarefas</span>
                        </div>
                        <div class="gp-card-value">26</div>
                        <div class="gp-card-footer">
                            18 pendentes<span class="gp-sep">·</span>8 concluídas
                        </div>
                        <div class="gp-mini-bar">
                            <div class="gp-mini-bar-fill" style="width:31%;background:rgba(255,255,255,0.55);"></div>
                        </div>
                    </div>

                    {{-- SOLICITAÇÕES — vermelho queimado --}}
                    <div class="gp-card gp-card-red">
                        <div class="gp-card-top">
                            <div class="gp-card-icon" style="background:rgba(255,255,255,0.22);">
                                <i class="fas fa-file-signature" style="color:#fff;"></i>
                            </div>
                            <span class="gp-card-label">Solicitações</span>
                        </div>
                        <div class="gp-card-value">9</div>
                        <div class="gp-card-footer">
                            9 planejadas<span class="gp-sep">·</span>8 tarefas
                        </div>
                        <div class="gp-mini-bar">
                            <div class="gp-mini-bar-fill" style="width:88%;background:rgba(255,255,255,0.55);"></div>
                        </div>
                    </div>

                    {{-- RECLAMAÇÕES — âmbar queimado --}}
                    <div class="gp-card gp-card-orange">
                        <div class="gp-card-top">
                            <div class="gp-card-icon" style="background:rgba(255,255,255,0.22);">
                                <i class="fas fa-exclamation-triangle" style="color:#fff;"></i>
                            </div>
                            <span class="gp-card-label">Reclamações</span>
                        </div>
                        <div class="gp-card-value">5</div>
                        <div class="gp-card-footer">
                            4 analisadas<span class="gp-sep">·</span>6 abertas
                        </div>
                        <div class="gp-mini-bar">
                            <div class="gp-mini-bar-fill" style="width:55%;background:rgba(255,255,255,0.55);"></div>
                        </div>
                    </div>

                    {{-- FINANÇAS — azul petróleo --}}
                    <div class="gp-card gp-card-blue">
                        <div class="gp-card-top">
                            <div class="gp-card-icon" style="background:rgba(255,255,255,0.22);">
                                <i class="fas fa-coins" style="color:#fff;"></i>
                            </div>
                            <span class="gp-card-label">Finanças</span>
                        </div>
                        <div class="gp-card-value">72</div>
                        <div class="gp-card-footer">
                            10 lançamentos<span class="gp-sep">·</span>4 vouchers
                        </div>
                        <div class="gp-mini-bar">
                            <div class="gp-mini-bar-fill" style="width:72%;background:rgba(255,255,255,0.55);"></div>
                        </div>
                    </div>

                    {{-- SECRETARIAS E ÓRGÃOS — glass institucional --}}
                    <a href="{{ route('secretarias.index') }}" class="gp-card gp-card-glass" style="text-decoration:none;">
                        <div class="gp-card-top">
                            <div class="gp-card-icon"
                                 style="background:rgba(94,124,141,0.14);border:1px solid rgba(94,124,141,0.2);">
                                <i class="fas fa-building" style="color:#5E7C8D;"></i>
                            </div>
                            <span class="gp-card-label">Secretarias</span>
                        </div>
                        <div class="gp-card-value" style="font-size:1.5rem;">12</div>
                        <div class="gp-card-footer">
                            e Órgãos<span class="gp-sep">·</span>vinculados
                        </div>
                        <div class="gp-mini-bar">
                            <div class="gp-mini-bar-fill" style="width:60%;background:linear-gradient(90deg,#7A97A8,#8AA9BA);"></div>
                        </div>
                    </a>

                    {{-- LINK ANÁLISE TERRITORIAL — verde institucional --}}
                    <a href="{{ route('mapeamento.index') }}" class="gp-card gp-card-green" style="text-decoration:none;">
                        <div class="gp-card-top">
                            <div class="gp-card-icon" style="background:rgba(255,255,255,0.22);">
                                <i class="fas fa-map-marked-alt" style="color:#fff;"></i>
                            </div>
                            <span class="gp-card-label">Territorial</span>
                        </div>
                        <div class="gp-card-value">5</div>
                        <div class="gp-card-footer">
                            análise<span class="gp-sep">·</span>áreas ativas
                        </div>
                        <div class="gp-mini-bar">
                            <div class="gp-mini-bar-fill" style="width:50%;background:rgba(255,255,255,0.55);"></div>
                        </div>
                    </a>

                </div>
                {{-- END gp-cards-grid --}}

            </div>
            {{-- END Gestão Interna --}}

            {{-- Divisor vertical --}}
            <div class="gp-divider" style="display:none;" id="gp-divider-lg"></div>
            <style>
                @media (min-width: 1024px) {
                    #gp-divider-lg { display: block !important; }
                }
            </style>

            {{-- ══════════════════════════════════
                 BLOCO DIREITO: ANÁLISE TERRITORIAL
            ══════════════════════════════════ --}}
            <div class="gp-side" style="flex:1;min-width:0;border-top:1px solid rgba(0,0,0,0.07);"
                 id="gp-right-side">
                <style>
                    @media (min-width:1024px) {
                        #gp-right-side {
                            border-top: none !important;
                        }
                    }
                </style>

                {{-- Header --}}
                <div class="gp-header">
                    <div class="gp-header-icon">
                        <i class="fas fa-globe-americas" style="color:#7E9F8B;"></i>
                    </div>
                    <span class="gp-header-title">
                        Análise Territorial
                    </span>
                    <span class="gp-header-line"></span>
                </div>

                {{-- Mapa holográfico --}}
                <div class="gp-map-container" style="height:148px;">
                    {{-- SVG territórios --}}
                    <div style="position:absolute;inset:0;z-index:2;display:flex;align-items:center;justify-content:center;">
                        <svg viewBox="0 0 280 148" preserveAspectRatio="xMidYMid meet"
                             style="width:100%;height:100%;">
                            <defs>
                                <filter id="gp-gb">
                                    <feGaussianBlur stdDeviation="2.5" result="blur"/>
                                    <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
                                </filter>
                                <filter id="gp-gg">
                                    <feGaussianBlur stdDeviation="2.5" result="blur"/>
                                    <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
                                </filter>
                                <filter id="gp-go">
                                    <feGaussianBlur stdDeviation="2" result="blur"/>
                                    <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
                                </filter>
                            </defs>
                            {{-- Região azul petróleo --}}
                            <polygon points="55,22 115,12 148,42 128,88 75,78"
                                fill="rgba(122,151,168,.35)" stroke="rgba(94,124,141,0.65)" stroke-width="1.2"
                                stroke-linejoin="round"/>
                            {{-- Região verde oliva --}}
                            <polygon points="128,40 185,20 205,58 182,96 136,86"
                                fill="rgba(126,159,139,.35)" stroke="rgba(90,138,110,0.65)" stroke-width="1.2"
                                stroke-linejoin="round"/>
                            {{-- Região cinza cálida --}}
                            <polygon points="75,78 128,88 118,126 62,134 48,104"
                                fill="rgba(180,172,162,.35)" stroke="rgba(150,142,132,0.55)" stroke-width="1.2"
                                stroke-linejoin="round"/>
                            {{-- Região âmbar --}}
                            <polygon points="128,88 182,96 174,132 126,140 118,126"
                                fill="rgba(200,154,98,.35)" stroke="rgba(183,134,82,0.65)" stroke-width="1.2"
                                stroke-linejoin="round"/>
                            {{-- Pontos de interesse --}}
                            <circle cx="100" cy="55" r="4" fill="#7A97A8"/>
                            <circle cx="100" cy="55" r="8" fill="none" stroke="#7A97A8"
                                stroke-width=".8" opacity=".35"/>
                            <circle cx="160" cy="62" r="4" fill="#7E9F8B"/>
                            <circle cx="160" cy="62" r="8" fill="none" stroke="#7E9F8B"
                                stroke-width=".8" opacity=".35"/>
                            <circle cx="88" cy="104" r="3.5" fill="#C89A62"/>
                            <circle cx="148" cy="112" r="3.5" fill="#B9786F"/>
                            <circle cx="130" cy="78" r="2.5" fill="rgba(0,0,0,.25)"/>
                            {{-- Linhas de conexão suaves --}}
                            <line x1="100" y1="55" x2="160" y2="62"
                                stroke="rgba(94,124,141,0.22)" stroke-width=".8" stroke-dasharray="3,3"/>
                            <line x1="160" y1="62" x2="148" y2="112"
                                stroke="rgba(126,159,139,0.18)" stroke-width=".8" stroke-dasharray="3,3"/>
                        </svg>
                    </div>
                    {{-- Overlay de gradiente inferior --}}
                    <div style="position:absolute;bottom:0;left:0;right:0;height:40%;z-index:3;
                                background:linear-gradient(to top,rgba(221,214,206,0.85),transparent);"></div>
                    {{-- Stats rodapé do mapa --}}
                    <div style="position:absolute;bottom:0;left:0;right:0;z-index:4;
                                padding:.4rem .7rem;display:flex;gap:.4rem;justify-content:space-between;">
                        <span style="font-size:.6rem;color:#5E7C8D;font-weight:600;">
                            <i class="fas fa-map-pin" style="font-size:.55rem;margin-right:.2rem;"></i>1.022 pts
                        </span>
                        <span style="font-size:.6rem;color:#7E9F8B;font-weight:600;">
                            <i class="fas fa-th-large" style="font-size:.55rem;margin-right:.2rem;"></i>4 bairros
                        </span>
                        <span style="font-size:.6rem;color:#C89A62;font-weight:600;">
                            <i class="fas fa-vector-square" style="font-size:.55rem;margin-right:.2rem;"></i>5 áreas
                        </span>
                    </div>
                </div>

                {{-- Stats rápidos + legenda --}}
                <div style="display:flex;gap:.75rem;align-items:flex-start;">

                    {{-- Legenda de regiões --}}
                    <div class="gp-legend" style="flex:1;">
                        <div class="gp-legend-item">
                            <span class="gp-legend-dot" style="background:#7A97A8;"></span>
                            Centro Norte
                        </div>
                        <div class="gp-legend-item">
                            <span class="gp-legend-dot" style="background:#7E9F8B;"></span>
                            Zona Leste
                        </div>
                        <div class="gp-legend-item">
                            <span class="gp-legend-dot" style="background:rgba(150,142,132,.8);"></span>
                            Sul Expandido
                        </div>
                        <div class="gp-legend-item">
                            <span class="gp-legend-dot" style="background:#C89A62;"></span>
                            Recife de Ouro
                        </div>
                    </div>

                    {{-- Stat badges --}}
                    <div style="display:flex;flex-direction:column;gap:.35rem;">
                        <div class="gp-stat">
                            <i class="fas fa-users" style="color:#7A97A8;font-size:.7rem;"></i>
                            <div>
                                <div class="gp-stat-value">3.572</div>
                                <div class="gp-stat-label">apoiadores</div>
                            </div>
                        </div>
                        <div class="gp-stat">
                            <i class="fas fa-map-pin" style="color:#7E9F8B;font-size:.7rem;"></i>
                            <div>
                                <div class="gp-stat-value" style="color:#7E9F8B;">1.022</div>
                                <div class="gp-stat-label">pontos</div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
            {{-- END Análise Territorial --}}

        </div>
        {{-- END layout horizontal --}}

    </div>
</div>
{{-- END gp-panel --}}

</div>
{{-- FIM DO BLOCO GESTÃO INTERNA + ANÁLISE TERRITORIAL --}}

@endsection
