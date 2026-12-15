<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UI Kit Material 3 Expressive — SIMPEC-H</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:opsz,wght@6..144,300..700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">
    <style>[x-cloak] { display: none !important; }</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-m3-bg font-m3 text-m3-on-surface antialiased">
    @php
        $navItems = [
            ['label' => 'Dashboard', 'icon' => 'dashboard', 'href' => '#tipografi', 'active' => true, 'badge' => 0],
            ['label' => 'Pemanenan', 'icon' => 'agriculture', 'href' => '#tombol', 'active' => false, 'badge' => 3],
            ['label' => 'Jadwal', 'icon' => 'calendar_month', 'href' => '#kalender', 'active' => false, 'badge' => 0],
            ['label' => 'Keuangan', 'icon' => 'payments', 'href' => '#tabel', 'active' => false, 'badge' => 0],
            ['label' => 'Alat', 'icon' => 'precision_manufacturing', 'href' => '#formulir', 'active' => false, 'badge' => 0],
            ['label' => 'Staf Alat', 'icon' => 'group', 'href' => '#status', 'active' => false, 'badge' => 0],
        ];

        $searchDemo = [
            ['type' => 'Petani', 'title' => 'Ahmad Fauzi', 'subtitle' => 'Desa Tungkaran · 42 karung', 'href' => '#tabel'],
            ['type' => 'Tagihan', 'title' => 'Siti Aminah — Rp1.330.000', 'subtitle' => 'Desa Panggung · Menunggu bayar', 'href' => '#tabel'],
            ['type' => 'Petani', 'title' => 'Hendra Wijaya', 'subtitle' => 'Desa Kramat · 55 karung', 'href' => '#tabel'],
        ];

        $notifDemo = [
            ['title' => 'Pengajuan panen baru dari Ahmad Fauzi (Desa Tungkaran)', 'time' => '10 menit lalu', 'href' => '#'],
            ['title' => 'Pembayaran Midtrans dari Hendra Wijaya telah lunas', 'time' => '1 jam lalu', 'href' => '#'],
        ];
    @endphp

    <div class="flex min-h-screen">
        <x-sidebar
            :items="$navItems"
            cta-label="Catat Karung"
            cta-dialog="catat-karung-demo"
        />

        <div class="flex min-h-screen min-w-0 flex-1 flex-col">
            <x-topbar
                user-name="Budi Santoso"
                user-role="Pengawas Lapangan"
                :search-results="$searchDemo"
                :notifications="$notifDemo"
                :unread-count="2"
            />

            <main class="min-w-0 flex-1 px-3 pb-4 min-[840px]:pr-4 min-[840px]:pl-0">
                <div class="min-h-full rounded-m3-card bg-m3-surface p-5 sm:p-8">
                    {{-- 1. Tipografi --}}
                    <section id="tipografi" class="border-b border-m3-outline-variant pb-8">
                        <p class="text-xs font-medium text-m3-on-surface-variant">Pratinjau Komponen SIMPEC-H (Local Only)</p>
                        <h1 class="mt-1 text-[32px] font-normal leading-tight tracking-tight text-m3-on-surface">
                            Selamat pagi, Budi
                        </h1>
                        <h2 class="mt-2 text-[28px] font-normal leading-tight tracking-tight text-m3-on-surface-variant">
                            UI Kit Material 3 Expressive
                        </h2>
                        <p class="mt-2 max-w-2xl text-sm text-m3-on-surface-variant">
                            Seluruh token warna, tipografi Google Sans Flex, dan ikon Material Symbols Rounded didefinisikan di <code class="rounded bg-m3-surface-secondary px-1.5 py-0.5 text-xs">resources/css/app.css</code> tanpa kode hex di Blade.
                        </p>
                    </section>

                    {{-- 2. Kartu Statistik --}}
                    <section class="border-b border-m3-outline-variant py-8">
                        <h3 class="mb-4 text-lg font-medium text-m3-on-surface">Kartu Statistik</h3>
                        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                            <x-stat-card
                                label="Belum Dibayar"
                                value="Rp2.800.000"
                                supporting="2 tagihan menunggu pelunasan"
                                icon="pending_actions"
                                :highlight="true"
                            />
                            <x-stat-card
                                label="Pendapatan Musim Ini"
                                value="Rp6.370.000"
                                supporting="Lunas pada tahun panen 2026"
                                icon="payments"
                            />
                            <x-stat-card
                                label="Total Karung"
                                value="182"
                                supporting="1 karung = 60 kg"
                                icon="inventory_2"
                            />
                            <x-stat-card
                                label="Kas Desa"
                                value="Rp4.368.000"
                                supporting="Bagian desa dari sewa lunas"
                                icon="account_balance"
                            />
                        </div>
                    </section>

                    {{-- 3. Tombol & Icon Button --}}
                    <section id="tombol" class="border-b border-m3-outline-variant py-8">
                        <h3 class="mb-4 text-lg font-medium text-m3-on-surface">Tombol & Icon Button</h3>
                        <div class="flex flex-wrap items-center gap-3">
                            <x-button variant="filled" icon="add">Filled Utama</x-button>
                            <x-button variant="tonal" icon="calendar_month">Tonal Kedua</x-button>
                            <x-button variant="outlined" icon="download">Outlined</x-button>
                            <x-button variant="text">Text Ringan</x-button>
                            <x-button variant="danger" icon="delete">Danger</x-button>
                            <x-button variant="filled" :loading="true">Menyimpan</x-button>
                            <x-button variant="tonal" :disabled="true">Nonaktif</x-button>
                        </div>

                        <div class="mt-5 flex flex-wrap items-center gap-3">
                            <x-icon-button icon="more_vert" label="Menu lainnya" variant="standard" />
                            <x-icon-button icon="edit" label="Ubah data" variant="tonal" />
                            <x-icon-button icon="check" label="Setujui" variant="filled" />
                            <x-icon-button icon="close" label="Batalkan" variant="outlined" />
                            <x-icon-button icon="delete" label="Nonaktif" :disabled="true" />
                        </div>
                    </section>

                    {{-- 4. Badge, Chip, Segmented Button, Tabs --}}
                    <section id="status" class="border-b border-m3-outline-variant py-8">
                        <h3 class="mb-4 text-lg font-medium text-m3-on-surface">Badge Status, Chip Filter, Segmented Button & Tabs</h3>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-badge status="paid" label="Lunas" />
                            <x-badge status="pending" label="Menunggu" />
                            <x-badge status="overdue" label="Terlambat" />
                            <x-badge status="rejected" label="Ditolak" />
                            <x-badge status="scheduled" label="Dijadwalkan" />
                            <x-badge status="neutral" label="Tanpa nomor HP" icon="phone_disabled" />
                        </div>

                        <div class="mt-5 flex flex-wrap items-center gap-2">
                            <x-chip label="Semua Desa" :active="true" />
                            <x-chip label="Tungkaran" :active="false" />
                            <x-chip label="Panggung" :active="false" />
                            <x-chip label="Kramat" :active="false" />
                            <x-chip label="Penjaratan" :active="false" />
                        </div>

                        <div class="mt-5">
                            <x-segmented-button
                                name="periode"
                                active="minggu"
                                :items="[
                                    ['value' => 'minggu', 'label' => 'Minggu'],
                                    ['value' => 'bulan', 'label' => 'Bulan'],
                                    ['value' => 'musim', 'label' => 'Musim'],
                                ]"
                            />
                        </div>

                        <div class="mt-6">
                            <x-tabs
                                active="menunggu"
                                :tabs="[
                                    ['id' => 'menunggu', 'label' => 'Menunggu', 'badge' => 2],
                                    ['id' => 'dijadwalkan', 'label' => 'Dijadwalkan', 'badge' => 1],
                                    ['id' => 'selesai', 'label' => 'Selesai'],
                                ]"
                            >
                                <div x-show="activeTab === 'menunggu'" class="rounded-2xl bg-m3-surface-secondary p-4 text-sm text-m3-on-surface-variant">
                                    Konten tab <strong>Menunggu</strong>: daftar pengajuan panen yang menunggu persetujuan pengawas.
                                </div>
                                <div x-show="activeTab === 'dijadwalkan'" x-cloak class="rounded-2xl bg-m3-surface-secondary p-4 text-sm text-m3-on-surface-variant">
                                    Konten tab <strong>Dijadwalkan</strong>: daftar jadwal panen unit combine harvester.
                                </div>
                                <div x-show="activeTab === 'selesai'" x-cloak class="rounded-2xl bg-m3-surface-secondary p-4 text-sm text-m3-on-surface-variant">
                                    Konten tab <strong>Selesai</strong>: riwayat panen dan tagihan yang sudah dicatat.
                                </div>
                            </x-tabs>
                        </div>
                    </section>

                    {{-- 5. Formulir, Dropdown, Kalender --}}
                    <section id="formulir" class="border-b border-m3-outline-variant py-8">
                        <h3 class="mb-4 text-lg font-medium text-m3-on-surface">Formulir, Select, Dropdown & Date Picker</h3>
                        <div class="grid gap-6 lg:grid-cols-2">
                            <div class="space-y-4">
                                <x-input name="farmer_name" label="Nama Petani" value="Ahmad Fauzi" leading-icon="person" required />
                                <x-input name="bag_count_err" label="Jumlah Karung" value="0" error="Jumlah karung minimal 1 karung." />
                                <x-input name="disabled_field" label="Tarif per Karung" value="Rp35.000" :disabled="true" hint="Otomatis dari tarif desa aktif" />
                                <x-select
                                    name="village"
                                    label="Desa Layanan"
                                    value="Tungkaran"
                                    :options="[
                                        ['value' => 'Tungkaran', 'label' => 'Desa Tungkaran', 'icon' => 'location_on'],
                                        ['value' => 'Panggung', 'label' => 'Desa Panggung', 'icon' => 'location_on'],
                                        ['value' => 'Kramat', 'label' => 'Desa Kramat', 'icon' => 'location_on'],
                                        ['value' => 'Penjaratan', 'label' => 'Desa Penjaratan', 'icon' => 'location_on'],
                                    ]"
                                />

                                <div class="flex flex-wrap items-center gap-3 pt-2">
                                    <x-dropdown align="left">
                                        <x-slot:trigger>
                                            <x-button variant="outlined" trailing-icon="arrow_drop_down">Buka Menu Dropdown</x-button>
                                        </x-slot:trigger>

                                        <button type="button" role="menuitem" class="m3-transition flex min-h-12 w-full items-center justify-between gap-3 px-4 text-left text-sm text-m3-on-surface hover:bg-m3-surface-hover cursor-pointer">
                                            <span class="flex items-center gap-3">
                                                <span class="material-symbols-rounded text-[18px] text-m3-on-surface-variant" aria-hidden="true">visibility</span>
                                                <span>Lihat Detail</span>
                                            </span>
                                            <span class="material-symbols-rounded text-[18px] text-m3-primary" aria-hidden="true">check</span>
                                        </button>
                                        <button type="button" role="menuitem" class="m3-transition flex min-h-12 w-full items-center gap-3 px-4 text-left text-sm text-m3-on-surface hover:bg-m3-surface-hover cursor-pointer">
                                            <span class="material-symbols-rounded text-[18px] text-m3-on-surface-variant" aria-hidden="true">edit</span>
                                            <span>Ubah Jadwal</span>
                                        </button>
                                        <div class="my-1 border-t border-m3-outline-variant"></div>
                                        <button type="button" role="menuitem" class="m3-transition flex min-h-12 w-full items-center gap-3 px-4 text-left text-sm text-m3-danger hover:bg-m3-danger-container/50 cursor-pointer">
                                            <span class="material-symbols-rounded text-[18px]" aria-hidden="true">cancel</span>
                                            <span>Tolak Pengajuan</span>
                                        </button>
                                    </x-dropdown>

                                    <x-button variant="tonal" @click="$dispatch('open-dialog', { name: 'catat-karung-demo' })">
                                        Buka Dialog Catat Karung
                                    </x-button>
                                    <x-button variant="outlined" @click="$dispatch('open-dialog', { name: 'konfirmasi-hapus-demo' })">
                                        Dialog Konfirmasi
                                    </x-button>
                                    <x-button variant="text" @click="$store.snackbar.show('Data karung berhasil disimpan ke tagihan.')">
                                        Tampilkan Snackbar
                                    </x-button>
                                </div>
                            </div>

                            <div id="kalender" class="flex justify-start lg:justify-end">
                                <x-date-picker
                                    name="scheduled_date"
                                    value="2026-12-15"
                                    :occupied-dates="['2026-12-13', '2026-12-15', '2026-12-18', '2026-12-22']"
                                />
                            </div>
                        </div>
                    </section>

                    {{-- 6. Tabel Gaya Gmail --}}
                    <section id="tabel" class="border-b border-m3-outline-variant py-8">
                        <x-data-table title="Tagihan Menunggu" subtitle="Contoh tabel bergaya daftar dengan header lengket, aksi hover/fokus/sentuh, dan menu titik tiga.">
                            <x-slot:toolbar>
                                <x-chip label="Semua" :active="true" />
                                <x-chip label="Terlambat" :active="false" />
                            </x-slot:toolbar>

                            <table class="hidden w-full text-left text-sm md:table">
                                <thead class="sticky top-0 z-10 border-b border-m3-outline-variant bg-m3-surface-secondary text-xs font-medium text-m3-on-surface-variant">
                                    <tr>
                                        <th scope="col" class="px-4 py-3">
                                            <button type="button" class="inline-flex items-center gap-1 font-medium hover:text-m3-on-surface cursor-pointer">
                                                <span>Petani</span>
                                                <span class="material-symbols-rounded text-[16px]" aria-hidden="true">arrow_downward</span>
                                            </button>
                                        </th>
                                        <th scope="col" class="px-4 py-3">Desa</th>
                                        <th scope="col" class="px-4 py-3 text-right">Karung</th>
                                        <th scope="col" class="px-4 py-3 text-right">Total</th>
                                        <th scope="col" class="px-4 py-3">Status</th>
                                        <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-m3-outline-variant">
                                    @foreach ([
                                        ['name' => 'Ahmad Fauzi', 'date' => '12 Des 2026', 'village' => 'Tungkaran', 'bags' => 42, 'total' => 'Rp1.470.000', 'status' => 'pending', 'label' => 'Menunggu'],
                                        ['name' => 'Siti Aminah', 'date' => '10 Des 2026', 'village' => 'Panggung', 'bags' => 38, 'total' => 'Rp1.330.000', 'status' => 'overdue', 'label' => 'Terlambat'],
                                        ['name' => 'Hendra Wijaya', 'date' => '11 Des 2026', 'village' => 'Kramat', 'bags' => 55, 'total' => 'Rp1.925.000', 'status' => 'paid', 'label' => 'Lunas'],
                                    ] as $row)
                                        <tr class="group m3-transition min-h-[52px] hover:bg-m3-surface-hover/60">
                                            <td class="px-4 py-3">
                                                <p class="font-medium text-m3-on-surface">{{ $row['name'] }}</p>
                                                <p class="text-xs text-m3-on-surface-variant">{{ $row['date'] }}</p>
                                            </td>
                                            <td class="px-4 py-3 text-m3-on-surface-variant">{{ $row['village'] }}</td>
                                            <td class="px-4 py-3 text-right tabular-nums text-m3-on-surface-variant">{{ $row['bags'] }}</td>
                                            <td class="px-4 py-3 text-right font-medium tabular-nums text-m3-on-surface">{{ $row['total'] }}</td>
                                            <td class="px-4 py-3"><x-badge :status="$row['status']" :label="$row['label']" /></td>
                                            <td class="px-4 py-3 text-right">
                                                <div class="inline-flex items-center gap-1 md:opacity-0 md:group-hover:opacity-100 md:group-focus-within:opacity-100 m3-transition">
                                                    <x-icon-button icon="check_circle" label="Tandai lunas" @click="$store.snackbar.show('Tagihan {{ $row['name'] }} ditandai lunas.')" />
                                                    <x-dropdown align="right">
                                                        <x-slot:trigger>
                                                            <x-icon-button icon="more_vert" label="Menu baris {{ $row['name'] }}" />
                                                        </x-slot:trigger>
                                                        <button type="button" role="menuitem" class="flex min-h-12 w-full items-center gap-3 px-4 text-left text-sm text-m3-on-surface hover:bg-m3-surface-hover cursor-pointer">
                                                            <span class="material-symbols-rounded text-[18px] text-m3-on-surface-variant" aria-hidden="true">receipt_long</span>
                                                            <span>Lihat Rincian</span>
                                                        </button>
                                                        <div class="my-1 border-t border-m3-outline-variant"></div>
                                                        <button type="button" role="menuitem" class="flex min-h-12 w-full items-center gap-3 px-4 text-left text-sm text-m3-danger hover:bg-m3-danger-container/50 cursor-pointer">
                                                            <span class="material-symbols-rounded text-[18px]" aria-hidden="true">delete</span>
                                                            <span>Hapus</span>
                                                        </button>
                                                    </x-dropdown>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            {{-- Mobile list (< 768px) --}}
                            <div class="divide-y divide-m3-outline-variant md:hidden">
                                @foreach ([
                                    ['name' => 'Ahmad Fauzi', 'village' => 'Tungkaran', 'bags' => 42, 'total' => 'Rp1.470.000', 'status' => 'pending', 'label' => 'Menunggu'],
                                    ['name' => 'Siti Aminah', 'village' => 'Panggung', 'bags' => 38, 'total' => 'Rp1.330.000', 'status' => 'overdue', 'label' => 'Terlambat'],
                                ] as $row)
                                    <div class="flex items-center justify-between gap-3 p-4">
                                        <div class="min-w-0">
                                            <p class="truncate font-medium text-m3-on-surface">{{ $row['name'] }}</p>
                                            <p class="mt-0.5 text-xs text-m3-on-surface-variant">{{ $row['village'] }} · {{ $row['bags'] }} karung</p>
                                            <div class="mt-2"><x-badge :status="$row['status']" :label="$row['label']" /></div>
                                        </div>
                                        <p class="shrink-0 text-sm font-medium tabular-nums text-m3-on-surface">{{ $row['total'] }}</p>
                                    </div>
                                @endforeach
                            </div>

                            <x-slot:pagination>
                                <span>Menampilkan 1–3 dari 3 data</span>
                                <div class="flex items-center gap-1">
                                    <x-icon-button icon="chevron_left" label="Halaman sebelumnya" :disabled="true" />
                                    <x-icon-button icon="chevron_right" label="Halaman berikutnya" :disabled="true" />
                                </div>
                            </x-slot:pagination>
                        </x-data-table>
                    </section>

                    {{-- 7. Loading Skeleton & Empty State --}}
                    <section class="pt-8">
                        <h3 class="mb-4 text-lg font-medium text-m3-on-surface">Loading Skeleton & Empty State</h3>
                        <div class="grid gap-4 lg:grid-cols-2">
                            <x-card title="Skeleton Loading">
                                <div class="space-y-3">
                                    <div class="flex items-center gap-3">
                                        <x-skeleton variant="circle" />
                                        <div class="flex-1 space-y-2">
                                            <x-skeleton class="w-1/2" />
                                            <x-skeleton class="w-1/3" />
                                        </div>
                                    </div>
                                    <x-skeleton variant="rect" />
                                </div>
                            </x-card>

                            <x-empty-state
                                icon="event_busy"
                                message="Belum ada jadwal panen yang tercatat untuk minggu ini."
                                action-label="Buat Jadwal"
                                action-href="#kalender"
                            />
                        </div>
                    </section>
                </div>
            </main>
        </div>
    </div>

    {{-- Mobile FAB --}}
    <x-fab label="Catat Karung" @click="$dispatch('open-dialog', { name: 'catat-karung-demo' })" />

    {{-- Dialog Catat Karung --}}
    <x-dialog name="catat-karung-demo" title="Catat Karung & Selesaikan" icon="inventory_2">
        <div x-data="{ bags: 42, price: 35000 }">
            <div class="rounded-2xl bg-m3-surface-secondary p-4">
                <p class="text-xs text-m3-on-surface-variant">Petani</p>
                <p class="mt-0.5 text-base font-medium text-m3-on-surface">Ahmad Fauzi — Desa Tungkaran</p>
            </div>

            <div class="mt-4">
                <label for="demo-bags" class="mb-1.5 block text-xs font-medium text-m3-on-surface-variant">Jumlah Karung (1 karung = 60 kg)</label>
                <input
                    id="demo-bags"
                    type="number"
                    min="1"
                    x-model.number="bags"
                    class="h-14 w-full rounded-m3-input border border-m3-outline px-4 text-sm text-m3-on-surface focus:border-2 focus:border-m3-primary focus:outline-none"
                />
            </div>

            <div class="mt-4 flex items-center justify-between rounded-2xl bg-m3-primary-container px-4 py-3 text-m3-on-primary-container">
                <span class="text-xs font-medium">Perkiraan Total (Rp35.000/karung)</span>
                <span class="text-lg font-medium tabular-nums" x-text="'Rp' + ((bags || 0) * price).toLocaleString('id-ID')"></span>
            </div>
        </div>

        <x-slot:actions>
            <x-button variant="text" @click="$dispatch('close-dialog', { name: 'catat-karung-demo' })">Batal</x-button>
            <x-button variant="filled" @click="$dispatch('close-dialog', { name: 'catat-karung-demo' }); $store.snackbar.show('Penyewaan selesai dan tagihan dibuat.')">Selesaikan Penyewaan</x-button>
        </x-slot:actions>
    </x-dialog>

    {{-- Dialog Konfirmasi --}}
    <x-dialog name="konfirmasi-hapus-demo" title="Tolak pengajuan ini?" icon="warning">
        <p>Pengajuan panen dari <strong>Siti Aminah</strong> akan ditandai sebagai ditolak dan tidak dapat dijadwalkan ulang secara otomatis.</p>
        <x-slot:actions>
            <x-button variant="text" @click="$dispatch('close-dialog', { name: 'konfirmasi-hapus-demo' })">Batal</x-button>
            <x-button variant="danger" @click="$dispatch('close-dialog', { name: 'konfirmasi-hapus-demo' }); $store.snackbar.show('Pengajuan panen ditolak.')">Tolak Pengajuan</x-button>
        </x-slot:actions>
    </x-dialog>

    <x-snackbar />
</body>
</html>
