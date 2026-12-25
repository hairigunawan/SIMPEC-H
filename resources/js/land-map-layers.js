import { Map, NavigationControl, AttributionControl } from 'maplibre-gl';
import 'maplibre-gl/dist/maplibre-gl.css';

export function createMap(container, notify) {
    const map = new Map({
        container, center: [114.73, -3.76], zoom: 11, maxZoom: 19, maxPitch: 70,
        attributionControl: false, dragRotate: false, pitchWithRotate: false,
        style: {
            version: 8,
            sources: {
                satellite: {
                    type: 'raster', tileSize: 256, maxzoom: 18,
                    tiles: ['https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'],
                    attribution: 'Esri World Imagery © Esri, Maxar, Earthstar Geographics, GIS User Community',
                },
                standard: {
                    type: 'raster', tileSize: 256, maxzoom: 19,
                    tiles: ['https://tile.openstreetmap.org/{z}/{x}/{y}.png'],
                    attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
                },
            },
            layers: [
                { id: 'satellite', type: 'raster', source: 'satellite' },
                { id: 'standard', type: 'raster', source: 'standard', layout: { visibility: 'none' } },
            ],
        },
    });
    map.addControl(new NavigationControl({ visualizePitch: true }), 'bottom-right');
    map.addControl(new AttributionControl({ compact: true }), 'bottom-right');
    map.touchPitch.disable();
    map.touchZoomRotate.disableRotation();

    const failures = new Set();
    map.on('error', event => {
        const key = event.sourceId ?? event.error?.message;
        if (failures.has(key)) return;
        failures.add(key);
        console.warn('Lapisan peta', event.error);
        notify(key === 'satellite' ? 'Citra satelit gagal dimuat. Pilih peta standar di menu lapisan.'
            : 'Sebagian data peta tidak dapat dimuat. Periksa koneksi internet.');
    });
    return map;
}

export function setupLayers(map) {
    const menu = document.getElementById('map-layers');
    map.on('click', () => menu.open = false);
    menu.onchange = () => {
        const selected = menu.querySelector('input[name="basemap"]:checked').value;
        for (const layer of ['standard', 'satellite']) {
            map.setLayoutProperty(layer, 'visibility', selected === layer ? 'visible' : 'none');
        }
        for (const layer of ['area', 'outline']) {
            map.setLayoutProperty(layer, 'visibility', document.getElementById('show-borders').checked ? 'visible' : 'none');
        }
    };
    menu.onchange();
    const toggle = document.getElementById('terrain-toggle');
    toggle.onclick = () => {
        const enabled = !map.getTerrain();
        if (enabled && !map.getSource('elevation')) {
            map.addSource('elevation', {
                type: 'raster-dem', encoding: 'terrarium', tileSize: 256, maxzoom: 15,
                tiles: ['https://s3.amazonaws.com/elevation-tiles-prod/terrarium/{z}/{x}/{y}.png'],
                attribution: '<a href="https://registry.opendata.aws/terrain-tiles/">Terrain Tiles on AWS</a>',
            });
            map.addSource('buildings', { type: 'vector', url: 'https://tiles.openfreemap.org/planet' });
            map.addLayer({
                id: 'buildings', type: 'fill-extrusion', source: 'buildings', 'source-layer': 'building',
                minzoom: 14, filter: ['!=', ['get', 'hide_3d'], true],
                paint: {
                    'fill-extrusion-color': '#e1dcd0', 'fill-extrusion-opacity': 0.85,
                    'fill-extrusion-height': ['coalesce', ['get', 'render_height'], 0],
                    'fill-extrusion-base': ['coalesce', ['get', 'render_min_height'], 0],
                },
            }, 'route');
        }
        map.setTerrain(enabled ? { source: 'elevation', exaggeration: 1 } : null);
        map.setLayoutProperty('buildings', 'visibility', enabled ? 'visible' : 'none');
        if (enabled) {
            map.dragRotate.enable();
            map.touchPitch.enable();
            map.touchZoomRotate.enableRotation();
        } else {
            map.dragRotate.disable();
            map.touchPitch.disable();
            map.touchZoomRotate.disableRotation();
        }
        map.easeTo({ pitch: enabled ? 58 : 0, bearing: enabled ? -18 : 0, duration: 650 });
        toggle.setAttribute('aria-pressed', String(enabled));
        toggle.textContent = enabled ? '2D' : '3D';
        toggle.title = enabled ? 'Kembali ke peta datar' : 'Aktifkan medan dan bangunan 3D';
    };
}
