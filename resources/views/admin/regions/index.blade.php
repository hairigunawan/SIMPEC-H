<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sebaran Lahan | SIMPEC-H</title>
    @vite(['resources/css/app.css', 'resources/js/admin-map.js'])
</head>
<body class="admin-layout font-sidebar text-sm text-admin-ink">
<main id="map-panel" class="fixed inset-0 isolate bg-admin-page">
    <h1 class="sr-only">Sebaran Lahan</h1>
    <div id="land-map" class="isolate absolute inset-0 size-full bg-admin-page" aria-label="Peta lahan"
            data-lat="{{ $base?->lintang_pangkalan }}" data-lng="{{ $base?->bujur_pangkalan }}"
            data-borders="{{ asset('batas-pelaihari.geojson') }}"></div>
    <header class="absolute left-3 top-3 right-17 grid gap-2 sm:right-auto sm:w-[26rem]">
        <div class="flex items-center gap-2 rounded-full bg-white px-2 py-1 shadow-md">
            <a href="{{ route(request()->routeIs('supervisor.*') ? 'supervisor.dashboard' : 'admin.dashboard') }}" aria-label="Kembali ke dashboard" title="Kembali ke dashboard" class="grid size-10 shrink-0 place-items-center rounded-full hover:bg-admin-page">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 12H4m7-7-7 7 7 7"/></svg>
            </a>
            <input id="land-query" type="search" aria-label="Cari lahan atau pemilik" placeholder="Cari lahan atau pemilik" class="min-w-0 flex-1 py-2 text-base">
            <button id="open-list" class="rounded-full bg-admin-ink px-4 py-2 text-white" aria-haspopup="dialog">Daftar</button>
        </div>
        <div class="flex flex-wrap gap-2 text-xs font-medium">
            <select id="land-village" aria-label="Wilayah lahan" class="rounded-full bg-white px-3 py-2 shadow-md">
                <option value="">Semua wilayah</option>
                @foreach ($villages as $village)
                    <option>{{ $village }}</option>
                @endforeach
            </select>
            <button id="land-reset" class="rounded-full bg-white px-3 py-2 shadow-md">Atur ulang</button>
        </div>
        <div id="no-match" hidden class="w-fit rounded-xl bg-white px-4 py-2 shadow" role="status">Tidak ada titik lahan yang sesuai.</div>
    </header>
    <div class="absolute bottom-10 left-3 grid max-w-[min(24rem,calc(100%-5rem))] gap-2">
        <div class="rounded-xl bg-white p-3 shadow-md has-[#route-message:empty]:hidden">
            <div id="route-message" role="status"></div>
            <button id="clear-route" hidden class="mt-2 font-semibold underline">Hapus rute</button>
        </div>
        <details class="w-fit rounded-2xl bg-white text-xs shadow-md">
            <summary class="cursor-pointer px-4 py-3 font-medium">Legenda</summary>
            <div class="grid max-h-[35dvh] gap-3 overflow-auto px-4 pb-4">
                <div class="flex flex-wrap gap-4 text-xs">
            @foreach ($villages as $village)
                <span><i data-color="{{ $village }}" class="mr-1 inline-block size-2.5 rounded-full"></i>{{ $village }}</span>
            @endforeach
            <span>🚜 Pangkalan</span>
        </div>

                <div id="notices"></div>
                <p class="text-xs leading-5">Batas desa bersumber dari <a class="underline" href="https://geoservices.big.go.id/gis/rest/services/BAPANAS/Batas_Administrasi/MapServer/2">BIG</a>. Batas Kramat belum terverifikasi. Mode 3D memakai elevasi AWS dan bangunan OpenFreeMap jika tersedia. Rute OSRM mengikuti jalan untuk mobil dan belum tentu bisa dilalui alat panen.</p>
            </div>
        </details>
    </div>
    <div class="absolute right-3 top-3 flex flex-col items-end gap-2">
        <details id="map-layers" class="relative">
            <summary title="Lapisan peta" aria-label="Lapisan peta" class="grid size-11 cursor-pointer list-none place-items-center rounded-xl bg-white shadow-md">
                <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m12 3 10 5-10 5L2 8zM2 12l10 5 10-5M2 16l10 5 10-5"/></svg>
            </summary>
            <fieldset class="absolute top-0 right-13 z-10 grid w-44 gap-3 rounded-xl bg-white p-4 shadow-lg">
                <legend class="sr-only">Lapisan peta</legend>
                <label><input name="basemap" type="radio" value="satellite" checked> Satelit</label>
                <label><input name="basemap" type="radio" value="standard"> Standar</label>
                <label class="border-t border-admin-line pt-3"><input id="show-borders" type="checkbox" checked> Batas desa</label>
            </fieldset>
        </details>
        <button id="terrain-toggle" class="size-11 rounded-xl bg-white font-semibold shadow-md aria-pressed:bg-admin-ink aria-pressed:text-white" aria-pressed="false" title="Aktifkan medan dan bangunan 3D">3D</button>
        <button id="expand-map" aria-label="Layar penuh" title="Layar penuh" class="grid size-11 place-items-center rounded-xl bg-white shadow-md">
            <svg width="20" height="20" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none" aria-hidden="true"><path d="M3 9V3h6m6 0h6v6m0 6v6h-6m-6 0H3v-6"/></svg>
        </button>
    </div>
    <div id="map-status" hidden role="status" class="absolute bottom-24 left-3 max-w-[min(22rem,70vw)] rounded-xl bg-white px-4 py-3 text-xs shadow-lg"></div>
    <dialog id="land-list" aria-labelledby="list-title" class="m-auto max-h-[90dvh] w-[min(95vw,62rem)] rounded-2xl bg-admin-page p-4 text-admin-ink shadow-xl backdrop:bg-black/30">
        <div class="sticky top-0 z-10 mb-4 flex items-center justify-between bg-admin-page py-2">
            <h2 id="list-title" class="text-lg font-semibold">Sebaran Lahan</h2>
            <form method="dialog"><button class="rounded-full bg-white px-4 py-2 shadow-sm">Tutup</button></form>
        </div>
        <div class="grid min-w-0 gap-4">
    <section class="grid grid-cols-2 gap-3 xl:grid-cols-4">
        <x-admin.stat-card label="Total lahan" :value="$lands->count()" footer-note="Di luar arsip" />
        <x-admin.stat-card label="Total luas" :value="number_format($lands->sum('luas_hektar'), 2, ',', '.').' ha'" footer-note="Seluruh wilayah" />
        <x-admin.stat-card label="Pemilik lahan" :value="$lands->unique('petani_id')->count()" footer-note="Petani terdaftar" />
        <x-admin.stat-card label="Wilayah terlayani" :value="$groups->count()" footer-note="Dengan lahan terdaftar" />
    </section>
    <x-admin.data-table title="Rekapitulasi per wilayah" subtitle="Petani dihitung sekali di setiap wilayah tempat ia memiliki lahan.">
        <table class="w-full text-left">
            <thead class="bg-admin-page"><tr>@foreach (['Wilayah','Petani','Lahan','Luas'] as $column)<th class="px-5 py-3 font-medium">{{ $column }}</th>@endforeach</tr></thead>
            <tbody>
            @foreach ($villages as $village)
                @php($plots = $groups->get($village, collect()))
                <tr class="border-t border-admin-line">
                    <td class="px-5 py-3">{{ $village }}</td>
                    <td class="px-5">{{ $plots->unique('petani_id')->count() }}</td>
                    <td class="px-5">{{ $plots->count() }}</td>
                    <td class="whitespace-nowrap px-5">{{ number_format($plots->sum('luas_hektar'), 2, ',', '.') }} ha</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </x-admin.data-table>
    <x-admin.data-table title="Daftar lahan petani" subtitle="Pencarian dan filter pada peta juga berlaku untuk daftar ini.">
        <table class="w-full text-left">
            <thead class="bg-admin-page"><tr>@foreach (['Nama lahan','Pemilik','Wilayah','Luas','Lokasi'] as $column)<th class="px-5 py-3 font-medium">{{ $column }}</th>@endforeach</tr></thead>
            <tbody id="plot-list">
            @foreach ($lands as $land)
                <tr class="border-t border-admin-line" data-lat="{{ $land->lintang }}" data-lng="{{ $land->bujur }}" data-address="{{ $land->alamat_patokan }}">
                    <td class="px-5 py-3">{{ $land->nama_lahan }}</td>
                    <td class="px-5">{{ $land->petani->nama_lengkap }}</td>
                    <td class="px-5">{{ $land->desa }}</td>
                    <td class="whitespace-nowrap px-5">{{ number_format($land->luas_hektar, 2, ',', '.') }} ha</td>
                    <td class="px-5"><button class="whitespace-nowrap underline">Lihat peta</button></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="flex flex-wrap items-center gap-3 border-t border-admin-line p-4 text-xs">
            <span class="mr-auto" id="plot-count" role="status"></span>
            <button class="disabled:opacity-40" id="prev-page">Sebelumnya</button>
            <button class="disabled:opacity-40" id="next-page">Berikutnya</button>
        </div>
    </x-admin.data-table>
        </div>
    </dialog>
</main>
</body>
</html>
