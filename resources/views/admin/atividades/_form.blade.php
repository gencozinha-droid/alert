{{-- Partial: campos do formulário de AtividadeRecente --}}
@php $isEdit = isset($atividade) && $atividade !== null; @endphp

<style>
    .adm-field { display:flex; flex-direction:column; gap:.3rem; margin-bottom:1rem; }
    .adm-label { font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.05em; color:#5B5752; }
    .adm-input {
        width:100%; padding:.6rem .85rem; border-radius:9px; font-size:.83rem;
        background:rgba(255,255,255,0.75); border:1px solid rgba(0,0,0,0.12);
        color:#3A3735; outline:none;
        transition:border-color .15s, box-shadow .15s;
        font-family: inherit;
    }
    .adm-input:focus { border-color:#5E7C8D; box-shadow:0 0 0 3px rgba(94,124,141,0.12); }
    .adm-input.error { border-color:#B9786F; }
    .adm-error { font-size:.7rem; color:#B9786F; }
    .adm-card { background:rgba(255,255,255,0.72); border:1px solid rgba(0,0,0,0.07); border-radius:14px; padding:1.25rem; }
</style>

<div class="adm-card">

    {{-- Título --}}
    <div class="adm-field">
        <label class="adm-label" for="titulo">Título <span style="color:#B9786F;">*</span></label>
        <input type="text" id="titulo" name="titulo" class="adm-input {{ $errors->has('titulo') ? 'error' : '' }}"
               value="{{ old('titulo', $atividade?->titulo) }}"
               placeholder="Ex.: Inauguração da praça central" maxlength="120" required>
        @error('titulo')<span class="adm-error">{{ $message }}</span>@enderror
    </div>

    {{-- Subtítulo --}}
    <div class="adm-field">
        <label class="adm-label" for="subtitulo">Subtítulo</label>
        <input type="text" id="subtitulo" name="subtitulo" class="adm-input"
               value="{{ old('subtitulo', $atividade?->subtitulo) }}"
               placeholder="Frase curta de destaque" maxlength="180">
    </div>

    {{-- Descrição --}}
    <div class="adm-field">
        <label class="adm-label" for="descricao">Descrição / Texto completo</label>
        <textarea id="descricao" name="descricao" rows="4" class="adm-input"
                  placeholder="Descreva os detalhes da atividade...">{{ old('descricao', $atividade?->descricao) }}</textarea>
    </div>

    {{-- Tipo --}}
    <div class="adm-field">
        <label class="adm-label" for="tipo">Tipo / Categoria <span style="color:#B9786F;">*</span></label>
        <select id="tipo" name="tipo" class="adm-input" required>
            @foreach($tipos as $chave => $info)
                <option value="{{ $chave }}" {{ old('tipo', $atividade?->tipo) === $chave ? 'selected' : '' }}>
                    {{ $info['label'] }}
                </option>
            @endforeach
        </select>
        @error('tipo')<span class="adm-error">{{ $message }}</span>@enderror
    </div>

    {{-- Imagem --}}
    <div class="adm-field">
        <label class="adm-label" for="imagem">Imagem de Capa</label>
        @if($isEdit && $atividade->imagem_url)
            <div style="margin-bottom:.5rem;">
                <img src="{{ $atividade->imagem_url }}" alt="Imagem atual"
                     style="height:80px; width:auto; border-radius:8px; object-fit:cover; border:1px solid rgba(0,0,0,0.1);">
                <p style="font-size:.68rem; color:#8A8178; margin-top:.25rem;">Imagem atual — selecione abaixo para substituir.</p>
            </div>
        @endif
        <input type="file" id="imagem" name="imagem" accept="image/*" class="adm-input"
               style="padding:.45rem .85rem;">
        @error('imagem')<span class="adm-error">{{ $message }}</span>@enderror
    </div>

    {{-- Link externo --}}
    <div class="adm-field">
        <label class="adm-label" for="link_externo">Link Externo (opcional)</label>
        <input type="url" id="link_externo" name="link_externo" class="adm-input"
               value="{{ old('link_externo', $atividade?->link_externo) }}"
               placeholder="https://...">
        @error('link_externo')<span class="adm-error">{{ $message }}</span>@enderror
    </div>

    {{-- Ordem + Publicado --}}
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
        <div class="adm-field" style="margin-bottom:0;">
            <label class="adm-label" for="ordem">Ordem de exibição</label>
            <input type="number" id="ordem" name="ordem" class="adm-input" min="0"
                   value="{{ old('ordem', $atividade?->ordem ?? 0) }}">
        </div>
        <div class="adm-field" style="margin-bottom:0; justify-content:flex-end; padding-bottom:.1rem;">
            <label class="adm-label">Visibilidade</label>
            <label style="display:flex; align-items:center; gap:.55rem; cursor:pointer; padding-top:.4rem;">
                <input type="checkbox" name="publicado" value="1"
                       {{ old('publicado', $atividade?->publicado ?? true) ? 'checked' : '' }}
                       style="width:16px; height:16px; accent-color:#5E7C8D; cursor:pointer;">
                <span style="font-size:.8rem; font-weight:500; color:#4A4744;">Publicar no dashboard</span>
            </label>
        </div>
    </div>

</div>
