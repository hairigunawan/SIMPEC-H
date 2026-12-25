import { LngLat, LngLatBounds, Marker, Popup } from 'maplibre-gl';
import { createMap, setupLayers } from './land-map-layers';

const byId = id => document.getElementById(id);
const canvas = byId('land-map');
const panel = byId('map-panel');
const list = byId('land-list');
byId('open-list').onclick = () => list.showModal();
const colors = { Tungkaran: '#15803d', Panggung: '#2563eb', Kramat: '#c4510a', Panjaratan: '#7e22ce' };
const color = village => colors[village] || '#475569';
document.querySelectorAll('[data-color]').forEach(el => el.style.backgroundColor = color(el.dataset.color));

const status = byId('map-status');
let timer;
function notify(text, persistent = false) {
    clearTimeout(timer);
    status.hidden = !text;
    status.textContent = text;
    if (!persistent) timer = setTimeout(() => status.hidden = true, 6000);
}
let map;
try {
    map = createMap(canvas, notify);
} catch (error) {
    notify('Peta membutuhkan WebGL 2. Aktifkan akselerasi grafis atau gunakan browser lain.', true);
    throw error;
}
const empty = { type: 'FeatureCollection', features: [] };
let borders = empty;
let activePopup;
function showPopup(point, content) {
    activePopup?.remove();
    map.easeTo({ center: point, offset: [-20, Math.min(140, canvas.clientHeight / 4)], duration: 300 });
    activePopup = new Popup({ closeButton: true, anchor: 'bottom', offset: 35, maxWidth: 'min(270px, 75vw)' })
        .setLngLat(point).setDOMContent(content).addTo(map);
}
function fit(points, maxZoom = 16) {
    if (!points.length) return;
    const bounds = new LngLatBounds();
    points.forEach(p => bounds.extend(p));
    map.fitBounds(bounds, { padding: { top: 128, bottom: 76, left: 40, right: 72 }, maxZoom, pitch: map.getPitch(), bearing: map.getBearing(), duration: 0 });
}
function coordinates({ dataset: { lat, lng } }) {
    return lat && lng && Math.abs(lat) <= 90 && Math.abs(lng) <= 180 ? new LngLat(+lng, +lat) : null;
}
const base = coordinates(canvas);
if (base) {
    const icon = document.createElement('button');
    icon.title = 'Pangkalan Combine Harvester';
    icon.textContent = '??';
    icon.className = 'size-10 rounded-full bg-white text-center text-2xl shadow-md';
    new Marker({ element: icon }).setLngLat(base).setPopup(new Popup().setText(icon.title)).addTo(map);
} else {
    byId('notices').textContent = 'Koordinat pangkalan belum tersedia. Jarak dan rute belum dapat ditampilkan.';
}

function ricePin(village) {
    return `<svg viewBox="0 0 32 42" fill="${color(village)}" stroke="white" stroke-width="1.6">
            <path d="M16 41S1 27 1 16a15 15 0 1 1 30 0C31 27 16 41 16 41Z"/>
            <path fill="none" stroke-linecap="round" d="M12 26Q20 17 16 8M16 22Q9 22 9 15Q14 17 16 22M17 18Q24 17 24 10Q18 12 17 18M17 15Q11 14 11 8Q16 9 17 15"/>
        </svg>`;
}

const message = byId('route-message');
const clear = byId('clear-route');
const km = meters => (meters / 1000).toLocaleString('id-ID', { maximumFractionDigits: 2 }) + ' km';
let request;
function clearRoute() {
    request?.abort();
    map.getSource('route')?.setData(empty);
    message.textContent = '';
    clear.hidden = true;
}
clear.onclick = clearRoute;

async function showRoute(target, name) {
    clearRoute();
    activePopup?.remove();
    const controller = new AbortController();
    request = controller;
    clear.hidden = false;
    message.textContent = 'Mencari rute ke ' + name + '…';
    const path = [base, target].map(p => p.lng + ',' + p.lat).join(';');
    try {
        const response = await fetch('https://router.project-osrm.org/route/v1/driving/' + path + '?overview=full&geometries=geojson', {
            signal: AbortSignal.any([controller.signal, AbortSignal.timeout(15000)]),
        });
        const data = await response.json();
        if (controller.signal.aborted) return;
        if (!response.ok || !data.routes?.length) throw new Error();
        const first = data.routes[0];
        map.getSource('route').setData({ type: 'Feature', properties: {}, geometry: first.geometry });
        fit([...first.geometry.coordinates, base, target], 17);
        message.textContent = 'Pangkalan → ' + name + ' · ' + km(first.distance) + ' · sekitar ' + Math.ceil(first.duration / 60) + ' menit (mobil, ke jalan terdekat)';
    } catch {
        if (!controller.signal.aborted) message.textContent = 'Rute tidak tersedia. Periksa koneksi atau coba lagi nanti.';
    }
}

function popup(row, point) {
    const [name, owner, village, area] = Array.from(row.cells, cell => cell.textContent);
    const box = document.createElement('div');
    for (const line of [name, 'Pemilik: ' + owner, village + ' · ' + area, 'Patokan: ' + (row.dataset.address || '—')]) {
        const el = document.createElement(box.childElementCount ? 'div' : 'strong');
        el.textContent = line;
        box.append(el);
    }
    if (base) {
        const info = document.createElement('div');
        info.textContent = 'Garis lurus dari pangkalan: ' + km(base.distanceTo(point));
        const button = document.createElement('button');
        button.className = 'mt-2 rounded-lg bg-admin-ink px-3 py-2 text-white';
        button.textContent = 'Tampilkan rute';
        button.onclick = () => showRoute(point, name);
        const note = document.createElement('small');
        note.textContent = 'Permintaan rute mengirim kedua koordinat ke OSRM.';
        box.append(info, button, document.createElement('br'), note);
    }
    box.className = 'max-h-[48dvh] overflow-auto pr-2 text-sm leading-5';
    return box;
}

const plots = Array.from(byId('plot-list').rows, row => {
    const point = coordinates(row);
    const village = row.cells[2].textContent;
    const title = row.cells[0].textContent;
    const button = row.querySelector('button');
    const open = () => {
        clearRoute();
        list.close();
        showPopup(point, popup(row, point));
    };
    if (point) button.onclick = open;
    else {
        button.disabled = true;
        button.textContent = 'Tanpa koordinat';
    }
    return { point, row, village, title, open, text: (title + ' ' + row.cells[1].textContent).toLowerCase() };
});

// Group nearby pins in screen pixels so the counts also follow camera tilt.
let markers = [];
function drawPins() {
    markers.forEach(marker => marker.remove());
    markers = [];
    const groups = [];
    for (const plot of matches) {
        if (!plot.point) continue;
        const pixel = map.project(plot.point);
        if (pixel.x < -50 || pixel.y < -50 || pixel.x > canvas.clientWidth + 50 || pixel.y > canvas.clientHeight + 50) continue;
        const group = groups.find(item => item.pixel.dist(pixel) < 40);
        if (group) group.plots.push(plot);
        else groups.push({ pixel, plots: [plot] });
    }
    for (const group of groups) {
        const [first] = group.plots;
        const count = group.plots.length;
        const pin = document.createElement('button');
        if (count === 1) {
            pin.className = 'h-[42px] w-8 drop-shadow-md';
            pin.title = first.title;
            pin.innerHTML = ricePin(first.village);
            pin.onclick = first.open;
        } else {
            pin.className = 'size-10 rounded-full border-2 border-white bg-admin-ink font-bold text-white shadow-md';
            pin.title = count + ' lahan';
            pin.textContent = count;
            pin.onclick = () => {
                if (map.getZoom() < 18 && group.plots.some(p => first.point.distanceTo(p.point) > 1)) {
                    map.easeTo({ center: first.point, zoom: map.getZoom() + 2 });
                    return;
                }
                const choices = document.createElement('div');
                choices.className = 'grid gap-2 max-h-48 overflow-auto pr-4';
                for (const plot of group.plots) {
                    const choice = document.createElement('button');
                    choice.textContent = plot.title + ' ? ' + plot.row.cells[1].textContent;
                    choice.onclick = plot.open;
                    choices.append(choice);
                }
                showPopup(first.point, choices);
            };
        }
        pin.setAttribute('aria-label', pin.title);
        pin.addEventListener('click', event => event.stopPropagation());
        markers.push(new Marker({ element: pin, anchor: count > 1 ? 'center' : 'bottom' }).setLngLat(first.point).addTo(map));
    }
}

const search = byId('land-query');
const filter = byId('land-village');
const prev = byId('prev-page');
const next = byId('next-page');
let matches, offset;
function render(start) {
    offset = start;
    plots.forEach(plot => plot.row.hidden = true);
    matches.slice(start, start + 10).forEach(plot => plot.row.hidden = false);
    const end = Math.min(start + 10, matches.length);
    byId('plot-count').textContent = end ? (start + 1) + '–' + end + ' dari ' + matches.length + ' lahan' : 'Tidak ada lahan yang sesuai.';
    prev.disabled = start === 0;
    next.disabled = end === matches.length;
}

function focusTelkom() {
    const boundary = borders.features.find(f => f.properties.wilayah_layanan === 'Panggung');
    if (!boundary) return false;
    fit(boundary.geometry.coordinates[0]);
    return true;
}

function update() {
    clearRoute();
    activePopup?.remove();
    const query = search.value.trim().toLowerCase();
    matches = plots.filter(p => (!filter.value || p.village === filter.value) && p.text.includes(query));
    render(0);
    const points = matches.map(p => p.point).filter(Boolean);
    byId('no-match').hidden = points.length > 0;
    drawPins();
    if (filter.value === 'Panggung' && !query && focusTelkom()) return;
    if (base && !filter.value && !query) points.push(base);
    fit(points);
}
prev.onclick = () => render(offset - 10);
next.onclick = () => render(offset + 10);
search.oninput = filter.onchange = update;
byId('land-reset').onclick = () => {
    search.value = filter.value = '';
    update();
};
const expand = byId('expand-map');
expand.hidden = !document.fullscreenEnabled;
expand.onclick = () => document.fullscreenElement ? document.exitFullscreen() : panel.requestFullscreen();
document.addEventListener('fullscreenchange', () => {
    expand.title = document.fullscreenElement ? 'Keluar layar penuh' : 'Layar penuh';
    expand.setAttribute('aria-label', expand.title);
    map.resize();
});
update();

map.on('moveend', drawPins);
map.once('style.load', () => {
    map.addSource('villages', { type: 'geojson', data: empty, attribution: 'Batas desa ? BIG' });
    map.addLayer({ id: 'area', source: 'villages', type: 'fill', paint: { 'fill-color': ['get', 'color'], 'fill-opacity': 0.1 } });
    map.addLayer({ id: 'outline', source: 'villages', type: 'line', paint: { 'line-color': ['get', 'color'], 'line-width': 2.5 } });
    map.addSource('route', { type: 'geojson', data: empty });
    map.addLayer({ id: 'route', source: 'route', type: 'line', paint: { 'line-color': '#2586ff', 'line-width': 5 } });
    setupLayers(map);
    fetch(canvas.dataset.borders).then(response => response.json()).then(data => {
        for (const { properties } of data.features) {
            properties.color = color(properties.wilayah_layanan ?? properties.WADMKD);
        }
        borders = data;
        map.getSource('villages').setData(data);
        if (filter.value === 'Panggung' && !search.value.trim()) focusTelkom();
    }).catch(() => notify('Batas desa gagal dimuat.'));
});
