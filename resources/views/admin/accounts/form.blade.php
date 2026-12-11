@extends('layouts.admin')

@section('title', ($isEditing ? 'Ubah' : 'Tambah').' '.($accountMode === 'farmer' ? 'Akun Petani' : 'Akun Staf').' — SIMPEC-H')
@section('eyebrow', 'Akun dan hak akses')
@section('heading', $isEditing ? 'Ubah akun '.($accountMode === 'farmer' ? 'petani' : 'staf') : 'Tambah akun '.($accountMode === 'farmer' ? 'petani' : 'staf'))
@section('description', $accountMode === 'farmer' ? 'Isi data identitas dan wilayah petani. Koordinat bersifat opsional dan digunakan untuk menampilkan lokasi petani pada peta.' : 'Isi data akun dan peran staf.')

@section('content')
    <form method="POST" action="{{ $isEditing ? route('admin.accounts.update', $account) : route('admin.accounts.store') }}" class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface">
        @csrf
        @if ($isEditing)
            @method('PUT')
        @endif
        <input type="hidden" name="account_mode" value="{{ $accountMode }}">
        @if ($accountMode === 'farmer')
            <input type="hidden" name="role" value="{{ \App\Models\User::ROLE_FARMER }}">
        @endif

        <header class="flex items-start gap-3 border-b border-admin-line bg-white px-5 py-5 sm:px-7">
            <span class="grid size-10 shrink-0 place-items-center rounded-admin-control bg-admin-blue/25 text-admin-ink">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M5 21v-2a7 7 0 0 1 14 0v2"/></svg>
            </span>
            <div>
                <h2 class="text-sm font-semibold text-admin-ink">{{ $isEditing ? 'Informasi akun' : 'Informasi akun baru' }}</h2>
                <p class="mt-1 text-xs leading-5 text-admin-muted">{{ $accountMode === 'farmer' ? 'Lengkapi data identitas dan wilayah petani. Isian bertanda wajib harus diisi.' : 'Lengkapi identitas dan akses staf. Isian bertanda wajib harus diisi.' }}</p>
            </div>
        </header>

        <div class="grid gap-x-6 gap-y-5 p-5 sm:grid-cols-2 sm:p-7">
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Nama lengkap
                <input name="nama_lengkap" value="{{ old('nama_lengkap', $account->nama_lengkap) }}" required maxlength="255" placeholder="Contoh: Budi Santoso" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                @error('nama_lengkap')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
            </label>

            @if ($accountMode === 'staff')
                <label class="grid gap-2 text-sm font-medium text-admin-ink">
                    Peran
                    <select name="role" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                        @foreach ($roles as $value => $label)
                            <option value="{{ $value }}" @selected(old('role', $account->role) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('role')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>

                <label class="grid gap-2 text-sm font-medium text-admin-ink">
                    Email
                    <input type="email" name="email" value="{{ old('email', $account->email) }}" maxlength="254" autocomplete="email" placeholder="nama@email.com" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                    @error('email')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                </label>
            @endif

            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Nomor HP
                <input name="no_hp" value="{{ old('no_hp', $account->no_hp) }}" required maxlength="15" autocomplete="tel" placeholder="08xx xxxx xxxx" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                @error('no_hp')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
            </label>

            @if ($accountMode === 'farmer')
            <div class="sm:col-span-2">
                <div class="mb-4 border-t border-admin-line pt-5">
                    <h3 class="text-sm font-medium text-admin-ink">Profil petani</h3>
                    <p class="mt-1 text-xs text-admin-muted">Data ini digunakan untuk mengelompokkan petani dan menampilkan lokasi pada peta.</p>
                </div>
                <div class="grid gap-x-6 gap-y-5 sm:grid-cols-2">
                    <label class="grid gap-2 text-sm font-medium text-admin-ink">
                        NIK <span class="font-normal text-admin-muted">(wajib untuk petani)</span>
                        <input name="nik" value="{{ old('nik', $account->nik) }}" inputmode="numeric" maxlength="16" placeholder="16 digit NIK" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                        @error('nik')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                    </label>

                    <label class="grid gap-2 text-sm font-medium text-admin-ink">
                        Desa <span class="font-normal text-admin-muted">(wajib untuk petani)</span>
                        <select name="desa" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                            <option value="">Pilih desa</option>
                            @foreach ($villages as $village)
                                <option value="{{ $village }}" @selected(old('desa', $account->desa) === $village)>{{ $village }}</option>
                            @endforeach
                        </select>
                        @error('desa')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                    </label>

                    <label class="grid gap-2 text-sm font-medium text-admin-ink">
                        Latitude <span class="font-normal text-admin-muted">(opsional)</span>
                        <input type="number" name="latitude" value="{{ old('latitude', $account->latitude) }}" step="any" min="-90" max="90" placeholder="-3.76595003" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                        @error('latitude')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                    </label>

                    <label class="grid gap-2 text-sm font-medium text-admin-ink">
                        Longitude <span class="font-normal text-admin-muted">(opsional)</span>
                        <input type="number" name="longitude" value="{{ old('longitude', $account->longitude) }}" step="any" min="-180" max="180" placeholder="114.6955115" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                        @error('longitude')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
                    </label>
                </div>
            </div>
            @endif

            <label class="grid gap-2 border-t border-admin-line pt-5 text-sm font-medium text-admin-ink sm:col-span-2">
                Password {{ $isEditing ? '(kosongkan jika tidak ingin mengganti)' : '' }}
                <input type="password" name="password" @required(! $isEditing) minlength="8" autocomplete="new-password" placeholder="{{ $isEditing ? 'Tidak diubah jika dikosongkan' : 'Minimal 8 karakter' }}" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                @error('password')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
            </label>
        </div>

        <footer class="flex flex-wrap justify-end gap-3 border-t border-admin-line bg-white px-5 py-4 sm:px-7">
            <a href="{{ route('admin.accounts.index', ['group' => $accountMode === 'farmer' ? 'farmers' : 'staff']) }}" class="inline-flex min-h-10 items-center justify-center rounded-admin-control border border-admin-line bg-white px-4 text-sm font-medium text-slate-600 transition hover:bg-admin-page focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">Batal</a>
            <button type="submit" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-admin-control bg-admin-blue px-5 text-sm font-medium text-admin-ink transition hover:bg-admin-blue/80 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5 9.5 17 19 7.5"/></svg>
                {{ $isEditing ? 'Simpan perubahan' : 'Buat akun' }}
            </button>
        </footer>
    </form>
@endsection
