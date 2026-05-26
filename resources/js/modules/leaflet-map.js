import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

// Corrige o caminho dos ícones do Leaflet com Vite
import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png';
import markerIcon from 'leaflet/dist/images/marker-icon.png';
import markerShadow from 'leaflet/dist/images/marker-shadow.png';

delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
    iconRetinaUrl: markerIcon2x,
    iconUrl: markerIcon,
    shadowUrl: markerShadow,
});

/**
 * Componente Alpine.js para mapas Leaflet.
 * @param {string} elementId - ID do elemento DOM do mapa
 * @param {object} config - Configuração do mapa { center, zoom, bairros, detailBaseUrl }
 */
export function registerLeafletMap(Alpine) {
    Alpine.data('leafletMap', (elementId, config = {}) => ({
        _map: null,

        init() {
            this.$nextTick(() => this._initMap(config));
        },

        _initMap({ center = [-22.92, -42.82], zoom = 12, bairros = [], detailBaseUrl = '' } = {}) {
            const el = document.getElementById(elementId);
            if (!el || this._map) return;

            this._map = L.map(el).setView(center, zoom);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
            }).addTo(this._map);

            bairros.forEach((bairro) => {
                if (!bairro.coordenadas) return;

                const marker = L.circleMarker(
                    [bairro.coordenadas.lat, bairro.coordenadas.lng],
                    {
                        radius: Math.max(8, Math.min(25, bairro.apoiadores / 2)),
                        fillColor: bairro.cor || '#3b82f6',
                        color: '#fff',
                        weight: 2,
                        opacity: 1,
                        fillOpacity: 0.8,
                    },
                ).addTo(this._map);

                marker.bindPopup(this._buildPopup(bairro, detailBaseUrl));
            });

            // Navega para bairro passado via URL
            const urlParams = new URLSearchParams(location.search);
            const bairroId = urlParams.get('bairro');
            if (bairroId) {
                const found = bairros.find((b) => String(b.id) === bairroId);
                if (found?.coordenadas) {
                    this._map.setView([found.coordenadas.lat, found.coordenadas.lng], 15);
                }
            }
        },

        _buildPopup(bairro, detailBaseUrl) {
            return `
                <div style="min-width:200px">
                    <h6 class="font-semibold">${bairro.nome}</h6>
                    <hr class="my-1">
                    <p><strong>Habitantes:</strong> ${bairro.habitantes?.toLocaleString() ?? '-'}</p>
                    <p><strong>Apoiadores:</strong> ${bairro.apoiadores ?? '-'}</p>
                    <p><strong>Meta:</strong> ${bairro.meta ?? '-'}</p>
                    <p><strong>Progresso:</strong> ${bairro.progresso?.toFixed(1) ?? '-'}%</p>
                    <p><strong>Densidade:</strong> ${bairro.densidade?.toFixed(1) ?? '-'}%</p>
                    <hr class="my-1">
                    ${detailBaseUrl
                        ? `<a href="${detailBaseUrl}/${bairro.id}" class="inline-block rounded bg-blue-600 px-3 py-1 text-sm text-white hover:bg-blue-700">Ver Detalhes</a>`
                        : ''}
                </div>
            `;
        },

        destroy() {
            this._map?.remove();
            this._map = null;
        },
    }));
}
