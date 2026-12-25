@extends('layouts.admin')

@section('title', 'Catat Penyewaan — SIMPEC-H')
@section('eyebrow', 'Jumlah karung dan biaya')
@section('heading', 'Catat penyewaan')
@section('description', 'Tarif diambil otomatis dari tarif desa yang berlaku pada tanggal panen. Jumlah biaya disimpan sebagai snapshot dan penyewaan baru menunggu verifikasi pengawas.')

@section('content')
    @php
        $fieldClass = 'min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10';
    @endphp
    <form method="POST" action="{{ route('admin.rentals.store') }}" class="grid gap-6 rounded-admin-card border border-admin-line bg-admin-surface p-5 shadow-admin-card sm:p-6">
        @csrf
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Petani
                <select name="petani_id" required class="{{ $fieldClass }}">
                    <option value="">Pilih petani</option>
                    @foreach ($farmers as $farmer)
                        <option value="{{ $farmer->id }}" @selected((string) old('petani_id') === (string) $farmer->id)>{{ $farmer->nama_lengkap }} — {{ $farmer->desa }}</option>
                    @endforeach
                </select>
                @error('petani_id')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Pengawas
                <select name="pengawas_id" required class="{{ $fieldClass }}">
                    <option value="">Pilih pengawas</option>
                    @foreach ($supervisors as $supervisor)
                        <option value="{{ $supervisor->id }}" @selected((string) old('pengawas_id') === (string) $supervisor->id)>{{ $supervisor->nama_lengkap }}</option>
                    @endforeach
                </select>
                @error('pengawas_id')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Operator
                <select name="operator_id" required class="{{ $fieldClass }}">
                    <option value="">Pilih operator</option>
                    @foreach ($operators as $operator)
                        <option value="{{ $operator->id }}" @selected((string) old('operator_id') === (string) $operator->id)>{{ $operator->nama_lengkap }}</option>
                    @endforeach
                </select>
                @error('operator_id')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Pembantu operator
                <select name="pembantu_id" required class="{{ $fieldClass }}">
                    <option value="">Pilih pembantu operator</option>
                    @foreach ($helpers as $helper)
                        <option value="{{ $helper->id }}" @selected((string) old('pembantu_id') === (string) $helper->id)>{{ $helper->nama_lengkap }}</option>
                    @endforeach
                </select>
                @error('pembantu_id')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Alat
                <select name="alat_id" required class="{{ $fieldClass }}">
                    <option value="">Pilih alat tersedia</option>
                    @foreach ($machines as $machine)
                        <option value="{{ $machine->id }}" @selected((string) old('alat_id') === (string) $machine->id)>{{ $machine->kode_unit }} — {{ $machine->nama }}</option>
                    @endforeach
                </select>
                @error('alat_id')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Tanggal panen
                <input type="date" name="tanggal_panen" value="{{ old('tanggal_panen', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required class="{{ $fieldClass }}">
                @error('tanggal_panen')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Jumlah karung
                <input type="number" name="jumlah_karung" value="{{ old('jumlah_karung') }}" min="1" max="100000" step="1" required class="{{ $fieldClass }}">
                @error('jumlah_karung')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium text-admin-ink md:col-span-2 xl:col-span-3">
                Catatan
                <textarea name="catatan" rows="3" maxlength="5000" class="{{ $fieldClass }} py-2.5">{{ old('catatan') }}</textarea>
                @error('catatan')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
        </div>
        <div class="flex flex-wrap gap-3 border-t border-admin-line pt-5">
            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-admin-control bg-admin-ink px-5 text-sm font-semibold text-white transition hover:bg-neutral-800">Simpan penyewaan</button>
            <a href="{{ route('admin.rentals.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-admin-control border border-admin-line px-5 text-sm font-semibold text-admin-ink transition hover:bg-admin-page">Batal</a>
        </div>
    </form>
@endsection
