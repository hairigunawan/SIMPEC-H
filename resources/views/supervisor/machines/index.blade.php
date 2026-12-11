@extends('layouts.admin')

@section('title', 'Alat — SIMPEC-H')
@section('eyebrow', 'Inventaris operasional')
@section('heading', 'Alat')
@section('description', 'Catat biaya perbaikan dan mobilisasi serta perbarui status alat.')

@section('content')
    @if (session('status'))
        <p class="mb-4 rounded-admin-control border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700" role="status">{{ session('status') }}</p>
    @endif

    <section class="mb-5 overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface">
        <header class="border-b border-admin-line px-5 py-4"><h2 class="text-sm font-semibold text-admin-ink">Input biaya alat</h2></header>
        <form method="POST" action="{{ route('supervisor.machines.expense') }}" class="grid gap-4 p-5 sm:grid-cols-2 xl:grid-cols-5">
            @csrf
            <select name="machine_id" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm"><option value="">Umum / semua alat</option>@foreach ($machines as $machine)<option value="{{ $machine->id }}">{{ $machine->unit_code }} — {{ $machine->name }}</option>@endforeach</select>
            <select name="type" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm"><option value="">Jenis biaya</option><option value="repair">Perbaikan</option><option value="mobilization">Mobilisasi</option></select>
            <input type="date" name="expense_date" value="{{ now()->toDateString() }}" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
            <input type="number" name="amount" required min="1" max="1000000000" placeholder="Jumlah biaya" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
            <button type="submit" class="min-h-11 rounded-admin-control bg-admin-blue px-4 text-sm font-semibold text-admin-ink">Simpan biaya</button>
            <input name="description" maxlength="255" placeholder="Keterangan biaya (opsional)" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm sm:col-span-2 xl:col-span-5">
            @foreach (['machine_id','type','expense_date','amount','description'] as $field)
                @error($field)<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            @endforeach
        </form>
    </section>

    <div class="grid gap-5 xl:grid-cols-[1.4fr_1fr]">
        <section class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface">
            <header class="border-b border-admin-line px-5 py-4"><h2 class="text-sm font-semibold text-admin-ink">Daftar alat</h2></header>
            <div class="divide-y divide-admin-line">
                @forelse ($machines as $machine)
                    <div class="grid gap-3 px-5 py-4 sm:grid-cols-[1fr_auto] sm:items-center">
                        <div><p class="text-sm font-semibold text-admin-ink">{{ $machine->unit_code }} — {{ $machine->name }}</p><p class="mt-1 text-xs text-admin-muted">{{ $machine->model ?: 'Model belum diisi' }}</p></div>
                        <form method="POST" action="{{ route('supervisor.machines.status', $machine) }}" class="flex gap-2">@csrf @method('PATCH')<select name="status" class="min-h-9 rounded-admin-control border border-admin-line bg-white px-3 text-xs"><option value="available" @selected($machine->status === 'available')>Tersedia</option><option value="maintenance" @selected($machine->status === 'maintenance')>Perawatan</option><option value="inactive" @selected($machine->status === 'inactive')>Tidak aktif</option></select><button type="submit" class="min-h-9 rounded-admin-control border border-admin-line px-3 text-xs font-medium">Simpan</button></form>
                    </div>
                @empty
                    <p class="px-5 py-12 text-center text-sm text-admin-muted">Belum ada alat.</p>
                @endforelse
            </div>
        </section>
        <section class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface">
            <header class="border-b border-admin-line px-5 py-4"><h2 class="text-sm font-semibold text-admin-ink">Riwayat biaya</h2></header>
            <div class="divide-y divide-admin-line">
                @forelse ($expenses as $expense)
                    <div class="flex items-center justify-between gap-3 px-5 py-4"><div><p class="text-sm font-semibold text-admin-ink">{{ $expense->type === 'repair' ? 'Perbaikan' : 'Mobilisasi' }}</p><p class="mt-1 text-xs text-admin-muted">{{ $expense->machine?->unit_code ?? 'Umum' }} · {{ $expense->expense_date->format('d/m/Y') }}</p></div><span class="text-sm font-semibold">Rp {{ number_format($expense->amount, 0, ',', '.') }}</span></div>
                @empty
                    <p class="px-5 py-12 text-center text-sm text-admin-muted">Belum ada biaya.</p>
                @endforelse
            </div>
        </section>
    </div>
    <div class="mt-5">{{ $machines->links() }}</div>
@endsection
