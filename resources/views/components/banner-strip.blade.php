@props(['globalBannerFoto' => '', 'globalBannerNome' => '', 'globalBannerSubtitulo' => ''])

@if($globalBannerFoto || $globalBannerNome)
<div style="
    background: linear-gradient(100deg,
        rgba(255,255,255,0.60) 0%,
        rgba(244,241,236,0.72) 55%,
        rgba(236,231,225,0.65) 100%
    );
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(0,0,0,0.06);
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
">
    <div style="
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 10px 24px;
        max-width: 1280px;
        margin: 0 auto;
    ">
        {{-- Textos --}}
        <div style="min-width:0; flex:1;">
            @if($globalBannerNome)
                <div style="
                    font-size: .88rem;
                    font-weight: 800;
                    color: #3A3735;
                    letter-spacing: -.01em;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                ">{{ $globalBannerNome }}</div>
            @endif
            @if($globalBannerSubtitulo)
                <div style="
                    font-size: .72rem;
                    color: #7A7269;
                    margin-top: 1px;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                ">{{ $globalBannerSubtitulo }}</div>
            @endif
        </div>

    </div>
</div>
@endif
