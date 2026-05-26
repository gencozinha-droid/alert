@extends('layouts.app')

@section('title', 'Dashboard - ALERT')
@section('page-title', 'Dashboard')

@section('content')

{{-- ═══════════════════════════════════════════════════════
     HERO BANNER + METRIC CARDS
     Break-out full-width — escopo isolado #hero-block
═══════════════════════════════════════════════════════ --}}
<div id="hero-block" class="-mx-4 -mt-4 lg:-mx-6 lg:-mt-6 mb-6">

<style>
/* ══════════════════════════════════════════════════════
   HERO BANNER — #hero-block (CSS isolado)
══════════════════════════════════════════════════════ */

/* ── HERO SECTION ── */
#hero-block .hb-hero {
    position: relative;
    overflow: hidden;
    padding: 2.5rem 2rem 2.25rem;
    background: linear-gradient(160deg, #050f22 0%, #08162e 45%, #0b2040 75%, #050f22 100%);
}
/* Glows radiais de luz */
#hero-block .hb-hero::before {
    content: '';
    position: absolute; inset: 0;
    background:
        radial-gradient(ellipse 58% 80% at 8%  50%, rgba(0,140,255,.13) 0%, transparent 60%),
        radial-gradient(ellipse 38% 55% at 88% 18%, rgba(0,80,200,.09)  0%, transparent 55%),
        radial-gradient(ellipse 28% 45% at 65% 85%, rgba(0,50,130,.07)  0%, transparent 55%);
    pointer-events: none;
}
/* Grid tecnológico */
#hero-block .hb-hero::after {
    content: '';
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(0,180,255,.033) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0,180,255,.033) 1px, transparent 1px);
    background-size: 44px 44px;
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
        align-items: center;
    }
}

/* ── META BADGES ── */
#hero-block .hb-badges {
    display: flex; flex-wrap: wrap; gap: .55rem;
    margin-bottom: 1.4rem;
}
#hero-block .hb-badge {
    display: inline-flex; align-items: center; gap: .35rem;
    padding: .22rem .75rem; border-radius: 20px;
    font-size: .72rem; font-weight: 600;
}

/* ── NOME / TEXTO ── */
#hero-block .hb-name {
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 900;
    color: #fff;
    letter-spacing: -.03em;
    line-height: 1;
    margin-bottom: .5rem;
    text-shadow: 0 2px 30px rgba(0,100,255,.25);
}
#hero-block .hb-subtitle {
    font-size: 1.05rem; font-weight: 600;
    color: #00d4ff;
    margin-bottom: .3rem;
    text-shadow: 0 0 20px rgba(0,212,255,.4);
}
#hero-block .hb-desc {
    font-size: .875rem;
    color: rgba(255,255,255,.4);
    margin-bottom: 2rem;
}

/* ── BOTÕES ── */
#hero-block .hb-btn-primary {
    display: inline-flex; align-items: center; gap: .5rem;
    padding: .75rem 1.6rem; border-radius: 30px;
    font-size: .875rem; font-weight: 700;
    color: #fff; text-decoration: none; border: none; cursor: pointer;
    background: linear-gradient(135deg, #0055cc, #0099dd);
    box-shadow: 0 4px 22px rgba(0,100,220,.42);
    transition: transform .2s, box-shadow .2s, filter .2s;
}
#hero-block .hb-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(0,100,220,.55);
    filter: brightness(1.08); color: #fff;
}
#hero-block .hb-btn-ghost {
    display: inline-flex; align-items: center; gap: .5rem;
    padding: .75rem 1.6rem; border-radius: 30px;
    font-size: .875rem; font-weight: 700;
    color: rgba(255,255,255,.85); text-decoration: none; cursor: pointer;
    background: rgba(255,255,255,.07);
    border: 1px solid rgba(255,255,255,.15);
    transition: background .2s, border-color .2s, transform .2s, color .2s;
}
#hero-block .hb-btn-ghost:hover {
    background: rgba(255,255,255,.12);
    border-color: rgba(0,180,255,.3);
    color: #fff; transform: translateY(-2px);
}

/* ── IMAGEM LATERAL ── */
#hero-block .hb-photo-wrap {
    position: relative; flex-shrink: 0;
}
#hero-block .hb-photo-glow {
    position: absolute; inset: 0;
    background: radial-gradient(ellipse, rgba(0,130,255,.2) 0%, transparent 68%);
    filter: blur(22px);
    transform: scale(1.4); border-radius: 50%;
}
#hero-block .hb-photo-frame {
    position: relative;
    width: 230px; height: 275px;
    border-radius: 20px; overflow: hidden;
    background: linear-gradient(145deg, rgba(0,70,180,.35), rgba(0,30,90,.55));
    border: 1px solid rgba(0,180,255,.22);
}
/* Cantos decorativos */
#hero-block .hb-corner {
    position: absolute;
    width: 20px; height: 20px;
    border-width: 2px; border-style: solid;
    border-color: transparent;
    border-radius: 4px;
}
#hero-block .hb-corner-tl { top:0; left:0;  border-top-color:rgba(0,212,255,.6); border-left-color:rgba(0,212,255,.6); border-radius:14px 0 0 0; }
#hero-block .hb-corner-tr { top:0; right:0; border-top-color:rgba(0,212,255,.6); border-right-color:rgba(0,212,255,.6); border-radius:0 14px 0 0; }
#hero-block .hb-corner-bl { bottom:0; left:0;  border-bottom-color:rgba(0,212,255,.6); border-left-color:rgba(0,212,255,.6); border-radius:0 0 0 14px; }
#hero-block .hb-corner-br { bottom:0; right:0; border-bottom-color:rgba(0,212,255,.6); border-right-color:rgba(0,212,255,.6); border-radius:0 0 14px 0; }
/* Placeholder interno */
#hero-block .hb-photo-inner {
    position: absolute; inset: 0;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center; gap: .65rem;
}
#hero-block .hb-photo-avatar {
    width: 78px; height: 78px; border-radius: 50%;
    background: linear-gradient(135deg, #0066cc, #00b4cc);
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 0 24px rgba(0,160,255,.35);
}
#hero-block .hb-photo-label {
    font-size: .72rem; color: rgba(255,255,255,.28);
}
#hero-block .hb-photo-fade {
    position: absolute; bottom: 0; left: 0; right: 0; height: 35%;
    background: linear-gradient(to top, rgba(0,80,180,.35), transparent);
}

/* ══ METRIC CARDS ══ */
#hero-block .hb-metrics {
    background: linear-gradient(180deg, rgba(0,0,0,.25) 0%, rgba(3,9,26,.9) 100%);
    border-top: 1px solid rgba(0,180,255,.1);
    padding: 1.1rem 2rem;
}
#hero-block .hb-metrics-inner {
    max-width: 80rem; margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: .65rem;
}
@media (min-width: 640px)  { #hero-block .hb-metrics-inner { grid-template-columns: repeat(4, 1fr); } }
@media (min-width: 1024px) { #hero-block .hb-metrics-inner { grid-template-columns: repeat(8, 1fr); } }

#hero-block .hb-card {
    display: flex; align-items: center; gap: .75rem;
    padding: .75rem .9rem;
    border-radius: 14px;
    background: rgba(255,255,255,.045);
    border: 1px solid rgba(255,255,255,.09);
    backdrop-filter: blur(14px);
    cursor: pointer;
    transition: background .25s, border-color .25s, box-shadow .25s, transform .25s;
}
#hero-block .hb-card:hover {
    background: rgba(0,180,255,.08);
    border-color: rgba(0,180,255,.3);
    box-shadow: 0 0 24px rgba(0,180,255,.12), inset 0 0 12px rgba(0,180,255,.05);
    transform: translateY(-2px);
}
#hero-block .hb-card-icon {
    width: 42px; height: 42px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem; flex-shrink: 0;
}
#hero-block .hb-card-info { min-width: 0; }
#hero-block .hb-card-value {
    font-size: 1.65rem; font-weight: 800; color: #fff;
    line-height: 1; letter-spacing: -.02em;
}
#hero-block .hb-card-label {
    font-size: .68rem; font-weight: 600;
    text-transform: uppercase; letter-spacing: .06em;
    color: rgba(255,255,255,.5); margin-top: .05rem;
}
#hero-block .hb-card-sub {
    font-size: .62rem; margin-top: .1rem;
    font-weight: 500;
}

/* Indicador de alerta no card Reclamações */
#hero-block .hb-alert-dot {
    width: 7px; height: 7px; border-radius: 50%;
    background: #ff6b6b;
    box-shadow: 0 0 8px rgba(255,107,107,.7);
    flex-shrink: 0;
    animation: hb-pulse 2s infinite;
}
@keyframes hb-pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50%       { opacity: .6; transform: scale(.75); }
}
</style>

{{-- ═══ HERO SECTION ═══ --}}
<div class="hb-hero">
    <div class="hb-inner px-4 lg:px-6">

        {{-- TEXTO + CTAs --}}
        <div style="flex:1;min-width:0;">
            {{-- Badges de status --}}
            <div class="hb-badges">
                <span class="hb-badge"
                      style="background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.1);color:rgba(255,255,255,.6);">
                    <i class="fas fa-calendar-alt" style="color:#00d4ff;font-size:.65rem;"></i>
                    24 de Abril de 2026
                </span>
                <span class="hb-badge"
                      style="background:rgba(0,180,255,.1);border:1px solid rgba(0,180,255,.2);color:#7dd3fc;">
                    <i class="fas fa-shield-alt" style="font-size:.65rem;"></i>
                    Administrador
                </span>
                <span class="hb-badge"
                      style="background:rgba(0,200,80,.07);border:1px solid rgba(0,200,80,.18);color:#4ade80;">
                    <i class="fas fa-circle" style="font-size:.5rem;"></i>
                    Online
                </span>
            </div>

            {{-- Nome --}}
            <h1 class="hb-name">JOSÉ OLIVEIRA</h1>
            <p class="hb-subtitle">Organização, transparência e resultado.</p>
            <p class="hb-desc">Gestão pública eficiente e integrada.</p>

            {{-- Botões --}}
            <div style="display:flex;flex-wrap:wrap;gap:.75rem;">
                <a href="{{ route('solicitacoes.create') }}" class="hb-btn-primary">
                    <i class="fas fa-plus-circle"></i>
                    Nova Demanda
                </a>
                <a href="{{ route('relatorios.index') }}" class="hb-btn-ghost">
                    <i class="fas fa-chart-bar"></i>
                    Ver Relatórios
                </a>
            </div>
        </div>

        {{-- FOTO LATERAL --}}
        <div class="hb-photo-wrap" style="display:none;" id="hb-photo-lg">
            <div class="hb-photo-glow"></div>
            <div class="hb-photo-frame">
                <div class="hb-photo-inner">
                    <div class="hb-photo-avatar">
                        <i class="fas fa-user" style="color:#fff;font-size:2rem;"></i>
                    </div>
                    <span class="hb-photo-label">Foto do Usuário</span>
                </div>
                <div class="hb-photo-fade"></div>
                <span class="hb-corner hb-corner-tl"></span>
                <span class="hb-corner hb-corner-tr"></span>
                <span class="hb-corner hb-corner-bl"></span>
                <span class="hb-corner hb-corner-br"></span>
            </div>
        </div>
        <style>
            @media (min-width: 1024px) { #hb-photo-lg { display: block !important; } }
        </style>

    </div>
</div>

{{-- ═══ METRIC CARDS ═══ --}}
<div class="hb-metrics">
    <div class="hb-metrics-inner">

        {{-- DEMANDAS --}}
        <div class="hb-card">
            <div class="hb-card-icon"
                 style="background:rgba(0,180,255,.14);border:1px solid rgba(0,180,255,.18);">
                <i class="fas fa-inbox" style="color:#00d4ff;"></i>
            </div>
            <div class="hb-card-info">
                <div class="hb-card-value">48</div>
                <div class="hb-card-label">Demandas</div>
                <div class="hb-card-sub" style="color:#00d4ff;">abertas</div>
            </div>
        </div>

        {{-- PROCESSOS --}}
        <div class="hb-card">
            <div class="hb-card-icon"
                 style="background:rgba(100,200,100,.12);border:1px solid rgba(100,200,100,.18);">
                <i class="fas fa-project-diagram" style="color:#56cf56;"></i>
            </div>
            <div class="hb-card-info">
                <div class="hb-card-value">17</div>
                <div class="hb-card-label">Processos</div>
                <div class="hb-card-sub" style="color:#56cf56;">abertas</div>
            </div>
        </div>

        {{-- RECLAMAÇÕES (alerta) --}}
        <div class="hb-card" style="border-color:rgba(255,107,107,.18);">
            <div class="hb-card-icon"
                 style="background:rgba(255,107,107,.14);border:1px solid rgba(255,107,107,.2);">
                <i class="fas fa-exclamation-circle" style="color:#ff6b6b;"></i>
            </div>
            <div class="hb-card-info" style="flex:1;">
                <div style="display:flex;align-items:center;gap:.45rem;">
                    <div class="hb-card-value">9</div>
                    <div class="hb-alert-dot"></div>
                </div>
                <div class="hb-card-label">Reclamações</div>
                <div class="hb-card-sub" style="color:#ff6b6b;">pendentes</div>
            </div>
        </div>

        {{-- TAREFAS --}}
        <div class="hb-card">
            <div class="hb-card-icon"
                 style="background:rgba(160,100,255,.12);border:1px solid rgba(160,100,255,.18);">
                <i class="fas fa-tasks" style="color:#c3a0ff;"></i>
            </div>
            <div class="hb-card-info">
                <div class="hb-card-value">25</div>
                <div class="hb-card-label">Tarefas</div>
                <div class="hb-card-sub" style="color:#c3a0ff;">pendentes</div>
            </div>
        </div>

        {{-- AGENDA --}}
        <div class="hb-card">
            <div class="hb-card-icon"
                 style="background:rgba(255,160,50,.12);border:1px solid rgba(255,160,50,.18);">
                <i class="fas fa-calendar-check" style="color:#ffb347;"></i>
            </div>
            <div class="hb-card-info">
                <div class="hb-card-value">5</div>
                <div class="hb-card-label">Agenda</div>
                <div class="hb-card-sub" style="color:#ffb347;">próximos eventos</div>
            </div>
        </div>

        {{-- ENGAJAMENTO --}}
        <div class="hb-card">
            <div class="hb-card-icon"
                 style="background:rgba(0,200,180,.12);border:1px solid rgba(0,200,180,.18);">
                <i class="fas fa-users" style="color:#00d4c0;"></i>
            </div>
            <div class="hb-card-info">
                <div class="hb-card-value" style="font-size:1.2rem;">3.572</div>
                <div class="hb-card-label">Engajamento</div>
                <div class="hb-card-sub" style="color:#00d4c0;">apoiadores</div>
            </div>
        </div>

        {{-- ENTIDADES --}}
        <div class="hb-card">
            <div class="hb-card-icon"
                 style="background:rgba(100,200,100,.12);border:1px solid rgba(100,200,100,.18);">
                <i class="fas fa-building" style="color:#56cf56;"></i>
            </div>
            <div class="hb-card-info">
                <div class="hb-card-value">62</div>
                <div class="hb-card-label">Entidades</div>
                <div class="hb-card-sub" style="color:#56cf56;">cadastradas</div>
            </div>
        </div>

        {{-- FINANÇAS --}}
        <div class="hb-card">
            <div class="hb-card-icon"
                 style="background:rgba(255,215,0,.1);border:1px solid rgba(255,215,0,.18);">
                <i class="fas fa-wallet" style="color:#ffd700;"></i>
            </div>
            <div class="hb-card-info">
                <div class="hb-card-value">72%</div>
                <div class="hb-card-label">Finanças</div>
                <div class="hb-card-sub" style="color:#ffd700;">monitorado</div>
            </div>
        </div>

    </div>
</div>
{{-- END hb-metrics --}}

</div>
{{-- FIM DO HERO BANNER --}}

{{-- ═══════════════════════════════════════════════════════
     BLOCO LEGADO — conteúdo preservado com dark theme
     Escopo isolado #legacy-section
═══════════════════════════════════════════════════════ --}}
<div id="legacy-section" class="mx-auto max-w-7xl px-4 pb-2">

<style>
/* ══════════════════════════════════════════════════════
   DARK OVERRIDE — bloco legado (escopo #legacy-section)
   Sobrescreve cores light do Tailwind sem alterar lógica
══════════════════════════════════════════════════════ */

/* ── CONTAINER E CARDS ── */
#legacy-section .overflow-hidden.rounded-xl { border-radius: 18px !important; }
#legacy-section [class*="bg-white"]:not([class*="bg-white/"]) {
    background: rgba(255,255,255,.04) !important;
}
#legacy-section [class*="bg-gray-50"] {
    background: rgba(255,255,255,.04) !important;
}
#legacy-section [class*="border-gray-200"] {
    border-color: rgba(255,255,255,.08) !important;
}
#legacy-section [class*="shadow-sm"] {
    box-shadow: 0 4px 20px rgba(0,0,0,.3), inset 0 1px 0 rgba(255,255,255,.05) !important;
}

/* ── TEXTOS ── */
#legacy-section [class*="text-gray-900"] { color: rgba(255,255,255,.88) !important; }
#legacy-section [class*="text-gray-800"] { color: rgba(255,255,255,.80) !important; }
#legacy-section [class*="text-gray-700"] { color: rgba(255,255,255,.70) !important; }
#legacy-section [class*="text-gray-600"] { color: rgba(255,255,255,.55) !important; }
#legacy-section [class*="text-gray-500"] { color: rgba(255,255,255,.42) !important; }
#legacy-section [class*="text-gray-400"] { color: rgba(255,255,255,.32) !important; }

/* ── TÍTULOS DE SEÇÃO ── */
#legacy-section h1, #legacy-section h2, #legacy-section h3,
#legacy-section h4, #legacy-section h5, #legacy-section h6 {
    color: rgba(255,255,255,.9) !important;
}

/* ── BADGES (x-badge) ── */
#legacy-section [class*="bg-blue-100"]   { background: rgba(0,100,255,.18) !important; color: #93c5fd !important; border: 1px solid rgba(0,100,255,.25) !important; }
#legacy-section [class*="bg-green-100"]  { background: rgba(0,180,80,.18)  !important; color: #86efac !important; border: 1px solid rgba(0,180,80,.25)  !important; }
#legacy-section [class*="bg-red-100"]    { background: rgba(220,0,0,.18)   !important; color: #fca5a5 !important; border: 1px solid rgba(220,0,0,.25)   !important; }
#legacy-section [class*="bg-amber-100"]  { background: rgba(255,140,0,.18) !important; color: #fcd34d !important; border: 1px solid rgba(255,140,0,.25) !important; }
#legacy-section [class*="bg-cyan-100"]   { background: rgba(0,180,220,.18) !important; color: #67e8f9 !important; border: 1px solid rgba(0,180,220,.25) !important; }
#legacy-section [class*="bg-purple-100"] { background: rgba(130,80,220,.18)!important; color: #d8b4fe !important; border: 1px solid rgba(130,80,220,.25)!important; }

/* ── ALERTAS (x-alert) ── */
#legacy-section [class*="bg-blue-50"]  { background: rgba(0,100,255,.1) !important; border-color: rgba(0,100,255,.25)  !important; }
#legacy-section [class*="bg-green-50"] { background: rgba(0,180,80,.1)  !important; border-color: rgba(0,180,80,.25)   !important; }
#legacy-section [class*="bg-red-50"]   { background: rgba(220,0,0,.1)   !important; border-color: rgba(220,0,0,.25)    !important; }
#legacy-section [class*="bg-amber-50"] { background: rgba(255,140,0,.1) !important; border-color: rgba(255,140,0,.25)  !important; }
#legacy-section [class*="border-blue-200"]  { border-color: rgba(0,100,255,.3)  !important; }
#legacy-section [class*="border-green-200"] { border-color: rgba(0,180,80,.3)   !important; }
#legacy-section [class*="border-red-200"]   { border-color: rgba(220,0,0,.3)    !important; }
#legacy-section [class*="text-blue-700"]    { color: #93c5fd !important; }
#legacy-section [class*="text-green-700"]   { color: #86efac !important; }
#legacy-section [class*="text-red-700"]     { color: #fca5a5 !important; }
#legacy-section [class*="text-amber-700"]   { color: #fcd34d !important; }

/* ── BORDAS COLORIDAS DE SEÇÃO ── */
#legacy-section [class*="border-red-500"]    { border-color: rgba(248,113,113,.5)  !important; }
#legacy-section [class*="border-blue-500"]   { border-color: rgba(96,165,250,.5)   !important; }
#legacy-section [class*="text-red-700"]      { color: #fca5a5   !important; }
#legacy-section [class*="text-blue-700"]     { color: #93c5fd   !important; }
#legacy-section [class*="text-red-600"]      { color: #f87171   !important; }
#legacy-section [class*="text-green-600"]    { color: #4ade80   !important; }
#legacy-section [class*="text-blue-600"]     { color: #60a5fa   !important; }
#legacy-section [class*="text-cyan-600"]     { color: #22d3ee   !important; }
#legacy-section [class*="text-amber-500"]    { color: #fbbf24   !important; }

/* ── PROGRESS BAR ── */
#legacy-section [class*="bg-gray-200"] { background: rgba(255,255,255,.08) !important; }
#legacy-section [class*="bg-green-600"] { background: linear-gradient(90deg, #059669, #34d399) !important; box-shadow: 0 0 8px rgba(52,211,153,.4) !important; }

/* ── LISTAS ── */
#legacy-section li { color: rgba(255,255,255,.7) !important; }

/* ── SEPARADORES ── */
#legacy-section hr { border-color: rgba(255,255,255,.07) !important; }

/* ── SUBTÍTULO SEÇÃO HEADER (x-slot:header interno) ── */
#legacy-section [class*="border-b"] { border-color: rgba(255,255,255,.07) !important; }

/* ── FUNDO GERAL DO CONTAINER ── */
#legacy-section {
    background: linear-gradient(160deg, #040c1c 0%, #071526 50%, #09203a 75%, #050e1c 100%);
    border-radius: 20px;
    padding: 1.25rem;
    border: 1px solid rgba(0,180,255,.1);
    box-shadow: 0 16px 50px rgba(0,0,0,.4), inset 0 1px 0 rgba(100,180,255,.05);
    position: relative;
    overflow: hidden;
}
#legacy-section::before {
    content: '';
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(0,160,255,.025) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0,160,255,.025) 1px, transparent 1px);
    background-size: 40px 40px;
    pointer-events: none; z-index: 0;
}
#legacy-section > * { position: relative; z-index: 1; }
</style>

<div class="p-0">
    <div class="text-center">
            <h1 class="mb-4 text-3xl font-bold text-gray-900">Dashboard ALERT</h1>
            <p class="mb-4 text-lg text-gray-600">Bem-vindo, {{ optional(auth()->user())->name ?? 'Visitante' }}!</p>

            <x-alert variant="info" class="mb-4 border-0 bg-[#5F6F52] text-white">
                <strong>✅ Teste da Cor #5F6F52:</strong> Se você está vendo este elemento com fundo verde acinzentado, a cor está funcionando!
            </x-alert>

            {{-- Aba Rápida --}}
            <x-card class="mt-4 overflow-hidden border-l-4 border-[#5F6F52] p-0">
                <div class="bg-gradient-to-br from-[#5F6F52] to-[#4A5A3D] px-4 py-3 text-white">
                    <h3 class="flex items-center justify-center gap-2 text-lg font-semibold">
                        <i class="fas fa-bolt"></i>
                        Aba Rápida - Links Úteis
                    </h3>
                </div>
                <div class="p-4">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <a href="https://www.marica.rj.gov.br/orgao/ictim/" target="_blank" class="flex h-full flex-col items-center justify-center rounded-lg bg-[#5F6F52] p-4 text-white transition hover:bg-[#4A5A3D]">
                            <i class="fas fa-microchip fa-2x mb-2"></i>
                            <span class="font-semibold">ICTIM</span>
                            <small class="text-center text-white/90">Instituto de Ciência, Tecnologia e Inovação</small>
                        </a>
                        <a href="https://www.marica.rj.gov.br/" target="_blank" class="flex h-full flex-col items-center justify-center rounded-lg bg-[#5F6F52] p-4 text-white transition hover:bg-[#4A5A3D]">
                            <i class="fas fa-city fa-2x mb-2"></i>
                            <span class="font-semibold">Prefeitura</span>
                            <small class="text-center text-white/90">Site Oficial de Maricá</small>
                        </a>
                        <a href="https://www.marica.rj.gov.br/transparencia/" target="_blank" class="flex h-full flex-col items-center justify-center rounded-lg bg-[#5F6F52] p-4 text-white transition hover:bg-[#4A5A3D]">
                            <i class="fas fa-chart-bar fa-2x mb-2"></i>
                            <span class="font-semibold">Transparência</span>
                            <small class="text-center text-white/90">Portal da Transparência</small>
                        </a>
                        <a href="https://www.eptmarica.rj.gov.br/" target="_blank" class="flex h-full flex-col items-center justify-center rounded-lg bg-[#5F6F52] p-4 text-white transition hover:bg-[#4A5A3D]">
                            <i class="fas fa-bus fa-2x mb-2"></i>
                            <span class="font-semibold">EPT</span>
                            <small class="text-center text-white/90">Empresa Pública de Transportes</small>
                        </a>
                    </div>

                    <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="https://www.marica.rj.gov.br/noticias/" target="_blank" class="flex h-full flex-col items-center justify-center rounded-lg bg-[#5F6F52] p-4 text-white transition hover:bg-[#4A5A3D]">
                            <i class="fas fa-newspaper fa-2x mb-2"></i>
                            <span class="font-semibold">Notícias</span>
                            <small class="text-center text-white/90">Últimas Notícias</small>
                        </a>
                        <a href="https://marica.rj.leg.br/" target="_blank" class="flex h-full flex-col items-center justify-center rounded-lg bg-[#5F6F52] p-4 text-white transition hover:bg-[#4A5A3D]">
                            <i class="fas fa-landmark fa-2x mb-2"></i>
                            <span class="font-semibold">Câmara</span>
                            <small class="text-center text-white/90">Câmara Municipal de Maricá</small>
                        </a>
                        <a href="https://www.marica.rj.gov.br/fale-conosco/" target="_blank" class="flex h-full flex-col items-center justify-center rounded-lg bg-[#5F6F52] p-4 text-white transition hover:bg-[#4A5A3D]">
                            <i class="fas fa-phone fa-2x mb-2"></i>
                            <span class="font-semibold">Fale Conosco</span>
                            <small class="text-center text-white/90">Central 156</small>
                        </a>
                    </div>
                </div>
            </x-card>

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

            {{-- Resumo do Sistema --}}
            <x-card class="mt-4 border-l-4 border-[#5F6F52]">
                <x-slot:header>
                    <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                        <i class="fas fa-chart-line text-alert-primary"></i>
                        Resumo do Sistema
                    </h3>
                </x-slot:header>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h6 class="mb-3 font-semibold text-gray-800">Funcionalidades Disponíveis:</h6>
                        <ul class="space-y-2">
                            <li class="flex items-center gap-2"><i class="fas fa-check text-green-600"></i>Gestão de Apoiadores</li>
                            <li class="flex items-center gap-2"><i class="fas fa-check text-green-600"></i>Controle de Reclamações</li>
                            <li class="flex items-center gap-2"><i class="fas fa-check text-green-600"></i>Kanban (Tarefas & Demandas)</li>
                            <li class="flex items-center gap-2"><i class="fas fa-check text-green-600"></i>Gestão de Obras</li>
                            <li class="flex items-center gap-2"><i class="fas fa-check text-green-600"></i>Relatórios e Estatísticas</li>
                        </ul>
                    </div>
                    <div>
                        <h6 class="mb-3 font-semibold text-gray-800">Informações do Usuário:</h6>
                        <ul class="space-y-1 text-gray-700">
                            @auth
                                <li><strong>Nome:</strong> {{ auth()->user()->name }}</li>
                                <li><strong>Email:</strong> {{ auth()->user()->email }}</li>
                                <li><strong>Último Acesso:</strong> {{ auth()->user()->updated_at->format('d/m/Y H:i') }}</li>
                            @else
                                <li><strong>Visitante</strong> — Navegação livre (sem login)</li>
                            @endauth
                        </ul>

                        <h6 class="mt-4 mb-3 font-semibold text-gray-800">Alertas Importantes:</h6>
                        <ul class="space-y-2">
                            @if(($impedimentosAtivos ?? 0) > 0)
                                <li class="flex items-center gap-2"><i class="fas fa-exclamation-triangle text-red-600"></i>{{ $impedimentosAtivos }} impedimentos ativos</li>
                            @endif
                            @if(($obrasPausadas ?? 0) > 0)
                                <li class="flex items-center gap-2"><i class="fas fa-pause-circle text-amber-500"></i>{{ $obrasPausadas }} obras pausadas</li>
                            @endif
                            @if(($reclamacoesAbertas ?? 0) > 10)
                                <li class="flex items-center gap-2"><i class="fas fa-exclamation-triangle text-amber-500"></i>Muitas reclamações em aberto</li>
                            @endif
                        </ul>
                    </div>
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
    border-radius: 20px;
    overflow: hidden;
    background:
        linear-gradient(180deg, rgba(255,255,255,.035) 0%, transparent 35%),
        linear-gradient(160deg, #03091a 0%, #060f26 25%, #081830 55%, #06122a 80%, #03091a 100%);
    border: 1px solid rgba(0,180,255,.15);
    box-shadow:
        inset 0 1px 0 rgba(100,180,255,.07),
        inset 0 -1px 0 rgba(0,0,0,.35),
        0 16px 50px rgba(0,0,0,.45),
        0 0 35px rgba(0,70,180,.05);
}
#ar-block .ar-panel::before {
    content: '';
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(0,160,255,.027) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0,160,255,.027) 1px, transparent 1px);
    background-size: 36px 36px;
    pointer-events: none; z-index: 0;
}
#ar-block .ar-panel::after {
    content: '';
    position: absolute; inset: 0;
    background:
        radial-gradient(ellipse 35% 70% at 5% 50%,  rgba(0,100,255,.07) 0%, transparent 55%),
        radial-gradient(ellipse 25% 50% at 95% 50%, rgba(0,140,255,.05) 0%, transparent 55%);
    pointer-events: none; z-index: 0;
}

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
    border-top: 1px solid rgba(255,255,255,.05);
}
@media (min-width: 1024px) {
    #ar-block .ar-side-right { border-top: none; border-left: 1px solid rgba(0,180,255,.12); }
}

/* ── BLOCK HEADER ── */
#ar-block .ar-header {
    display: flex; align-items: center; gap: .6rem;
    padding-bottom: .7rem;
    border-bottom: 1px solid rgba(255,255,255,.06);
}
#ar-block .ar-header-icon {
    width: 28px; height: 28px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: .75rem; flex-shrink: 0;
}
#ar-block .ar-header-title {
    font-size: .76rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: .09em;
    color: rgba(255,255,255,.72);
    text-shadow: 0 0 12px rgba(0,180,255,.35);
}
#ar-block .ar-header-line {
    flex: 1; height: 1px;
    background: linear-gradient(90deg, rgba(0,180,255,.28), transparent);
}
#ar-block .ar-header-nav {
    display: flex; align-items: center; gap: .3rem;
}
#ar-block .ar-nav-btn {
    width: 22px; height: 22px; border-radius: 6px;
    display: flex; align-items: center; justify-content: center;
    background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1);
    color: rgba(255,255,255,.45); font-size: .6rem; cursor: pointer;
    transition: background .2s, color .2s;
}
#ar-block .ar-nav-btn:hover { background: rgba(0,180,255,.12); color: #00d4ff; border-color: rgba(0,180,255,.25); }

/* ══ ACTIVITY CARDS ══ */
#ar-block .ar-cards-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: .65rem;
}
#ar-block .ar-card {
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,.07);
    background: rgba(255,255,255,.03);
    transition: border-color .25s, transform .25s, box-shadow .25s;
    cursor: pointer;
}
#ar-block .ar-card:hover {
    border-color: rgba(0,180,255,.22);
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(0,0,0,.3);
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
    background: linear-gradient(to bottom, transparent 40%, rgba(3,9,26,.85) 100%);
    z-index: 1;
}
/* Textura de fundo simulando foto */
#ar-block .ar-img-farm {
    background:
        linear-gradient(135deg, rgba(30,80,40,.6), rgba(10,50,30,.7)),
        radial-gradient(ellipse at 30% 60%, rgba(60,120,50,.5) 0%, transparent 60%),
        radial-gradient(ellipse at 70% 30%, rgba(20,80,60,.4) 0%, transparent 50%);
    background-color: #0a2218;
}
#ar-block .ar-img-meeting {
    background:
        linear-gradient(135deg, rgba(20,50,100,.6), rgba(10,30,70,.7)),
        radial-gradient(ellipse at 40% 50%, rgba(40,80,140,.5) 0%, transparent 60%),
        radial-gradient(ellipse at 70% 40%, rgba(20,60,120,.4) 0%, transparent 50%);
    background-color: #081828;
}

/* Ícone central na imagem */
#ar-block .ar-card-img-icon {
    font-size: 2.6rem;
    position: relative; z-index: 2;
    opacity: .35;
}

/* Badge no topo da imagem */
#ar-block .ar-card-badge {
    position: absolute; top: .55rem; left: .55rem; z-index: 3;
    display: inline-flex; align-items: center; gap: .3rem;
    padding: .18rem .55rem; border-radius: 20px;
    font-size: .62rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: .05em;
}

/* Corpo do card */
#ar-block .ar-card-body { padding: .65rem .75rem; }
#ar-block .ar-card-title {
    font-size: .82rem; font-weight: 700;
    color: rgba(255,255,255,.88); margin-bottom: .25rem;
}
#ar-block .ar-card-desc {
    font-size: .68rem; color: rgba(255,255,255,.38);
    margin-bottom: .3rem; line-height: 1.4;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
#ar-block .ar-card-meta {
    font-size: .62rem; color: rgba(255,255,255,.28);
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
    font-size: 2.2rem; font-weight: 800; color: #fff; line-height: 1;
    text-shadow: 0 0 20px rgba(0,180,255,.4);
}
#ar-block .ar-donut-label {
    font-size: .62rem; color: rgba(255,255,255,.38);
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
    font-size: .7rem; color: rgba(255,255,255,.55);
}
#ar-block .ar-legend-pct {
    font-size: .65rem; color: rgba(255,255,255,.3);
}

/* ── QUICK STATS BAR ── */
#ar-block .ar-stats-bar {
    display: flex; justify-content: space-around;
    padding: .6rem .5rem;
    border-radius: 10px;
    background: rgba(255,255,255,.03);
    border: 1px solid rgba(255,255,255,.06);
}
#ar-block .ar-stat { text-align: center; }
#ar-block .ar-stat-value { font-size: .85rem; font-weight: 700; }
#ar-block .ar-stat-label { font-size: .58rem; color: rgba(255,255,255,.3); text-transform: uppercase; letter-spacing: .04em; }
</style>

<div class="ar-panel">
    <div class="ar-layout">

        {{-- ══════════════════════════════════
             ESQUERDO: ATIVIDADES RECENTES
        ══════════════════════════════════ --}}
        <div class="ar-side ar-side-left">

            <div class="ar-header">
                <div class="ar-header-icon"
                     style="background:rgba(0,150,255,.14);border:1px solid rgba(0,150,255,.2);">
                    <i class="fas fa-stream" style="color:#60a5fa;"></i>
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
                <div class="ar-header-icon"
                     style="background:rgba(0,150,255,.14);border:1px solid rgba(0,150,255,.2);">
                    <i class="fas fa-chart-pie" style="color:#60a5fa;"></i>
                </div>
                <span class="ar-header-title">Demandas e Processos</span>
                <span class="ar-header-line"></span>
                <span style="font-size:.65rem;color:rgba(255,255,255,.25);cursor:pointer;">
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
                        fill="none" stroke="rgba(255,255,255,.05)" stroke-width="17"/>
                    {{-- Azul: 18 novas (37.5%) = 113/301 --}}
                    <circle cx="65" cy="65" r="50" fill="none"
                        stroke="#0088ff" stroke-width="17"
                        stroke-dasharray="113 188" stroke-dashoffset="0"
                        transform="rotate(-90 65 65)" stroke-linecap="round"
                        filter="url(#ar-glow-blue)"/>
                    {{-- Verde: 12 qualificadas (25%) = 75 --}}
                    <circle cx="65" cy="65" r="50" fill="none"
                        stroke="#00c878" stroke-width="17"
                        stroke-dasharray="75 226" stroke-dashoffset="-113"
                        transform="rotate(-90 65 65)" stroke-linecap="round"/>
                    {{-- Âmbar: 7 encaminhadas (14.6%) = 44 --}}
                    <circle cx="65" cy="65" r="50" fill="none"
                        stroke="#ffa726" stroke-width="17"
                        stroke-dasharray="44 257" stroke-dashoffset="-188"
                        transform="rotate(-90 65 65)" stroke-linecap="round"/>
                    {{-- Muted: 11 concluídas (22.9%) = 69 --}}
                    <circle cx="65" cy="65" r="50" fill="none"
                        stroke="rgba(255,255,255,.16)" stroke-width="17"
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
                    ['#0088ff', '18 novas',        '37.5%'],
                    ['#00c878', '12 qualificadas', '25.0%'],
                    ['#ffa726', '7 encaminhadas',  '14.6%'],
                    ['rgba(255,255,255,.3)', '11 concluídas', '22.9%'],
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
                    <div class="ar-stat-value" style="color:#0088ff;">18</div>
                    <div class="ar-stat-label">novas</div>
                </div>
                <div style="width:1px;background:rgba(255,255,255,.07);"></div>
                <div class="ar-stat">
                    <div class="ar-stat-value" style="color:#00c878;">12</div>
                    <div class="ar-stat-label">em análise</div>
                </div>
                <div style="width:1px;background:rgba(255,255,255,.07);"></div>
                <div class="ar-stat">
                    <div class="ar-stat-value" style="color:#ffa726;">7</div>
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
    border-radius: 20px;
    overflow: hidden;
    background:
        linear-gradient(180deg, rgba(255,255,255,.03) 0%, transparent 40%),
        linear-gradient(160deg, #03091a 0%, #060f26 25%, #081830 55%, #06122a 80%, #03091a 100%);
    border: 1px solid rgba(0,180,255,.15);
    box-shadow:
        inset 0 1px 0 rgba(100,180,255,.07),
        inset 0 -1px 0 rgba(0,0,0,.35),
        0 16px 50px rgba(0,0,0,.45),
        0 0 35px rgba(0,70,180,.05);
}
#ec-block .ec-panel::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(0,160,255,.028) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0,160,255,.028) 1px, transparent 1px);
    background-size: 36px 36px;
    pointer-events: none;
    z-index: 0;
}
#ec-block .ec-panel::after {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(ellipse 35% 70% at 5% 50%, rgba(0,100,255,.07) 0%, transparent 55%),
        radial-gradient(ellipse 20% 40% at 95% 50%, rgba(0,160,255,.05) 0%, transparent 55%);
    pointer-events: none;
    z-index: 0;
}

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
#ec-block .ec-side-right { flex: 1; min-width: 0; border-top: 1px solid rgba(255,255,255,.05); }
@media (min-width: 1024px) {
    #ec-block .ec-side-right { border-top: none; border-left: 1px solid rgba(0,180,255,.12); }
}

/* ── BLOCK HEADER ── */
#ec-block .ec-header {
    display: flex;
    align-items: center;
    gap: .6rem;
    padding-bottom: .7rem;
    border-bottom: 1px solid rgba(255,255,255,.06);
}
#ec-block .ec-header-icon {
    width: 28px; height: 28px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: .75rem;
    flex-shrink: 0;
}
#ec-block .ec-header-title {
    font-size: .76rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .09em;
    color: rgba(255,255,255,.72);
    text-shadow: 0 0 12px rgba(0,180,255,.35);
}
#ec-block .ec-header-line {
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, rgba(0,180,255,.28), transparent);
}
#ec-block .ec-header-nav {
    font-size: .68rem;
    color: rgba(255,255,255,.3);
    font-weight: 600;
    letter-spacing: .05em;
    cursor: pointer;
    transition: color .2s;
}
#ec-block .ec-header-nav:hover { color: rgba(255,255,255,.65); }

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
    background: linear-gradient(145deg, #0b1e4e, #07153c);
    border: 1px solid rgba(40,120,255,.3);
    box-shadow: inset 0 0 22px rgba(0,80,255,.1), 0 4px 14px rgba(0,0,0,.35);
}
/* Card verde — Interações */
#ec-block .ec-card-green {
    background: linear-gradient(145deg, rgba(0,100,60,.55), rgba(0,60,35,.65));
    border: 1px solid rgba(0,200,130,.28);
    backdrop-filter: blur(10px);
    box-shadow: inset 0 0 22px rgba(0,180,100,.08), 0 4px 14px rgba(0,0,0,.35);
}
/* Card laranja — Tarefas */
#ec-block .ec-card-orange {
    background: linear-gradient(145deg, rgba(155,70,0,.5), rgba(95,38,0,.62));
    border: 1px solid rgba(255,130,0,.28);
    backdrop-filter: blur(10px);
    box-shadow: inset 0 0 22px rgba(255,110,0,.08), 0 4px 14px rgba(0,0,0,.35);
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
}
#ec-block .ec-card-label {
    font-size: .7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .07em;
    color: rgba(255,255,255,.5);
}
#ec-block .ec-card-sub {
    font-size: .62rem;
    color: rgba(255,255,255,.28);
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
    color: rgba(255,255,255,.22);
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
    color: rgba(255,255,255,.5);
    cursor: pointer;
    transition: background .18s, color .18s;
    position: relative;
}
#ec-block .ec-cal-day:hover { background: rgba(0,180,255,.12); color: #fff; }
#ec-block .ec-cal-day.today {
    background: linear-gradient(135deg, #0066bb, #00a8cc);
    color: #fff;
    font-weight: 700;
    box-shadow: 0 0 12px rgba(0,170,200,.4);
}
#ec-block .ec-cal-day.has-dot::after {
    content: '';
    position: absolute;
    bottom: 2px;
    left: 50%;
    transform: translateX(-50%);
    width: 3px; height: 3px;
    border-radius: 50%;
    background: #00d4ff;
}
#ec-block .ec-cal-day.today.has-dot::after { background: rgba(255,255,255,.7); }

/* ══ AGENDA ══ */
#ec-block .ec-agenda-title {
    font-size: .68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .07em;
    color: rgba(255,255,255,.38);
    margin-bottom: .45rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
#ec-block .ec-agenda-sub { font-size: .6rem; color: rgba(255,255,255,.2); font-weight: 400; }
#ec-block .ec-agenda-item {
    display: flex;
    align-items: flex-start;
    gap: .6rem;
    padding: .5rem .55rem;
    border-radius: 9px;
    transition: background .18s;
    margin-bottom: .25rem;
}
#ec-block .ec-agenda-item:hover { background: rgba(255,255,255,.04); }
#ec-block .ec-agenda-time {
    font-size: .62rem;
    color: rgba(255,255,255,.4);
    width: 36px;
    flex-shrink: 0;
    padding-top: .1rem;
    letter-spacing: .02em;
}
#ec-block .ec-agenda-body { flex: 1; min-width: 0; }
#ec-block .ec-agenda-name {
    font-size: .75rem;
    font-weight: 600;
    color: rgba(255,255,255,.78);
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
    color: rgba(255,255,255,.25);
}
</style>

<div class="ec-panel">
    <div class="ec-layout">

        {{-- ══════════════════════════════════
             ESQUERDO: ENGAJAMENTO E COMUNICAÇÃO
        ══════════════════════════════════ --}}
        <div class="ec-side ec-side-left">

            <div class="ec-header">
                <div class="ec-header-icon"
                     style="background:rgba(0,150,255,.14);border:1px solid rgba(0,150,255,.2);">
                    <i class="fas fa-comments" style="color:#60a5fa;"></i>
                </div>
                <span class="ec-header-title">Engajamento e Comunicação</span>
                <span class="ec-header-line"></span>
            </div>

            <div class="ec-cards">

                {{-- APOIADORES — azul --}}
                <div class="ec-card ec-card-blue">
                    <div class="ec-icon-wrap"
                         style="background:rgba(40,120,255,.18);box-shadow:0 0 14px rgba(40,120,255,.3);">
                        <i class="fas fa-users" style="color:#7eb8ff;"></i>
                    </div>
                    <div class="ec-card-big"
                         style="color:#7eb8ff;text-shadow:0 0 18px rgba(80,160,255,.65),0 0 35px rgba(40,120,255,.35);">
                        3.572
                    </div>
                    <div class="ec-card-label">apoiadores</div>
                    <div class="ec-card-sub">3.572 Ativos &nbsp;·&nbsp; 63 Novos</div>
                </div>

                {{-- INTERAÇÕES — verde --}}
                <div class="ec-card ec-card-green">
                    <div class="ec-icon-wrap"
                         style="background:rgba(0,200,120,.18);box-shadow:0 0 14px rgba(0,200,120,.3);">
                        <i class="fas fa-handshake" style="color:#34d399;"></i>
                    </div>
                    <div style="display:flex;align-items:baseline;gap:.3rem;">
                        <div class="ec-card-big"
                             style="color:#34d399;text-shadow:0 0 18px rgba(52,211,153,.65),0 0 35px rgba(0,180,100,.35);">
                            7
                        </div>
                        <span style="font-size:.8rem;font-weight:700;color:rgba(52,211,153,.7);">novas</span>
                    </div>
                    <div class="ec-card-label">interações</div>
                    <div class="ec-card-sub">7 Encontros &nbsp;·&nbsp; 62 Dados</div>
                </div>

                {{-- TAREFAS ENCERRADAS — laranja --}}
                <div class="ec-card ec-card-orange">
                    <div class="ec-icon-wrap"
                         style="background:rgba(255,120,0,.18);box-shadow:0 0 14px rgba(255,120,0,.3);">
                        <i class="fas fa-bolt" style="color:#fb923c;"></i>
                    </div>
                    <div class="ec-card-big"
                         style="color:#fb923c;text-shadow:0 0 18px rgba(251,146,60,.65),0 0 35px rgba(255,100,0,.35);">
                        473
                    </div>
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
                <div class="ec-header-icon"
                     style="background:rgba(255,160,50,.12);border:1px solid rgba(255,160,50,.18);">
                    <i class="fas fa-calendar-alt" style="color:#fbbf24;"></i>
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
    border-radius: 20px;
    overflow: hidden;
    background:
        linear-gradient(180deg, rgba(255,255,255,.03) 0%, transparent 35%),
        linear-gradient(160deg, #03091a 0%, #060f26 30%, #081830 55%, #06122a 80%, #03091a 100%);
    border: 1px solid rgba(0,180,255,.13);
    box-shadow: 0 16px 50px rgba(0,0,0,.45), inset 0 1px 0 rgba(100,180,255,.06);
    padding: 1.4rem 1.6rem 1.2rem;
}
#gim-block .gim-panel::before {
    content: '';
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(0,160,255,.025) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0,160,255,.025) 1px, transparent 1px);
    background-size: 36px 36px;
    pointer-events: none; z-index: 0;
}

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
    background: rgba(0,150,255,.14); border: 1px solid rgba(0,150,255,.22);
}
#gim-block .gim-header-title {
    font-size: .8rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: .07em;
    color: rgba(255,255,255,.75);
}
#gim-block .gim-ver-mais {
    font-size: .72rem; font-weight: 600;
    color: #60a5fa;
    text-decoration: none; opacity: .8;
    transition: opacity .2s;
    display: flex; align-items: center; gap: .3rem;
}
#gim-block .gim-ver-mais:hover { opacity: 1; }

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
    background: linear-gradient(145deg, #0c2050, #071640);
    border: 1px solid rgba(40,120,255,.32);
    box-shadow: inset 0 0 22px rgba(0,80,255,.1), 0 4px 16px rgba(0,0,0,.3);
}
#gim-block .gim-card-blue:hover { box-shadow: 0 0 28px rgba(40,120,255,.2), 0 8px 24px rgba(0,0,0,.35); }

/* ── CARD LARANJA — Solicitações ── */
#gim-block .gim-card-orange {
    background: linear-gradient(145deg, rgba(130,50,0,.6), rgba(80,25,0,.7));
    border: 1px solid rgba(255,120,30,.32);
    box-shadow: inset 0 0 22px rgba(200,80,0,.1), 0 4px 16px rgba(0,0,0,.3);
}
#gim-block .gim-card-orange:hover { box-shadow: 0 0 28px rgba(255,120,30,.2), 0 8px 24px rgba(0,0,0,.35); }

/* ── CARD VERMELHO — Reclamações ── */
#gim-block .gim-card-red {
    background: linear-gradient(145deg, rgba(120,15,15,.6), rgba(70,5,5,.7));
    border: 1px solid rgba(220,60,60,.3);
    box-shadow: inset 0 0 22px rgba(200,0,0,.1), 0 4px 16px rgba(0,0,0,.3);
}
#gim-block .gim-card-red:hover { box-shadow: 0 0 28px rgba(220,60,60,.2), 0 8px 24px rgba(0,0,0,.35); }

/* ── CARD VERDE — Finanças ── */
#gim-block .gim-card-green {
    background: linear-gradient(145deg, rgba(5,80,40,.65), rgba(2,50,22,.75));
    border: 1px solid rgba(40,200,100,.28);
    box-shadow: inset 0 0 22px rgba(0,160,80,.1), 0 4px 16px rgba(0,0,0,.3);
}
#gim-block .gim-card-green:hover { box-shadow: 0 0 28px rgba(40,200,100,.2), 0 8px 24px rgba(0,0,0,.35); }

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
    color: rgba(255,255,255,.65);
}
#gim-block .gim-card-meta {
    font-size: .68rem; color: rgba(255,255,255,.38);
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
                <i class="fas fa-cogs" style="color:#60a5fa;"></i>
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
    border-radius: 20px;
    overflow: hidden;
    /* Gradiente metálico azul-escuro com profundidade */
    background:
        linear-gradient(180deg,
            rgba(255,255,255,.03) 0%,
            transparent 40%
        ),
        linear-gradient(160deg,
            #03091a 0%,
            #060f26 25%,
            #081830 50%,
            #06122a 75%,
            #03091a 100%
        );
    /* Borda com brilho sutil */
    border: 1px solid rgba(0,180,255,.16);
    /* Sombra interna + sombra externa para profundidade */
    box-shadow:
        inset 0 1px 0 rgba(100,180,255,.08),
        inset 0 -1px 0 rgba(0,0,0,.4),
        inset 1px 0 0 rgba(0,120,255,.06),
        inset -1px 0 0 rgba(0,120,255,.06),
        0 20px 60px rgba(0,0,0,.5),
        0 0 40px rgba(0,80,200,.06);
}

/* Textura de grid tecnológica */
#gi-block .gp-panel::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(0,160,255,.028) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0,160,255,.028) 1px, transparent 1px);
    background-size: 36px 36px;
    pointer-events: none;
    z-index: 0;
}
/* Iluminação difusa nas extremidades */
#gi-block .gp-panel::after {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(ellipse 40% 60% at 5% 50%, rgba(0,100,255,.07) 0%, transparent 55%),
        radial-gradient(ellipse 25% 40% at 95% 50%, rgba(0,160,255,.05) 0%, transparent 55%),
        radial-gradient(ellipse 30% 30% at 50% 100%, rgba(0,80,200,.04) 0%, transparent 60%);
    pointer-events: none;
    z-index: 0;
}

/* ── SEPARADOR VERTICAL ENTRE BLOCOS ── */
#gi-block .gp-divider {
    width: 1px;
    background: linear-gradient(
        to bottom,
        transparent 0%,
        rgba(0,180,255,.25) 20%,
        rgba(0,180,255,.35) 50%,
        rgba(0,180,255,.25) 80%,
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
    border-bottom: 1px solid rgba(255,255,255,.07);
}
#gi-block .gp-header-icon {
    width: 30px; height: 30px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: .8rem;
    flex-shrink: 0;
}
#gi-block .gp-header-title {
    font-size: .78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .1em;
    color: rgba(255,255,255,.75);
    text-shadow: 0 0 14px rgba(0,180,255,.4);
}
#gi-block .gp-header-line {
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, rgba(0,180,255,.3), transparent);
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

/* ── CARD AZUL ESCURO (Tarefas, Finanças) ── */
#gi-block .gp-card-blue {
    background: linear-gradient(145deg, #0c2050, #071640);
    border: 1px solid rgba(40,120,255,.32);
    box-shadow:
        inset 0 0 22px rgba(0,80,255,.1),
        0 0 18px rgba(0,80,255,.08),
        0 4px 12px rgba(0,0,0,.3);
}
#gi-block .gp-card-blue .gp-card-value {
    color: #7eb8ff;
    text-shadow: 0 0 16px rgba(80,160,255,.7), 0 0 30px rgba(40,120,255,.4);
}

/* ── CARD VERMELHO (Solicitações) ── */
#gi-block .gp-card-red {
    background: linear-gradient(145deg, rgba(140,15,15,.55), rgba(80,5,5,.65));
    border: 1px solid rgba(220,60,60,.3);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    box-shadow:
        inset 0 0 24px rgba(200,0,0,.1),
        0 0 18px rgba(200,0,0,.07),
        0 4px 12px rgba(0,0,0,.3);
}
#gi-block .gp-card-red .gp-card-value {
    color: #f87171;
    text-shadow: 0 0 16px rgba(248,113,113,.7), 0 0 30px rgba(220,0,0,.4);
}

/* ── CARD LARANJA (Reclamações) ── */
#gi-block .gp-card-orange {
    background: linear-gradient(145deg, rgba(160,75,0,.52), rgba(100,38,0,.62));
    border: 1px solid rgba(255,130,0,.3);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    box-shadow:
        inset 0 0 24px rgba(255,110,0,.09),
        0 0 18px rgba(255,110,0,.07),
        0 4px 12px rgba(0,0,0,.3);
}
#gi-block .gp-card-orange .gp-card-value {
    color: #fb923c;
    text-shadow: 0 0 16px rgba(251,146,60,.7), 0 0 30px rgba(255,100,0,.4);
}

/* ── CARD GLASS AZUL (Secretarias, link territorial) ── */
#gi-block .gp-card-glass {
    background: rgba(15,45,100,.28);
    border: 1px solid rgba(100,160,220,.2);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    box-shadow:
        inset 0 1px 0 rgba(150,200,255,.08),
        0 4px 12px rgba(0,0,0,.25);
}
#gi-block .gp-card-glass .gp-card-value {
    color: #93c5fd;
    text-shadow: 0 0 14px rgba(147,197,253,.5);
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
    color: rgba(255,255,255,.7);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    letter-spacing: .02em;
}
#gi-block .gp-card-value {
    font-size: 1.75rem;
    font-weight: 800;
    line-height: 1;
    letter-spacing: -.02em;
}
#gi-block .gp-card-footer {
    font-size: .62rem;
    color: rgba(255,255,255,.3);
    letter-spacing: .03em;
    line-height: 1.5;
}
#gi-block .gp-card-footer .gp-sep {
    color: rgba(255,255,255,.15);
    margin: 0 .3em;
}
/* Barra de progresso interna */
#gi-block .gp-mini-bar {
    height: 3px;
    border-radius: 2px;
    background: rgba(255,255,255,.06);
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
    background: linear-gradient(145deg, #04101e, #030c18);
    border: 1px solid rgba(0,160,220,.2);
    box-shadow:
        inset 0 0 30px rgba(0,80,180,.08),
        0 0 20px rgba(0,80,180,.06);
    flex: 1;
}
/* Grid holográfico no mapa */
#gi-block .gp-map-container::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(0,200,255,.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0,200,255,.04) 1px, transparent 1px);
    background-size: 18px 18px;
    z-index: 1;
    pointer-events: none;
}
/* Overlay translúcido holográfico */
#gi-block .gp-map-container::after {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(
        ellipse at 50% 40%,
        rgba(0,150,255,.04) 0%,
        transparent 65%
    );
    z-index: 1;
    pointer-events: none;
}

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
    color: rgba(255,255,255,.45);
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
    background: rgba(255,255,255,.04);
    border: 1px solid rgba(255,255,255,.07);
}
#gi-block .gp-stat-value {
    font-size: .95rem;
    font-weight: 700;
    color: #fff;
    line-height: 1;
}
#gi-block .gp-stat-label {
    font-size: .6rem;
    color: rgba(255,255,255,.35);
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
                    <div class="gp-header-icon"
                         style="background:rgba(0,140,255,.15);border:1px solid rgba(0,140,255,.2);">
                        <i class="fas fa-layer-group" style="color:#60a5fa;"></i>
                    </div>
                    <span class="gp-header-title">Gestão Interna</span>
                    <span class="gp-header-line"></span>
                </div>

                {{-- Grid de 6 cards: 3 colunas × 2 linhas --}}
                <div class="gp-cards-grid">

                    {{-- TAREFAS — azul escuro --}}
                    <div class="gp-card gp-card-blue">
                        <div class="gp-card-top">
                            <div class="gp-card-icon"
                                 style="background:rgba(40,120,255,.2);box-shadow:0 0 8px rgba(40,120,255,.25);">
                                <i class="fas fa-tasks" style="color:#7eb8ff;"></i>
                            </div>
                            <span class="gp-card-label">Tarefas</span>
                        </div>
                        <div class="gp-card-value">26</div>
                        <div class="gp-card-footer">
                            18 pendentes<span class="gp-sep">·</span>8 concluídas
                        </div>
                        <div class="gp-mini-bar">
                            <div class="gp-mini-bar-fill" style="width:31%;background:linear-gradient(90deg,#3b82f6,#60a5fa);box-shadow:0 0 6px rgba(96,165,250,.6);"></div>
                        </div>
                    </div>

                    {{-- SOLICITAÇÕES — vermelho glass --}}
                    <div class="gp-card gp-card-red">
                        <div class="gp-card-top">
                            <div class="gp-card-icon"
                                 style="background:rgba(220,50,50,.25);box-shadow:0 0 8px rgba(220,50,50,.2);">
                                <i class="fas fa-file-signature" style="color:#fca5a5;"></i>
                            </div>
                            <span class="gp-card-label">Solicitações</span>
                        </div>
                        <div class="gp-card-value">9</div>
                        <div class="gp-card-footer">
                            9 planejadas<span class="gp-sep">·</span>8 tarefas
                        </div>
                        <div class="gp-mini-bar">
                            <div class="gp-mini-bar-fill" style="width:88%;background:linear-gradient(90deg,#dc2626,#f87171);box-shadow:0 0 6px rgba(248,113,113,.6);"></div>
                        </div>
                    </div>

                    {{-- RECLAMAÇÕES — laranja âmbar --}}
                    <div class="gp-card gp-card-orange">
                        <div class="gp-card-top">
                            <div class="gp-card-icon"
                                 style="background:rgba(255,120,0,.25);box-shadow:0 0 8px rgba(255,120,0,.2);">
                                <i class="fas fa-exclamation-triangle" style="color:#fdba74;"></i>
                            </div>
                            <span class="gp-card-label">Reclamações</span>
                        </div>
                        <div class="gp-card-value">5</div>
                        <div class="gp-card-footer">
                            4 analisadas<span class="gp-sep">·</span>6 abertas
                        </div>
                        <div class="gp-mini-bar">
                            <div class="gp-mini-bar-fill" style="width:55%;background:linear-gradient(90deg,#ea580c,#fb923c);box-shadow:0 0 6px rgba(251,146,60,.6);"></div>
                        </div>
                    </div>

                    {{-- FINANÇAS — azul escuro --}}
                    <div class="gp-card gp-card-blue">
                        <div class="gp-card-top">
                            <div class="gp-card-icon"
                                 style="background:rgba(40,120,255,.2);box-shadow:0 0 8px rgba(40,120,255,.25);">
                                <i class="fas fa-coins" style="color:#7eb8ff;"></i>
                            </div>
                            <span class="gp-card-label">Finanças</span>
                        </div>
                        <div class="gp-card-value">72</div>
                        <div class="gp-card-footer">
                            10 lançamentos<span class="gp-sep">·</span>4 vouchers
                        </div>
                        <div class="gp-mini-bar">
                            <div class="gp-mini-bar-fill" style="width:72%;background:linear-gradient(90deg,#1d4ed8,#60a5fa);box-shadow:0 0 6px rgba(96,165,250,.6);"></div>
                        </div>
                    </div>

                    {{-- SECRETARIAS E ÓRGÃOS — glass azul --}}
                    <a href="{{ route('secretarias.index') }}" class="gp-card gp-card-glass" style="text-decoration:none;">
                        <div class="gp-card-top">
                            <div class="gp-card-icon"
                                 style="background:rgba(100,160,220,.15);border:1px solid rgba(100,160,220,.15);">
                                <i class="fas fa-building" style="color:#93c5fd;"></i>
                            </div>
                            <span class="gp-card-label">Secretarias</span>
                        </div>
                        <div class="gp-card-value" style="font-size:1.5rem;">12</div>
                        <div class="gp-card-footer">
                            e Órgãos<span class="gp-sep">·</span>vinculados
                        </div>
                        <div class="gp-mini-bar">
                            <div class="gp-mini-bar-fill" style="width:60%;background:linear-gradient(90deg,#1e40af,#93c5fd);box-shadow:0 0 6px rgba(147,197,253,.5);"></div>
                        </div>
                    </a>

                    {{-- LINK ANÁLISE TERRITORIAL — glass --}}
                    <a href="{{ route('mapeamento.index') }}" class="gp-card gp-card-glass" style="text-decoration:none;border-color:rgba(0,200,180,.2);">
                        <div class="gp-card-top">
                            <div class="gp-card-icon"
                                 style="background:rgba(0,200,180,.15);border:1px solid rgba(0,200,180,.15);">
                                <i class="fas fa-map-marked-alt" style="color:#34d399;"></i>
                            </div>
                            <span class="gp-card-label">Territorial</span>
                        </div>
                        <div class="gp-card-value" style="color:#34d399;text-shadow:0 0 16px rgba(52,211,153,.7);">5</div>
                        <div class="gp-card-footer">
                            análise<span class="gp-sep">·</span>áreas ativas
                        </div>
                        <div class="gp-mini-bar">
                            <div class="gp-mini-bar-fill" style="width:50%;background:linear-gradient(90deg,#059669,#34d399);box-shadow:0 0 6px rgba(52,211,153,.5);"></div>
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
            <div class="gp-side" style="flex:1;min-width:0;border-top:1px solid rgba(255,255,255,.05);"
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
                    <div class="gp-header-icon"
                         style="background:rgba(0,200,120,.12);border:1px solid rgba(0,200,120,.18);">
                        <i class="fas fa-globe-americas" style="color:#34d399;"></i>
                    </div>
                    <span class="gp-header-title" style="text-shadow:0 0 14px rgba(52,211,153,.4);">
                        Análise Territorial
                    </span>
                    <span class="gp-header-line" style="background:linear-gradient(90deg,rgba(0,200,120,.3),transparent);"></span>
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
                            {{-- Região azul --}}
                            <polygon points="55,22 115,12 148,42 128,88 75,78"
                                fill="rgba(0,90,200,.28)" stroke="rgba(0,180,255,.55)" stroke-width="1.2"
                                stroke-linejoin="round"/>
                            {{-- Região verde --}}
                            <polygon points="128,40 185,20 205,58 182,96 136,86"
                                fill="rgba(0,140,80,.28)" stroke="rgba(0,210,130,.55)" stroke-width="1.2"
                                stroke-linejoin="round"/>
                            {{-- Região roxa --}}
                            <polygon points="75,78 128,88 118,126 62,134 48,104"
                                fill="rgba(110,50,180,.28)" stroke="rgba(150,100,255,.55)" stroke-width="1.2"
                                stroke-linejoin="round"/>
                            {{-- Região laranja --}}
                            <polygon points="128,88 182,96 174,132 126,140 118,126"
                                fill="rgba(180,80,0,.28)" stroke="rgba(255,140,0,.55)" stroke-width="1.2"
                                stroke-linejoin="round"/>
                            {{-- Pontos de interesse --}}
                            <circle cx="100" cy="55" r="4.5" fill="#00d4ff" filter="url(#gp-gb)"/>
                            <circle cx="100" cy="55" r="9" fill="none" stroke="#00d4ff"
                                stroke-width=".8" opacity=".3"/>
                            <circle cx="160" cy="62" r="4.5" fill="#34d399" filter="url(#gp-gg)"/>
                            <circle cx="160" cy="62" r="9" fill="none" stroke="#34d399"
                                stroke-width=".8" opacity=".3"/>
                            <circle cx="88" cy="104" r="3.5" fill="#ffa726" filter="url(#gp-go)"/>
                            <circle cx="148" cy="112" r="3.5" fill="#f87171"/>
                            <circle cx="130" cy="78" r="2.5" fill="rgba(255,255,255,.5)"/>
                            {{-- Linhas de conexão holográficas --}}
                            <line x1="100" y1="55" x2="160" y2="62"
                                stroke="rgba(0,200,255,.18)" stroke-width=".8" stroke-dasharray="3,3"/>
                            <line x1="160" y1="62" x2="148" y2="112"
                                stroke="rgba(0,200,180,.12)" stroke-width=".8" stroke-dasharray="3,3"/>
                        </svg>
                    </div>
                    {{-- Overlay de gradiente inferior --}}
                    <div style="position:absolute;bottom:0;left:0;right:0;height:45%;z-index:3;
                                background:linear-gradient(to top,rgba(3,9,24,.92),transparent);"></div>
                    {{-- Stats rodapé do mapa --}}
                    <div style="position:absolute;bottom:0;left:0;right:0;z-index:4;
                                padding:.4rem .7rem;display:flex;gap:.4rem;justify-content:space-between;">
                        <span style="font-size:.6rem;color:#00d4ff;font-weight:600;">
                            <i class="fas fa-map-pin" style="font-size:.55rem;margin-right:.2rem;"></i>1.022 pts
                        </span>
                        <span style="font-size:.6rem;color:#34d399;font-weight:600;">
                            <i class="fas fa-th-large" style="font-size:.55rem;margin-right:.2rem;"></i>4 bairros
                        </span>
                        <span style="font-size:.6rem;color:#ffa726;font-weight:600;">
                            <i class="fas fa-vector-square" style="font-size:.55rem;margin-right:.2rem;"></i>5 áreas
                        </span>
                    </div>
                </div>

                {{-- Stats rápidos + legenda --}}
                <div style="display:flex;gap:.75rem;align-items:flex-start;">

                    {{-- Legenda de regiões --}}
                    <div class="gp-legend" style="flex:1;">
                        <div class="gp-legend-item">
                            <span class="gp-legend-dot" style="background:rgba(0,160,255,.7);box-shadow:0 0 4px rgba(0,160,255,.5);"></span>
                            Centro Norte
                        </div>
                        <div class="gp-legend-item">
                            <span class="gp-legend-dot" style="background:rgba(0,180,100,.7);box-shadow:0 0 4px rgba(0,180,100,.5);"></span>
                            Zona Leste
                        </div>
                        <div class="gp-legend-item">
                            <span class="gp-legend-dot" style="background:rgba(140,60,220,.7);box-shadow:0 0 4px rgba(140,60,220,.5);"></span>
                            Sul Expandido
                        </div>
                        <div class="gp-legend-item">
                            <span class="gp-legend-dot" style="background:rgba(220,110,0,.7);box-shadow:0 0 4px rgba(220,110,0,.5);"></span>
                            Recife de Ouro
                        </div>
                    </div>

                    {{-- Stat badges --}}
                    <div style="display:flex;flex-direction:column;gap:.35rem;">
                        <div class="gp-stat">
                            <i class="fas fa-users" style="color:#60a5fa;font-size:.7rem;"></i>
                            <div>
                                <div class="gp-stat-value">3.572</div>
                                <div class="gp-stat-label">apoiadores</div>
                            </div>
                        </div>
                        <div class="gp-stat">
                            <i class="fas fa-map-pin" style="color:#34d399;font-size:.7rem;"></i>
                            <div>
                                <div class="gp-stat-value" style="color:#34d399;">1.022</div>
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
