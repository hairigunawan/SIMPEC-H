@extends('layouts.admin')

@section('content')
    <section class="mb-5 overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface" aria-labelledby="new-machine-heading">
        <header class="flex flex-wrap items-center justify-between gap-3 border-b border-admin-line bg-white px-5 py-5 sm:px-6">
            <div class="flex items-start gap-3">
                <span class="grid size-10 shrink-0 place-items-center rounded-admin-control bg-admin-blue/25 text-admin-ink">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 16h18M5 16l1-7h8l2 7m-9-7V6h5v3m4 0 2-3h2l2 3"/><circle cx="8" cy="19" r="1.5"/><circle cx="17" cy="19" r="1.5"/></svg>
                </span>
                <div>
                    <h2 id="new-machine-heading" class="text-sm font-semibold text-admin-ink">Tambah alat</h2>
                    <p class="mt-1 text-xs leading-5 text-admin-muted">Daftarkan Combine Harvester ke inventaris, tentukan status awal, dan catat koordinat pool bila tersedia.</p>
                </div>
            </div>
            <button type="submit" form="create-machine-form" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-admin-control bg-admin-blue px-4 text-sm font-medium text-white transition hover:bg-admin-blue/80 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5 9.5 17 19 7.5"/></svg>
                Simpan alat
            </button>
        </header>
        <form id="create-machine-form" method="POST" action="{{ route('admin.machines.store') }}" class="grid gap-4 p-5 sm:grid-cols-2 xl:grid-cols-4 sm:p-6">
            @csrf
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                ID/Kode unit
                <input name="kode_unit" value="{{ old('kode_unit') }}" required maxlength="64" placeholder="Contoh: CH-001" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                @error('kode_unit')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Nama alat
                <input name="nama" value="{{ old('nama') }}" required maxlength="255" placeholder="Combine Harvester" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                @error('nama')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Model/Tipe
                <input name="model" value="{{ old('model') }}" maxlength="255" placeholder="Contoh: Kubota DC-70" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                @error('model')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Status
                <select name="status" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', \App\Models\Machine::STATUS_AVAILABLE) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Nomor seri mesin
                <input name="nomor_seri_mesin" value="{{ old('nomor_seri_mesin') }}" maxlength="255" placeholder="Masukkan nomor seri mesin" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                @error('nomor_seri_mesin')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Nomor rangka
                <input name="nomor_seri_rangka" value="{{ old('nomor_seri_rangka') }}" maxlength="255" placeholder="Masukkan nomor rangka" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                @error('nomor_seri_rangka')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Tahun pengadaan
                <input type="number" name="tahun_perolehan" value="{{ old('tahun_perolehan') }}" min="1900" max="{{ now()->year }}" inputmode="numeric" placeholder="Contoh: {{ now()->year }}" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                @error('tahun_perolehan')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Sumber pengadaan
                <input name="sumber_perolehan" value="{{ old('sumber_perolehan') }}" maxlength="255" placeholder="Contoh: APBDes / Hibah" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                @error('sumber_perolehan')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Latitude pool <span class="font-normal text-admin-muted">(opsional)</span>
                <input type="number" step="any" min="-90" max="90" name="lintang_pangkalan" value="{{ old('lintang_pangkalan') }}" placeholder="-3.76595003" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                @error('lintang_pangkalan')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Longitude pool <span class="font-normal text-admin-muted">(opsional)</span>
                <input type="number" step="any" min="-180" max="180" name="bujur_pangkalan" value="{{ old('bujur_pangkalan') }}" placeholder="114.6955115" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                @error('bujur_pangkalan')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2 text-sm font-medium text-admin-ink sm:col-span-2 xl:col-span-4">
                Catatan
                <textarea name="catatan" rows="2" maxlength="5000" placeholder="Tambahkan catatan kondisi atau informasi alat (opsional)" class="min-h-20 resize-y rounded-admin-control border border-admin-line bg-white px-3.5 py-3 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">{{ old('catatan') }}</textarea>
                @error('catatan')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
            </label>
        </form>
    </section>

    <section class="grid gap-4" aria-label="Daftar inventaris alat">
        <header class="flex flex-wrap items-end justify-between gap-2 px-1">
            <div>
                <h2 class="text-sm font-semibold text-admin-ink">Inventaris alat</h2>
                <p class="mt-1 text-xs text-admin-muted">Perbarui informasi atau status untuk setiap aset.</p>
            </div>
            <span class="rounded-full bg-admin-blue/25 px-2.5 py-1 text-[11px] font-medium text-admin-ink">{{ number_format($machines->total(), 0, ',', '.') }} aset</span>
        </header>
        @forelse ($machines as $machine)
            <form method="POST" action="{{ route('admin.machines.update', $machine) }}" class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface transition hover:border-slate-300">
                @csrf
                @method('PUT')
                <header class="flex flex-wrap items-center justify-between gap-3 border-b border-admin-line bg-white px-5 py-4">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-admin-control bg-admin-blue/25 text-admin-ink">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 16h18M5 16l1-7h8l2 7m-9-7V6h5v3"/><circle cx="8" cy="19" r="1.5"/><circle cx="17" cy="19" r="1.5"/></svg>
                        </span>
                        <div class="min-w-0">
                            <h3 class="truncate text-sm font-semibold text-admin-ink">{{ $machine->nama }}</h3>
                            <p class="mt-0.5 truncate text-xs text-admin-muted">{{ $machine->kode_unit }}{{ $machine->model ? ' · '.$machine->model : '' }}</p>
                        </div>
                    </div>
                    <button type="submit" class="inline-flex min-h-9 items-center justify-center gap-1.5 rounded-admin-control px-3 text-xs font-medium text-admin-ink transition hover:bg-admin-blue/20 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5 9.5 17 19 7.5"/></svg>
                        Simpan perubahan
                    </button>
                </header>
                <div class="grid gap-x-5 gap-y-4 p-5 sm:grid-cols-2 xl:grid-cols-4">
                    <label class="grid gap-2 text-sm font-medium text-admin-ink">
                        ID/Kode unit
                        <input name="kode_unit" value="{{ $machine->kode_unit }}" required maxlength="64" class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm font-normal text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                    </label>
                    <label class="grid gap-2 text-sm font-medium text-admin-ink">
                        Nama alat
                        <input name="nama" value="{{ $machine->nama }}" required maxlength="255" class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm font-normal text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                    </label>
                    <label class="grid gap-2 text-sm font-medium text-admin-ink">
                        Model/Tipe
                        <input name="model" value="{{ $machine->model }}" maxlength="255" class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm font-normal text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                    </label>
                    <label class="grid gap-2 text-sm font-medium text-admin-ink">
                        Status
                        <select name="status" required class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm font-normal text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                            @foreach ($statuses as $value => $label)
                                <option value="{{ $value }}" @selected($machine->status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="grid gap-2 text-sm font-medium text-admin-ink">
                        Nomor seri mesin
                        <input name="nomor_seri_mesin" value="{{ $machine->nomor_seri_mesin }}" maxlength="255" class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm font-normal text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                    </label>
                    <label class="grid gap-2 text-sm font-medium text-admin-ink">
                        Nomor rangka
                        <input name="nomor_seri_rangka" value="{{ $machine->nomor_seri_rangka }}" maxlength="255" class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm font-normal text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                    </label>
                    <label class="grid gap-2 text-sm font-medium text-admin-ink">
                        Tahun pengadaan
                        <input type="number" name="tahun_perolehan" value="{{ $machine->tahun_perolehan }}" min="1900" max="{{ now()->year }}" class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm font-normal text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                    </label>
                    <label class="grid gap-2 text-sm font-medium text-admin-ink">
                        Sumber pengadaan
                        <input name="sumber_perolehan" value="{{ $machine->sumber_perolehan }}" maxlength="255" class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm font-normal text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                    </label>
                    <label class="grid gap-2 text-sm font-medium text-admin-ink">
                        Latitude pool <span class="font-normal text-admin-muted">(opsional)</span>
                        <input type="number" step="any" min="-90" max="90" name="lintang_pangkalan" value="{{ $machine->lintang_pangkalan }}" class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm font-normal text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                    </label>
                    <label class="grid gap-2 text-sm font-medium text-admin-ink">
                        Longitude pool <span class="font-normal text-admin-muted">(opsional)</span>
                        <input type="number" step="any" min="-180" max="180" name="bujur_pangkalan" value="{{ $machine->bujur_pangkalan }}" class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm font-normal text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                    </label>
                    <label class="grid gap-2 text-sm font-medium text-admin-ink sm:col-span-2 xl:col-span-4">
                        Catatan
                        <textarea name="catatan" rows="2" maxlength="5000" class="min-h-16 resize-y rounded-admin-control border border-admin-line bg-white px-3 py-2.5 text-sm font-normal text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">{{ $machine->catatan }}</textarea>
                    </label>
                </div>
            </form>
        @empty
            <p class="rounded-admin-card border border-admin-line bg-admin-surface px-6 py-14 text-center text-sm text-admin-muted">Belum ada alat yang terdaftar.</p>
        @endforelse
    </section>
    @if ($machines->hasPages())
        <div class="mt-5">{{ $machines->links() }}</div>
    @endif
@endsection
