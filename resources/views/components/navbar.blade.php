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

                @auth
                @if(auth()->user()->isAdmin())
                <a
                    href="{{ route('admin.index') }}"
                    title="Área Administrativa"
                    class="navbar-font-btn {{ request()->routeIs('admin.*') || request()->routeIs('layout-configs.*') ? 'navbar-font-btn-active' : '' }}"
                >
                    <i class="fas fa-tools"></i>
                </a>
                @endif
                @endauth
            </div>
        </div>

        {{-- LADO DIREITO --}}
        <div class="flex items-center gap-3">

            {{-- Ícones de ação (futuros) --}}
            <div class="hidden items-center gap-1 sm:flex">

                {{-- Ajuda --}}
                <button
                    type="button"
                    title="Ajuda"
                    class="navbar-action-btn"
                    disabled
                >
                    <i class="fas fa-question-circle"></i>
                </button>

                {{-- Contraste --}}
                <button
                    type="button"
                    title="Alto contraste"
                    id="btn-contraste"
                    class="navbar-action-btn"
                    onclick="toggleContraste()"
                >
                    <i class="fas fa-moon"></i>
                </button>

                {{-- Notificações --}}
                <button
                    type="button"
                    title="Notificações"
                    class="navbar-action-btn"
                    style="position:relative;"
                    disabled
                >
                    <i class="fas fa-bell"></i>
                    <span id="notif-badge" style="
                        display:none;
                        position:absolute; top:4px; right:4px;
                        width:8px; height:8px; border-radius:50%;
                        background:#B9786F; border:1.5px solid #fff;
                    "></span>
                </button>

                {{-- Configurações --}}
                <button
                    type="button"
                    title="Configurações"
                    class="navbar-action-btn"
                    disabled
                >
                    <i class="fas fa-cog"></i>
                </button>

            </div>

            <div class="hidden h-6 w-px sm:block" style="background:rgba(0,0,0,0.10);"></div>

            @auth
            <div class="hidden items-center gap-2.5 sm:flex" x-data="{ photoModal: false }">
                {{-- Avatar com botão de lápis --}}
                <div class="relative" style="width:36px; height:36px;">
                    {{-- Círculo da foto --}}
                    @if(auth()->user()->profile_photo)
                        <div id="navbar-avatar-circle" style="
                            width:36px; height:36px; border-radius:50%;
                            overflow:hidden;
                            box-shadow: 0 2px 8px rgba(94,124,141,0.2);
                        ">
                            <img id="navbar-avatar-img"
                                src="{{ asset('storage/' . auth()->user()->profile_photo) }}"
                                alt="{{ auth()->user()->name }}"
                                style="width:100%; height:100%; object-fit:cover;"
                            >
                        </div>
                    @else
                        <div id="navbar-avatar-circle" style="
                            width:36px; height:36px; border-radius:50%;
                            background: linear-gradient(135deg, #7A97A8, #6A8796);
                            display:flex; align-items:center; justify-content:center;
                            box-shadow: 0 2px 8px rgba(94,124,141,0.2);
                        ">
                            <i class="fas fa-user" style="color:#fff; font-size:.75rem;"></i>
                        </div>
                    @endif

                    {{-- Botão lápis posicionado abaixo do círculo --}}
                    <button
                        type="button"
                        @click="photoModal = true"
                        title="Alterar foto de perfil"
                        style="
                            position: absolute;
                            bottom: -8px;
                            left: 50%;
                            transform: translateX(-50%);
                            width: 18px; height: 18px;
                            border-radius: 50%;
                            background: linear-gradient(135deg, #5E7C8D, #4D6977);
                            border: 1.5px solid #fff;
                            display: flex; align-items: center; justify-content: center;
                            cursor: pointer;
                            box-shadow: 0 1px 4px rgba(0,0,0,0.18);
                            transition: transform .15s, box-shadow .15s;
                            z-index: 10;
                        "
                        onmouseenter="this.style.transform='translateX(-50%) scale(1.15)'; this.style.boxShadow='0 2px 8px rgba(94,124,141,0.35)';"
                        onmouseleave="this.style.transform='translateX(-50%) scale(1)'; this.style.boxShadow='0 1px 4px rgba(0,0,0,0.18)';"
                    >
                        <i class="fas fa-pencil-alt" style="color:#fff; font-size:.45rem;"></i>
                    </button>

                    {{-- Modal de edição de foto --}}
                    <div
                        x-show="photoModal"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0"
                        @keydown.escape.window="photoModal = false"
                        @close-photo-modal.window="photoModal = false"
                        @click.self="photoModal = false"
                        style="
                            position: fixed;
                            top: 0; left: 0; right: 0; bottom: 0;
                            z-index: 99999;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            background: rgba(0,0,0,0.5);
                            backdrop-filter: blur(5px);
                        "
                        x-cloak
                    >
                        <div
                            x-show="photoModal"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            @click.stop
                            style="
                                background: #fff;
                                border-radius: 24px;
                                padding: 42px 42px 36px;
                                width: 510px;
                                max-width: calc(100vw - 48px);
                                box-shadow: 0 30px 80px rgba(0,0,0,0.22);
                                position: relative;
                            "
                        >
                            {{-- Header --}}
                            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:30px;">
                                <div style="display:flex; align-items:center; gap:15px;">
                                    <div style="
                                        width:51px; height:51px; border-radius:13px;
                                        background: linear-gradient(135deg,#5E7C8D,#4D6977);
                                        display:flex; align-items:center; justify-content:center;
                                        box-shadow: 0 3px 10px rgba(94,124,141,0.3);
                                    ">
                                        <i class="fas fa-camera" style="color:#fff; font-size:1.2rem;"></i>
                                    </div>
                                    <span style="font-size:1.2rem; font-weight:700; color:#3A3735;">Foto de Perfil</span>
                                </div>
                                <button type="button" @click="photoModal = false" style="
                                    width:42px; height:42px; border-radius:50%;
                                    background:rgba(0,0,0,0.06); border:none; cursor:pointer;
                                    display:flex; align-items:center; justify-content:center; color:#888;
                                    transition: background .15s;
                                " onmouseenter="this.style.background='rgba(0,0,0,0.12)'" onmouseleave="this.style.background='rgba(0,0,0,0.06)'">
                                    <i class="fas fa-times" style="font-size:1.1rem;"></i>
                                </button>
                            </div>

                            {{-- Preview da foto --}}
                            <div style="display:flex; justify-content:center; margin-bottom:30px;">
                                <div style="position:relative; width:135px; height:135px;">
                                    <div id="modal-preview-container" style="
                                        width:135px; height:135px; border-radius:50%;
                                        overflow:hidden;
                                        border: 5px solid rgba(94,124,141,0.25);
                                        box-shadow: 0 6px 24px rgba(94,124,141,0.18);
                                    ">
                                        @if(auth()->user()->profile_photo)
                                            <img id="modal-preview-img"
                                                src="{{ asset('storage/' . auth()->user()->profile_photo) }}"
                                                style="width:100%; height:100%; object-fit:cover;"
                                            >
                                        @else
                                            <div id="modal-preview-placeholder" style="
                                                width:100%; height:100%;
                                                background: linear-gradient(135deg,#7A97A8,#6A8796);
                                                display:flex; align-items:center; justify-content:center;
                                            ">
                                                <i class="fas fa-user" style="color:#fff; font-size:2.7rem;"></i>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- Upload --}}
                            <form id="photo-upload-form" enctype="multipart/form-data">
                                @csrf
                                <label style="
                                    display:block; width:100%; padding:15px;
                                    border: 2px dashed rgba(94,124,141,0.3);
                                    border-radius:15px;
                                    text-align:center; cursor:pointer;
                                    background: rgba(94,124,141,0.04);
                                    color:#5E7C8D; font-size:1rem; font-weight:600;
                                    transition: border-color .15s, background .15s;
                                    margin-bottom:6px;
                                "
                                onmouseenter="this.style.borderColor='rgba(94,124,141,0.55)'; this.style.background='rgba(94,124,141,0.08)';"
                                onmouseleave="this.style.borderColor='rgba(94,124,141,0.3)'; this.style.background='rgba(94,124,141,0.04)';"
                                >
                                    <i class="fas fa-cloud-upload-alt" style="font-size:1.65rem; margin-bottom:6px; display:block;"></i>
                                    Clique para selecionar uma imagem
                                    <input type="file" id="photo-input" name="photo" accept="image/jpeg,image/jpg,image/png,image/webp" style="display:none;"
                                        onchange="previewNavbarPhoto(this)">
                                </label>
                                <p style="font-size:.88rem; color:#9A9087; text-align:center; margin-top:9px;">
                                    JPG, PNG ou WebP — máx. 2 MB
                                </p>

                                <div id="photo-upload-error" style="display:none; color:#B9786F; font-size:.9rem; margin-top:9px; text-align:center;"></div>

                                <div style="display:flex; gap:15px; margin-top:24px;">
                                    <button type="button" @click="photoModal = false" style="
                                        flex:1; padding:14px;
                                        border:1px solid rgba(0,0,0,0.12);
                                        border-radius:9999px; background:#fff;
                                        color:#6A7D8F; font-size:1rem; font-weight:600;
                                        cursor:pointer; transition: background .15s;
                                    " onmouseenter="this.style.background='rgba(0,0,0,0.04)'" onmouseleave="this.style.background='#fff'">
                                        Cancelar
                                    </button>
                                    <button type="button" id="photo-save-btn" onclick="saveNavbarPhoto()" style="
                                        flex:1; padding:14px;
                                        border:none; border-radius:9999px;
                                        background: linear-gradient(135deg,#5E7C8D,#4D6977);
                                        color:#fff; font-size:1rem; font-weight:700;
                                        cursor:pointer; transition: opacity .15s;
                                        box-shadow: 0 3px 12px rgba(94,124,141,0.3);
                                    " onmouseenter="this.style.opacity='.88'" onmouseleave="this.style.opacity='1'">
                                        <i class="fas fa-save" style="margin-right:7px;"></i>Salvar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="min-w-0 text-right" style="padding-top:6px;">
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
            {{-- Botão Login para visitantes --}}
            <a
                href="{{ route('login') }}"
                style="
                    display: inline-flex; align-items: center; gap: 7px;
                    padding: 0 20px; height: 36px;
                    border-radius: 9999px;
                    background: linear-gradient(135deg, #5E7C8D, #4D6977);
                    color: #fff; font-size: .82rem; font-weight: 700;
                    text-decoration: none;
                    box-shadow: 0 2px 10px rgba(94,124,141,0.35);
                    transition: opacity .15s, transform .15s;
                    letter-spacing: .01em;
                "
                onmouseenter="this.style.opacity='.88'; this.style.transform='translateY(-1px)';"
                onmouseleave="this.style.opacity='1'; this.style.transform='translateY(0)';"
            >
                <i class="fas fa-sign-in-alt" style="font-size:.78rem;"></i>
                Login
            </a>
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
            @endauth
        </div>
    </div>

    <script>
        function previewNavbarPhoto(input) {
            if (!input.files || !input.files[0]) return;

            const file = input.files[0];
            if (file.size > 2 * 1024 * 1024) {
                document.getElementById('photo-upload-error').textContent = 'Arquivo muito grande. Máximo permitido: 2 MB.';
                document.getElementById('photo-upload-error').style.display = 'block';
                input.value = '';
                return;
            }
            document.getElementById('photo-upload-error').style.display = 'none';

            const reader = new FileReader();
            reader.onload = function(e) {
                const container = document.getElementById('modal-preview-container');
                container.innerHTML = `<img src="${e.target.result}" style="width:100%; height:100%; object-fit:cover;">`;
            };
            reader.readAsDataURL(file);
        }

        function toggleContraste() {
            const body = document.body;
            const btn = document.getElementById('btn-contraste');
            const ativo = body.classList.toggle('alto-contraste');
            btn.classList.toggle('active', ativo);
            localStorage.setItem('alto-contraste', ativo ? '1' : '0');
        }

        (function() {
            if (localStorage.getItem('alto-contraste') === '1') {
                document.body.classList.add('alto-contraste');
                const btn = document.getElementById('btn-contraste');
                if (btn) btn.classList.add('active');
            }
        })();

        function saveNavbarPhoto() {
            const input = document.getElementById('photo-input');
            const btn = document.getElementById('photo-save-btn');
            const errorEl = document.getElementById('photo-upload-error');

            if (!input.files || !input.files[0]) {
                errorEl.textContent = 'Selecione uma imagem antes de salvar.';
                errorEl.style.display = 'block';
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right:5px;"></i>Salvando...';
            errorEl.style.display = 'none';

            const formData = new FormData();
            formData.append('photo', input.files[0]);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

            fetch('{{ route("perfil.foto") }}', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const avatarCircle = document.getElementById('navbar-avatar-circle');
                    if (avatarCircle) {
                        avatarCircle.style.background = 'none';
                        avatarCircle.style.overflow = 'hidden';
                        avatarCircle.innerHTML = `<img id="navbar-avatar-img" src="${data.url}?t=${Date.now()}" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">`;
                    }

                    const img = document.getElementById('navbar-avatar-img');
                    if (img) img.src = data.url + '?t=' + Date.now();

                    btn.innerHTML = '<i class="fas fa-check" style="margin-right:5px;"></i>Salvo!';
                    setTimeout(() => {
                        window.dispatchEvent(new CustomEvent('close-photo-modal'));
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fas fa-save" style="margin-right:5px;"></i>Salvar';
                    }, 900);
                } else {
                    errorEl.textContent = data.message || 'Erro ao salvar a foto.';
                    errorEl.style.display = 'block';
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-save" style="margin-right:5px;"></i>Salvar';
                }
            })
            .catch(() => {
                errorEl.textContent = 'Erro ao enviar a imagem. Tente novamente.';
                errorEl.style.display = 'block';
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-save" style="margin-right:5px;"></i>Salvar';
            });
        }
    </script>

    <style>
        .navbar-font-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 2rem;
            min-width: 2rem;
            padding: 0 .65rem;
            border-radius: 9999px;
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

        .navbar-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 2rem;
            width: 2rem;
            border-radius: 9999px;
            font-size: .82rem;
            cursor: pointer;
            border: 1px solid rgba(0,0,0,0.10);
            background: rgba(255,255,255,0.70);
            color: #5E7C8D;
            transition: all .18s;
            position: relative;
        }
        .navbar-action-btn:hover:not([disabled]) {
            background: rgba(94,124,141,0.14);
            border-color: rgba(94,124,141,0.3);
            color: #4D6977;
        }
        .navbar-action-btn[disabled] {
            opacity: .45;
            cursor: not-allowed;
        }
        .navbar-action-btn.active {
            background: linear-gradient(135deg, #5E7C8D, #4D6977) !important;
            color: #fff !important;
            border-color: transparent !important;
            box-shadow: 0 2px 8px rgba(94,124,141,0.3);
        }

        /* Alto contraste */
        body.alto-contraste {
            filter: invert(1) hue-rotate(180deg);
        }
        body.alto-contraste img,
        body.alto-contraste video,
        body.alto-contraste [style*="background-image"] {
            filter: invert(1) hue-rotate(180deg);
        }
    </style>
</nav>
