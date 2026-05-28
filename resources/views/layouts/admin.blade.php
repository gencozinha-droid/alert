<!DOCTYPE html>
<html lang="pt-BR" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Área Administrativa — ALERT')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')

    <style>
        *, body { font-family: 'Poppins', system-ui, sans-serif; }

        /* ── Admin sidebar ── */
        #admin-sidebar {
            width: 240px;
            flex-shrink: 0;
            background: linear-gradient(180deg, #2E3B44 0%, #263139 60%, #1E2830 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 50;
            box-shadow: 3px 0 20px rgba(0,0,0,0.18);
            transition: transform .3s ease;
        }
        @media (max-width: 768px) {
            #admin-sidebar { transform: translateX(-100%); }
            #admin-sidebar.open { transform: translateX(0); }
            #admin-main { padding-left: 0 !important; }
        }
        #admin-main {
            padding-left: 240px;
            min-height: 100vh;
            background: #F4F1EC;
        }

        /* Sidebar links */
        .admin-nav-link {
            display: flex; align-items: center; gap: .65rem;
            padding: .55rem .85rem; border-radius: 9px;
            font-size: .78rem; font-weight: 500;
            color: rgba(255,255,255,0.62);
            text-decoration: none;
            transition: background .18s, color .18s;
            border: 1px solid transparent;
            margin: 1px 0;
        }
        .admin-nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.95);
            border-color: rgba(255,255,255,0.08);
        }
        .admin-nav-link.active {
            background: linear-gradient(135deg, rgba(94,124,141,0.45), rgba(77,105,119,0.3));
            color: #fff;
            font-weight: 600;
            border-color: rgba(94,124,141,0.35);
        }
        .admin-nav-icon {
            width: 15px; text-align: center; font-size: .75rem; flex-shrink: 0;
            color: rgba(255,255,255,0.45);
        }
        .admin-nav-link.active .admin-nav-icon,
        .admin-nav-link:hover .admin-nav-icon { color: rgba(255,255,255,0.9); }

        .admin-nav-section {
            font-size: .6rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .08em; color: rgba(255,255,255,0.28);
            padding: .9rem .85rem .3rem;
        }

        /* Topbar admin */
        #admin-topbar {
            background: rgba(255,255,255,0.88);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.07);
            padding: .75rem 1.5rem;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 30;
        }
    </style>
</head>
<body class="min-h-screen" style="background:#F4F1EC; color:#4A4744;">

    {{-- ── Sidebar Administrativa ── --}}
    <aside id="admin-sidebar">

        {{-- Logo / Branding --}}
        <div style="
            padding: 1.1rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex; align-items: center; gap: .75rem;
        ">
            <div style="
                width: 36px; height: 36px; border-radius: 9px; flex-shrink: 0;
                background: linear-gradient(135deg, #5E7C8D, #4D6977);
                display: flex; align-items: center; justify-content: center;
                box-shadow: 0 3px 10px rgba(94,124,141,0.4);
            ">
                <i class="fas fa-tools" style="color:#fff; font-size:.85rem;"></i>
            </div>
            <div>
                <div style="font-size:.9rem; font-weight:800; color:#fff; letter-spacing:-.01em; line-height:1.1;">Administrativo</div>
                <div style="font-size:.6rem; color:rgba(255,255,255,0.38); letter-spacing:.05em; text-transform:uppercase;">ALERT · Sistema</div>
            </div>
        </div>

        {{-- Navegação --}}
        <nav style="flex:1; padding:.75rem .6rem; overflow-y:auto;">

            {{-- Visão geral --}}
            <div class="admin-nav-section">Visão Geral</div>
            <a href="{{ route('admin.index') }}"
               class="admin-nav-link {{ request()->routeIs('admin.index') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt admin-nav-icon"></i>
                <span>Painel Admin</span>
            </a>

            {{-- Conteúdo --}}
            <div class="admin-nav-section">Conteúdo</div>
            <a href="{{ route('admin.atividades.index') }}"
               class="admin-nav-link {{ request()->routeIs('admin.atividades.*') ? 'active' : '' }}">
                <i class="fas fa-stream admin-nav-icon"></i>
                <span>Atividades Recentes</span>
            </a>
            <a href="{{ route('banner.index') }}"
               class="admin-nav-link {{ request()->routeIs('banner.*') ? 'active' : '' }}">
                <i class="fas fa-image admin-nav-icon"></i>
                <span>Banner Principal</span>
            </a>

            {{-- Sistema --}}
            <div class="admin-nav-section">Sistema</div>
            <a href="{{ route('layout-configs.edit') }}"
               class="admin-nav-link {{ request()->routeIs('layout-configs.*') ? 'active' : '' }}">
                <i class="fas fa-palette admin-nav-icon"></i>
                <span>Layout & Footer</span>
            </a>
            <a href="{{ route('usuarios.index') }}"
               class="admin-nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
                <i class="fas fa-users-cog admin-nav-icon"></i>
                <span>Usuários</span>
            </a>
            <a href="{{ route('configuracoes.index') }}"
               class="admin-nav-link {{ request()->routeIs('configuracoes.*') ? 'active' : '' }}">
                <i class="fas fa-cogs admin-nav-icon"></i>
                <span>Configurações</span>
            </a>
            <a href="{{ route('backup.index') }}"
               class="admin-nav-link {{ request()->routeIs('backup.*') ? 'active' : '' }}">
                <i class="fas fa-database admin-nav-icon"></i>
                <span>Backup</span>
            </a>

        </nav>

        {{-- Rodapé da sidebar --}}
        <div style="
            padding: .75rem 1rem;
            border-top: 1px solid rgba(255,255,255,0.07);
        ">
            <a href="{{ route('dashboard') }}" class="admin-nav-link" style="margin:0;">
                <i class="fas fa-arrow-left admin-nav-icon"></i>
                <span>Voltar ao Sistema</span>
            </a>
        </div>
    </aside>

    {{-- ── Conteúdo principal ── --}}
    <div id="admin-main">

        {{-- Topbar --}}
        <div id="admin-topbar">
            <div style="display:flex; align-items:center; gap:.75rem;">
                {{-- Botão mobile --}}
                <button
                    class="md:hidden"
                    onclick="document.getElementById('admin-sidebar').classList.toggle('open')"
                    style="
                        width:32px; height:32px; border-radius:8px;
                        background:rgba(94,124,141,0.1); border:1px solid rgba(94,124,141,0.2);
                        color:#5E7C8D; cursor:pointer; display:flex; align-items:center; justify-content:center;
                    "
                ><i class="fas fa-bars text-sm"></i></button>

                <div>
                    <div style="font-size:.85rem; font-weight:700; color:#3A3735; line-height:1.2;">
                        @yield('page-title', 'Área Administrativa')
                    </div>
                    @hasSection('page-subtitle')
                    <div style="font-size:.68rem; color:#8A8178;">@yield('page-subtitle')</div>
                    @endif
                </div>
            </div>

            <div style="display:flex; align-items:center; gap:.75rem;">
                <span style="font-size:.7rem; color:#8A8178;">
                    <i class="fas fa-user-circle mr-1"></i>
                    {{ auth()->user()?->name ?? 'Admin' }}
                </span>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" style="
                        font-size:.7rem; font-weight:600; color:#B9786F;
                        background:rgba(185,120,111,0.1); border:1px solid rgba(185,120,111,0.2);
                        padding:.3rem .65rem; border-radius:7px; cursor:pointer;
                        display:flex; align-items:center; gap:.35rem;
                        transition:background .15s;
                    "
                    onmouseenter="this.style.background='rgba(185,120,111,0.2)'"
                    onmouseleave="this.style.background='rgba(185,120,111,0.1)'"
                    >
                        <i class="fas fa-sign-out-alt"></i> Sair
                    </button>
                </form>
            </div>
        </div>

        {{-- Alertas de sessão --}}
        @if(session('success'))
        <div style="margin:1rem 1.5rem 0; padding:.75rem 1rem; border-radius:10px;
                    background:rgba(126,159,139,0.12); border:1px solid rgba(126,159,139,0.3); color:#4a7a5e;
                    font-size:.8rem; display:flex; align-items:center; gap:.5rem;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div style="margin:1rem 1.5rem 0; padding:.75rem 1rem; border-radius:10px;
                    background:rgba(185,120,111,0.12); border:1px solid rgba(185,120,111,0.3); color:#7a3e35;
                    font-size:.8rem; display:flex; align-items:center; gap:.5rem;">
            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
        </div>
        @endif

        <main style="padding:1.5rem;">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
