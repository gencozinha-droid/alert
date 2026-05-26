<nav
    class="sticky top-0 z-30"
    style="
        background: rgba(255,255,255,0.55);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border-bottom: 1px solid rgba(0,0,0,0.07);
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    "
    x-data="{
        fontSize: parseInt(localStorage.getItem('fontSize') || '16', 10),
        init() {
            this.applyFontSize();
        },
        applyFontSize() {
            document.documentElement.style.fontSize = `${this.fontSize}px`;
        },
        decreaseFont() {
            if (this.fontSize > 12) {
                this.fontSize -= 2;
                this.applyFontSize();
                localStorage.setItem('fontSize', this.fontSize);
            }
        },
        resetFont() {
            this.fontSize = 16;
            this.applyFontSize();
            localStorage.setItem('fontSize', this.fontSize);
        },
        increaseFont() {
            if (this.fontSize < 24) {
                this.fontSize += 2;
                this.applyFontSize();
                localStorage.setItem('fontSize', this.fontSize);
            }
        },
    }"
    x-init="init()"
>
    <div class="flex min-h-[64px] items-center justify-between gap-4 px-4 lg:px-6">

        {{-- LADO ESQUERDO --}}
        <div class="flex flex-1 items-center gap-4 lg:gap-5">

            {{-- Botão hamburguer --}}
            <button
                type="button"
                class="flex h-9 w-9 flex-col items-center justify-center gap-1.5 rounded-lg transition"
                style="
                    border: 1px solid rgba(0,0,0,0.10);
                    background: rgba(255,255,255,0.70);
                    box-shadow: 0 1px 4px rgba(0,0,0,0.06);
                "
                title="Recolher/Expandir menu"
                @click="$dispatch('toggle-sidebar')"
                onmouseenter="this.style.background='rgba(94,124,141,0.12)'"
                onmouseleave="this.style.background='rgba(255,255,255,0.70)'"
            >
                <span class="h-0.5 w-5 rounded" style="background:#5E7C8D;"></span>
                <span class="h-0.5 w-5 rounded" style="background:#5E7C8D;"></span>
                <span class="h-0.5 w-5 rounded" style="background:#5E7C8D;"></span>
            </button>

            {{-- Logo ALERT --}}
            <div class="flex items-center gap-2">
                <div style="
                    width:32px; height:32px; border-radius:8px;
                    background: linear-gradient(135deg, #5E7C8D, #4D6977);
                    display:flex; align-items:center; justify-content:center;
                    box-shadow: 0 2px 8px rgba(94,124,141,0.25);
                ">
                    <i class="fas fa-shield-alt" style="color:#fff; font-size:.75rem;"></i>
                </div>
                <span style="font-size:1rem; font-weight:800; color:#3A3735; letter-spacing:-.02em;">ALERT</span>
            </div>

            {{-- Acessibilidade --}}
            <div class="hidden items-center gap-3 md:flex">
                <div class="flex h-8 w-8 items-center justify-center rounded-full" style="background:rgba(94,124,141,0.12);">
                    <i class="fas fa-universal-access" style="color:#5E7C8D; font-size:.8rem;"></i>
                </div>
                <span style="font-size:.72rem; font-weight:700; color:#7A7269; text-transform:uppercase; letter-spacing:.06em;">Acessibilidade:</span>
            </div>

            {{-- Controles de fonte --}}
            <div class="flex items-center gap-1.5">
                <button
                    type="button"
                    title="Diminuir fonte"
                    class="navbar-font-btn"
                    :class="fontSize < 16 ? 'navbar-font-btn-active' : ''"
                    @click="decreaseFont()"
                >
                    A-
                </button>
                <button
                    type="button"
                    title="Fonte normal"
                    class="navbar-font-btn"
                    :class="fontSize === 16 ? 'navbar-font-btn-active' : ''"
                    @click="resetFont()"
                >
                    A
                </button>
                <button
                    type="button"
                    title="Aumentar fonte"
                    class="navbar-font-btn"
                    :class="fontSize > 16 ? 'navbar-font-btn-active' : ''"
                    @click="increaseFont()"
                >
                    A+
                </button>

                <a
                    href="{{ route('admin.index') }}"
                    title="Área Administrativa"
                    class="navbar-font-btn {{ request()->routeIs('admin.*') || request()->routeIs('layout-configs.*') ? 'navbar-font-btn-active' : '' }}"
                >
                    <i class="fas fa-tools"></i>
                </a>
            </div>
        </div>

        {{-- LADO DIREITO --}}
        <div class="flex items-center gap-3">

            @auth
            <div class="hidden items-center gap-2.5 sm:flex">
                <div style="
                    width:36px; height:36px; border-radius:50%;
                    background: linear-gradient(135deg, #7A97A8, #6A8796);
                    display:flex; align-items:center; justify-content:center;
                    box-shadow: 0 2px 8px rgba(94,124,141,0.2);
                ">
                    <i class="fas fa-user" style="color:#fff; font-size:.75rem;"></i>
                </div>
                <div class="min-w-0 text-right">
                    <div class="truncate" style="font-size:.75rem; color:#7A7269;">{{ auth()->user()->email }}</div>
                    <div class="mt-0.5">
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5" style="font-size:.65rem; font-weight:700; background:rgba(94,124,141,0.14); color:#3d6070; border:1px solid rgba(94,124,141,0.2);">
                            <i class="{{ auth()->user()->getRoleIcon() }}" style="font-size:.6rem;"></i>
                            {{ auth()->user()->getRoleLabel() }}
                            @if(auth()->user()->cargo)
                                <span style="opacity:.8;">- {{ auth()->user()->cargo }}</span>
                            @endif
                        </span>
                    </div>
                    <div class="truncate font-semibold capitalize" style="font-size:.82rem; color:#4A4744;">{{ auth()->user()->name }}</div>
                </div>
            </div>
            @else
            <div class="hidden items-center gap-2.5 sm:flex">
                <div style="
                    width:36px; height:36px; border-radius:50%;
                    background: rgba(94,124,141,0.14);
                    display:flex; align-items:center; justify-content:center;
                ">
                    <i class="fas fa-user" style="color:#6A7D8F; font-size:.75rem;"></i>
                </div>
                <div>
                    <div style="font-size:.75rem; color:#7A7269;">Visitante</div>
                    <div style="font-size:.82rem; font-weight:600; color:#4A4744;">Navegação livre</div>
                </div>
            </div>
            @endauth

            @auth
                <x-confirm-form method="POST" action="{{ route('logout') }}" message="Tem certeza que deseja sair do sistema?" class="inline">
                    @csrf
                    <button
                        type="submit"
                        title="Sair"
                        class="flex h-9 w-9 items-center justify-center rounded-lg transition"
                        style="
                            border: 1px solid rgba(185,120,111,0.3);
                            background: rgba(185,120,111,0.1);
                            color: #A5665D;
                        "
                        onmouseenter="this.style.background='rgba(185,120,111,0.2)'; this.style.color='#7a3e35';"
                        onmouseleave="this.style.background='rgba(185,120,111,0.1)'; this.style.color='#A5665D';"
                    >
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </x-confirm-form>
            @else
                <a
                    href="{{ route('login') }}"
                    title="Entrar"
                    class="flex h-9 w-9 items-center justify-center rounded-lg transition"
                    style="
                        border: 1px solid rgba(94,124,141,0.3);
                        background: rgba(94,124,141,0.1);
                        color: #5E7C8D;
                    "
                >
                    <i class="fas fa-sign-in-alt"></i>
                </a>
            @endauth
        </div>
    </div>

    <style>
        .navbar-font-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 2rem;
            min-width: 2rem;
            padding: 0 .45rem;
            border-radius: 7px;
            font-size: .78rem;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid rgba(0,0,0,0.10);
            background: rgba(255,255,255,0.70);
            color: #5E7C8D;
            transition: all .18s;
            text-decoration: none;
        }
        .navbar-font-btn:hover {
            background: rgba(94,124,141,0.14);
            border-color: rgba(94,124,141,0.3);
            color: #4D6977;
        }
        .navbar-font-btn-active {
            background: linear-gradient(135deg, #5E7C8D, #4D6977) !important;
            color: #fff !important;
            border-color: transparent !important;
            box-shadow: 0 2px 8px rgba(94,124,141,0.3);
        }
    </style>
</nav>
