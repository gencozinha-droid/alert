@extends('layouts.admin')

@section('title', 'Atividades Recentes — Admin')
@section('page-title', 'Atividades Recentes')
@section('page-subtitle', 'Gerencie os cards exibidos no dashboard')

@section('content')
<div style="max-width:900px;">

    {{-- Ações --}}
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.25rem; flex-wrap:wrap; gap:.75rem;">
        <p style="font-size:.8rem; color:#7A7269;">
            As atividades publicadas aparecem no bloco "Atividades Recentes" do dashboard principal.
        </p>
        <a href="{{ route('admin.atividades.create') }}" style="
            display:inline-flex; align-items:center; gap:.5rem;
            background:linear-gradient(135deg,#5E7C8D,#4D6977);
            color:#fff; font-size:.78rem; font-weight:700;
            padding:.5rem 1.1rem; border-radius:9px; text-decoration:none;
            box-shadow:0 3px 10px rgba(94,124,141,0.3);
            transition:opacity .15s;
        "
        onmouseenter="this.style.opacity='.88'"
        onmouseleave="this.style.opacity='1'"
        >
            <i class="fas fa-plus"></i> Nova Atividade
        </a>
    </div>

    @if($atividades->isEmpty())
        <div style="
            text-align:center; padding:3rem 1rem;
            background:rgba(255,255,255,0.6); border:1px dashed rgba(0,0,0,0.12);
            border-radius:14px; color:#9A9188;
        ">
            <i class="fas fa-stream" style="font-size:2.5rem; opacity:.2; display:block; margin-bottom:.75rem;"></i>
            <p style="font-size:.85rem;">Nenhuma atividade cadastrada ainda.</p>
            <a href="{{ route('admin.atividades.create') }}" style="
                display:inline-flex; align-items:center; gap:.4rem; margin-top:.75rem;
                font-size:.75rem; font-weight:600; color:#5E7C8D; text-decoration:none;
                padding:.35rem .85rem; border-radius:7px;
                background:rgba(94,124,141,0.1); border:1px solid rgba(94,124,141,0.2);
            ">
                <i class="fas fa-plus"></i> Criar primeira atividade
            </a>
        </div>
    @else
        <div style="display:flex; flex-direction:column; gap:.65rem;">
            @foreach($atividades as $atividade)
            @php $info = $atividade->tipo_info; @endphp
            <div style="
                display:flex; align-items:center; gap:1rem;
                background:rgba(255,255,255,0.72); border:1px solid rgba(0,0,0,0.07);
                border-radius:13px; padding:.75rem 1rem;
                transition:box-shadow .2s;
            "
            onmouseenter="this.style.boxShadow='0 4px 16px rgba(0,0,0,0.08)'"
            onmouseleave="this.style.boxShadow='none'"
            >
                {{-- Imagem / ícone --}}
                <div style="
                    width:56px; height:56px; border-radius:10px; flex-shrink:0;
                    overflow:hidden; background:rgba(94,124,141,0.15);
                    display:flex; align-items:center; justify-content:center;
                    position:relative;
                ">
                    @if($atividade->imagem_url)
                        <img src="{{ $atividade->imagem_url }}" alt="{{ $atividade->titulo }}"
                             style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;">
                    @else
                        <i class="{{ $info['icon'] }}" style="color:{{ $info['badgeColor'] }}; font-size:1.2rem;"></i>
                    @endif
                </div>

                {{-- Info --}}
                <div style="flex:1; min-width:0;">
                    <div style="display:flex; align-items:center; gap:.5rem; flex-wrap:wrap; margin-bottom:.2rem;">
                        <span style="
                            font-size:.62rem; font-weight:700; text-transform:uppercase; letter-spacing:.05em;
                            padding:.15rem .45rem; border-radius:999px;
                            background:{{ $info['badgeColor'] }}18; color:{{ $info['badgeColor'] }};
                            border:1px solid {{ $info['badgeColor'] }}33;
                        ">{{ $info['label'] }}</span>
                        @if(!$atividade->publicado)
                            <span style="font-size:.6rem; color:#B9786F; background:rgba(185,120,111,0.12); border:1px solid rgba(185,120,111,0.2); padding:.12rem .4rem; border-radius:999px;">
                                Oculta
                            </span>
                        @endif
                    </div>
                    <div style="font-size:.83rem; font-weight:700; color:#3A3735; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                        {{ $atividade->titulo }}
                    </div>
                    @if($atividade->subtitulo)
                    <div style="font-size:.72rem; color:#7A7269; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                        {{ $atividade->subtitulo }}
                    </div>
                    @endif
                </div>

                {{-- Ordem --}}
                <div style="font-size:.7rem; color:#9A9188; text-align:center; flex-shrink:0; min-width:36px;">
                    <i class="fas fa-sort" style="display:block; margin-bottom:2px;"></i>
                    {{ $atividade->ordem }}
                </div>

                {{-- Ações --}}
                <div style="display:flex; align-items:center; gap:.45rem; flex-shrink:0;">
                    {{-- Toggle publicado --}}
                    <form method="POST" action="{{ route('admin.atividades.toggle', $atividade) }}" style="display:inline;">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            title="{{ $atividade->publicado ? 'Ocultar' : 'Publicar' }}"
                            style="
                                width:30px; height:30px; border-radius:7px; cursor:pointer;
                                background:{{ $atividade->publicado ? 'rgba(126,159,139,0.15)' : 'rgba(185,120,111,0.1)' }};
                                border:1px solid {{ $atividade->publicado ? 'rgba(126,159,139,0.3)' : 'rgba(185,120,111,0.2)' }};
                                color:{{ $atividade->publicado ? '#7E9F8B' : '#B9786F' }};
                                display:flex; align-items:center; justify-content:center; font-size:.7rem;
                                transition:background .15s;
                            "
                        >
                            <i class="fas {{ $atividade->publicado ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                        </button>
                    </form>

                    {{-- Editar --}}
                    <a href="{{ route('admin.atividades.edit', $atividade) }}"
                       title="Editar"
                       style="
                           width:30px; height:30px; border-radius:7px; cursor:pointer;
                           background:rgba(94,124,141,0.1); border:1px solid rgba(94,124,141,0.2);
                           color:#5E7C8D; display:flex; align-items:center; justify-content:center;
                           font-size:.7rem; text-decoration:none; transition:background .15s;
                       "
                       onmouseenter="this.style.background='rgba(94,124,141,0.2)'"
                       onmouseleave="this.style.background='rgba(94,124,141,0.1)'"
                    ><i class="fas fa-pencil-alt"></i></a>

                    {{-- Excluir --}}
                    <form method="POST" action="{{ route('admin.atividades.destroy', $atividade) }}" style="display:inline;"
                          onsubmit="return confirm('Remover esta atividade?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            title="Excluir"
                            style="
                                width:30px; height:30px; border-radius:7px; cursor:pointer;
                                background:rgba(185,120,111,0.1); border:1px solid rgba(185,120,111,0.2);
                                color:#B9786F; display:flex; align-items:center; justify-content:center;
                                font-size:.7rem; transition:background .15s;
                            "
                            onmouseenter="this.style.background='rgba(185,120,111,0.22)'"
                            onmouseleave="this.style.background='rgba(185,120,111,0.1)'"
                        ><i class="fas fa-trash-alt"></i></button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
