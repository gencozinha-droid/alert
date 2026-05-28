<div style="
    background: linear-gradient(90deg, #8B1A1A 0%, #A52020 50%, #8B1A1A 100%);
    border-bottom: 1px solid rgba(0,0,0,0.18);
    box-shadow: 0 2px 8px rgba(0,0,0,0.18);
">
    <div style="
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 5px 24px;
        max-width: 1280px;
        margin: 0 auto;
        min-height: 36px;
    ">
        {{-- LADO ESQUERDO: Logo / Link para início --}}
        <a
            href="{{ route('dashboard') }}"
            title="Página inicial"
            style="
                display: flex;
                align-items: center;
                gap: 8px;
                text-decoration: none;
                opacity: .92;
                transition: opacity .15s;
            "
            onmouseenter="this.style.opacity='1'"
            onmouseleave="this.style.opacity='.92'"
        >
            <div style="
                width: 24px; height: 24px; border-radius: 6px;
                background: rgba(255,255,255,0.20);
                display: flex; align-items: center; justify-content: center;
                border: 1px solid rgba(255,255,255,0.30);
            ">
                <i class="fas fa-home" style="color:#fff; font-size:.7rem;"></i>
            </div>
            <span style="
                font-size: .72rem;
                font-weight: 700;
                color: rgba(255,255,255,0.90);
                letter-spacing: .04em;
                text-transform: uppercase;
            ">Início</span>
        </a>

        {{-- LADO DIREITO: Data/Hora + Clima --}}
        <div style="display:flex; align-items:center; gap:18px;">

            {{-- Data e hora --}}
            <div style="display:flex; align-items:center; gap:6px;">
                <i class="fas fa-clock" style="color:rgba(255,255,255,0.75); font-size:.7rem;"></i>
                <span
                    id="topbar-datetime"
                    style="
                        font-size: .72rem;
                        font-weight: 600;
                        color: rgba(255,255,255,0.92);
                        letter-spacing: .02em;
                        white-space: nowrap;
                    "
                ></span>
            </div>

            <div style="width:1px; height:14px; background:rgba(255,255,255,0.25);"></div>

            {{-- Clima --}}
            <div style="display:flex; align-items:center; gap:6px;">
                <i id="topbar-weather-icon" class="fas fa-sun" style="color:rgba(255,255,255,0.85); font-size:.78rem;"></i>
                <span style="
                    font-size: .72rem;
                    font-weight: 600;
                    color: rgba(255,255,255,0.92);
                    letter-spacing: .02em;
                    white-space: nowrap;
                ">
                    <span id="topbar-temp">--°C</span>
                    <span style="opacity:.65; margin:0 3px;">—</span>
                    <span id="topbar-city">{{ config('app.weather_city', 'Rio de Janeiro') }}</span>
                </span>
            </div>

        </div>
    </div>
</div>

<script>
(function () {
    const DIAS = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
    const MESES = ['01','02','03','04','05','06','07','08','09','10','11','12'];

    function pad(n) { return String(n).padStart(2, '0'); }

    function atualizarHora() {
        const now = new Date();
        const dia = DIAS[now.getDay()];
        const data = `${pad(now.getDate())}/${MESES[now.getMonth()]}/${now.getFullYear()}`;
        const hora = `${pad(now.getHours())}:${pad(now.getMinutes())}`;
        const el = document.getElementById('topbar-datetime');
        if (el) el.textContent = `${dia}. ${data} ${hora}`;
    }

    atualizarHora();
    setInterval(atualizarHora, 30000);

    // Clima via Open-Meteo (gratuito, sem chave de API)
    const cidade = document.getElementById('topbar-city')?.textContent?.trim() || 'Rio de Janeiro';
    const coords = {
        'Rio de Janeiro': { lat: -22.9068, lon: -43.1729 },
        'São Paulo':      { lat: -23.5505, lon: -46.6333 },
        'Maricá':         { lat: -22.9193, lon: -42.8184 },
        'Niterói':        { lat: -22.8833, lon: -43.1036 },
    };
    const c = coords[cidade] || { lat: -22.9068, lon: -43.1729 };

    const WMO_ICON = {
        0: 'fa-sun', 1: 'fa-sun', 2: 'fa-cloud-sun', 3: 'fa-cloud',
        45: 'fa-smog', 48: 'fa-smog',
        51: 'fa-cloud-drizzle', 53: 'fa-cloud-drizzle', 55: 'fa-cloud-drizzle',
        61: 'fa-cloud-rain', 63: 'fa-cloud-rain', 65: 'fa-cloud-showers-heavy',
        71: 'fa-snowflake', 73: 'fa-snowflake', 75: 'fa-snowflake',
        80: 'fa-cloud-rain', 81: 'fa-cloud-rain', 82: 'fa-cloud-showers-heavy',
        95: 'fa-bolt', 96: 'fa-bolt', 99: 'fa-bolt',
    };

    fetch(`https://api.open-meteo.com/v1/forecast?latitude=${c.lat}&longitude=${c.lon}&current_weather=true&temperature_unit=celsius`)
        .then(r => r.json())
        .then(data => {
            const temp = Math.round(data.current_weather.temperature);
            const wmo  = data.current_weather.weathercode;
            const icon = WMO_ICON[wmo] || 'fa-cloud';

            const elTemp = document.getElementById('topbar-temp');
            const elIcon = document.getElementById('topbar-weather-icon');
            if (elTemp) elTemp.textContent = `${temp}°C`;
            if (elIcon) { elIcon.className = ''; elIcon.classList.add('fas', icon); }
        })
        .catch(() => {});
})();
</script>
