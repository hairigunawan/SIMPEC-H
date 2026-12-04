import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const mapElement = document.querySelector('#farmer-map');

if (mapElement instanceof HTMLElement) {
    const map = L.map(mapElement, {
        scrollWheelZoom: false,
    }).setView([-2.5, 118], 4);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19,
    }).addTo(map);

    const mapPoints = Array.isArray(window.adminMapPoints) ? window.adminMapPoints : [];
    const bounds = [];

    mapPoints.forEach((point) => {
        const latitude = Number(point.latitude);
        const longitude = Number(point.longitude);

        if (!Number.isFinite(latitude) || !Number.isFinite(longitude)) {
            return;
        }

        const color = point.active ? '#16a34a' : '#dc2626';
        const marker = L.circleMarker([latitude, longitude], {
            color,
            fillColor: color,
            fillOpacity: 0.9,
            radius: 8,
            weight: 2,
        });
        const popup = document.createElement('div');
        const name = document.createElement('strong');
        const village = document.createElement('div');
        const status = document.createElement('div');

        name.textContent = point.name;
        village.textContent = point.village ?? 'Desa belum diisi';
        status.textContent = point.active ? 'Akun aktif' : 'Akun diblokir';
        popup.append(name, village, status);
        marker.addTo(map).bindPopup(popup);
        bounds.push([latitude, longitude]);
    });

    if (bounds.length > 0) {
        map.fitBounds(bounds, {
            padding: [24, 24],
            maxZoom: 14,
        });
    }
}
