@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
        <div>
            <h1 class="text-[26px] sm:text-[30px] font-semibold tracking-tight text-admin-ink">Data Penyewaan</h1>
            <p class="mt-1.5 text-sm text-admin-muted">Kelola data penyewaan alat combine harvester per musim panen. Tarif disimpan sebagai snapshot saat pencatatan.</p>
        </div>
        <div class="flex flex-col sm:flex-row items-center gap-3 sm:items-end">
            <button
                type="button"
                class="inline-flex min-h-10 items-center justify-center gap-2 rounded-admin-control bg-admin-ink px-4 text-xs font-semibold text-white transition hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue"
                @click="$dispatch('open-dialog', { name: 'rental-create' })"
            >
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                Catat penyewaan baru
            </button>
            <a
                href="{{ route('admin.reports.export', ['year' => $year, 'village' => $village, 'status' => $status]) }}"
                class="inline-flex min-h-10 items-center justify-center gap-2 rounded-admin-control border border-admin-line px-3 text-xs font-semibold text-admin-ink transition hover:bg-admin-page focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue"
            >
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M4 17v4h16v-4"/></svg>
                Ekspor CSV
            </a>
        </div>
    </div>

    <!-- Ringkasan -->
    <section class="mb-5 grid gap-4 sm:grid-cols-3 lg:grid-cols-5" aria-label="Ringkasan penyewaan">
        <x-admin.stat-card :label="'Total penyewaan'" :value="number_format((int) ($summary->rental_count ?? 0), 0, ',', '.')" accent="blue" comparison="" />
        <x-admin.stat-card :label="'Lunas'" :value="number_format((int) ($stats[App\Models\Rental::PAYMENT_PAID]->cnt ?? 0), 0, ',', '.')" :change="null" accent="green" comparison="" />
        <x-admin.stat-card :label="'Menunggu pembayaran'" :value="number_format((int) ($stats[App\Models\Rental::PAYMENT_UNPAID]->cnt ?? 0), 0, ',', '.')" accent="red" comparison="" />
        <x-admin.stat-card :label="'Total biaya'" :value="'Rp '.number_format((int) ($summary->total_income ?? 0), 0, ',', '.')" accent="cyan" comparison="" />
        <x-admin.stat-card :label="'Total karung'" :value="number_format((int) ($summary->total_bags ?? 0), 0, ',', '.')" accent="green" comparison="" />
    </section>

    <!-- Filter -->
    <form method="GET" action="{{ route('admin.rentals.index') }}" class="mb-5 flex flex-wrap items-end gap-3 justify-between rounded-xl border border-[#dfdfdf] bg-admin-surface p-4 sm:p-5">
        <div class="flex gap-3 ">
            <label class="grid gap-1.5 text-xs font-medium text-admin-muted">
                Cari petani atau desa
                <input type="search" name="search" value="{{ $search }}" placeholder="Nama petani / desa" class="min-h-10 w-48 rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
            </label>
            <label class="grid gap-1.5 text-xs font-medium text-admin-muted">
                Tahun panen
                <select name="year" class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                    @foreach ($yearOptions as $optionYear)
                        <option value="{{ $optionYear }}" @selected($year === $optionYear)>{{ $optionYear }}</option>
                    @endforeach
                </select>
            </label>
            <label class="grid gap-1.5 text-xs font-medium text-admin-muted">
                Desa
                <select name="village" class="min-h-10 min-w-48 rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                    <option value="">Semua desa</option>
                    @foreach ($villages as $villageOption)
                        <option value="{{ $villageOption }}" @selected($village === $villageOption)>{{ $villageOption }}</option>
                    @endforeach
                </select>
            </label>
            <label class="grid gap-1.5 text-xs font-medium text-admin-muted">
                Status pembayaran
                <select name="status" class="min-h-10 min-w-48 rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                    <option value="">Semua status</option>
                    @foreach ($paymentStatuses as $paymentStatus => $label)
                        <option value="{{ $paymentStatus }}" @selected($status === $paymentStatus)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-admin-control bg-admin-ink px-4 text-xs font-semibold text-white transition hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">Terapkan</button>
        @if ($search !== '' || $village !== '' || $status !== '' || $year !== now()->year)
            <a href="{{ route('admin.rentals.index') }}" class="inline-flex min-h-10 items-center justify-center rounded-admin-control border border-admin-line px-3 text-xs font-semibold text-admin-ink transition hover:bg-admin-page focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">Reset</a>
        @endif
    </form>

    <!-- Tabel data -->
    <x-admin.data-table title="Daftar penyewaan" subtitle="Kode SWH adalah identifikasi penyewaan. Klik Detail untuk melihat rincian lengkap.">
        <x-slot:actions>
            @if ($rentals->count() > 0)
                <span class="hidden sm:inline-flex items-center gap-1.5 rounded-admin-control border border-admin-line px-3 py-1.5 text-[10px] font-semibold text-admin-muted">
                    {{ $rentals->firstItem() }}–{{ $rentals->lastItem() }} dari {{ $rentals->total() }} data
                </span>
            @endif
        </x-slot:actions>

        <table class="w-full min-w-[1100px] text-center text-sm">
            <thead class="bg-admin-page text-[10px] uppercase tracking-[0.1em] text-admin-muted">
                <tr>
                    <th scope="col" class="px-5 py-3 font-semibold">Kode</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Petani</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Tanggal panen</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Pembayaran</th>
                    <th scope="col" class="px-5 py-3 text-center font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-admin-line">
                @forelse ($rentals as $rental)
                    <tr class="transition hover:bg-slate-50/70">
                        <td class="whitespace-nowrap text-md px-5 py-3.5 font-semibold text-admin-ink">SWH-{{ str_pad((string) $rental->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-5 py-3.5">
                            <p class="font-medium text-admin-ink">{{ $rental->farmer->nama_lengkap }}</p>
                            <p class="mt-0.5 text-xs text-admin-muted">{{ $rental->farmer->no_hp ?? '—' }} · {{ $rental->village }}</p>
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-admin-muted">{{ $rental->harvest_date->locale('id')->translatedFormat('j M Y') }}</td>
                        <td class="px-5 py-3.5">
                            <x-admin.status-badge :status="$rental->payment_status" />
                            @if ($rental->payment_status === \App\Models\Rental::PAYMENT_PAID)
                                <p class="mt-1 text-[10px] text-admin-muted">{{ $rental->paymentVerifier?->nama_lengkap ?? '—' }} · {{ $rental->paid_at?->format('d/m/Y H:i') ?? '—' }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <x-admin.rental-detail :rental="$rental" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-5 py-12 text-center text-sm text-admin-muted">Tidak ada data penyewaan untuk filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-admin.data-table>

    <div class="mt-5">{{ $rentals->links() }}</div>

    <!-- Popup: Catat penyewaan baru -->
    <x-dialog name="rental-create" title="Catat penyewaan baru" maxWidth="sm:max-w-[640px]">
        <form method="POST" action="{{ route('admin.rentals.store') }}" class="space-y-5">
            @csrf
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-medium text-admin-muted mb-1.5">Petani <span class="text-admin-red" aria-hidden="true">*</span></label>
                    <select name="farmer_id" required class="min-h-10 w-full rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                        <option value="">Pilih petani</option>
                        @foreach ($farmers as $farmer)
                            <option value="{{ $farmer->id }}" @selected(old('farmer_id') == $farmer->id)>{{ $farmer->nama_lengkap }} — {{ $farmer->desa }}</option>
                        @endforeach
                    </select>
                    @error('farmer_id')<p class="mt-1 flex items-center gap-1 px-3 text-[10px] text-admin-red" role="alert"><span class="material-symbols-rounded text-[12px]" aria-hidden="true">error</span>{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-admin-muted mb-1.5">Pengawas <span class="text-admin-red" aria-hidden="true">*</span></label>
                    <select name="supervisor_id" required class="min-h-10 w-full rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                        <option value="">Pilih pengawas</option>
                        @foreach ($supervisors as $supervisor)
                            <option value="{{ $supervisor->id }}" @selected(old('supervisor_id') == $supervisor->id)>{{ $supervisor->nama_lengkap }}</option>
                        @endforeach
                    </select>
                    @error('supervisor_id')<p class="mt-1 flex items-center gap-1 px-3 text-[10px] text-admin-red" role="alert"><span class="material-symbols-rounded text-[12px]" aria-hidden="true">error</span>{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-admin-muted mb-1.5">Operator <span class="text-admin-red" aria-hidden="true">*</span></label>
                    <select name="operator_id" required class="min-h-10 w-full rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                        <option value="">Pilih operator</option>
                        @foreach ($operators as $operator)
                            <option value="{{ $operator->id }}" @selected(old('operator_id') == $operator->id)>{{ $operator->nama_lengkap }}</option>
                        @endforeach
                    </select>
                    @error('operator_id')<p class="mt-1 flex items-center gap-1 px-3 text-[10px] text-admin-red" role="alert"><span class="material-symbols-rounded text-[12px]" aria-hidden="true">error</span>{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-admin-muted mb-1.5">Pembantu operator <span class="text-admin-red" aria-hidden="true">*</span></label>
                    <select name="helper_id" required class="min-h-10 w-full rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                        <option value="">Pilih pembantu operator</option>
                        @foreach ($helpers as $helper)
                            <option value="{{ $helper->id }}" @selected(old('helper_id') == $helper->id)>{{ $helper->nama_lengkap }}</option>
                        @endforeach
                    </select>
                    @error('helper_id')<p class="mt-1 flex items-center gap-1 px-3 text-[10px] text-admin-red" role="alert"><span class="material-symbols-rounded text-[12px]" aria-hidden="true">error</span>{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-admin-muted mb-1.5">Alat <span class="text-admin-red" aria-hidden="true">*</span></label>
                    <select name="machine_id" required class="min-h-10 w-full rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                        <option value="">Pilih alat tersedia</option>
                        @foreach ($machines as $machine)
                            <option value="{{ $machine->id }}" @selected(old('machine_id') == $machine->id)>{{ $machine->unit_code }} — {{ $machine->name }}</option>
                        @endforeach
                    </select>
                    @error('machine_id')<p class="mt-1 flex items-center gap-1 px-3 text-[10px] text-admin-red" role="alert"><span class="material-symbols-rounded text-[12px]" aria-hidden="true">error</span>{{ $message }}</p>@enderror
                </div>

                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-medium text-admin-muted mb-1.5">Tanggal panen <span class="text-admin-red" aria-hidden="true">*</span></label>
                    <input type="date" name="harvest_date" value="{{ old('harvest_date', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required class="min-h-10 w-full rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                    @error('harvest_date')<p class="mt-1 flex items-center gap-1 px-3 text-[10px] text-admin-red" role="alert"><span class="material-symbols-rounded text-[12px]" aria-hidden="true">error</span>{{ $message }}</p>@enderror
                </div>

                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-medium text-admin-muted mb-1.5">Hasil panen (kg)</label>
                    <input type="number" name="harvest_kg" value="{{ old('harvest_kg') }}" min="0.01" step="0.01" class="min-h-10 w-full rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                    @error('harvest_kg')<p class="mt-1 flex items-center gap-1 px-3 text-[10px] text-admin-red" role="alert"><span class="material-symbols-rounded text-[12px]" aria-hidden="true">error</span>{{ $message }}</p>@enderror
                </div>

                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-medium text-admin-muted mb-1.5">Jumlah karung</label>
                    <input type="number" name="bag_count" value="{{ old('bag_count') }}" min="1" step="1" class="min-h-10 w-full rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                    @error('bag_count')<p class="mt-1 flex items-center gap-1 px-3 text-[10px] text-admin-red" role="alert"><span class="material-symbols-rounded text-[12px]" aria-hidden="true">error</span>{{ $message }}</p>@enderror
                </div>

                <div class="lg:col-span-4">
                    <label class="block text-[11px] font-medium text-admin-muted mb-1.5">Catatan</label>
                    <textarea name="notes" rows="3" maxlength="5000" class="min-h-[80px] w-full rounded-admin-control border border-admin-line bg-white px-3 py-2.5 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">{{ old('notes') }}</textarea>
                    @error('notes')<p class="mt-1 flex items-center gap-1 px-3 text-[10px] text-admin-red" role="alert"><span class="material-symbols-rounded text-[12px]" aria-hidden="true">error</span>{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="mt-6 flex items-center justify-end gap-2">
                <button type="button" class="inline-flex min-h-10 items-center justify-center rounded-admin-control border border-admin-line px-4 text-xs font-semibold text-admin-ink transition hover:bg-admin-page" @click="$dispatch('close-dialog', { name: 'rental-create' })">Batal</button>
                <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-admin-control bg-admin-ink px-4 text-xs font-semibold text-white transition hover:bg-neutral-800">Simpan penyewaan</button>
            </div>
        </form>
    </x-dialog>

@endsection
