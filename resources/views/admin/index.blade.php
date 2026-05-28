@extends('layouts.admin')

@section('title', 'Painel Administrativo — ALERT')
@section('page-title', 'Painel Administrativo')
@section('page-subtitle', 'Gerencie todos os elementos do Sistema ALERT')

@section('content')
<div style="max-width:900px;">

    {{-- Stats --}}
    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); gap:.85rem; margin-bottom:1.75rem;">
        @foreach([
            ['label'=>'Usuários',              'value'=>$stats['usuarios'],              'icon'=>'fas fa-users',       'color'=>'#5E7C8D'],
            ['label'=>'Configurações',          'value'=>$stats['configs'],               'icon'=>'fas fa-cogs',        'color'=>'#7A97A8'],
            ['label'=>'Atividades (total)',     'value'=>$stats['atividades_total'],      'icon'=>'fas fa-stream',      'color'=>'#7E9F8B'],
            ['label'=>'Atividades publicadas',  'value'=>$stats['atividades_publicadas'], 'icon'=>'fas fa-eye',         'color'=>'#C89A62'],
        ] as $stat)
        <div style="
            background:rgba(255,255,255,0.72); border:1px solid rgba(0,0,0,0.07);
            border-radius:13px; padding:.85rem 1rem;
            display:flex; align-items:center; gap:.75rem;
        ">
            <div style="
                width:36px; height:36px; border-radius:9px; flex-shrink:0;
                background:{{ $stat['color'] }}18; border:1px solid {{ $stat['color'] }}30;
                display:flex; align-items:center; justify-content:center;
            ">
                <i class="{{ $stat['icon'] }}" style="color:{{ $stat['color'] }}; font-size:.85rem;"></i>
            </div>
            <div>
                <div style="font-size:1.4rem; font-weight:800; color:#3A3735; line-height:1.1;">{{ $stat['value'] }}</div>
                <div style="font-size:.65rem; color:#8A8178; margin-top:1px;">{{ $stat['label'] }}</div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Módulos --}}
    <h2 style="font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.08em; color:#8A8178; margin-bottom:.85rem;">
        <i class="fas fa-th-large mr-2" style="color:#6A7D8F;"></i>Módulos
    </h2>

    <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(240px,1fr)); gap:.85rem;">
        @foreach($modulos as $modulo)
        @if($modulo['disponivel'])
            <a href="{{ $modulo['rota'] }}" style="
                display:flex; flex-direction:column; gap:.65rem; text-decoration:none;
                background:rgba(255,255,255,0.72); border:1px solid rgba(0,0,0,0.07);
                border-radius:14px; padding:1.1rem;
                transition:box-shadow .2s, border-color .2s, transform .2s;
            "
            onmouseenter="this.style.boxShadow='0 6px 22px rgba(0,0,0,0.1)';this.style.borderColor='rgba(94,124,141,0.3)';this.style.transform='translateY(-2px)'"
            onmouseleave="this.style.boxShadow='none';this.style.borderColor='rgba(0,0,0,0.07)';this.style.transform='none'"
            >
                <div style="display:flex; align-items:center; gap:.65rem;">
                    <div class="{{ $modulo['bg'] }} {{ $modulo['cor'] }}" style="
                        width:40px; height:40px; border-radius:10px; flex-shrink:0;
                        display:flex; align-items:center; justify-content:center; font-size:1rem;
                    ">
                        <i class="fas {{ $modulo['icone'] }}"></i>
                    </div>
                    <div style="flex:1; min-width:0;">
                        <div style="font-size:.83rem; font-weight:700; color:#3A3735; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                            {{ $modulo['titulo'] }}
                        </div>
                        @if($modulo['badge'])
                            <span style="font-size:.62rem; color:#5E7C8D; background:rgba(94,124,141,0.1); border:1px solid rgba(94,124,141,0.2); padding:.1rem .4rem; border-radius:999px; font-weight:600;">
                                {{ $modulo['badge'] }}
                            </span>
                        @endif
                    </div>
                </div>
                <p style="font-size:.75rem; color:#7A7269; line-height:1.55; margin:0;">{{ $modulo['descricao'] }}</p>
                <div style="display:flex; align-items:center; gap:.3rem; font-size:.7rem; font-weight:700; color:#5E7C8D; margin-top:auto;">
                    <span>Acessar</span><i class="fas fa-arrow-right" style="font-size:.6rem;"></i>
                </div>
            </a>
        @endif
        @endforeach
    </div>

</div>
@endsection
