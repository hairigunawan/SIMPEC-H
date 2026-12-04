@extends('layouts.admin')

@section('title', 'Catat Penyewaan — SIMPEC-H')
@section('eyebrow', 'Hasil panen dan biaya')
@section('heading', 'Catat penyewaan')
@section('description', 'Tarif diambil otomatis dari tarif desa yang berlaku pada tanggal panen. Jumlah biaya disimpan sebagai snapshot dan penyewaan baru menunggu verifikasi pengawas.')

@section('content')
    <form method="POST" action="{{ route('admin.rentals.store') }}" class="grid gap-6 rounded-3xl border border-line bg-white p-6 shadow-sm sm:p-8">
        @csrf
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            <label class="grid gap-2 text-sm font-medium text-ink">
                Petani
                <select name="farmer_id" required class="min-h-11 rounded-xl border border-line bg-white px-4 font-normal">
                    <option value="">Pilih petani</option>
                    @foreach ($farmers as $farmer)
                        <option value="{{ $farmer->id }}" @selected((string) old('farmer_id') === (string) $farmer->id)>{{ $farmer->nama_lengkap }} — {{ $farmer->desa }}</option>
                    @endforeach
                </select>
                @error('farmer_id')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Pengawas
                <select name="supervisor_id" required class="min-h-11 rounded-xl border border-line bg-white px-4 font-normal">
                    <option value="">Pilih pengawas</option>
                    @foreach ($supervisors as $supervisor)
                        <option value="{{ $supervisor->id }}" @selected((string) old('supervisor_id') === (string) $supervisor->id)>{{ $supervisor->nama_lengkap }}</option>
                    @endforeach
                </select>
                @error('supervisor_id')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Operator
                <select name="operator_id" required class="min-h-11 rounded-xl border border-line bg-white px-4 font-normal">
                    <option value="">Pilih operator</option>
                    @foreach ($operators as $operator)
                        <option value="{{ $operator->id }}" @selected((string) old('operator_id') === (string) $operator->id)>{{ $operator->nama_lengkap }}</option>
                    @endforeach
                </select>
                @error('operator_id')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Pembantu operator
                <select name="helper_id" required class="min-h-11 rounded-xl border border-line bg-white px-4 font-normal">
                    <option value="">Pilih pembantu operator</option>
                    @foreach ($helpers as $helper)
                        <option value="{{ $helper->id }}" @selected((string) old('helper_id') === (string) $helper->id)>{{ $helper->nama_lengkap }}</option>
                    @endforeach
                </select>
                @error('helper_id')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Alat
                <select name="machine_id" required class="min-h-11 rounded-xl border border-line bg-white px-4 font-normal">
                    <option value="">Pilih alat tersedia</option>
                    @foreach ($machines as $machine)
                        <option value="{{ $machine->id }}" @selected((string) old('machine_id') === (string) $machine->id)>{{ $machine->asset_code }} — {{ $machine->name }}</option>
                    @endforeach
                </select>
                @error('machine_id')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Tanggal panen
                <input type="date" name="harvest_date" value="{{ old('harvest_date', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required class="min-h-11 rounded-xl border border-line px-4 font-normal">
                @error('harvest_date')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Hasil panen (kg)
                <input type="number" name="harvest_kg" value="{{ old('harvest_kg') }}" min="0.01" max="1000000" step="0.01" required class="min-h-11 rounded-xl border border-line px-4 font-normal">
                @error('harvest_kg')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Jumlah karung
                <input type="number" name="bag_count" value="{{ old('bag_count') }}" min="1" max="100000" step="1" required class="min-h-11 rounded-xl border border-line px-4 font-normal">
                @error('bag_count')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink md:col-span-2 xl:col-span-3">
                Catatan
                <textarea name="notes" rows="3" maxlength="5000" class="rounded-xl border border-line px-4 py-3 font-normal">{{ old('notes') }}</textarea>
                @error('notes')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
        </div>
        <div class="flex flex-wrap gap-3 border-t border-line pt-5">
            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-full bg-forest px-5 text-sm font-semibold text-white hover:bg-forest/90">Simpan penyewaan</button>
            <a href="{{ route('admin.rentals.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-full border border-line px-5 text-sm font-semibold text-body hover:bg-paper">Batal</a>
        </div>
    </form>
@endsection
