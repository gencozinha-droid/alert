@extends('layouts.app')

@section('title', 'Banner do Sistema')

@section('content')
<div class="mx-auto max-w-4xl p-4 lg:p-6">

    {{-- Cabeçalho --}}
    <div class="mb-8 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-600 text-white shadow">
                <i class="fas fa-image text-xl"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Banner do Sistema</h1>
                <p class="text-sm text-gray-500">Gerencie a imagem e os textos exibidos no banner principal</p>
            </div>
        </div>
        <a href="{{ route('admin.index') }}"
           class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50">
            <i class="fas fa-arrow-left"></i> Área Administrativa
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            <i class="fas fa-check-circle text-emerald-500"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <strong><i class="fas fa-exclamation-triangle mr-2"></i>Erro ao salvar.</strong>
            <ul class="mt-2 list-inside list-disc">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('banner.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-5">

            {{-- Coluna esquerda: upload da foto --}}
            <div class="lg:col-span-2">
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <h2 class="mb-4 flex items-center gap-2 text-sm font-semibold text-gray-800">
                        <i class="fas fa-camera text-rose-500"></i>
                        Foto do Banner
                    </h2>

                    {{-- Preview atual --}}
                    <div class="mb-4">
                        @if($dados['banner_foto'])
                            <div class="relative overflow-hidden rounded-xl border border-gray-200 bg-gray-50"
                                 style="height:280px;">
                                <img src="{{ asset('storage/' . $dados['banner_foto']) }}"
                                     alt="Foto do banner"
                                     class="h-full w-full object-cover"
                                     id="preview-img">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                                <span class="absolute bottom-2 left-2 rounded-full bg-emerald-500 px-2 py-0.5 text-xs font-semibold text-white">
                                    <i class="fas fa-check mr-1"></i>Foto carregada
                                </span>
                            </div>
                        @else
                            <div class="flex flex-col items-center justify-center overflow-hidden rounded-xl border-2 border-dashed border-gray-200 bg-gray-50"
                                 style="height:280px;"
                                 id="preview-placeholder">
                                <i class="fas fa-user-circle mb-3 text-5xl text-gray-300"></i>
                                <span class="text-xs text-gray-400">Nenhuma foto enviada</span>
                            </div>
                            <img src="" alt="" class="hidden h-full w-full rounded-xl object-cover" style="height:280px;" id="preview-img">
                        @endif
                    </div>

                    {{-- Input de arquivo --}}
                    <label class="block cursor-pointer">
                        <div class="flex items-center justify-center gap-2 rounded-lg border border-dashed border-rose-300 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700 transition hover:bg-rose-100">
                            <i class="fas fa-upload"></i>
                            Selecionar imagem
                        </div>
                        <input type="file"
                               name="banner_foto"
                               accept="image/jpeg,image/png,image/jpg,image/webp"
                               class="hidden"
                               id="input-foto"
                               onchange="previewFoto(this)">
                    </label>
                    <p class="mt-2 text-center text-xs text-gray-400">
                        JPEG, PNG, JPG ou WEBP · Máx. 3MB<br>
                        Recomendado: 460 × 550px
                    </p>

                    {{-- Remover foto --}}
                    @if($dados['banner_foto'])
                        <div class="mt-4 border-t border-gray-100 pt-4">
                            <label class="flex cursor-pointer items-center gap-2 text-sm text-red-600">
                                <input type="checkbox" name="remover_foto" value="1"
                                       class="h-4 w-4 rounded border-gray-300 text-red-500">
                                Remover foto atual
                            </label>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Coluna direita: textos do banner --}}
            <div class="lg:col-span-3 flex flex-col gap-5">

                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <h2 class="mb-4 flex items-center gap-2 text-sm font-semibold text-gray-800">
                        <i class="fas fa-text-height text-sky-500"></i>
                        Textos do Banner
                    </h2>

                    <div class="flex flex-col gap-4">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-gray-600 uppercase tracking-wide">
                                Nome / Título principal
                            </label>
                            <input type="text"
                                   name="banner_nome"
                                   value="{{ old('banner_nome', $dados['banner_nome']) }}"
                                   placeholder="Ex: JOSÉ OLIVEIRA"
                                   maxlength="100"
                                   class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-800 shadow-sm focus:border-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-100 @error('banner_nome') border-red-400 @enderror">
                            @error('banner_nome')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-gray-600 uppercase tracking-wide">
                                Subtítulo
                            </label>
                            <input type="text"
                                   name="banner_subtitulo"
                                   value="{{ old('banner_subtitulo', $dados['banner_subtitulo']) }}"
                                   placeholder="Ex: Organização, transparência e resultado."
                                   maxlength="200"
                                   class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-800 shadow-sm focus:border-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-100 @error('banner_subtitulo') border-red-400 @enderror">
                            @error('banner_subtitulo')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-gray-600 uppercase tracking-wide">
                                Descrição
                            </label>
                            <textarea name="banner_descricao"
                                      rows="3"
                                      placeholder="Ex: Gestão pública eficiente e integrada."
                                      maxlength="300"
                                      class="w-full resize-none rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-800 shadow-sm focus:border-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-100 @error('banner_descricao') border-red-400 @enderror">{{ old('banner_descricao', $dados['banner_descricao']) }}</textarea>
                            @error('banner_descricao')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Preview do banner --}}
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <h2 class="mb-3 flex items-center gap-2 text-sm font-semibold text-gray-800">
                        <i class="fas fa-eye text-violet-500"></i>
                        Como aparece no Dashboard
                    </h2>
                    <div class="overflow-hidden rounded-xl"
                         style="background:linear-gradient(160deg,#F7F3EE 0%,#F0EAE2 45%,#EBE4DB 75%,#F4F0EA 100%);padding:1.25rem;">
                        <div class="flex items-center gap-4">
                            <div class="min-w-0 flex-1">
                                <div class="mb-2 flex flex-wrap gap-1.5">
                                    <span class="rounded-full px-2 py-0.5 text-xs font-semibold"
                                          style="background:rgba(255,255,255,.65);border:1px solid rgba(0,0,0,.09);color:#7A7269;">
                                        <i class="fas fa-calendar-alt mr-1" style="color:#5E7C8D;font-size:.6rem;"></i>
                                        {{ \Carbon\Carbon::now()->locale('pt_BR')->isoFormat('D [de] MMMM [de] YYYY') }}
                                    </span>
                                    <span class="rounded-full px-2 py-0.5 text-xs font-semibold"
                                          style="background:rgba(94,124,141,.12);border:1px solid rgba(94,124,141,.22);color:#3d6070;">
                                        Online
                                    </span>
                                </div>
                                <div class="text-xl font-black tracking-tight text-gray-800" id="prev-nome">
                                    {{ $dados['banner_nome'] }}
                                </div>
                                <div class="mt-0.5 text-xs font-semibold text-slate-500" id="prev-subtitulo">
                                    {{ $dados['banner_subtitulo'] }}
                                </div>
                                <div class="mt-0.5 text-xs text-gray-500" id="prev-descricao">
                                    {{ $dados['banner_descricao'] }}
                                </div>
                            </div>
                            <div class="w-16 flex-shrink-0 overflow-hidden rounded-xl border border-white/70"
                                 style="height:80px;background:linear-gradient(145deg,rgba(255,255,255,.55),rgba(236,231,225,.7));">
                                @if($dados['banner_foto'])
                                    <img src="{{ asset('storage/' . $dados['banner_foto']) }}"
                                         alt="preview"
                                         class="h-full w-full object-cover"
                                         id="prev-foto">
                                @else
                                    <div class="flex h-full w-full items-center justify-center" id="prev-foto-placeholder">
                                        <i class="fas fa-user text-gray-300 text-2xl"></i>
                                    </div>
                                    <img src="" alt="" class="hidden h-full w-full object-cover" id="prev-foto">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Botão salvar --}}
                <div class="flex justify-end">
                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-rose-600 px-6 py-3 text-sm font-bold text-white shadow-md transition hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-300">
                        <i class="fas fa-save"></i>
                        Salvar Banner
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function previewFoto(input) {
    if (!input.files || !input.files[0]) return;

    const file = input.files[0];
    const url  = URL.createObjectURL(file);

    const img         = document.getElementById('preview-img');
    const placeholder = document.getElementById('preview-placeholder');
    const prevFoto    = document.getElementById('prev-foto');
    const prevPlaceholder = document.getElementById('prev-foto-placeholder');

    img.src = url;
    img.classList.remove('hidden');

    if (placeholder) placeholder.classList.add('hidden');
    if (prevFoto)    { prevFoto.src = url; prevFoto.classList.remove('hidden'); }
    if (prevPlaceholder) prevPlaceholder.classList.add('hidden');
}

// Live preview dos textos
['banner_nome', 'banner_subtitulo', 'banner_descricao'].forEach(function(field) {
    const map = {
        'banner_nome':      'prev-nome',
        'banner_subtitulo': 'prev-subtitulo',
        'banner_descricao': 'prev-descricao',
    };
    const el = document.querySelector('[name="' + field + '"]');
    if (el) {
        el.addEventListener('input', function() {
            const target = document.getElementById(map[field]);
            if (target) target.textContent = this.value;
        });
    }
});
</script>
@endsection
