@extends('layouts.admin')

@section('title', ($isEditing ? 'Ubah' : 'Tambah').' Akun — SIMPEC-H')
@section('eyebrow', 'Akun dan hak akses')
@section('heading', $isEditing ? 'Ubah akun' : 'Tambah akun')
@section('description', 'Isi data akun sesuai perannya. Koordinat bersifat opsional dan hanya digunakan untuk menampilkan petani di peta admin.')

@section('content')
    <form method="POST" action="{{ $isEditing ? route('admin.accounts.update', $account) : route('admin.accounts.store') }}" class="grid gap-6 rounded-3xl border border-line bg-white p-6 shadow-sm sm:p-8">
        @csrf
        @if ($isEditing)
            @method('PUT')
        @endif

        <div class="grid gap-5 md:grid-cols-2">
            <label class="grid gap-2 text-sm font-medium text-ink">
                Nama lengkap
                <input name="nama_lengkap" value="{{ old('nama_lengkap', $account->nama_lengkap) }}" required maxlength="255" class="min-h-11 rounded-xl border border-line px-4 font-normal focus:border-forest focus:outline-none focus:ring-1 focus:ring-forest">
                @error('nama_lengkap')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Peran
                <select name="role" required class="min-h-11 rounded-xl border border-line bg-white px-4 font-normal focus:border-forest focus:outline-none focus:ring-1 focus:ring-forest">
                    @foreach ($roles as $value => $label)
                        <option value="{{ $value }}" @selected(old('role', $account->role) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('role')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Email <span class="font-normal text-muted">(wajib untuk staf)</span>
                <input type="email" name="email" value="{{ old('email', $account->email) }}" maxlength="254" autocomplete="email" class="min-h-11 rounded-xl border border-line px-4 font-normal focus:border-forest focus:outline-none focus:ring-1 focus:ring-forest">
                @error('email')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Nomor HP
                <input name="no_hp" value="{{ old('no_hp', $account->no_hp) }}" required maxlength="15" autocomplete="tel" class="min-h-11 rounded-xl border border-line px-4 font-normal focus:border-forest focus:outline-none focus:ring-1 focus:ring-forest">
                @error('no_hp')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                NIK <span class="font-normal text-muted">(wajib untuk petani)</span>
                <input name="nik" value="{{ old('nik', $account->nik) }}" inputmode="numeric" maxlength="16" class="min-h-11 rounded-xl border border-line px-4 font-normal focus:border-forest focus:outline-none focus:ring-1 focus:ring-forest">
                @error('nik')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Desa <span class="font-normal text-muted">(wajib untuk petani)</span>
                <select name="desa" class="min-h-11 rounded-xl border border-line bg-white px-4 font-normal focus:border-forest focus:outline-none focus:ring-1 focus:ring-forest">
                    <option value="">Pilih desa</option>
                    @foreach ($villages as $village)
                        <option value="{{ $village }}" @selected(old('desa', $account->desa) === $village)>{{ $village }}</option>
                    @endforeach
                </select>
                @error('desa')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Latitude <span class="font-normal text-muted">(opsional)</span>
                <input type="number" name="latitude" value="{{ old('latitude', $account->latitude) }}" step="any" min="-90" max="90" class="min-h-11 rounded-xl border border-line px-4 font-normal focus:border-forest focus:outline-none focus:ring-1 focus:ring-forest">
                @error('latitude')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Longitude <span class="font-normal text-muted">(opsional)</span>
                <input type="number" name="longitude" value="{{ old('longitude', $account->longitude) }}" step="any" min="-180" max="180" class="min-h-11 rounded-xl border border-line px-4 font-normal focus:border-forest focus:outline-none focus:ring-1 focus:ring-forest">
                @error('longitude')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink md:col-span-2">
                Password {{ $isEditing ? '(kosongkan jika tidak ingin mengganti)' : '' }}
                <input type="password" name="password" @required(! $isEditing) minlength="8" autocomplete="new-password" class="min-h-11 rounded-xl border border-line px-4 font-normal focus:border-forest focus:outline-none focus:ring-1 focus:ring-forest">
                @error('password')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
        </div>

        <div class="flex flex-wrap gap-3 border-t border-line pt-5">
            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-full bg-forest px-5 text-sm font-semibold text-white hover:bg-forest/90">{{ $isEditing ? 'Simpan perubahan' : 'Buat akun' }}</button>
            <a href="{{ route('admin.accounts.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-full border border-line px-5 text-sm font-semibold text-body hover:bg-paper">Batal</a>
        </div>
    </form>
@endsection
