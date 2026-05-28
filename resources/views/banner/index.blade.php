@extends('layouts.admin')

@section('title', 'Banner Principal — Admin')
@section('page-title', 'Banner Principal')
@section('page-subtitle', 'Gerencie imagens e textos do banner do dashboard')

@push('head')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
@endpush

@section('content')
<div style="max-width:960px; display:flex; flex-direction:column; gap:1.5rem;">

    {{-- ════════════════════════════════════
         SEÇÃO 1 — GALERIA DE IMAGENS
    ════════════════════════════════════ --}}
    <div style="background:rgba(255,255,255,0.72); border:1px solid rgba(0,0,0,0.07); border-radius:16px; padding:1.25rem 1.4rem;">

        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.1rem; flex-wrap:wrap; gap:.75rem;">
            <div>
                <h2 style="font-size:.82rem; font-weight:800; color:#3A3735; margin-bottom:.15rem;">
                    <i class="fas fa-images mr-2" style="color:#5E7C8D;"></i>Imagens do Carousel
                </h2>
                <p style="font-size:.7rem; color:#8A8178;">
                    {{ $imagens->count() }} imagem(ns) · {{ $imagens->where('ativo', true)->count() }} ativa(s)
                </p>
            </div>
            <button type="button" onclick="toggleUploadForm()"
                style="
                    display:inline-flex; align-items:center; gap:.45rem;
                    background:linear-gradient(135deg,#5E7C8D,#4D6977); color:#fff;
                    font-size:.75rem; font-weight:700; padding:.45rem 1rem;
                    border-radius:9px; border:none; cursor:pointer;
                    box-shadow:0 3px 10px rgba(94,124,141,0.3);
                "
            ><i class="fas fa-plus"></i> Adicionar Imagem</button>
        </div>

        {{-- ── Formulário de upload (colapsável) ── --}}
        <div id="form-upload" style="display:none; margin-bottom:1.1rem;">
            <form id="form-nova-imagem" method="POST" action="{{ route('banner.imagens.store') }}" enctype="multipart/form-data"
                  style="
                      background:rgba(94,124,141,0.06); border:1px dashed rgba(94,124,141,0.25);
                      border-radius:12px; padding:1rem 1.1rem;
                  ">
                @csrf
                {{-- Campo oculto para dados recortados --}}
                <input type="hidden" name="cropped_data" id="nova-cropped-data">

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:.85rem; align-items:start; margin-bottom:.85rem;">
                    <div>
                        <label style="font-size:.68rem; font-weight:700; text-transform:uppercase; letter-spacing:.05em; color:#5B5752; display:block; margin-bottom:.3rem;">
                            Imagem <span style="color:#B9786F;">*</span>
                        </label>
                        <label style="
                            display:flex; align-items:center; gap:.5rem; cursor:pointer;
                            background:rgba(255,255,255,0.8); border:1px solid rgba(0,0,0,0.12);
                            border-radius:8px; padding:.55rem .75rem; font-size:.78rem; color:#5B5752;
                            transition:border-color .15s;
                        "
                        onmouseenter="this.style.borderColor='#5E7C8D'"
                        onmouseleave="this.style.borderColor='rgba(0,0,0,0.12)'"
                        >
                            <i class="fas fa-upload" style="color:#5E7C8D;"></i>
                            <span id="nova-img-label">Selecionar arquivo…</span>
                            <input type="file" id="nova-imagem-input" name="imagem"
                                   accept="image/jpeg,image/png,image/jpg,image/webp"
                                   style="display:none;"
                                   onchange="abrirCropper(this, 'nova')">
                        </label>
                        <p style="font-size:.62rem; color:#9A9188; margin-top:.25rem;">JPEG, PNG, WEBP · Máx. 4 MB</p>

                        {{-- Thumbnail pós-recorte --}}
                        <div id="nova-preview-wrap" style="display:none; margin-top:.6rem; position:relative; width:80px; height:80px;">
                            <img id="nova-preview-thumb" src="" alt=""
                                 style="width:80px; height:80px; object-fit:cover; border-radius:8px; border:2px solid #5E7C8D;">
                            <span style="
                                position:absolute; bottom:-1px; right:-1px;
                                background:#5E7C8D; border-radius:50%; width:18px; height:18px;
                                display:flex; align-items:center; justify-content:center;
                            "><i class="fas fa-check" style="color:#fff; font-size:.45rem;"></i></span>
                        </div>
                    </div>

                    <div>
                        <label style="font-size:.68rem; font-weight:700; text-transform:uppercase; letter-spacing:.05em; color:#5B5752; display:block; margin-bottom:.3rem;">
                            Modo de Exibição
                        </label>
                        <select name="modo_exibicao" id="nova-modo"
                                style="
                                    width:100%; padding:.55rem .75rem; border-radius:8px; font-size:.78rem;
                                    background:rgba(255,255,255,0.8); border:1px solid rgba(0,0,0,0.12);
                                    color:#3A3735; font-family:inherit; cursor:pointer;
                                ">
                            <option value="crop">Recorte — preenche o quadro (crop)</option>
                            <option value="full">Imagem completa — sem corte (contain)</option>
                        </select>
                        <p style="font-size:.62rem; color:#9A9188; margin-top:.25rem;">
                            Após selecionar o arquivo, você poderá definir o recorte visualmente.
                        </p>
                    </div>
                </div>

                <div style="display:flex; justify-content:flex-end; align-items:center; gap:.6rem;">
                    <button type="button" onclick="toggleUploadForm()"
                        style="
                            font-size:.75rem; font-weight:600; padding:.45rem 1rem; border-radius:9px;
                            background:transparent; border:1px solid rgba(0,0,0,0.12); color:#6A6460; cursor:pointer;
                        ">Cancelar</button>
                    <button type="submit" id="btn-enviar-imagem" disabled
                        style="
                            background:linear-gradient(135deg,#5E7C8D,#4D6977); color:#fff;
                            font-size:.78rem; font-weight:700; padding:.5rem 1.3rem;
                            border-radius:9px; border:none; cursor:not-allowed; opacity:.35;
                            display:inline-flex; align-items:center; gap:.45rem;
                            transition:opacity .2s;
                        ">
                        <i class="fas fa-save"></i> Salvar no Banner
                    </button>
                </div>
            </form>
        </div>

        @error('imagem')
            <p style="color:#B9786F; font-size:.75rem; margin-bottom:.75rem;">
                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
            </p>
        @enderror

        {{-- ── Grade de imagens ── --}}
        @if($imagens->isEmpty())
            <div style="
                text-align:center; padding:2.5rem 1rem;
                border:1px dashed rgba(0,0,0,0.12); border-radius:12px; color:#9A9188;
            ">
                <i class="fas fa-images" style="font-size:2rem; opacity:.2; display:block; margin-bottom:.6rem;"></i>
                <p style="font-size:.82rem;">Nenhuma imagem adicionada ainda.</p>
            </div>
        @else
            <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); gap:.85rem;">
                @foreach($imagens as $img)
                <div style="
                    background:rgba(244,241,236,0.7); border:1px solid rgba(0,0,0,0.08);
                    border-radius:12px; overflow:hidden;
                    {{ !$img->ativo ? 'opacity:.55;' : '' }}
                ">
                    {{-- Thumbnail --}}
                    <div style="position:relative; height:140px; background:#E5DDD4; overflow:hidden;">
                        <img src="{{ $img->url }}" alt="Imagem {{ $img->id }}"
                             style="width:100%; height:100%; object-fit:{{ $img->object_fit }}; display:block;">

                        {{-- Badge modo --}}
                        <span style="
                            position:absolute; top:6px; left:6px; z-index:2;
                            font-size:.58rem; font-weight:700; text-transform:uppercase; letter-spacing:.04em;
                            padding:.15rem .45rem; border-radius:999px;
                            background:{{ $img->modo_exibicao === 'crop' ? 'rgba(94,124,141,0.85)' : 'rgba(200,154,98,0.85)' }};
                            color:#fff; backdrop-filter:blur(4px);
                        ">
                            <i class="fas {{ $img->modo_exibicao === 'crop' ? 'fa-crop-alt' : 'fa-expand' }} mr-1"></i>
                            {{ $img->modo_exibicao === 'crop' ? 'Recorte' : 'Completa' }}
                        </span>

                        @if(!$img->ativo)
                            <div style="
                                position:absolute; inset:0; background:rgba(0,0,0,0.4);
                                display:flex; align-items:center; justify-content:center; z-index:1;
                            ">
                                <span style="font-size:.65rem; color:#fff; font-weight:600; background:rgba(0,0,0,0.5); padding:.2rem .5rem; border-radius:6px;">
                                    <i class="fas fa-eye-slash mr-1"></i>Oculta
                                </span>
                            </div>
                        @endif
                    </div>

                    {{-- Controles --}}
                    <div style="padding:.7rem .75rem; display:flex; flex-direction:column; gap:.6rem;">

                        {{-- Modo + Ordem + Salvar --}}
                        <form method="POST" action="{{ route('banner.imagens.update', $img) }}"
                              style="display:flex; flex-direction:column; gap:.45rem;">
                            @csrf
                            @method('PUT')
                            <div style="display:flex; gap:.4rem; align-items:center;">
                                <select name="modo_exibicao" title="Modo de exibição"
                                        style="
                                            flex:1; font-size:.65rem; padding:.35rem .4rem; border-radius:6px;
                                            background:rgba(255,255,255,0.8); border:1px solid rgba(0,0,0,0.1);
                                            color:#4A4744; font-family:inherit; cursor:pointer;
                                        ">
                                    <option value="crop" {{ $img->modo_exibicao === 'crop' ? 'selected' : '' }}>Recorte</option>
                                    <option value="full" {{ $img->modo_exibicao === 'full' ? 'selected' : '' }}>Completa</option>
                                </select>
                                <input type="number" name="ordem" value="{{ $img->ordem }}" min="0"
                                       title="Ordem de exibição"
                                       style="
                                           width:46px; font-size:.65rem; padding:.35rem .4rem;
                                           border-radius:6px; text-align:center;
                                           background:rgba(255,255,255,0.8); border:1px solid rgba(0,0,0,0.1);
                                           color:#4A4744; font-family:inherit;
                                       ">
                            </div>
                            <button type="submit" style="
                                width:100%; font-size:.65rem; font-weight:700; padding:.32rem;
                                border-radius:7px; cursor:pointer;
                                background:rgba(94,124,141,0.12); border:1px solid rgba(94,124,141,0.25);
                                color:#4D6977; display:flex; align-items:center; justify-content:center; gap:.3rem;
                                transition:background .15s;
                            "
                            onmouseenter="this.style.background='rgba(94,124,141,0.22)'"
                            onmouseleave="this.style.background='rgba(94,124,141,0.12)'"
                            >
                                <i class="fas fa-save"></i> Salvar Alterações
                            </button>
                        </form>

                        {{-- Botão Recortar --}}
                        <button type="button"
                                onclick="abrirCropperExistente('{{ $img->url }}', {{ $img->id }}, '{{ route('banner.imagens.recortar', $img) }}')"
                                style="
                                    width:100%; font-size:.65rem; font-weight:600; padding:.32rem;
                                    border-radius:7px; cursor:pointer;
                                    background:rgba(200,154,98,0.12); border:1px solid rgba(200,154,98,0.28);
                                    color:#A87B3A; display:flex; align-items:center; justify-content:center; gap:.3rem;
                                    transition:background .15s;
                                "
                                onmouseenter="this.style.background='rgba(200,154,98,0.22)'"
                                onmouseleave="this.style.background='rgba(200,154,98,0.12)'"
                        >
                            <i class="fas fa-crop-alt"></i> Editar Recorte
                        </button>

                        {{-- Ativar/Ocultar + Excluir --}}
                        <div style="display:flex; gap:.4rem;">
                            <form method="POST" action="{{ route('banner.imagens.toggle', $img) }}" style="flex:1;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" style="
                                    width:100%; font-size:.62rem; font-weight:600; padding:.3rem;
                                    border-radius:7px; cursor:pointer;
                                    background:{{ $img->ativo ? 'rgba(126,159,139,0.12)' : 'rgba(94,124,141,0.1)' }};
                                    border:1px solid {{ $img->ativo ? 'rgba(126,159,139,0.28)' : 'rgba(94,124,141,0.2)' }};
                                    color:{{ $img->ativo ? '#5a8a6e' : '#5E7C8D' }};
                                    display:flex; align-items:center; justify-content:center; gap:.3rem;
                                ">
                                    <i class="fas {{ $img->ativo ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                    {{ $img->ativo ? 'Ocultar' : 'Ativar' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('banner.imagens.destroy', $img) }}"
                                  onsubmit="return confirm('Remover esta imagem do banner?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Excluir" style="
                                    width:34px; font-size:.7rem; padding:.3rem;
                                    border-radius:7px; cursor:pointer;
                                    background:rgba(185,120,111,0.1); border:1px solid rgba(185,120,111,0.2);
                                    color:#B9786F; display:flex; align-items:center; justify-content:center;
                                ">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- ════════════════════════════════════
         SEÇÃO 2 — TEXTOS DO BANNER
    ════════════════════════════════════ --}}
    <div style="background:rgba(255,255,255,0.72); border:1px solid rgba(0,0,0,0.07); border-radius:16px; padding:1.25rem 1.4rem;">

        <h2 style="font-size:.82rem; font-weight:800; color:#3A3735; margin-bottom:1rem;">
            <i class="fas fa-text-height mr-2" style="color:#5E7C8D;"></i>Textos do Banner
        </h2>

        <form id="form-textos-banner" method="POST" action="{{ route('banner.update') }}"
              style="display:grid; grid-template-columns:1fr 1fr; gap:.85rem;">
            @csrf
            @method('PUT')

            @php
                $fieldStyle = "width:100%; padding:.6rem .85rem; border-radius:9px; font-size:.82rem;
                               background:rgba(255,255,255,0.8); border:1px solid rgba(0,0,0,0.12);
                               color:#3A3735; outline:none; font-family:inherit;";
                $labelStyle = "font-size:.68rem; font-weight:700; text-transform:uppercase; letter-spacing:.05em; color:#5B5752; display:block; margin-bottom:.3rem;";
            @endphp

            <div>
                <label style="{{ $labelStyle }}">Nome / Título principal</label>
                <input type="text" name="banner_nome" maxlength="100"
                       value="{{ old('banner_nome', $dados['banner_nome']) }}"
                       placeholder="Ex: JOSÉ OLIVEIRA"
                       style="{{ $fieldStyle }}"
                       onfocus="this.style.borderColor='#5E7C8D';this.style.boxShadow='0 0 0 3px rgba(94,124,141,0.12)'"
                       onblur="this.style.borderColor='rgba(0,0,0,0.12)';this.style.boxShadow='none'">
                @error('banner_nome')<p style="font-size:.68rem;color:#B9786F;margin-top:.2rem;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label style="{{ $labelStyle }}">Subtítulo</label>
                <input type="text" name="banner_subtitulo" maxlength="200"
                       value="{{ old('banner_subtitulo', $dados['banner_subtitulo']) }}"
                       placeholder="Ex: Organização, transparência e resultado."
                       style="{{ $fieldStyle }}"
                       onfocus="this.style.borderColor='#5E7C8D';this.style.boxShadow='0 0 0 3px rgba(94,124,141,0.12)'"
                       onblur="this.style.borderColor='rgba(0,0,0,0.12)';this.style.boxShadow='none'">
            </div>

            <div style="grid-column:1/-1;">
                <label style="{{ $labelStyle }}">Descrição</label>
                <textarea name="banner_descricao" rows="2" maxlength="300"
                          placeholder="Ex: Gestão pública eficiente e integrada."
                          style="{{ $fieldStyle }} resize:none;"
                          onfocus="this.style.borderColor='#5E7C8D';this.style.boxShadow='0 0 0 3px rgba(94,124,141,0.12)'"
                          onblur="this.style.borderColor='rgba(0,0,0,0.12)';this.style.boxShadow='none'"
                >{{ old('banner_descricao', $dados['banner_descricao']) }}</textarea>
            </div>

            <div style="grid-column:1/-1; display:flex; justify-content:flex-end;">
                <button type="submit" style="
                    background:linear-gradient(135deg,#5E7C8D,#4D6977); color:#fff;
                    font-size:.78rem; font-weight:700; padding:.55rem 1.4rem;
                    border-radius:9px; border:none; cursor:pointer;
                    display:inline-flex; align-items:center; gap:.4rem;
                    box-shadow:0 3px 10px rgba(94,124,141,0.3);
                ">
                    <i class="fas fa-save"></i> Salvar Textos
                </button>
            </div>
        </form>
    </div>

    {{-- ════════════════════════════════════
         SEÇÃO 3 — PRÉ-VISUALIZAÇÃO
    ════════════════════════════════════ --}}
    @if($imagens->where('ativo', true)->count() > 0)
    <div style="background:rgba(255,255,255,0.72); border:1px solid rgba(0,0,0,0.07); border-radius:16px; overflow:hidden;">
        <div style="padding:1.25rem 1.4rem 1rem;">
        <h2 style="font-size:.82rem; font-weight:800; color:#3A3735; margin-bottom:.85rem;">
            <i class="fas fa-eye mr-2" style="color:#5E7C8D;"></i>Pré-visualização do Carousel
        </h2>
        <div style="
            position:relative; height:260px; border-radius:12px; overflow:hidden;
            background:#E5DDD4;
        " x-data="bannerPreview()" x-init="init()">
            @php $ativas = $imagens->where('ativo', true)->values(); @endphp
            @foreach($ativas as $pIdx => $pImg)
                <img
                    src="{{ $pImg->url }}"
                    alt=""
                    :style="{ opacity: current === {{ $pIdx }} ? 1 : 0, zIndex: current === {{ $pIdx }} ? 2 : 1 }"
                    style="position:absolute;inset:0;width:100%;height:100%;object-fit:{{ $pImg->object_fit }};background:#E5DDD4;transition:opacity .7s ease;"
                    loading="lazy"
                >
            @endforeach
            @if($ativas->count() > 1)
            <button @click="prev()" style="
                position:absolute;left:10px;top:50%;transform:translateY(-50%);z-index:5;
                width:28px;height:28px;border-radius:50%;background:rgba(0,0,0,0.35);border:none;
                color:#fff;cursor:pointer;font-size:.6rem;display:flex;align-items:center;justify-content:center;
            "><i class="fas fa-chevron-left"></i></button>
            <button @click="next()" style="
                position:absolute;right:10px;top:50%;transform:translateY(-50%);z-index:5;
                width:28px;height:28px;border-radius:50%;background:rgba(0,0,0,0.35);border:none;
                color:#fff;cursor:pointer;font-size:.6rem;display:flex;align-items:center;justify-content:center;
            "><i class="fas fa-chevron-right"></i></button>
            <div style="position:absolute;bottom:10px;left:50%;transform:translateX(-50%);display:flex;gap:5px;z-index:5;">
                @foreach($ativas as $dIdx => $dImg)
                    <span @click="current = {{ $dIdx }}"
                          :style="current === {{ $dIdx }} ? 'background:#fff;transform:scale(1.35)' : 'background:rgba(255,255,255,0.45)'"
                          style="width:7px;height:7px;border-radius:50%;cursor:pointer;transition:all .2s;display:inline-block;"></span>
                @endforeach
            </div>
            @endif
        </div>
        </div>{{-- fecha padding div --}}

        {{-- Botão salvar ao final --}}
        <div style="
            padding:1rem 1.4rem;
            background:linear-gradient(135deg, rgba(94,124,141,0.08), rgba(77,105,119,0.05));
            border-top:1px solid rgba(94,124,141,0.14);
            display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap;
        ">
            <p style="font-size:.7rem; color:#8A8178; margin:0;">
                <i class="fas fa-info-circle mr-1" style="color:#5E7C8D;"></i>
                Alterações nos textos precisam ser salvas separadamente.
            </p>
            <button type="button" onclick="document.getElementById('form-textos-banner').submit()"
                style="
                    background:linear-gradient(135deg,#5E7C8D,#4D6977); color:#fff;
                    font-size:.82rem; font-weight:700; padding:.6rem 1.6rem;
                    border-radius:10px; border:none; cursor:pointer;
                    display:inline-flex; align-items:center; gap:.5rem;
                    box-shadow:0 4px 14px rgba(94,124,141,0.35);
                    transition:box-shadow .2s, transform .15s;
                "
                onmouseenter="this.style.boxShadow='0 6px 20px rgba(94,124,141,0.45)';this.style.transform='translateY(-1px)'"
                onmouseleave="this.style.boxShadow='0 4px 14px rgba(94,124,141,0.35)';this.style.transform='translateY(0)'"
            >
                <i class="fas fa-save"></i> Salvar Banner
            </button>
        </div>
    </div>
    @endif

</div>

{{-- ════════════════════════════════════
     MODAL DO CROPPER
════════════════════════════════════ --}}
<div id="cropper-modal" style="
    display:none; position:fixed; inset:0; z-index:9999;
    background:rgba(0,0,0,0.82); backdrop-filter:blur(6px);
    align-items:center; justify-content:center;
">
    <div style="
        background:#fff; border-radius:16px; overflow:hidden;
        width:min(680px, 95vw); max-height:90vh;
        display:flex; flex-direction:column; box-shadow:0 20px 60px rgba(0,0,0,0.4);
    ">
        {{-- Header --}}
        <div style="
            padding:.85rem 1.1rem; display:flex; align-items:center; justify-content:space-between;
            background:linear-gradient(135deg,#5E7C8D,#4D6977); color:#fff;
        ">
            <div>
                <div style="font-size:.85rem; font-weight:800;">
                    <i class="fas fa-crop-alt mr-2"></i>Definir Recorte
                </div>
                <div style="font-size:.65rem; opacity:.8; margin-top:.1rem;">
                    Arraste e redimensione a área de seleção. Confirme para salvar.
                </div>
            </div>
            <button onclick="fecharCropper(true)" style="
                background:rgba(255,255,255,0.15); border:none; color:#fff;
                width:30px; height:30px; border-radius:8px; cursor:pointer;
                display:flex; align-items:center; justify-content:center; font-size:.8rem;
            "><i class="fas fa-times"></i></button>
        </div>

        {{-- Área do cropper --}}
        <div style="flex:1; overflow:hidden; background:#1a1a1a; max-height:480px;">
            <img id="cropper-img" src="" alt=""
                 style="display:block; max-width:100%; max-height:480px; margin:0 auto;">
        </div>

        {{-- Toolbar --}}
        <div style="
            padding:.75rem 1rem; background:#f4f1ec;
            border-top:1px solid rgba(0,0,0,0.08);
            display:flex; align-items:center; gap:.5rem; flex-wrap:wrap;
        ">
            {{-- Rotação --}}
            <button onclick="cropperInstance.rotate(-90)" title="Girar -90°" style="@php echo $cropBtnStyle = 'font-size:.7rem; padding:.4rem .65rem; border-radius:7px; background:rgba(94,124,141,0.1); border:1px solid rgba(94,124,141,0.22); color:#4D6977; cursor:pointer;'; @endphp">
                <i class="fas fa-undo"></i>
            </button>
            <button onclick="cropperInstance.rotate(90)" title="Girar +90°" style="{{ $cropBtnStyle }}">
                <i class="fas fa-redo"></i>
            </button>
            {{-- Flip --}}
            <button onclick="cropperInstance.scaleX(cropperInstance.getData().scaleX === -1 ? 1 : -1)" title="Espelhar horizontal" style="{{ $cropBtnStyle }}">
                <i class="fas fa-arrows-alt-h"></i>
            </button>
            {{-- Reset --}}
            <button onclick="cropperInstance.reset()" title="Resetar" style="{{ $cropBtnStyle }}">
                <i class="fas fa-sync-alt"></i>
            </button>
            {{-- Aspect ratio --}}
            <select id="crop-aspect" onchange="mudarAspecto(this.value)"
                    style="font-size:.7rem; padding:.4rem .6rem; border-radius:7px; background:#fff; border:1px solid rgba(0,0,0,0.12); color:#4A4744; font-family:inherit; cursor:pointer;">
                <option value="NaN">Livre</option>
                <option value="0.75" selected>3:4 (retrato)</option>
                <option value="1">1:1 (quadrado)</option>
                <option value="1.777">16:9 (wide)</option>
                <option value="1.333">4:3</option>
            </select>

            <div style="flex:1;"></div>

            <button onclick="fecharCropper(true)" style="
                font-size:.75rem; font-weight:600; padding:.45rem .9rem; border-radius:8px;
                background:transparent; border:1px solid rgba(0,0,0,0.14); color:#6A6460; cursor:pointer;
            ">Cancelar</button>

            <button onclick="confirmarCrop()" style="
                font-size:.75rem; font-weight:700; padding:.45rem 1.1rem; border-radius:8px;
                background:linear-gradient(135deg,#5E7C8D,#4D6977); color:#fff; border:none; cursor:pointer;
                display:inline-flex; align-items:center; gap:.4rem;
                box-shadow:0 3px 10px rgba(94,124,141,0.3);
            ">
                <i class="fas fa-check"></i> Confirmar Recorte
            </button>
        </div>
    </div>
</div>

{{-- Form oculto para recorte de imagens EXISTENTES --}}
<form id="form-recorte-existente" method="POST" action="" style="display:none;">
    @csrf
    <input type="hidden" name="cropped_data" id="existente-cropped-data">
    <input type="hidden" name="modo_exibicao" id="existente-modo" value="crop">
</form>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
<script>
    /* ── Estado global do cropper ── */
    let cropperInstance = null;
    let cropperModo     = 'nova';   // 'nova' | 'existente'
    let cropperCallback = null;

    /* ── Alpine: pré-visualização do carousel ── */
    function bannerPreview() {
        return {
            current: 0,
            total: {{ $ativas->count() ?? 0 }},
            timer: null,
            init() { if (this.total > 1) this.timer = setInterval(() => this.next(), 3500); },
            next() { this.current = (this.current + 1) % this.total; },
            prev() { this.current = (this.current - 1 + this.total) % this.total; },
        };
    }

    /* ── Toggle form de upload ── */
    function toggleUploadForm() {
        const f = document.getElementById('form-upload');
        f.style.display = f.style.display === 'none' ? 'block' : 'none';
    }

    /* ── Abrir cropper para NOVA imagem ── */
    function abrirCropper(input, modo) {
        if (!input.files || !input.files[0]) return;
        cropperModo = modo;
        const url = URL.createObjectURL(input.files[0]);
        abrirCropperComUrl(url);
    }

    /* ── Abrir cropper para imagem EXISTENTE ── */
    function abrirCropperExistente(url, imagemId, actionUrl) {
        cropperModo = 'existente';
        document.getElementById('form-recorte-existente').action = actionUrl;
        document.getElementById('existente-modo').value = 'crop';
        abrirCropperComUrl(url);
    }

    function abrirCropperComUrl(url) {
        const modal = document.getElementById('cropper-modal');
        const img   = document.getElementById('cropper-img');

        // Limpa instância anterior
        if (cropperInstance) {
            cropperInstance.destroy();
            cropperInstance = null;
        }

        img.src = url;
        modal.style.display = 'flex';

        // Aguarda imagem carregar para inicializar
        img.onload = function () {
            const aspectoAtual = parseFloat(document.getElementById('crop-aspect').value);
            cropperInstance = new Cropper(img, {
                aspectRatio:    isNaN(aspectoAtual) ? NaN : aspectoAtual,
                viewMode:       1,
                dragMode:       'move',
                autoCropArea:   0.85,
                responsive:     true,
                background:     true,
                movable:        true,
                rotatable:      true,
                scalable:       true,
                zoomable:       true,
                zoomOnWheel:    true,
                cropBoxMovable: true,
                cropBoxResizable: true,
                guides:         true,
                center:         true,
                highlight:      true,
                toggleDragModeOnDblclick: true,
            });
        };
    }

    /* ── Mudar aspecto ratio ── */
    function mudarAspecto(valor) {
        if (!cropperInstance) return;
        const ratio = parseFloat(valor);
        cropperInstance.setAspectRatio(isNaN(ratio) ? NaN : ratio);
    }

    /* ── Fechar cropper ── */
    function fecharCropper(cancelado = false) {
        if (cropperInstance) {
            cropperInstance.destroy();
            cropperInstance = null;
        }
        document.getElementById('cropper-modal').style.display = 'none';
        // Só limpa o file input ao cancelar (não ao confirmar antes do submit)
        if (cancelado && cropperModo === 'nova') {
            document.getElementById('nova-imagem-input').value = '';
        }
    }

    /* ── Confirmar recorte ── */
    function confirmarCrop() {
        if (!cropperInstance) return;

        // Exporta canvas recortado
        const canvas = cropperInstance.getCroppedCanvas({
            maxWidth:  1600,
            maxHeight: 1600,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
        });
        const base64 = canvas.toDataURL('image/png');

        if (cropperModo === 'nova') {
            // Salva base64 e habilita o botão de envio (não auto-submete)
            document.getElementById('nova-cropped-data').value = base64;
            document.getElementById('nova-imagem-input').value = '';

            // Mostra thumbnail com badge de confirmado
            const thumb = document.getElementById('nova-preview-thumb');
            const wrap  = document.getElementById('nova-preview-wrap');
            thumb.src           = base64;
            wrap.style.display  = 'block';

            // Habilita botão "Salvar no Banner"
            const btn = document.getElementById('btn-enviar-imagem');
            btn.disabled       = false;
            btn.style.cursor   = 'pointer';
            btn.style.opacity  = '1';

            fecharCropper();
            return;

        } else if (cropperModo === 'existente') {
            // Submete form de recorte para imagem existente
            document.getElementById('existente-cropped-data').value = base64;
            document.getElementById('form-recorte-existente').submit();
        }

        fecharCropper();
    }
</script>
@endpush
