<nav
    class="sticky top-0 z-30 border-b border-gray-200 bg-alert-primary text-white shadow-md dark:border-gray-700"
    x-data="{
        fontSize: parseInt(localStorage.getItem('fontSize') || '16', 10),
        highContrast: localStorage.getItem('highContrast') === 'true',
        init() {
            this.applyFontSize();
            if (this.highContrast) {
                document.body.classList.add('high-contrast');
            }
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
        toggleContrast() {
            this.highContrast = !this.highContrast;
            document.body.classList.toggle('high-contrast', this.highContrast);
            localStorage.setItem('highContrast', this.highContrast);
        },
    }"
    x-init="init()"
>
    <div class="flex min-h-[70px] items-center justify-between gap-4 px-4 lg:px-6">
        <div class="flex flex-1 items-center gap-4 lg:gap-6">
            <button
                type="button"
                class="flex h-9 w-9 flex-col items-center justify-center gap-1.5 rounded-lg border border-white/30 bg-white/10 hover:bg-white/20 transition-colors"
                title="Recolher/Expandir menu"
                @click="$dispatch('toggle-sidebar')"
            >
                <span class="h-0.5 w-5 rounded bg-white"></span>
                <span class="h-0.5 w-5 rounded bg-white"></span>
                <span class="h-0.5 w-5 rounded bg-white"></span>
            </button>

            <div class="flex items-center gap-2 text-xl font-bold">
                <i class="fas fa-shield-alt"></i>
                <span>ALERT</span>
            </div>

            <div class="hidden items-center gap-3 md:flex">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-alert-primary">
                    <i class="fas fa-universal-access"></i>
                </div>
                <span class="text-sm font-semibold tracking-wide">ACESSIBILIDADE:</span>
            </div>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    title="Diminuir fonte"
                    class="flex h-9 min-w-[2.5rem] items-center justify-center rounded-lg border-2 px-2 text-sm font-bold transition hover:bg-white/90"
                    :class="fontSize < 16 ? 'border-white bg-white text-alert-primary ring-2 ring-white' : 'border-white/80 bg-white text-alert-primary'"
                    @click="decreaseFont()"
                >
                    A-
                </button>
                <button
                    type="button"
                    title="Fonte normal"
                    class="flex h-9 min-w-[2.5rem] items-center justify-center rounded-lg border-2 px-2 text-sm font-bold transition hover:bg-alert-primary-hover"
                    :class="fontSize === 16 ? 'border-white bg-alert-primary text-white ring-2 ring-white' : 'border-white/80 bg-white text-alert-primary'"
                    @click="resetFont()"
                >
                    A
                </button>
                <button
                    type="button"
                    title="Aumentar fonte"
                    class="flex h-9 min-w-[2.5rem] items-center justify-center rounded-lg border-2 px-2 text-sm font-bold transition hover:bg-white/90"
                    :class="fontSize > 16 ? 'border-white bg-white text-alert-primary ring-2 ring-white' : 'border-white/80 bg-white text-alert-primary'"
                    @click="increaseFont()"
                >
                    A+
                </button>
                <button
                    type="button"
                    title="Alternar contraste"
                    class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-white/80 bg-white text-alert-primary transition hover:bg-white/90"
                    @click="toggleContrast()"
                >
                    <i class="fas" :class="highContrast ? 'fa-sun' : 'fa-moon'"></i>
                </button>
            </div>
        </div>

        <div class="flex items-center gap-4">

            {{-- ÁREA ADMINISTRATIVA --}}
            @auth
                <a
                    href="{{ route('configuracoes.index') }}"
                    title="Área Administrativa"
                    class="flex h-9 w-9 items-center justify-center rounded-lg border border-white/30 bg-white/10 text-white transition-colors hover:bg-white/20"
                    style="{{ request()->routeIs('configuracoes.*') ? 'background:rgba(255,255,255,.25);border-color:rgba(255,255,255,.5);' : '' }}"
                >
                    <i class="fas fa-cog" style="font-size:.9rem;{{ request()->routeIs('configuracoes.*') ? 'animation:spin-slow 3s linear infinite;' : '' }}"></i>
                </a>
                <style>
                    @keyframes spin-slow { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
                </style>
            @endauth

            <div class="hidden items-center gap-3 sm:flex">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-sky-600 text-white">
                    <i class="fas fa-user"></i>
                </div>
                <div class="min-w-0 text-right">
                    @auth
                        <div class="truncate text-sm opacity-90">{{ auth()->user()->email }}</div>
                        <div class="mt-0.5">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-sky-600 px-3 py-0.5 text-xs font-semibold">
                                <i class="{{ auth()->user()->getRoleIcon() }}"></i>
                                {{ auth()->user()->getRoleLabel() }}
                                @if(auth()->user()->cargo)
                                    <span class="opacity-90">- {{ auth()->user()->cargo }}</span>
                                @endif
                            </span>
                        </div>
                        <div class="truncate font-semibold capitalize">{{ auth()->user()->name }}</div>
                    @else
                        <div class="text-sm opacity-90">Visitante</div>
                        <div class="font-semibold">Navegação livre</div>
                    @endauth
                </div>
            </div>

            @auth
                <x-confirm-form method="POST" action="{{ route('logout') }}" message="Tem certeza que deseja sair do sistema?" class="inline">
                    @csrf
                    <x-button
                        type="submit"
                        variant="danger"
                        size="sm"
                        class="!h-9 !w-9 !p-0 !bg-white !text-red-600 hover:!bg-red-600 hover:!text-white"
                        title="Sair"
                    >
                        <i class="fas fa-sign-out-alt"></i>
                    </x-button>
                </x-confirm-form>
            @else
                <x-button
                    href="{{ route('login') }}"
                    size="sm"
                    class="!h-9 !w-9 !p-0 !bg-white !text-alert-primary hover:!bg-white/90"
                    title="Entrar"
                >
                    <i class="fas fa-sign-in-alt"></i>
                </x-button>
            @endauth
        </div>
    </div>
</nav>
