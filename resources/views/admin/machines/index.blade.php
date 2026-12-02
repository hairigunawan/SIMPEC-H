@extends('layouts.admin')

@section('title', 'Data Alat — SIMPEC-H')
@section('eyebrow', 'Inventaris')
@section('heading', 'Manajemen alat')
@section('description', 'Catat alat Combine Harvester dan ubah status ketersediaannya. Alat yang sedang dipakai dalam data penyewaan tetap dipertahankan sebagai riwayat.')

@section('content')
    <section class="mb-7 rounded-3xl border border-line bg-white p-6 shadow-sm sm:p-8" aria-labelledby="new-machine-heading">
        <h2 id="new-machine-heading" class="text-lg font-semibold text-ink">Tambah alat</h2>
        <form method="POST" action="{{ route('admin.machines.store') }}" class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-5">
            @csrf
            <label class="grid gap-2 text-sm font-medium text-ink">
                Kode aset
                <input name="asset_code" value="{{ old('asset_code') }}" required maxlength="64" class="min-h-11 rounded-xl border border-line px-4 font-normal">
                @error('asset_code')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2 text-sm font-medium text-ink">
                Nama alat
                <input name="name" value="{{ old('name') }}" required maxlength="255" class="min-h-11 rounded-xl border border-line px-4 font-normal">
                @error('name')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2 text-sm font-medium text-ink">
                Model
                <input name="model" value="{{ old('model') }}" maxlength="255" class="min-h-11 rounded-xl border border-line px-4 font-normal">
                @error('model')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2 text-sm font-medium text-ink">
                Status
                <select name="status" required class="min-h-11 rounded-xl border border-line bg-white px-4 font-normal">
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', \App\Models\Machine::STATUS_AVAILABLE) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
            <div class="flex items-end">
                <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center rounded-full bg-forest px-5 text-sm font-semibold text-white hover:bg-forest/90">Tambah alat</button>
            </div>
            <label class="grid gap-2 text-sm font-medium text-ink md:col-span-2 xl:col-span-5">
                Catatan
                <textarea name="notes" rows="2" maxlength="5000" class="rounded-xl border border-line px-4 py-3 font-normal">{{ old('notes') }}</textarea>
                @error('notes')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
        </form>
    </section>

    <section class="grid gap-4">
        @forelse ($machines as $machine)
            <form method="POST" action="{{ route('admin.machines.update', $machine) }}" class="grid gap-4 rounded-3xl border border-line bg-white p-5 shadow-sm md:grid-cols-2 xl:grid-cols-5">
                @csrf
                @method('PUT')
                <label class="grid gap-2 text-sm font-medium text-ink">
                    Kode aset
                    <input name="asset_code" value="{{ $machine->asset_code }}" required maxlength="64" class="min-h-11 rounded-xl border border-line px-4 font-normal">
                </label>
                <label class="grid gap-2 text-sm font-medium text-ink">
                    Nama alat
                    <input name="name" value="{{ $machine->name }}" required maxlength="255" class="min-h-11 rounded-xl border border-line px-4 font-normal">
                </label>
                <label class="grid gap-2 text-sm font-medium text-ink">
                    Model
                    <input name="model" value="{{ $machine->model }}" maxlength="255" class="min-h-11 rounded-xl border border-line px-4 font-normal">
                </label>
                <label class="grid gap-2 text-sm font-medium text-ink">
                    Status
                    <select name="status" required class="min-h-11 rounded-xl border border-line bg-white px-4 font-normal">
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected($machine->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <div class="flex items-end">
                    <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center rounded-full border border-line px-5 text-sm font-semibold text-ink hover:bg-paper">Simpan</button>
                </div>
                <label class="grid gap-2 text-sm font-medium text-ink md:col-span-2 xl:col-span-5">
                    Catatan
                    <textarea name="notes" rows="2" maxlength="5000" class="rounded-xl border border-line px-4 py-3 font-normal">{{ $machine->notes }}</textarea>
                </label>
            </form>
        @empty
            <p class="rounded-3xl border border-line bg-white p-8 text-center text-sm text-muted">Belum ada alat yang terdaftar.</p>
        @endforelse
    </section>
    <div class="mt-5">{{ $machines->links() }}</div>
@endsection
