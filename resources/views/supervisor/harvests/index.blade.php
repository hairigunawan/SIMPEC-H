@extends('layouts.supervisor')

@section('title', 'Pemanenan — SIMPEC-H')
@section('eyebrow', 'Pengajuan panen')
@section('heading', 'Pemanenan')
@section('description', 'Tinjau pengajuan petani, tetapkan staf dan alat, lalu buat jadwal yang disepakati.')

@section('content')
    @php
        $statusLabels = [
            \App\Models\HarvestRequest::STATUS_PENDING => ['Menunggu', 'bg-amber-50 text-amber-700'],
            \App\Models\HarvestRequest::STATUS_SCHEDULED => ['Terjadwal', 'bg-admin-blue/10 text-admin-blue'],
            \App\Models\HarvestRequest::STATUS_REJECTED => ['Ditolak', 'bg-red-50 text-red-700'],
            \App\Models\HarvestRequest::STATUS_COMPLETED => ['Selesai', 'bg-emerald-50 text-emerald-700'],
            \App\Models\HarvestRequest::STATUS_APPROVED => ['Disetujui', 'bg-admin-blue/10 text-admin-blue'],
        ];
    @endphp

    <nav class="mb-5 flex flex-wrap gap-2">
        @foreach (['' => 'Semua', 'pending' => 'Menunggu', 'scheduled' => 'Terjadwal', 'rejected' => 'Ditolak', 'completed' => 'Selesai'] as $value => $label)
            <a href="{{ route('supervisor.harvests.index', $value ? ['status' => $value] : []) }}" @class([
                'min-h-9 rounded-admin-control px-3 py-2 text-xs font-medium transition',
                'bg-admin-blue text-white shadow-sm' => $status === $value,
                'border border-admin-line bg-white text-slate-600 hover:bg-admin-page' => $status !== $value,
            ])>{{ $label }}</a>
        @endforeach
    </nav>

    <section class="grid gap-4">
        @forelse ($requests as $request)
            <article class="rounded-admin-card border border-admin-line bg-admin-surface p-5 shadow-admin-card">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h2 class="text-sm font-semibold text-admin-ink">{{ $request->farmer->nama_lengkap }}</h2>
                        <p class="mt-1 text-xs text-admin-muted">{{ $request->village }} · {{ $request->preferred_date->format('d/m/Y') }}</p>
                        <p class="mt-2 text-sm text-slate-600">{{ number_format((float) $request->estimated_kg, 0, ',', '.') }} kg · {{ number_format((int) $request->estimated_bag_count, 0, ',', '.') }} karung</p>
                        @if ($request->notes)<p class="mt-2 text-xs text-admin-muted">{{ $request->notes }}</p>@endif
                    </div>
                    @php($badge = $statusLabels[$request->status] ?? [ucfirst($request->status), 'bg-slate-100 text-slate-700'])
                    <span class="rounded-full px-3 py-1 text-xs font-medium {{ $badge[1] }}">{{ $badge[0] }}</span>
                </div>

                @if ($request->status === \App\Models\HarvestRequest::STATUS_PENDING)
                    <form method="POST" action="{{ route('supervisor.harvests.approve', $request) }}" class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-5">
                        @csrf @method('PATCH')
                        <select name="operator_id" required class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm"><option value="">Pilih operator</option>@foreach ($operators as $operator)<option value="{{ $operator->id }}">{{ $operator->nama_lengkap }}</option>@endforeach</select>
                        <select name="helper_id" required class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm"><option value="">Pilih pembantu</option>@foreach ($helpers as $helper)<option value="{{ $helper->id }}">{{ $helper->nama_lengkap }}</option>@endforeach</select>
                        <select name="machine_id" required class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm"><option value="">Pilih alat</option>@foreach ($machines as $machine)<option value="{{ $machine->id }}">{{ $machine->unit_code }} — {{ $machine->name }}</option>@endforeach</select>
                        <input type="datetime-local" name="scheduled_at" required class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
                        <div class="flex gap-2">
                            <button type="submit" class="min-h-10 flex-1 rounded-admin-control bg-admin-blue px-3 text-xs font-semibold text-white transition hover:bg-blue-700">Setujui</button>
                            <button type="button" onclick="document.getElementById('reject-{{ $request->id }}').showModal()" class="min-h-10 rounded-admin-control border border-red-200 px-3 text-xs font-semibold text-red-700 transition hover:bg-red-50">Tolak</button>
                        </div>
                    </form>
                    <dialog id="reject-{{ $request->id }}" class="rounded-admin-card border border-admin-line bg-admin-surface p-0 backdrop:bg-slate-900/30">
                        <form method="POST" action="{{ route('supervisor.harvests.reject', $request) }}" class="w-[min(420px,calc(100vw-2rem))] p-5">
                            @csrf @method('PATCH')
                            <h3 class="text-sm font-semibold text-admin-ink">Alasan penolakan</h3>
                            <textarea name="decision_notes" required maxlength="2000" rows="4" class="mt-3 min-h-24 w-full rounded-admin-control border border-admin-line px-3 py-2 text-sm"></textarea>
                            <div class="mt-4 flex justify-end gap-2">
                                <button type="button" onclick="this.closest('dialog').close()" class="min-h-9 rounded-admin-control border border-admin-line px-3 text-xs text-admin-ink">Batal</button>
                                <button type="submit" class="min-h-9 rounded-admin-control bg-red-600 px-3 text-xs font-semibold text-white">Tolak pengajuan</button>
                            </div>
                        </form>
                    </dialog>
                @endif
            </article>
        @empty
            <p class="rounded-admin-card border border-admin-line bg-admin-surface px-5 py-14 text-center text-sm text-admin-muted shadow-admin-card">Belum ada pengajuan panen.</p>
        @endforelse
    </section>
    <div class="mt-5">{{ $requests->links() }}</div>
@endsection
