@extends('layouts.admin')

@section('title', 'Dashboard Pengawas — SIMPEC-H')
@section('eyebrow', 'Ringkasan operasional')
@section('heading', 'Dashboard pengawas')
@section('description', 'Pantau pengajuan panen, jadwal, pembayaran, dan kondisi alat.')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ([
            ['Pengajuan menunggu', $pendingRequests, 'supervisor.harvests.index', ['status' => 'pending']],
            ['Jadwal disepakati', $scheduledHarvests, 'supervisor.harvests.schedule', []],
            ['Pembayaran tertunda', $pendingPayments, 'supervisor.finance.index', ['tab' => 'pending']],
            ['Pembayaran lunas', $paidPayments, 'supervisor.finance.index', ['tab' => 'paid']],
            ['Alat tersedia', $machineAvailable, 'supervisor.machines.index', []],
            ['Alat perawatan', $machineMaintenance, 'supervisor.machines.index', []],
        ] as $metric)
            <a href="{{ route($metric[2], $metric[3]) }}" class="rounded-admin-card border border-admin-line bg-admin-surface p-5 transition hover:border-slate-300">
                <p class="text-xs text-admin-muted">{{ $metric[0] }}</p>
                <p class="mt-2 text-2xl font-semibold text-admin-ink">{{ number_format($metric[1], 0, ',', '.') }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-2">
        <section class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface">
            <header class="border-b border-admin-line px-5 py-4"><h2 class="text-sm font-semibold text-admin-ink">Penyewaan terbaru</h2></header>
            <div class="divide-y divide-admin-line">
                @forelse ($recentRentals as $rental)
                    <div class="flex items-center justify-between gap-4 px-5 py-4">
                        <div><p class="text-sm font-semibold text-admin-ink">{{ $rental->farmer->nama_lengkap }}</p><p class="mt-1 text-xs text-admin-muted">{{ $rental->village }} · {{ $rental->harvest_date->format('d/m/Y') }}</p></div>
                        <span class="text-sm font-semibold text-admin-ink">Rp {{ number_format($rental->total_amount, 0, ',', '.') }}</span>
                    </div>
                @empty
                    <p class="px-5 py-10 text-center text-sm text-admin-muted">Belum ada penyewaan.</p>
                @endforelse
            </div>
        </section>
        <section class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface">
            <header class="border-b border-admin-line px-5 py-4"><h2 class="text-sm font-semibold text-admin-ink">Biaya alat terbaru</h2></header>
            <div class="divide-y divide-admin-line">
                @forelse ($recentExpenses as $expense)
                    <div class="flex items-center justify-between gap-4 px-5 py-4">
                        <div><p class="text-sm font-semibold text-admin-ink">{{ $expense->type === 'repair' ? 'Perbaikan' : 'Mobilisasi' }}</p><p class="mt-1 text-xs text-admin-muted">{{ $expense->machine?->unit_code ?? 'Umum' }} · {{ $expense->expense_date->format('d/m/Y') }}</p></div>
                        <span class="text-sm font-semibold text-admin-ink">Rp {{ number_format($expense->amount, 0, ',', '.') }}</span>
                    </div>
                @empty
                    <p class="px-5 py-10 text-center text-sm text-admin-muted">Belum ada biaya alat.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
