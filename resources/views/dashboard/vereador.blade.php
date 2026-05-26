@extends('layouts.app')

@section('title', 'Dashboard — ALERT')

@section('content')
{{-- Break out of the layout's padding to create full-bleed dark background --}}
<div class="-mx-4 -mt-4 lg:-mx-6 lg:-mt-6" id="dash-premium">

<style>
/* ─────────────────────────────────────────────
   ALERT DASHBOARD — PREMIUM VISUAL THEME
   Scope: #dash-premium (não afeta o resto do app)
───────────────────────────────────────────── */
#dash-premium {
    background: linear-gradient(160deg, #040c1c 0%, #071526 40%, #09203a 70%, #050e1c 100%);
    min-height: 100vh;
    color: #f0f4ff;
}

/* ── HERO ── */
.dp-hero {
    position: relative;
    overflow: hidden;
    padding: 2.5rem 2rem 2rem;
}
.dp-hero-bg {
    position: absolute;
    inset: 0;
    background:
        radial-gradient(ellipse 60% 80% at 10% 50%, rgba(0,150,255,.14) 0%, transparent 60%),
        radial-gradient(ellipse 40% 60% at 85% 15%, rgba(0,80,200,.09) 0%, transparent 55%),
        radial-gradient(ellipse 30% 50% at 70% 85%, rgba(0,50,130,.07) 0%, transparent 55%),
        linear-gradient(160deg, #050f22 0%, #08162e 50%, #0b2040 100%);
}
.dp-hero-grid {
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(0,180,255,.035) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0,180,255,.035) 1px, transparent 1px);
    background-size: 44px 44px;
}
.dp-hero-glow-left {
    position: absolute;
    left: -80px;
    top: 20%;
    width: 500px;
    height: 500px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(0,120,255,.08) 0%, transparent 65%);
    pointer-events: none;
}

/* ── GLASS CARD ── */
.dp-glass {
    background: rgba(255,255,255,.04);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,.07);
    border-radius: 18px;
}
.dp-glass-hover {
    transition: background .25s, border-color .25s, box-shadow .25s, transform .25s;
}
.dp-glass-hover:hover {
    background: rgba(255,255,255,.07);
    border-color: rgba(0,180,255,.25);
    box-shadow: 0 0 28px rgba(0,180,255,.09);
    transform: translateY(-2px);
}

/* ── METRIC CARDS ── */
.dp-metric {
    background: rgba(255,255,255,.045);
    backdrop-filter: blur(14px);
    border: 1px solid rgba(255,255,255,.09);
    border-radius: 16px;
    padding: 1.25rem 1rem;
    text-align: center;
    cursor: pointer;
    transition: background .25s, border-color .25s, box-shadow .25s, transform .25s;
}
.dp-metric:hover {
    background: rgba(0,180,255,.08);
    border-color: rgba(0,180,255,.32);
    box-shadow: 0 0 28px rgba(0,180,255,.14), inset 0 0 14px rgba(0,180,255,.05);
    transform: translateY(-3px);
}
.dp-metric-icon {
    width: 46px;
    height: 46px;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto .75rem;
    font-size: 1.1rem;
}
.dp-metric-value {
    font-size: 1.9rem;
    font-weight: 800;
    color: #fff;
    line-height: 1;
    margin-bottom: .2rem;
}
.dp-metric-label {
    font-size: .7rem;
    color: rgba(255,255,255,.5);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .06em;
}
.dp-metric-sub {
    font-size: .7rem;
    margin-top: .35rem;
    font-weight: 500;
}

/* ── SECTION TITLE ── */
.dp-title {
    display: flex;
    align-items: center;
    gap: .5rem;
    font-size: .95rem;
    font-weight: 600;
    color: rgba(255,255,255,.88);
    margin-bottom: 1.1rem;
}
.dp-title-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #00d4ff;
    box-shadow: 0 0 8px #00d4ff;
    flex-shrink: 0;
}
.dp-title-more {
    margin-left: auto;
    font-size: .75rem;
    color: rgba(255,255,255,.28);
    font-weight: 400;
    cursor: pointer;
    transition: color .2s;
}
.dp-title-more:hover { color: rgba(255,255,255,.6); }

/* ── ACTIVITY CARDS ── */
.dp-activity {
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,.07);
    background: rgba(255,255,255,.03);
    transition: border-color .25s, transform .25s, box-shadow .25s;
}
.dp-activity:hover {
    border-color: rgba(0,180,255,.22);
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(0,0,0,.28);
}

/* ── STATUS BADGE ── */
.dp-badge {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    padding: .2rem .65rem;
    border-radius: 20px;
    font-size: .68rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .05em;
}

/* ── ENGAGE BIG NUMBER ── */
.dp-big {
    font-size: 2.4rem;
    font-weight: 800;
    line-height: 1;
    background: linear-gradient(135deg, #00d4ff, #0099cc);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.dp-big-green {
    background: linear-gradient(135deg, #00e89a, #00a060);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.dp-big-orange {
    background: linear-gradient(135deg, #ffb347, #ff7700);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* ── MGMT CARD ── */
.dp-mgmt {
    border-radius: 14px;
    padding: 1.1rem;
    transition: transform .25s, filter .25s;
    cursor: pointer;
}
.dp-mgmt:hover {
    transform: translateY(-2px);
    filter: brightness(1.12);
}

/* ── PROGRESS BAR ── */
.dp-bar {
    height: 5px;
    border-radius: 3px;
    background: rgba(255,255,255,.07);
    overflow: hidden;
    margin-top: .5rem;
}
.dp-bar-fill {
    height: 100%;
    border-radius: 3px;
    background: linear-gradient(90deg, #00b4cc, #00d4ff);
    box-shadow: 0 0 8px rgba(0,212,255,.55);
}

/* ── CALENDAR ── */
.dp-cal-day {
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    font-size: .75rem;
    color: rgba(255,255,255,.55);
    cursor: pointer;
    transition: background .2s, color .2s;
    position: relative;
}
.dp-cal-day:hover { background: rgba(0,180,255,.14); color: #fff; }
.dp-cal-day.is-today {
    background: linear-gradient(135deg, #0077cc, #00b4cc);
    color: #fff;
    font-weight: 700;
    box-shadow: 0 0 14px rgba(0,180,255,.4);
}
.dp-cal-day.has-event::after {
    content: '';
    position: absolute;
    bottom: 3px;
    left: 50%;
    transform: translateX(-50%);
    width: 4px;
    height: 4px;
    border-radius: 50%;
    background: #00d4ff;
}
.dp-cal-day.is-today.has-event::after { background: rgba(255,255,255,.8); }

/* ── AGENDA ITEM ── */
.dp-agenda-item {
    display: flex;
    align-items: flex-start;
    gap: .75rem;
    padding: .75rem;
    border-radius: 12px;
    transition: background .2s;
}
.dp-agenda-item:hover { background: rgba(255,255,255,.04); }

/* ── HERO ACTION BUTTONS ── */
.dp-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    padding: .75rem 1.6rem;
    border-radius: 30px;
    font-size: .875rem;
    font-weight: 600;
    color: #fff;
    background: linear-gradient(135deg, #0055cc, #0099dd);
    box-shadow: 0 4px 22px rgba(0,100,220,.42);
    transition: transform .2s, box-shadow .2s, filter .2s;
    text-decoration: none;
}
.dp-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(0,100,220,.55);
    filter: brightness(1.08);
    color: #fff;
}
.dp-btn-ghost {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    padding: .75rem 1.6rem;
    border-radius: 30px;
    font-size: .875rem;
    font-weight: 600;
    color: rgba(255,255,255,.85);
    background: rgba(255,255,255,.07);
    border: 1px solid rgba(255,255,255,.14);
    transition: background .2s, border-color .2s, transform .2s;
    text-decoration: none;
}
.dp-btn-ghost:hover {
    background: rgba(255,255,255,.12);
    border-color: rgba(0,180,255,.3);
    color: #fff;
    transform: translateY(-2px);
}

/* ── SCROLLBAR ── */
#dash-premium ::-webkit-scrollbar { width: 4px; }
#dash-premium ::-webkit-scrollbar-track { background: rgba(255,255,255,.04); }
#dash-premium ::-webkit-scrollbar-thumb { background: rgba(0,180,255,.3); border-radius: 4px; }
</style>

<!-- ════════════════════════════════════════
     HERO SECTION
════════════════════════════════════════ -->
<section class="dp-hero">
    <div class="dp-hero-bg"></div>
    <div class="dp-hero-grid"></div>
    <div class="dp-hero-glow-left"></div>

    <div class="relative z-10 mx-auto max-w-7xl">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-10">

            {{-- ── LEFT: Text & CTAs ── --}}
            <div class="flex-1 min-w-0">
                {{-- Top meta bar --}}
                <div class="mb-6 flex flex-wrap items-center gap-3">
                    <span style="background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.1);"
                          class="rounded-full px-3 py-1 text-xs text-white/60">
                        <i class="fas fa-calendar-alt mr-1 text-cyan-400"></i>
                        24 de Abril de 2026
                    </span>
                    <span style="background:rgba(0,180,255,.1);border:1px solid rgba(0,180,255,.2);"
                          class="rounded-full px-3 py-1 text-xs text-cyan-300">
                        <i class="fas fa-shield-alt mr-1"></i>
                        Administrador
                    </span>
                    <span style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);"
                          class="rounded-full px-3 py-1 text-xs text-white/40">
                        <i class="fas fa-circle text-green-400 text-xs mr-1"></i>
                        Online
                    </span>
                </div>

                {{-- Name --}}
                <h1 class="text-4xl lg:text-5xl font-black text-white mb-2 tracking-tight leading-none">
                    JOSÉ OLIVEIRA
                </h1>
                <p class="text-lg font-semibold mb-1" style="color:#00d4ff;">
                    Organização, transparência e resultado.
                </p>
                <p class="text-sm mb-8" style="color:rgba(255,255,255,.42);">
                    Gestão pública eficiente e integrada.
                </p>

                {{-- Action buttons --}}
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('solicitacoes.create') }}" class="dp-btn-primary">
                        <i class="fas fa-plus-circle"></i>
                        Nova Demanda
                    </a>
                    <a href="{{ route('relatorios.index') }}" class="dp-btn-ghost">
                        <i class="fas fa-chart-bar"></i>
                        Ver Relatórios
                    </a>
                </div>
            </div>

            {{-- ── RIGHT: Hero Image ── --}}
            <div class="relative flex-shrink-0 hidden sm:block">
                {{-- Radial glow behind image --}}
                <div class="absolute inset-0"
                     style="background:radial-gradient(ellipse,rgba(0,140,255,.22) 0%,transparent 68%);
                            filter:blur(22px);transform:scale(1.4);border-radius:50%;"></div>
                {{-- Image frame --}}
                <div class="relative rounded-2xl overflow-hidden"
                     style="width:240px;height:290px;
                            background:linear-gradient(145deg,rgba(0,70,180,.35),rgba(0,30,90,.55));
                            border:1px solid rgba(0,180,255,.22);">
                    {{-- Placeholder person --}}
                    <div class="absolute inset-0 flex flex-col items-center justify-center gap-3">
                        <div class="rounded-full flex items-center justify-center"
                             style="width:82px;height:82px;background:linear-gradient(135deg,#0066cc,#00b4cc);">
                            <i class="fas fa-user text-white text-3xl"></i>
                        </div>
                        <span style="color:rgba(255,255,255,.3);font-size:.75rem;">Foto do Usuário</span>
                    </div>
                    {{-- Bottom fade --}}
                    <div class="absolute bottom-0 left-0 right-0 h-24"
                         style="background:linear-gradient(to top,rgba(0,80,180,.4),transparent);"></div>
                    {{-- Decorative corner accents --}}
                    <div class="absolute top-0 left-0 w-6 h-6 border-t-2 border-l-2 rounded-tl-2xl"
                         style="border-color:rgba(0,212,255,.5);"></div>
                    <div class="absolute top-0 right-0 w-6 h-6 border-t-2 border-r-2 rounded-tr-2xl"
                         style="border-color:rgba(0,212,255,.5);"></div>
                    <div class="absolute bottom-0 left-0 w-6 h-6 border-b-2 border-l-2 rounded-bl-2xl"
                         style="border-color:rgba(0,212,255,.5);"></div>
                    <div class="absolute bottom-0 right-0 w-6 h-6 border-b-2 border-r-2 rounded-br-2xl"
                         style="border-color:rgba(0,212,255,.5);"></div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ════════════════════════════════════════
     METRIC CARDS BAR
════════════════════════════════════════ -->
<div class="px-4 lg:px-6 py-5 mx-auto max-w-7xl">
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">

        {{-- Demandas --}}
        <div class="dp-metric">
            <div class="dp-metric-icon" style="background:rgba(0,180,255,.14);color:#00d4ff;">
                <i class="fas fa-inbox"></i>
            </div>
            <div class="dp-metric-value">48</div>
            <div class="dp-metric-label">Demandas</div>
            <div class="dp-metric-sub" style="color:#00d4ff;">abertas</div>
        </div>

        {{-- Processos --}}
        <div class="dp-metric">
            <div class="dp-metric-icon" style="background:rgba(100,200,100,.14);color:#56cf56;">
                <i class="fas fa-project-diagram"></i>
            </div>
            <div class="dp-metric-value">17</div>
            <div class="dp-metric-label">Processos</div>
            <div class="dp-metric-sub" style="color:#56cf56;">abertos</div>
        </div>

        {{-- Reclamações --}}
        <div class="dp-metric">
            <div class="dp-metric-icon" style="background:rgba(255,80,80,.14);color:#ff6b6b;">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <div class="dp-metric-value">9</div>
            <div class="dp-metric-label">Reclamações</div>
            <div class="dp-metric-sub" style="color:#ff6b6b;">pendentes</div>
        </div>

        {{-- Tarefas --}}
        <div class="dp-metric">
            <div class="dp-metric-icon" style="background:rgba(160,100,255,.14);color:#c3a0ff;">
                <i class="fas fa-tasks"></i>
            </div>
            <div class="dp-metric-value">25</div>
            <div class="dp-metric-label">Tarefas</div>
            <div class="dp-metric-sub" style="color:#c3a0ff;">pendentes</div>
        </div>

        {{-- Agenda --}}
        <div class="dp-metric">
            <div class="dp-metric-icon" style="background:rgba(255,160,50,.14);color:#ffb347;">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="dp-metric-value">5</div>
            <div class="dp-metric-label">Agenda</div>
            <div class="dp-metric-sub" style="color:#ffb347;">próximos eventos</div>
        </div>

    </div>
</div>

<!-- ════════════════════════════════════════
     MAIN GRID — 2/3 + 1/3
════════════════════════════════════════ -->
<div class="px-4 lg:px-6 pb-6 mx-auto max-w-7xl">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        <!-- ─────────────── LEFT COLUMN (2/3) ─────────────── -->
        <div class="lg:col-span-2 space-y-5">

            {{-- ── ATIVIDADES RECENTES ── --}}
            <div class="dp-glass p-5">
                <div class="dp-title">
                    <span class="dp-title-dot"></span>
                    Atividades Recentes
                    <span class="dp-title-more">Ver mais →</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- Activity 1 --}}
                    <div class="dp-activity">
                        <div class="h-28 flex items-center justify-center"
                             style="background:linear-gradient(135deg,#122b5a,#0c1e3e);">
                            <i class="fas fa-city text-5xl" style="color:rgba(0,180,255,.35);"></i>
                        </div>
                        <div class="p-3">
                            <div class="mb-1.5">
                                <span class="dp-badge"
                                      style="background:rgba(0,180,255,.12);color:#00d4ff;border:1px solid rgba(0,180,255,.2);">
                                    Mandato
                                </span>
                            </div>
                            <h4 class="text-white font-semibold text-sm mb-1">Fazendinha</h4>
                            <p style="color:rgba(255,255,255,.35);" class="text-xs">
                                Relatório &nbsp;·&nbsp; 28 de Abril de 2026
                            </p>
                        </div>
                    </div>
                    {{-- Activity 2 --}}
                    <div class="dp-activity">
                        <div class="h-28 flex items-center justify-center"
                             style="background:linear-gradient(135deg,#0f3325,#081f17);">
                            <i class="fas fa-handshake text-5xl" style="color:rgba(0,200,120,.35);"></i>
                        </div>
                        <div class="p-3">
                            <div class="mb-1.5">
                                <span class="dp-badge"
                                      style="background:rgba(0,200,120,.12);color:#00c878;border:1px solid rgba(0,200,120,.2);">
                                    Encontro
                                </span>
                            </div>
                            <h4 class="text-white font-semibold text-sm mb-1">Reunião com empresários</h4>
                            <p style="color:rgba(255,255,255,.35);" class="text-xs">
                                Agenda &nbsp;·&nbsp; 26 de Abril de 2026
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── ENGAJAMENTO E COMUNICAÇÃO ── --}}
            <div class="dp-glass p-5">
                <div class="dp-title">
                    <span class="dp-title-dot"></span>
                    Engajamento e Comunicação
                </div>
                <div class="grid grid-cols-3 gap-4">
                    {{-- Apoiadores --}}
                    <div class="text-center rounded-2xl p-4"
                         style="background:linear-gradient(135deg,rgba(0,140,255,.14),rgba(0,70,180,.08));
                                border:1px solid rgba(0,140,255,.14);">
                        <div class="dp-big">3.572</div>
                        <div class="mt-2 text-xs font-semibold uppercase tracking-widest"
                             style="color:rgba(255,255,255,.5);">apoiadores</div>
                        <div class="mt-2 text-xs" style="color:rgba(255,255,255,.28);">
                            3.572 Ativos &nbsp;·&nbsp; 63 Novos
                        </div>
                    </div>
                    {{-- Interações --}}
                    <div class="text-center rounded-2xl p-4"
                         style="background:linear-gradient(135deg,rgba(0,200,100,.14),rgba(0,110,55,.08));
                                border:1px solid rgba(0,200,100,.14);">
                        <div class="dp-big dp-big-green">7</div>
                        <div class="mt-2 text-xs font-semibold uppercase tracking-widest"
                             style="color:rgba(255,255,255,.5);">novas interações</div>
                        <div class="mt-2 text-xs" style="color:rgba(255,255,255,.28);">
                            7 Encontros &nbsp;·&nbsp; 62 Dados
                        </div>
                    </div>
                    {{-- Tarefas encerradas --}}
                    <div class="text-center rounded-2xl p-4"
                         style="background:linear-gradient(135deg,rgba(255,150,0,.14),rgba(180,80,0,.08));
                                border:1px solid rgba(255,150,0,.14);">
                        <div class="dp-big dp-big-orange">473</div>
                        <div class="mt-2 text-xs font-semibold uppercase tracking-widest"
                             style="color:rgba(255,255,255,.5);">tarefas encerradas</div>
                        <div class="mt-2 text-xs" style="color:rgba(255,255,255,.28);">
                            6 por mês
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── GESTÃO INTERNA ── --}}
            <div class="dp-glass p-5">
                <div class="dp-title">
                    <span class="dp-title-dot"></span>
                    Gestão Interna
                    <span class="dp-title-more">Ver mais →</span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    {{-- Tarefas --}}
                    <div class="dp-mgmt text-center"
                         style="background:linear-gradient(145deg,#122450,#0b1835);
                                border:1px solid rgba(0,100,255,.2);">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center mx-auto mb-2"
                             style="background:rgba(0,100,255,.2);">
                            <i class="fas fa-check-square text-blue-400 text-sm"></i>
                        </div>
                        <div class="text-white font-semibold text-sm">Tarefas</div>
                        <div class="text-xs mt-1" style="color:rgba(255,255,255,.38);">Sincronizando</div>
                        <div class="text-xs mt-0.5" style="color:rgba(255,255,255,.25);">18 nessa semana</div>
                    </div>
                    {{-- Solicitações --}}
                    <div class="dp-mgmt text-center"
                         style="background:linear-gradient(145deg,#3a1010,#280b0b);
                                border:1px solid rgba(255,80,80,.2);">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center mx-auto mb-2"
                             style="background:rgba(255,80,80,.2);">
                            <i class="fas fa-file-alt text-red-400 text-sm"></i>
                        </div>
                        <div class="text-white font-semibold text-sm">Solicitações</div>
                        <div class="text-xs mt-1" style="color:rgba(255,255,255,.38);">Dois Prazos</div>
                        <div class="text-xs mt-0.5" style="color:rgba(255,255,255,.25);">Pendentes</div>
                    </div>
                    {{-- Reclamações --}}
                    <div class="dp-mgmt text-center"
                         style="background:linear-gradient(145deg,#26103a,#180a28);
                                border:1px solid rgba(160,80,255,.2);">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center mx-auto mb-2"
                             style="background:rgba(160,80,255,.2);">
                            <i class="fas fa-exclamation-triangle text-purple-400 text-sm"></i>
                        </div>
                        <div class="text-white font-semibold text-sm">Reclamações</div>
                        <div class="text-xs mt-1" style="color:rgba(255,255,255,.38);">Beneficiadas</div>
                        <div class="text-xs mt-0.5" style="color:rgba(255,255,255,.25);">Finalizadas</div>
                    </div>
                    {{-- Finanças --}}
                    <div class="dp-mgmt text-center"
                         style="background:linear-gradient(145deg,#103a14,#092610);
                                border:1px solid rgba(80,200,80,.2);">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center mx-auto mb-2"
                             style="background:rgba(80,200,80,.2);">
                            <i class="fas fa-dollar-sign text-green-400 text-sm"></i>
                        </div>
                        <div class="text-white font-semibold text-sm">Finanças</div>
                        <div class="text-xs mt-1" style="color:rgba(255,255,255,.38);">Beneficiadas</div>
                        <div class="text-xs mt-0.5" style="color:rgba(255,255,255,.25);">Inserções</div>
                    </div>
                </div>
            </div>

        </div>
        {{-- END LEFT COLUMN --}}

        <!-- ─────────────── RIGHT COLUMN (1/3) ─────────────── -->
        <div class="space-y-5">

            {{-- ── DEMANDAS E PROCESSOS ── --}}
            <div class="dp-glass p-5">
                <div class="dp-title">
                    <span class="dp-title-dot"></span>
                    Demandas e Processos
                </div>

                {{-- SVG Donut Chart --}}
                <div class="relative flex items-center justify-center mb-5">
                    <svg viewBox="0 0 130 130" class="w-40 h-40">
                        {{-- Track --}}
                        <circle cx="65" cy="65" r="50"
                                fill="none" stroke="rgba(255,255,255,.06)" stroke-width="18"/>
                        {{-- Blue: 18 novas (37.5%) = 113 de 301 --}}
                        <circle cx="65" cy="65" r="50" fill="none" stroke="#0088ff" stroke-width="18"
                                stroke-dasharray="113 188" stroke-dashoffset="0"
                                transform="rotate(-90 65 65)" stroke-linecap="round"/>
                        {{-- Green: 12 qualificadas (25%) = 75 --}}
                        <circle cx="65" cy="65" r="50" fill="none" stroke="#00c878" stroke-width="18"
                                stroke-dasharray="75 226" stroke-dashoffset="-113"
                                transform="rotate(-90 65 65)" stroke-linecap="round"/>
                        {{-- Amber: 7 encaminhadas (14.6%) = 44 --}}
                        <circle cx="65" cy="65" r="50" fill="none" stroke="#ffa726" stroke-width="18"
                                stroke-dasharray="44 257" stroke-dashoffset="-188"
                                transform="rotate(-90 65 65)" stroke-linecap="round"/>
                        {{-- Muted: 11 concluídas --}}
                        <circle cx="65" cy="65" r="50" fill="none"
                                stroke="rgba(255,255,255,.18)" stroke-width="18"
                                stroke-dasharray="69 232" stroke-dashoffset="-232"
                                transform="rotate(-90 65 65)" stroke-linecap="round"/>
                    </svg>
                    <div class="absolute text-center pointer-events-none">
                        <div class="text-3xl font-bold text-white leading-none">48</div>
                        <div class="text-xs mt-0.5" style="color:rgba(255,255,255,.4);">Demandas</div>
                    </div>
                </div>

                {{-- Legend --}}
                <div class="space-y-2 mb-4">
                    @foreach([
                        ['#0088ff', '18 novas', '37.5%'],
                        ['#00c878', '12 qualificadas', '25%'],
                        ['#ffa726', '7 encaminhadas', '14.6%'],
                        ['rgba(255,255,255,.3)', '11 concluídas', '22.9%'],
                    ] as $item)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-sm flex-shrink-0"
                                  style="background:{{ $item[0] }};"></span>
                            <span class="text-xs" style="color:rgba(255,255,255,.55);">{{ $item[1] }}</span>
                        </div>
                        <span class="text-xs" style="color:rgba(255,255,255,.35);">{{ $item[2] }}</span>
                    </div>
                    @endforeach
                </div>

                {{-- Quick stats --}}
                <div class="flex justify-between text-center pt-3"
                     style="border-top:1px solid rgba(255,255,255,.07);">
                    <div>
                        <div class="text-sm font-bold text-blue-400">18</div>
                        <div class="text-xs" style="color:rgba(255,255,255,.35);">novas</div>
                    </div>
                    <div class="border-l" style="border-color:rgba(255,255,255,.08);"></div>
                    <div>
                        <div class="text-sm font-bold text-green-400">12</div>
                        <div class="text-xs" style="color:rgba(255,255,255,.35);">em análise</div>
                    </div>
                    <div class="border-l" style="border-color:rgba(255,255,255,.08);"></div>
                    <div>
                        <div class="text-sm font-bold text-amber-400">7</div>
                        <div class="text-xs" style="color:rgba(255,255,255,.35);">encam.</div>
                    </div>
                </div>
            </div>

            {{-- ── CALENDÁRIO ── --}}
            <div class="dp-glass p-5">
                <div class="dp-title">
                    <span class="dp-title-dot"></span>
                    Calendário
                    <span class="dp-title-more">ABR →</span>
                </div>

                {{-- Days of week header --}}
                <div class="grid grid-cols-7 gap-1 mb-1">
                    @foreach(['D','S','T','Q','Q','S','S'] as $d)
                    <div class="text-center text-xs py-1 font-medium"
                         style="color:rgba(255,255,255,.22);">{{ $d }}</div>
                    @endforeach
                </div>

                {{-- Calendar grid (Abril 2026) --}}
                @php
                $calDays = [
                    ['',''],['',''],['1',''],['2','has-event'],
                    ['3',''],['4',''],['5',''],
                    ['6',''],['7','has-event'],['8',''],['9',''],
                    ['10',''],['11',''],['12',''],
                    ['13',''],['14',''],['15','has-event'],['16',''],
                    ['17',''],['18',''],['19',''],
                    ['20',''],['21',''],['22',''],['23','has-event'],
                    ['24','is-today has-event'],['25',''],['26',''],
                    ['27','has-event'],['28',''],['29',''],['30',''],
                    ['',''],['',''],['',''],
                ];
                @endphp
                <div class="grid grid-cols-7 gap-1">
                    @foreach($calDays as $cd)
                    <div class="dp-cal-day {{ $cd[1] }}">{{ $cd[0] }}</div>
                    @endforeach
                </div>
            </div>

            {{-- ── AGENDA DE HOJE ── --}}
            <div class="dp-glass p-5">
                <div class="dp-title">
                    <span class="dp-title-dot"></span>
                    Agenda de Hoje
                    <span class="dp-title-more">6 itens</span>
                </div>
                <div class="space-y-2">
                    {{-- Item 1 --}}
                    <div class="dp-agenda-item"
                         style="border-left:3px solid #ff5252;background:rgba(255,82,82,.07);border-radius:12px;">
                        <div class="text-xs w-11 flex-shrink-0 mt-0.5"
                             style="color:rgba(255,255,255,.45);">09:00</div>
                        <div>
                            <div class="text-sm text-white font-medium">Reunião de Assessores</div>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <span class="w-1.5 h-1.5 rounded-full" style="background:#ff5252;"></span>
                                <span class="text-xs" style="color:rgba(255,255,255,.28);">Gabinete · Sala 1</span>
                            </div>
                        </div>
                    </div>
                    {{-- Item 2 --}}
                    <div class="dp-agenda-item"
                         style="border-left:3px solid #ffa726;background:rgba(255,167,38,.07);border-radius:12px;">
                        <div class="text-xs w-11 flex-shrink-0 mt-0.5"
                             style="color:rgba(255,255,255,.45);">11:30</div>
                        <div>
                            <div class="text-sm text-white font-medium">Atendimento a Cidadãos</div>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <span class="w-1.5 h-1.5 rounded-full" style="background:#ffa726;"></span>
                                <span class="text-xs" style="color:rgba(255,255,255,.28);">Recepção · 34 agendados</span>
                            </div>
                        </div>
                    </div>
                    {{-- Item 3 --}}
                    <div class="dp-agenda-item"
                         style="border-left:3px solid #00d4ff;background:rgba(0,212,255,.07);border-radius:12px;">
                        <div class="text-xs w-11 flex-shrink-0 mt-0.5"
                             style="color:rgba(255,255,255,.45);">12:30</div>
                        <div>
                            <div class="text-sm text-white font-medium">Briefing de Comunicação</div>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <span class="w-1.5 h-1.5 rounded-full" style="background:#00d4ff;"></span>
                                <span class="text-xs" style="color:rgba(255,255,255,.28);">Online · 5 participantes</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        {{-- END RIGHT COLUMN --}}

    </div>

    <!-- ════════════════════════════════════════
         BOTTOM SECTION
    ════════════════════════════════════════ -->
    <div class="mt-5 grid grid-cols-1 lg:grid-cols-2 gap-5">

        {{-- ── GESTÃO INTERNA — BIG CARDS ── --}}
        <div class="dp-glass p-5">
            <div class="dp-title">
                <span class="dp-title-dot"></span>
                Gestão Interna
            </div>
            <div class="grid grid-cols-2 gap-4">
                {{-- Tarefas --}}
                <div class="rounded-2xl p-4"
                     style="background:linear-gradient(145deg,#112248,#0b1830);
                            border:1px solid rgba(0,100,255,.2);">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center flex-shrink-0"
                             style="background:rgba(0,100,255,.22);">
                            <i class="fas fa-check-square text-blue-400 text-xs"></i>
                        </div>
                        <span class="text-white font-semibold text-sm">Tarefas</span>
                    </div>
                    <div class="text-3xl font-bold text-white mb-0.5">26</div>
                    <div class="text-xs mb-2" style="color:rgba(255,255,255,.35);">
                        18 pendentes &nbsp;·&nbsp; 8 concluídas
                    </div>
                    <div class="dp-bar"><div class="dp-bar-fill" style="width:31%;"></div></div>
                </div>
                {{-- Solicitações --}}
                <div class="rounded-2xl p-4"
                     style="background:linear-gradient(145deg,#241538,#160e25);
                            border:1px solid rgba(150,80,255,.2);">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center flex-shrink-0"
                             style="background:rgba(150,80,255,.22);">
                            <i class="fas fa-file-alt text-purple-400 text-xs"></i>
                        </div>
                        <span class="text-white font-semibold text-sm">Solicitações</span>
                    </div>
                    <div class="text-xs mb-2" style="color:rgba(255,255,255,.38);">
                        9 Planejadas &nbsp;·&nbsp; 8 Tarefas
                    </div>
                    <span class="dp-badge text-xs"
                          style="background:rgba(150,80,255,.18);color:#c3a0ff;border:1px solid rgba(150,80,255,.2);">
                        Em processo
                    </span>
                </div>
                {{-- Reclamações --}}
                <div class="rounded-2xl p-4"
                     style="background:linear-gradient(145deg,#381212,#250c0c);
                            border:1px solid rgba(255,80,80,.2);">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center flex-shrink-0"
                             style="background:rgba(255,80,80,.22);">
                            <i class="fas fa-exclamation-circle text-red-400 text-xs"></i>
                        </div>
                        <span class="text-white font-semibold text-sm">Reclamações</span>
                    </div>
                    <div class="text-3xl font-bold text-white mb-0.5">5</div>
                    <div class="text-xs" style="color:rgba(255,255,255,.35);">
                        4 Analisadas &nbsp;·&nbsp; 6 abertas
                    </div>
                </div>
                {{-- Finanças --}}
                <div class="rounded-2xl p-4"
                     style="background:linear-gradient(145deg,#0f3014,#09200d);
                            border:1px solid rgba(80,200,80,.2);">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center flex-shrink-0"
                             style="background:rgba(80,200,80,.22);">
                            <i class="fas fa-dollar-sign text-green-400 text-xs"></i>
                        </div>
                        <span class="text-white font-semibold text-sm">Finanças</span>
                    </div>
                    <div class="text-3xl font-bold text-white mb-0.5">72</div>
                    <div class="text-xs" style="color:rgba(255,255,255,.35);">
                        10 lançamentos &nbsp;·&nbsp; 4 vouchers
                    </div>
                </div>
            </div>
            {{-- Bottom row --}}
            <div class="mt-4 grid grid-cols-2 gap-4">
                <div class="rounded-xl p-3 flex items-center gap-3"
                     style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07);">
                    <div class="w-8 h-8 rounded-xl flex items-center justify-center flex-shrink-0"
                         style="background:rgba(255,255,255,.08);">
                        <i class="fas fa-building text-white/40 text-xs"></i>
                    </div>
                    <div>
                        <div class="text-white text-sm font-medium">Secretarias e Órgãos</div>
                        <div class="text-xs" style="color:rgba(255,255,255,.28);">12 vinculados</div>
                    </div>
                </div>
                <div class="rounded-xl p-3 flex items-center gap-3"
                     style="background:rgba(0,180,255,.06);border:1px solid rgba(0,180,255,.12);">
                    <div class="w-8 h-8 rounded-xl flex items-center justify-center flex-shrink-0"
                         style="background:rgba(0,180,255,.12);">
                        <i class="fas fa-map-marked-alt text-cyan-400 text-xs"></i>
                    </div>
                    <div>
                        <div class="text-white text-sm font-medium">Análise Territorial</div>
                        <div class="text-xs" style="color:#00d4ff;">5 áreas ativas</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── ANÁLISE TERRITORIAL / MAP ── --}}
        <div class="dp-glass p-5">
            <div class="dp-title">
                <span class="dp-title-dot"></span>
                Análise Territorial
            </div>
            {{-- Map placeholder --}}
            <div class="relative rounded-2xl overflow-hidden" style="height:300px;background:linear-gradient(145deg,#060e20,#040c18);">
                {{-- Grid lines --}}
                <div class="absolute inset-0"
                     style="background-image:linear-gradient(rgba(0,180,255,.05) 1px,transparent 1px),
                                            linear-gradient(90deg,rgba(0,180,255,.05) 1px,transparent 1px);
                            background-size:22px 22px;"></div>
                {{-- Territory SVG --}}
                <div class="absolute inset-0 flex items-center justify-center">
                    <svg viewBox="0 0 320 260" class="w-full h-full" style="opacity:.75;">
                        <defs>
                            <filter id="dp-glow-blue">
                                <feGaussianBlur stdDeviation="2.5" result="coloredBlur"/>
                                <feMerge><feMergeNode in="coloredBlur"/><feMergeNode in="SourceGraphic"/></feMerge>
                            </filter>
                            <filter id="dp-glow-green">
                                <feGaussianBlur stdDeviation="2.5" result="coloredBlur"/>
                                <feMerge><feMergeNode in="coloredBlur"/><feMergeNode in="SourceGraphic"/></feMerge>
                            </filter>
                        </defs>
                        {{-- Territories --}}
                        <polygon points="75,55 145,35 185,75 160,130 95,118"
                                 fill="rgba(0,100,200,.22)" stroke="rgba(0,180,255,.45)" stroke-width="1.5"/>
                        <polygon points="160,75 225,55 248,100 215,145 168,132"
                                 fill="rgba(0,150,100,.22)" stroke="rgba(0,200,150,.45)" stroke-width="1.5"/>
                        <polygon points="95,118 160,130 148,185 88,195 68,152"
                                 fill="rgba(140,80,200,.22)" stroke="rgba(160,110,255,.45)" stroke-width="1.5"/>
                        <polygon points="160,132 215,145 205,192 158,205 148,185"
                                 fill="rgba(200,100,0,.22)" stroke="rgba(255,150,0,.45)" stroke-width="1.5"/>
                        {{-- POI dots --}}
                        <circle cx="128" cy="88"  r="5" fill="#00d4ff" filter="url(#dp-glow-blue)"/>
                        <circle cx="128" cy="88"  r="10" fill="none" stroke="#00d4ff" stroke-width="1" opacity=".35"/>
                        <circle cx="198" cy="104" r="5" fill="#00c878" filter="url(#dp-glow-green)"/>
                        <circle cx="198" cy="104" r="10" fill="none" stroke="#00c878" stroke-width="1" opacity=".35"/>
                        <circle cx="115" cy="158" r="4" fill="#ffa726"/>
                        <circle cx="182" cy="168" r="4" fill="#ff6b6b"/>
                        <circle cx="155" cy="115" r="3" fill="rgba(255,255,255,.5)"/>
                    </svg>
                </div>
                {{-- Bottom overlay --}}
                <div class="absolute bottom-0 left-0 right-0 p-4"
                     style="background:linear-gradient(to top,rgba(4,12,24,.96),transparent);">
                    <div class="grid grid-cols-3 gap-3 text-center">
                        <div>
                            <div class="text-sm font-bold" style="color:#00d4ff;">Recife de Ouro</div>
                            <div class="text-xs" style="color:rgba(255,255,255,.35);">1.022 Pontos</div>
                        </div>
                        <div>
                            <div class="text-sm font-bold" style="color:#00c878;">4 Bairros</div>
                            <div class="text-xs" style="color:rgba(255,255,255,.35);">mapeados</div>
                        </div>
                        <div>
                            <div class="text-sm font-bold" style="color:#ffa726;">5 Áreas</div>
                            <div class="text-xs" style="color:rgba(255,255,255,.35);">ativas</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    {{-- END BOTTOM SECTION --}}

</div>
{{-- END MAIN GRID --}}

</div>
{{-- END #dash-premium --}}
@endsection
