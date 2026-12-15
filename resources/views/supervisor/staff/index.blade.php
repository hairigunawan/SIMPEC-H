@extends('layouts.supervisor')

@section('title', 'Staf Alat — SIMPEC-H')
@section('eyebrow', 'Operator dan pengarungan')
@section('heading', 'Staf alat')
@section('description', 'Kelola operator dan pembantu operator (pengarungan) yang dapat ditugaskan pada jadwal pemanenan.')

@section('content')
    <section class="mb-5 overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface shadow-admin-card">
        <header class="border-b border-admin-line px-5 py-4"><h2 class="text-sm font-semibold text-admin-ink">Tambah staf alat</h2></header>
        <form method="POST" action="{{ route('supervisor.staff.store') }}" class="grid gap-4 p-5 sm:grid-cols-2 xl:grid-cols-5">
            @csrf
            <input name="nama_lengkap" value="{{ old('nama_lengkap') }}" required maxlength="255" placeholder="Nama lengkap" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
            <select name="role" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
                <option value="">Jenis staf</option>
                <option value="{{ \App\Models\User::ROLE_OPERATOR }}" @selected(old('role') === \App\Models\User::ROLE_OPERATOR)>Operator</option>
                <option value="{{ \App\Models\User::ROLE_HELPER }}" @selected(old('role') === \App\Models\User::ROLE_HELPER)>Pembantu operator / pengarungan</option>
            </select>
            <input type="email" name="email" value="{{ old('email') }}" required maxlength="254" placeholder="Email" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
            <input name="no_hp" value="{{ old('no_hp') }}" required maxlength="15" placeholder="Nomor HP" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
            <div class="flex gap-2">
                <input type="password" name="password" required minlength="8" placeholder="Password minimal 8 karakter" class="min-h-11 w-full rounded-admin-control border border-admin-line bg-white px-3 text-sm">
                <button type="submit" class="min-h-11 shrink-0 rounded-admin-control bg-admin-blue px-4 text-sm font-semibold text-white transition hover:bg-blue-700">Simpan</button>
            </div>
            @foreach (['nama_lengkap', 'role', 'email', 'no_hp', 'password'] as $field)
                @error($field)<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            @endforeach
        </form>
    </section>

    <div class="grid gap-5 xl:grid-cols-2">
        @foreach ([
            ['Operator', $operators, \App\Models\User::ROLE_OPERATOR, 'operated_rentals_count'],
            ['Pembantu operator / pengarungan', $helpers, \App\Models\User::ROLE_HELPER, 'assisted_rentals_count'],
        ] as [$sectionTitle, $staffList, $staffRole, $counter])
            <section class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface shadow-admin-card">
                <header class="flex items-center justify-between border-b border-admin-line px-5 py-4">
                    <h2 class="text-sm font-semibold text-admin-ink">{{ $sectionTitle }}</h2>
                    <span class="text-xs text-admin-muted">{{ $staffList->count() }} orang</span>
                </header>
                <div class="divide-y divide-admin-line">
                    @forelse ($staffList as $staff)
                        <div class="px-5 py-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-admin-ink">{{ $staff->nama_lengkap }}</p>
                                    <p class="mt-1 truncate text-xs text-admin-muted">{{ $staff->email ?: $staff->no_hp }}</p>
                                    <p class="mt-1 text-xs text-admin-muted">{{ $staff->no_hp }} · {{ data_get($staff, $counter) }} penugasan</p>
                                </div>
                                <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-medium {{ $staff->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">{{ $staff->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            </div>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <button type="button" onclick="document.getElementById('edit-staff-{{ $staff->id }}').showModal()" class="min-h-9 rounded-admin-control border border-admin-line px-3 text-xs font-medium text-admin-ink transition hover:bg-admin-page">Ubah</button>
                                <form method="POST" action="{{ route('supervisor.staff.status', $staff) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="min-h-9 rounded-admin-control border px-3 text-xs font-medium transition {{ $staff->is_active ? 'border-red-200 text-red-700 hover:bg-red-50' : 'border-emerald-200 text-emerald-700 hover:bg-emerald-50' }}">{{ $staff->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                            </div>
                            <dialog id="edit-staff-{{ $staff->id }}" class="rounded-admin-card border border-admin-line bg-admin-surface p-0 backdrop:bg-slate-900/30">
                                <form method="POST" action="{{ route('supervisor.staff.update', $staff) }}" class="w-[min(440px,calc(100vw-2rem))] space-y-3 p-5">
                                    @csrf @method('PUT')
                                    <h3 class="text-sm font-semibold text-admin-ink">Ubah staf alat</h3>
                                    <input name="nama_lengkap" value="{{ $staff->nama_lengkap }}" required maxlength="255" placeholder="Nama lengkap" class="min-h-10 w-full rounded-admin-control border border-admin-line px-3 text-sm">
                                    <select name="role" required class="min-h-10 w-full rounded-admin-control border border-admin-line bg-white px-3 text-sm">
                                        <option value="{{ \App\Models\User::ROLE_OPERATOR }}" @selected($staff->role === \App\Models\User::ROLE_OPERATOR)>Operator</option>
                                        <option value="{{ \App\Models\User::ROLE_HELPER }}" @selected($staff->role === \App\Models\User::ROLE_HELPER)>Pembantu operator / pengarungan</option>
                                    </select>
                                    <input type="email" name="email" value="{{ $staff->email }}" required maxlength="254" placeholder="Email" class="min-h-10 w-full rounded-admin-control border border-admin-line px-3 text-sm">
                                    <input name="no_hp" value="{{ $staff->no_hp }}" required maxlength="15" placeholder="Nomor HP" class="min-h-10 w-full rounded-admin-control border border-admin-line px-3 text-sm">
                                    <input type="password" name="password" minlength="8" placeholder="Password baru (kosongkan jika tetap)" class="min-h-10 w-full rounded-admin-control border border-admin-line px-3 text-sm">
                                    <div class="flex justify-end gap-2 pt-1">
                                        <button type="button" onclick="this.closest('dialog').close()" class="min-h-9 rounded-admin-control border border-admin-line px-3 text-xs text-admin-ink">Batal</button>
                                        <button type="submit" class="min-h-9 rounded-admin-control bg-admin-blue px-3 text-xs font-semibold text-white transition hover:bg-blue-700">Simpan perubahan</button>
                                    </div>
                                </form>
                            </dialog>
                        </div>
                    @empty
                        <p class="px-5 py-12 text-center text-sm text-admin-muted">Belum ada {{ strtolower($sectionTitle) }}.</p>
                    @endforelse
                </div>
            </section>
        @endforeach
    </div>
@endsection
