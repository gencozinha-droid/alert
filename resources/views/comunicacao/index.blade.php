@extends('layouts.app')

@section('title', 'Comunicação - ALERT')
@section('page-title', 'Comunicação')

@section('content')
<div
    class="-mx-4 -mt-4 lg:-mx-6 lg:-mt-6"
    id="comm-premium"
    x-data="comunicacaoWidget({
        gerarUrl: @js(route('comunicacao.gerar-mensagem')),
        enviarUrl: @js(route('comunicacao.enviar-mensagem')),
    })"
>

<style>
/* ─────────────────────────────────────────────
   COMUNICAÇÃO — PREMIUM VISUAL THEME
   Scope: #comm-premium
───────────────────────────────────────────── */
#comm-premium {
    background: linear-gradient(160deg, #040c1c 0%, #071526 40%, #09203a 70%, #050e1c 100%);
    min-height: 100vh;
    color: #f0f4ff;
}

/* ── PAGE HEADER ── */
.cp-header {
    position: relative;
    overflow: hidden;
    padding: 2rem 2rem 1.5rem;
    background: linear-gradient(160deg, #050f22 0%, #08162e 50%, #0b2040 100%);
}
.cp-header-bg {
    position: absolute;
    inset: 0;
    background:
        radial-gradient(ellipse 55% 70% at 10% 50%, rgba(0,140,255,.12) 0%, transparent 60%),
        radial-gradient(ellipse 35% 55% at 90% 20%, rgba(0,70,180,.08) 0%, transparent 55%);
}
.cp-header-grid {
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(0,180,255,.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0,180,255,.03) 1px, transparent 1px);
    background-size: 44px 44px;
}

/* ── GLASS ── */
.cp-glass {
    background: rgba(255,255,255,.04);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,.07);
    border-radius: 18px;
}

/* ── SECTION TITLE ── */
.cp-title {
    display: flex;
    align-items: center;
    gap: .5rem;
    font-size: .92rem;
    font-weight: 600;
    color: rgba(255,255,255,.88);
    margin-bottom: 1.1rem;
}
.cp-title-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: #00d4ff;
    box-shadow: 0 0 8px #00d4ff;
    flex-shrink: 0;
}

/* ── DARK FORM ELEMENTS ── */
#comm-premium select,
#comm-premium textarea,
#comm-premium input[type="text"],
#comm-premium input[type="email"] {
    background: rgba(255,255,255,.06) !important;
    border: 1px solid rgba(255,255,255,.12) !important;
    color: rgba(255,255,255,.88) !important;
    border-radius: 10px !important;
    padding: .6rem .85rem !important;
    font-size: .85rem !important;
    width: 100%;
    transition: border-color .2s, box-shadow .2s;
    -webkit-appearance: none;
    appearance: none;
}
#comm-premium select:focus,
#comm-premium textarea:focus,
#comm-premium input[type="text"]:focus,
#comm-premium input[type="email"]:focus {
    border-color: rgba(0,180,255,.45) !important;
    box-shadow: 0 0 0 3px rgba(0,180,255,.12) !important;
    outline: none !important;
}
#comm-premium select option {
    background: #0b1e38;
    color: rgba(255,255,255,.85);
}
#comm-premium label,
#comm-premium .label-text {
    color: rgba(255,255,255,.6) !important;
    font-size: .8rem !important;
    font-weight: 500 !important;
    margin-bottom: .35rem !important;
    display: block;
}
/* override x-select label classes */
#comm-premium [class*="text-gray"] { color: rgba(255,255,255,.6) !important; }
#comm-premium [class*="border-gray"] { border-color: rgba(255,255,255,.1) !important; }
#comm-premium .bg-white, #comm-premium [class*="bg-gray-50"] { background: transparent !important; }
#comm-premium .shadow-sm { box-shadow: none !important; }

/* ── RADIO CANAL ── */
.cp-canal-opt {
    display: flex;
    align-items: center;
    gap: .65rem;
    padding: .75rem 1rem;
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,.09);
    background: rgba(255,255,255,.04);
    cursor: pointer;
    transition: background .2s, border-color .2s;
}
.cp-canal-opt:hover {
    background: rgba(0,180,255,.07);
    border-color: rgba(0,180,255,.22);
}
.cp-canal-opt input[type="radio"] {
    accent-color: #00d4ff;
    width: 16px; height: 16px;
    flex-shrink: 0;
    background: transparent !important;
    border: none !important;
    padding: 0 !important;
}
.cp-canal-opt span {
    font-size: .85rem;
    color: rgba(255,255,255,.75);
}

/* ── BUTTONS ── */
.cp-btn-primary {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: .5rem;
    padding: .7rem 1.2rem;
    border-radius: 12px;
    font-size: .875rem;
    font-weight: 600;
    color: #fff;
    border: none;
    cursor: pointer;
    transition: filter .2s, transform .2s, box-shadow .2s;
    background: linear-gradient(135deg, #0055cc, #0099dd);
    box-shadow: 0 4px 18px rgba(0,100,220,.35);
}
.cp-btn-primary:hover:not([disabled]) {
    filter: brightness(1.1);
    transform: translateY(-1px);
    box-shadow: 0 6px 24px rgba(0,100,220,.48);
}
.cp-btn-primary[disabled] {
    opacity: .45;
    cursor: not-allowed;
    transform: none;
}
.cp-btn-send {
    background: linear-gradient(135deg, #0a7a3a, #12a450);
    box-shadow: 0 4px 18px rgba(0,150,60,.35);
}
.cp-btn-send:hover:not([disabled]) {
    box-shadow: 0 6px 24px rgba(0,150,60,.5);
}
.cp-btn-sm {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    padding: .35rem .85rem;
    border-radius: 8px;
    font-size: .78rem;
    font-weight: 600;
    cursor: pointer;
    transition: background .2s, border-color .2s, transform .2s;
    border: none;
}
.cp-btn-sm:hover:not([disabled]) { transform: translateY(-1px); }
.cp-btn-sm[disabled] { opacity: .4; cursor: not-allowed; }
.cp-btn-copy {
    background: rgba(255,255,255,.08);
    color: rgba(255,255,255,.75);
    border: 1px solid rgba(255,255,255,.12);
}
.cp-btn-copy:hover:not([disabled]) {
    background: rgba(255,255,255,.13);
    border-color: rgba(255,255,255,.22);
    color: #fff;
}
.cp-btn-edit {
    background: rgba(0,180,255,.1);
    color: #00d4ff;
    border: 1px solid rgba(0,180,255,.2);
}
.cp-btn-edit:hover:not([disabled]) {
    background: rgba(0,180,255,.18);
    border-color: rgba(0,180,255,.35);
}

/* ── EMPTY STATE ── */
.cp-empty {
    padding: 3rem 0;
    text-align: center;
}
.cp-empty i { font-size: 3rem; color: rgba(255,255,255,.12); margin-bottom: .75rem; }
.cp-empty h5 { color: rgba(255,255,255,.45); font-weight: 600; }
.cp-empty p  { color: rgba(255,255,255,.28); font-size: .82rem; margin-top: .25rem; }

/* ── TEXTAREA MENSAGEM ── */
.cp-msg-area {
    width: 100%;
    background: rgba(255,255,255,.04) !important;
    border: 1px solid rgba(255,255,255,.1) !important;
    color: rgba(255,255,255,.88) !important;
    border-radius: 12px !important;
    padding: .85rem 1rem !important;
    font-size: .875rem !important;
    resize: vertical;
    transition: border-color .2s, box-shadow .2s;
    line-height: 1.6;
}
.cp-msg-area:focus {
    border-color: rgba(0,180,255,.4) !important;
    box-shadow: 0 0 0 3px rgba(0,180,255,.1) !important;
    outline: none !important;
}
.cp-msg-area::placeholder { color: rgba(255,255,255,.22); }

/* ── TABLE ── */
.cp-table {
    width: 100%;
    border-collapse: collapse;
    font-size: .82rem;
}
.cp-table thead th {
    padding: .65rem .85rem;
    text-align: left;
    color: rgba(255,255,255,.4);
    font-weight: 600;
    text-transform: uppercase;
    font-size: .7rem;
    letter-spacing: .06em;
    border-bottom: 1px solid rgba(255,255,255,.07);
}
.cp-table tbody td {
    padding: .65rem .85rem;
    color: rgba(255,255,255,.6);
    border-bottom: 1px solid rgba(255,255,255,.04);
}
.cp-table tbody tr:hover td {
    background: rgba(255,255,255,.025);
    color: rgba(255,255,255,.8);
}
.cp-table tbody tr:last-child td { border-bottom: none; }

/* ── MODAL ── */
.cp-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.7);
    backdrop-filter: blur(4px);
    z-index: 9990;
    display: flex;
    align-items: center;
    justify-content: center;
}
.cp-modal-box {
    background: linear-gradient(145deg, #0b1a30, #0e2240);
    border: 1px solid rgba(0,180,255,.18);
    border-radius: 20px;
    padding: 1.75rem;
    width: 100%;
    max-width: 42rem;
    box-shadow: 0 24px 60px rgba(0,0,0,.5), 0 0 40px rgba(0,100,255,.08);
}
.cp-modal-title {
    font-size: 1rem;
    font-weight: 700;
    color: #fff;
    margin-bottom: 1.25rem;
    display: flex;
    align-items: center;
    gap: .5rem;
}

/* ── ALERT FLASH ── */
.cp-alert {
    padding: .75rem 1rem;
    border-radius: 12px;
    font-size: .85rem;
    font-weight: 500;
    margin-bottom: 1.25rem;
    display: flex;
    align-items: center;
    gap: .5rem;
}
.cp-alert-success {
    background: rgba(0,200,80,.1);
    border: 1px solid rgba(0,200,80,.22);
    color: #4ade80;
}
.cp-alert-danger {
    background: rgba(255,80,80,.1);
    border: 1px solid rgba(255,80,80,.22);
    color: #f87171;
}

/* ── MODAL DARK OVERRIDE ──
   O modal é position:fixed mas permanece filho do DOM de #comm-premium,
   então os seletores CSS funcionam normalmente.
── */
#comm-premium [class*="bg-white"].rounded-lg {
    background: linear-gradient(145deg, #0b1a30, #0e2240) !important;
    border: 1px solid rgba(0,180,255,.18) !important;
    box-shadow: 0 24px 60px rgba(0,0,0,.55), 0 0 40px rgba(0,100,255,.08) !important;
}
#comm-premium [class*="border-gray-200"].px-4.py-3 {
    border-color: rgba(255,255,255,.08) !important;
}
#comm-premium [class*="text-gray-800"].text-lg {
    color: rgba(255,255,255,.9) !important;
}
#comm-premium [class*="text-gray-400"]:not(.cp-table *) {
    color: rgba(255,255,255,.4) !important;
}
#comm-premium button[class*="hover\\:bg-gray-100"] {
    color: rgba(255,255,255,.45) !important;
}
#comm-premium button[class*="hover\\:bg-gray-100"]:hover {
    background: rgba(255,255,255,.08) !important;
    color: rgba(255,255,255,.8) !important;
}

/* ── SCROLLBAR ── */
#comm-premium ::-webkit-scrollbar { width: 4px; }
#comm-premium ::-webkit-scrollbar-track { background: rgba(255,255,255,.04); }
#comm-premium ::-webkit-scrollbar-thumb { background: rgba(0,180,255,.3); border-radius: 4px; }
</style>

<!-- ════════════════════════════════════
     PAGE HEADER
════════════════════════════════════ -->
<div class="cp-header">
    <div class="cp-header-bg"></div>
    <div class="cp-header-grid"></div>
    <div class="relative z-10 mx-auto max-w-7xl">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                         style="background:rgba(0,180,255,.14);border:1px solid rgba(0,180,255,.22);">
                        <i class="fas fa-envelope" style="color:#00d4ff;"></i>
                    </div>
                    <h1 class="text-2xl font-black text-white tracking-tight">
                        Sistema de Comunicação
                    </h1>
                </div>
                <p class="text-sm ml-13" style="color:rgba(255,255,255,.42);padding-left:3.25rem;">
                    Gere e envie mensagens personalizadas para seus apoiadores
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="rounded-full px-3 py-1 text-xs"
                      style="background:rgba(0,180,255,.1);border:1px solid rgba(0,180,255,.2);color:#7dd3fc;">
                    <i class="fas fa-robot mr-1"></i>IA Integrada
                </span>
                <span class="rounded-full px-3 py-1 text-xs"
                      style="background:rgba(0,200,80,.08);border:1px solid rgba(0,200,80,.18);color:#4ade80;">
                    <i class="fas fa-circle text-xs mr-1"></i>Online
                </span>
            </div>
        </div>
    </div>
</div>

<!-- ════════════════════════════════════
     MAIN CONTENT
════════════════════════════════════ -->
<div class="px-4 lg:px-6 py-6 mx-auto max-w-7xl">

    {{-- Flash messages --}}
    @if(session('success'))
    <div class="cp-alert cp-alert-success">
        <i class="fas fa-check-circle"></i>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="cp-alert cp-alert-danger">
        <i class="fas fa-exclamation-circle"></i>
        {{ session('error') }}
    </div>
    @endif

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-12">

        <!-- ─────── LEFT PANEL (4/12) ─────── -->
        <div class="space-y-5 lg:col-span-4">

            {{-- SELECIONAR APOIADOR --}}
            <div class="cp-glass p-5">
                <div class="cp-title">
                    <span class="cp-title-dot"></span>
                    <i class="fas fa-user" style="color:#00d4ff;font-size:.85rem;"></i>
                    Selecionar Apoiador
                </div>
                <div class="space-y-4">
                    {{-- Apoiador --}}
                    <div>
                        <label style="color:rgba(255,255,255,.55);font-size:.78rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.4rem;display:block;">
                            Apoiador
                        </label>
                        <select name="apoiador_id" required
                            style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);color:rgba(255,255,255,.85);border-radius:10px;padding:.6rem .85rem;font-size:.85rem;width:100%;transition:border-color .2s,box-shadow .2s;">
                            <option value="">Selecione um apoiador...</option>
                            @foreach($apoiadores as $apoiador)
                                <option value="{{ $apoiador->id }}"
                                        data-nome="{{ $apoiador->nome }}"
                                        data-cidade="{{ $apoiador->cidade }}">
                                    {{ $apoiador->nome }} — {{ $apoiador->cidade ?: 'Cidade não informada' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tipo de Mensagem --}}
                    <div>
                        <label style="color:rgba(255,255,255,.55);font-size:.78rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.4rem;display:block;">
                            Tipo de Mensagem
                        </label>
                        <select name="tipo_mensagem" required
                            @change="showContexto = $event.target.value === 'personalizada'"
                            style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);color:rgba(255,255,255,.85);border-radius:10px;padding:.6rem .85rem;font-size:.85rem;width:100%;transition:border-color .2s,box-shadow .2s;">
                            <option value="">Selecione o tipo...</option>
                            <option value="feriado">🎉 Mensagem de Feriado</option>
                            <option value="clima">🌤️ Mensagem do Clima</option>
                            <option value="curiosidade">💡 Curiosidade Local</option>
                            <option value="personalizada">✍️ Mensagem Personalizada</option>
                        </select>
                    </div>

                    {{-- Contexto (condicional) --}}
                    <div x-show="showContexto" x-cloak>
                        <label style="color:rgba(255,255,255,.55);font-size:.78rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.4rem;display:block;">
                            Contexto da Mensagem
                        </label>
                        <textarea name="contexto" rows="3" placeholder="Descreva o contexto para personalizar a mensagem..."
                            class="cp-msg-area" style="min-height:4.5rem;"></textarea>
                    </div>

                    {{-- Tom de Voz --}}
                    <div>
                        <label style="color:rgba(255,255,255,.55);font-size:.78rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.4rem;display:block;">
                            Tom de Voz
                        </label>
                        <select name="tom_voz"
                            style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);color:rgba(255,255,255,.85);border-radius:10px;padding:.6rem .85rem;font-size:.85rem;width:100%;transition:border-color .2s,box-shadow .2s;">
                            <option value="">Selecione o tom...</option>
                            <option value="formal">🎩 Formal</option>
                            <option value="informal">😊 Informal</option>
                            <option value="amigavel">🤗 Amigável</option>
                            <option value="profissional">💼 Profissional</option>
                            <option value="empatico">❤️ Empático</option>
                            <option value="entusiasmado">🚀 Entusiasmado</option>
                        </select>
                    </div>

                    {{-- Objetivo --}}
                    <div>
                        <label style="color:rgba(255,255,255,.55);font-size:.78rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.4rem;display:block;">
                            Objetivo da Mensagem
                        </label>
                        <select name="objetivo"
                            style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);color:rgba(255,255,255,.85);border-radius:10px;padding:.6rem .85rem;font-size:.85rem;width:100%;transition:border-color .2s,box-shadow .2s;">
                            <option value="">Selecione o objetivo...</option>
                            <option value="informar">📢 Informar</option>
                            <option value="engajar">🤝 Engajar</option>
                            <option value="agradecer">🙏 Agradecer</option>
                            <option value="convocar">📅 Convocar</option>
                            <option value="parabenizar">🎉 Parabenizar</option>
                            <option value="consolar">🤗 Consolar</option>
                        </select>
                    </div>

                    {{-- Gerar --}}
                    <button type="button" class="cp-btn-primary" @click="gerarMensagem()" x-bind:disabled="gerando">
                        <i class="fas fa-magic" x-show="!gerando"></i>
                        <i class="fas fa-spinner fa-spin" x-show="gerando" x-cloak></i>
                        <span x-text="gerando ? 'Gerando...' : 'Gerar Mensagem com IA'"></span>
                    </button>
                </div>
            </div>

            {{-- CANAL DE ENVIO --}}
            <div class="cp-glass p-5">
                <div class="cp-title">
                    <span class="cp-title-dot" style="background:#00c878;box-shadow:0 0 8px #00c878;"></span>
                    <i class="fas fa-paper-plane" style="color:#00c878;font-size:.85rem;"></i>
                    Enviar Mensagem
                </div>

                <p class="mb-3 text-xs font-semibold uppercase tracking-widest"
                   style="color:rgba(255,255,255,.4);">Canal de Envio</p>

                <div class="space-y-2 mb-4">
                    <label class="cp-canal-opt">
                        <input type="radio" name="canal" value="whatsapp" checked>
                        <i class="fab fa-whatsapp text-green-400 text-base"></i>
                        <span>WhatsApp</span>
                    </label>
                    <label class="cp-canal-opt">
                        <input type="radio" name="canal" value="email">
                        <i class="fas fa-envelope text-cyan-400 text-base"></i>
                        <span>Email</span>
                    </label>
                    <label class="cp-canal-opt">
                        <input type="radio" name="canal" value="sms">
                        <i class="fas fa-sms text-blue-400 text-base"></i>
                        <span>SMS</span>
                    </label>
                </div>

                <button type="button" class="cp-btn-primary cp-btn-send"
                    @click="enviarMensagem()" x-bind:disabled="!hasMensagem || enviando">
                    <i class="fas fa-paper-plane" x-show="!enviando"></i>
                    <i class="fas fa-spinner fa-spin" x-show="enviando" x-cloak></i>
                    <span x-text="enviando ? 'Enviando...' : 'Enviar Mensagem'"></span>
                </button>
            </div>

        </div>
        {{-- END LEFT PANEL --}}

        <!-- ─────── RIGHT PANEL (8/12) ─────── -->
        <div class="space-y-5 lg:col-span-8">

            {{-- MENSAGEM GERADA --}}
            <div class="cp-glass p-5">
                <div class="cp-title">
                    <span class="cp-title-dot" style="background:#c3a0ff;box-shadow:0 0 8px #c3a0ff;"></span>
                    <i class="fas fa-comment" style="color:#c3a0ff;font-size:.85rem;"></i>
                    Mensagem Gerada
                    <div class="ml-auto flex items-center gap-2">
                        <button type="button" class="cp-btn-sm cp-btn-copy"
                                @click="copiarMensagem()" x-bind:disabled="!hasMensagem">
                            <i class="fas fa-copy"></i> Copiar
                        </button>
                        <button type="button" class="cp-btn-sm cp-btn-edit"
                                @click="abrirEdicao()" x-bind:disabled="!hasMensagem">
                            <i class="fas fa-edit"></i> Editar
                        </button>
                    </div>
                </div>

                {{-- Empty state --}}
                <div x-show="!hasMensagem" class="cp-empty">
                    <div>
                        <i class="fas fa-comment-dots"></i>
                        <h5>Nenhuma mensagem gerada</h5>
                        <p>Selecione um apoiador e tipo de mensagem para começar</p>
                    </div>
                </div>

                {{-- Textarea com mensagem --}}
                <div x-show="hasMensagem" x-cloak>
                    <textarea
                        x-model="mensagemTexto"
                        rows="10"
                        class="cp-msg-area"
                        placeholder="A mensagem aparecerá aqui..."
                    ></textarea>
                </div>
            </div>

            {{-- HISTÓRICO DE MENSAGENS --}}
            <div class="cp-glass p-5">
                <div class="cp-title">
                    <span class="cp-title-dot" style="background:#ffa726;box-shadow:0 0 8px #ffa726;"></span>
                    <i class="fas fa-history" style="color:#ffa726;font-size:.85rem;"></i>
                    Histórico de Mensagens
                </div>
                <div style="overflow-x:auto;">
                    <table class="cp-table">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Apoiador</th>
                                <th>Tipo</th>
                                <th>Canal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="5">
                                    <div class="cp-empty" style="padding:2.5rem 0;">
                                        <i class="fas fa-inbox" style="font-size:2.2rem;color:rgba(255,255,255,.1);margin-bottom:.5rem;display:block;"></i>
                                        <p style="color:rgba(255,255,255,.3);font-size:.83rem;">
                                            Nenhuma mensagem enviada ainda
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
        {{-- END RIGHT PANEL --}}

    </div>
</div>
{{-- END MAIN CONTENT --}}

<!-- ════════════════════════════════════
     MODAL EDITAR MENSAGEM
════════════════════════════════════ -->
<x-modal name="editar-mensagem" title="Editar Mensagem" maxWidth="2xl">
    <textarea
        x-model="mensagemModal"
        rows="10"
        class="cp-msg-area"
    ></textarea>
    <div class="mt-4 flex justify-end gap-2">
        <button type="button" class="cp-btn-sm cp-btn-copy"
                @click="$dispatch('close-modal', 'editar-mensagem')">
            Cancelar
        </button>
        <button type="button" class="cp-btn-sm cp-btn-edit"
                @click="salvarEdicao()">
            <i class="fas fa-save"></i> Salvar
        </button>
    </div>
</x-modal>

</div>
{{-- END #comm-premium --}}
@endsection
