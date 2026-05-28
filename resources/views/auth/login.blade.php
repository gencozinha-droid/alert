<!DOCTYPE html>
<html lang="pt-BR" class="">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALERT - Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *, body { font-family: 'Poppins', system-ui, sans-serif; }

        html:not(.loaded) body { opacity: 0; }
        html.loaded body { opacity: 1; transition: opacity 0.4s ease; }

        /* Painel direito: clip-path para curva no lado esquerdo */
        .login-right-panel {
            clip-path: path('M 65.4215,0.0214286 C 23.3241,3.48332 1.5,42.5286 1.5,83.8786 V 699.5 H 588.5 V 0.0214286 Z');
        }

        /* Transição do body sincronizada com slideshow */
        body {
            transition: background 1s ease-in-out;
        }

        /* Slides */
        .slide-item {
            position: absolute;
            inset: 0;
            opacity: 0;
            z-index: 0;
            pointer-events: none;
            transition: opacity 1000ms ease-in-out;
        }
        .slide-item.active   { opacity: 1; z-index: 20; pointer-events: auto; }
        .slide-item.previous { opacity: 0; z-index: 10; pointer-events: none; }

        /* Input focus */
        .auth-input:focus { outline: none; border-color: #5E7C8D; }

        /* Botão principal */
        .btn-primary-auth {
            background: linear-gradient(145deg, #5E7C8D, #4D6977, #3D5A68);
            box-shadow: 0 4px 15px rgba(94,124,141,0.45),
                        inset 0 1px 0 rgba(255,255,255,0.2),
                        inset 0 -1px 0 rgba(0,0,0,0.25);
            position: relative;
            overflow: hidden;
        }
        .btn-primary-auth::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.25), transparent);
            transition: left 0.5s;
        }
        .btn-primary-auth:hover::before { left: 100%; }
        .btn-primary-auth:hover {
            transform: scale(1.02);
            box-shadow: 0 6px 20px rgba(94,124,141,0.6),
                        inset 0 1px 0 rgba(255,255,255,0.3);
        }
        .btn-primary-auth:active { transform: scale(0.98); }

        /* Gradiente fallback para painel direito (sem imagens) */
        .panel-gradient-fallback {
            background: linear-gradient(145deg, #5E7C8D 0%, #4D6977 40%, #3D5A68 70%, #2E4655 100%);
        }
    </style>
</head>
<body
    class="min-h-screen flex items-center justify-center p-4 transition-all duration-[1s] ease-in-out"
    x-data="loginForm({ loginUrl: @js(route('login')) })"
>

    <div class="w-[92%] max-w-[1100px] h-auto md:h-[700px] bg-white rounded-2xl shadow-[0_10px_40px_rgba(0,0,0,0.15)] overflow-hidden flex flex-col md:flex-row">

        {{-- ── Painel esquerdo: formulário ── --}}
        <div class="md:basis-[55%] basis-full flex flex-col md:px-16 px-8 md:py-0 py-10 justify-center">

            {{-- Cabeçalho com logo/ícone --}}
            <header class="flex flex-col items-center mb-8">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl mb-3"
                     style="background: linear-gradient(135deg, #5E7C8D, #4D6977); box-shadow: 0 4px 16px rgba(94,124,141,0.35);">
                    <i class="fas fa-shield-alt" style="color:#fff; font-size:1.4rem;"></i>
                </div>
                <h1 class="text-2xl font-bold tracking-tight" style="color:#3A3735;">ALERT</h1>
                <p class="text-xs text-gray-500 mt-0.5">Sistema de Gestão Política</p>
            </header>

            {{-- Alertas de erro do servidor --}}
            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Alerta Alpine (AJAX) --}}
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700"
                 x-show="feedback.type === 'danger'" x-cloak>
                <i class="fas fa-exclamation-triangle mr-2"></i>
                <span x-text="feedback.message"></span>
            </div>

            {{-- Formulário --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-5"
                  @submit.prevent="submitLogin($event)">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wide mb-1"
                           style="color:#5E7C8D;">Email</label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="seu@email.com"
                            required
                            autocomplete="email"
                            autofocus
                            class="auth-input w-full py-3.5 pl-10 pr-4 bg-gray-100 border-0 border-b-2 text-sm text-gray-800 placeholder-gray-400 rounded-t-md"
                            style="border-bottom-color: #5E7C8D;"
                        >
                    </div>
                    @error('email')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Senha --}}
                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wide mb-1"
                           style="color:#5E7C8D;">Senha</label>
                    <div class="relative">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Sua senha"
                            required
                            autocomplete="current-password"
                            class="auth-input w-full py-3.5 pl-4 pr-10 bg-gray-100 border-0 border-b-2 text-sm text-gray-800 placeholder-gray-400 rounded-t-md"
                            style="border-bottom-color: #5E7C8D;"
                        >
                        <i id="togglePassword"
                           class="fas fa-eye absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 cursor-pointer hover:text-[#5E7C8D] transition-colors text-sm"></i>
                    </div>
                    @error('password')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Lembrar / Esqueceu senha --}}
                <div class="flex items-center justify-between -mt-1">
                    <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                        <input type="checkbox" name="remember" id="remember"
                               class="h-4 w-4 rounded border-gray-300 focus:ring-[#5E7C8D]"
                               style="accent-color: #5E7C8D;"
                               {{ old('remember') ? 'checked' : '' }}>
                        Lembrar-me
                    </label>
                </div>

                {{-- Botão Entrar --}}
                <button type="submit"
                        class="btn-primary-auth w-full py-3.5 text-white font-bold uppercase tracking-wider rounded-xl text-sm transition-all duration-300"
                        :disabled="loading">
                    <span x-show="!loading">
                        <i class="fas fa-sign-in-alt mr-2"></i>Entrar
                    </span>
                    <span x-show="loading" x-cloak>
                        <i class="fas fa-spinner fa-spin mr-2"></i>Entrando...
                    </span>
                </button>
            </form>

            {{-- Links rodapé --}}
            <div class="mt-6 text-center space-y-2">
                <a href="{{ route('register') }}"
                   class="inline-flex items-center gap-1.5 text-sm font-medium transition-colors"
                   style="color:#5E7C8D;"
                   onmouseover="this.style.color='#4D6977'" onmouseout="this.style.color='#5E7C8D'">
                    <i class="fas fa-user-plus text-xs"></i>
                    Não tem conta? <span class="underline underline-offset-2">Cadastre-se</span>
                </a>
                <p class="text-xs text-gray-400">© {{ date('Y') }} ALERT — Todos os direitos reservados</p>
            </div>
        </div>

        {{-- ── Painel direito: slideshow com extração dinâmica de cores ── --}}
        <div class="md:basis-[45%] hidden md:block relative overflow-hidden login-right-panel">

            @if(isset($loginImages) && count($loginImages) > 0)
                {{-- Slideshow com imagens reais --}}
                <div id="slideshow" class="absolute inset-0">
                    @foreach($loginImages as $index => $image)
                        <div class="slide-item{{ $index === 0 ? ' active' : '' }}"
                             style="{{ $index === 0 ? 'opacity:1;z-index:20;pointer-events:auto;' : '' }}">
                            <img
                                src="{{ $image->image_url ?? $image->image_path ?? '' }}"
                                alt="{{ $image->alt_text ?? 'Login' }}"
                                class="login-modal-image w-full h-full object-cover object-center absolute inset-0"
                                crossorigin="anonymous"
                                data-slide-index="{{ $index }}"
                                loading="eager"
                            >
                        </div>
                    @endforeach
                </div>
            @else
                {{-- Fallback sem imagens: gradiente com elementos decorativos --}}
                <div id="slideshow" class="absolute inset-0 panel-gradient-fallback flex flex-col items-center justify-center">
                    <div class="text-center text-white px-10 select-none">
                        <div class="mb-6 opacity-20">
                            <i class="fas fa-shield-alt text-8xl"></i>
                        </div>
                        <h2 class="text-3xl font-bold mb-3 opacity-90 tracking-tight">ALERT</h2>
                        <p class="text-base opacity-70 leading-relaxed">Sistema de Gestão Política</p>
                        <div class="mt-8 flex justify-center gap-3 opacity-30">
                            <div class="w-2 h-2 rounded-full bg-white"></div>
                            <div class="w-2 h-2 rounded-full bg-white"></div>
                            <div class="w-2 h-2 rounded-full bg-white"></div>
                        </div>
                    </div>
                </div>
            @endif

        </div>

    </div>

    <script>
    /**
     * Extração de cores dominantes da imagem ativa do slideshow
     * e aplicação como gradiente no background do body.
     */
    (function () {
        'use strict';

        const TRANSITION_DURATION  = '1s';
        const TRANSITION_TIMING    = 'ease-in-out';
        const SLIDESHOW_INTERVAL   = 6000;

        const colorCache = new Map();
        const canvas = document.createElement('canvas');
        const ctx    = canvas.getContext('2d', { willReadFrequently: true });

        function colorDistance(a, b) {
            return Math.sqrt((a.r-b.r)**2 + (a.g-b.g)**2 + (a.b-b.b)**2);
        }

        function getSaturation(r, g, b) {
            const max = Math.max(r, g, b), min = Math.min(r, g, b);
            return max === 0 ? 0 : (max - min) / max;
        }

        function extractDominantColors(img) {
            try {
                canvas.width  = Math.min(img.naturalWidth  || img.width,  300);
                canvas.height = Math.min(img.naturalHeight || img.height, 300);
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

                const { data } = ctx.getImageData(0, 0, canvas.width, canvas.height);
                const bins = new Map();
                const BIN = 20;

                for (let i = 0; i < data.length; i += 4) {
                    const [r, g, b, a] = [data[i], data[i+1], data[i+2], data[i+3]];
                    if (a < 128) continue;
                    const bright = (r + g + b) / 3;
                    if (bright < 30 || bright > 240) continue;
                    const key = `${Math.floor(r/BIN)}-${Math.floor(g/BIN)}-${Math.floor(b/BIN)}`;
                    const bin = bins.get(key) || { r:0, g:0, b:0, count:0, sat:0 };
                    bin.r += r; bin.g += g; bin.b += b;
                    bin.count++;
                    bin.sat += getSaturation(r, g, b);
                    bins.set(key, bin);
                }

                let candidates = [...bins.values()]
                    .filter(b => b.count >= 5)
                    .map(b => ({ r: b.r/b.count, g: b.g/b.count, b: b.b/b.count,
                                 score: b.count * (b.sat / b.count) }))
                    .sort((a, b) => b.score - a.score);

                const selected = [];
                const MIN_DIST = 70;

                for (const c of candidates) {
                    if (selected.length >= 3) break;
                    const different = selected.every(s => colorDistance(c, s) >= MIN_DIST);
                    if (selected.length === 0 || different) selected.push({ r: c.r, g: c.g, b: c.b });
                }

                // Relaxar distância se necessário
                if (selected.length < 3) {
                    for (const c of candidates) {
                        if (selected.length >= 3) break;
                        const already = selected.some(s => colorDistance(c, s) < 10);
                        if (already) continue;
                        const diff = selected.every(s => colorDistance(c, s) >= 50);
                        if (diff) selected.push({ r: c.r, g: c.g, b: c.b });
                    }
                }

                // Fallback: cores institucionais
                const fallback = [
                    { r: 94, g: 124, b: 141 },
                    { r: 77, g: 105, b: 119 },
                    { r: 61, g:  90, b: 104 },
                ];
                while (selected.length < 3) selected.push(fallback[selected.length]);

                selected.sort((a, b) => ((a.r+a.g+a.b)/3) - ((b.r+b.g+b.b)/3));
                return selected.slice(0, 3);

            } catch (e) {
                return [{ r:94,g:124,b:141 }, { r:77,g:105,b:119 }, { r:61,g:90,b:104 }];
            }
        }

        function applyGradient(colors) {
            const stops = colors.map((c, i) => {
                const pct = (i / (colors.length - 1)) * 100;
                return `rgba(${Math.round(c.r)},${Math.round(c.g)},${Math.round(c.b)},0.72) ${pct}%`;
            }).join(', ');
            document.body.style.transition = `background ${TRANSITION_DURATION} ${TRANSITION_TIMING}`;
            document.body.style.background  = `linear-gradient(135deg, ${stops})`;
        }

        function applyGradientForImage(img) {
            if (!img) return;
            const src = img.src;
            if (colorCache.has(src)) { applyGradient(colorCache.get(src)); return; }

            if (img.complete && img.naturalWidth > 0) {
                const colors = extractDominantColors(img);
                colorCache.set(src, colors);
                applyGradient(colors);
            } else {
                // Usar cor institucional enquanto aguarda
                applyGradient([{ r:94,g:124,b:141 }, { r:77,g:105,b:119 }, { r:61,g:90,b:104 }]);
                img.addEventListener('load', function handler() {
                    img.removeEventListener('load', handler);
                    const colors = extractDominantColors(img);
                    colorCache.set(src, colors);
                    applyGradient(colors);
                }, { once: true });
            }
        }

        document.addEventListener('DOMContentLoaded', function () {

            // Toggle visibilidade da senha
            const togglePassword = document.getElementById('togglePassword');
            if (togglePassword) {
                togglePassword.addEventListener('click', function () {
                    const input = document.getElementById('password');
                    const isHidden = input.type === 'password';
                    input.type = isHidden ? 'text' : 'password';
                    this.classList.toggle('fa-eye');
                    this.classList.toggle('fa-eye-slash');
                });
            }

            // Inicializar slideshow
            const slideshow = document.getElementById('slideshow');
            if (!slideshow) return;

            const slides = Array.from(slideshow.querySelectorAll('.slide-item'));
            if (!slides.length) return;

            // Estado inicial
            slides.forEach((s, i) => {
                s.style.opacity       = i === 0 ? '1' : '0';
                s.style.zIndex        = i === 0 ? '20' : '0';
                s.style.pointerEvents = i === 0 ? 'auto' : 'none';
            });

            // Aplicar cores da primeira imagem
            const firstImg = slides[0].querySelector('.login-modal-image');
            if (firstImg) {
                requestAnimationFrame(() => applyGradientForImage(firstImg));
            }

            // Pré-cachear todas as imagens
            slides.forEach(slide => {
                const img = slide.querySelector('.login-modal-image');
                if (!img) return;
                const preCache = () => {
                    if (!colorCache.has(img.src)) {
                        try { colorCache.set(img.src, extractDominantColors(img)); } catch (e) {}
                    }
                };
                img.complete && img.naturalWidth > 0
                    ? preCache()
                    : img.addEventListener('load', preCache, { once: true });
            });

            let currentIndex = 0;

            const rotateSlide = () => {
                if (document.hidden) { setTimeout(rotateSlide, 1000); return; }

                const nextIndex = (currentIndex + 1) % slides.length;
                const current  = slides[currentIndex];
                const next     = slides[nextIndex];

                // Limpar slides intermediários
                slides.forEach((s, i) => {
                    if (i !== currentIndex && i !== nextIndex) {
                        s.classList.remove('active', 'previous');
                        s.style.opacity = '0';
                        s.style.zIndex  = '0';
                        s.style.pointerEvents = 'none';
                    }
                });

                // Slide atual → previous
                current.classList.remove('active');
                current.classList.add('previous');
                current.style.opacity       = '0';
                current.style.zIndex        = '10';
                current.style.pointerEvents = 'none';
                setTimeout(() => {
                    current.classList.remove('previous');
                    current.style.zIndex = '0';
                }, 1100);

                // Próximo slide → active
                requestAnimationFrame(() => {
                    next.classList.add('active');
                    next.style.opacity       = '1';
                    next.style.zIndex        = '20';
                    next.style.pointerEvents = 'auto';

                    const nextImg = next.querySelector('.login-modal-image');
                    if (nextImg) applyGradientForImage(nextImg);
                });

                currentIndex = nextIndex;
                setTimeout(rotateSlide, SLIDESHOW_INTERVAL);
            };

            if (slides.length > 1) setTimeout(rotateSlide, SLIDESHOW_INTERVAL);
        });

    })();

    // Marcar html.loaded para fade-in suave
    (function () {
        const mark = () => document.documentElement.classList.add('loaded');
        document.readyState === 'loading'
            ? document.addEventListener('DOMContentLoaded', mark)
            : mark();
    })();
    </script>

</body>
</html>
