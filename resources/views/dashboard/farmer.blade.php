@extends('layouts.landing')

@section('title', 'Dashboard Petani — SIMPEC-H')

@section('content')
    <section class="min-h-screen bg-paper px-5 pb-16 pt-28 sm:px-8 sm:pt-32">
        <div class="mx-auto max-w-4xl">
            <p class="section-label">Dashboard petani</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Selamat datang, {{ $farmer->nama_lengkap }}</h1>
            <p class="mt-3 text-sm leading-6 text-body">Akun Anda sudah aktif dan nomor WhatsApp telah terverifikasi.</p>

            @if (session('status'))
                <p class="mt-6 rounded-xl bg-green-50 p-4 text-sm text-green-800" role="status">{{ session('status') }}</p>
            @endif

            @if ($errors->any())
                <div class="mt-6 rounded-xl bg-red-50 p-4 text-sm text-red-800" role="alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="mt-8 grid gap-4 rounded-3xl border border-line bg-white p-6 shadow-sm sm:grid-cols-2 sm:p-8">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-muted">Nama lengkap</p>
                    <p class="mt-2 text-base font-medium text-ink">{{ $farmer->nama_lengkap }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-muted">Desa</p>
                    <p class="mt-2 text-base font-medium text-ink">{{ $farmer->desa }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-muted">Status akun</p>
                    <p class="mt-2 text-base font-medium text-forest">Aktif</p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-muted">Status WhatsApp</p>
                    <p class="mt-2 text-base font-medium text-forest">Terverifikasi</p>
                </div>
            </div>

            @php
                $paymentLabels = [
                    \App\Models\Rental::PAYMENT_PAID => 'Lunas',
                    \App\Models\Rental::PAYMENT_UNPAID => 'Menunggu pembayaran',
                    \App\Models\Rental::PAYMENT_FAILED => 'Gagal',
                    \App\Models\Rental::PAYMENT_EXPIRED => 'Kedaluwarsa',
                ];
                $paymentClasses = [
                    \App\Models\Rental::PAYMENT_PAID => 'bg-green-50 text-green-800',
                    \App\Models\Rental::PAYMENT_UNPAID => 'bg-amber-50 text-amber-800',
                    \App\Models\Rental::PAYMENT_FAILED => 'bg-red-50 text-red-800',
                    \App\Models\Rental::PAYMENT_EXPIRED => 'bg-slate-100 text-slate-700',
                ];
            @endphp

            <div class="mt-8">
                <h2 class="text-lg font-semibold tracking-tight text-ink">Penyewaan Anda</h2>

                @forelse ($rentals as $rental)
                    <article class="mt-4 rounded-2xl border border-line bg-white p-5 shadow-sm sm:p-6">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <p class="text-sm font-semibold text-ink">
                                    {{ $rental->village }} &middot; {{ $rental->harvest_date->locale('id')->translatedFormat('j M Y') }}
                                </p>
                                <p class="mt-1 text-xs text-muted">{{ number_format($rental->bag_count, 0, ',', '.') }} karung &middot; {{ rtrim(rtrim(number_format((float) $rental->harvest_kg, 2, ',', '.'), '0'), ',') }} kg</p>
                                <p class="mt-2 text-base font-semibold text-ink">Rp {{ number_format($rental->total_amount, 0, ',', '.') }}</p>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $paymentClasses[$rental->payment_status] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ $paymentLabels[$rental->payment_status] ?? $rental->payment_status }}
                                </span>
                                @if ($rental->midtrans_status)
                                    <p class="mt-1 text-[11px] text-muted">Status Midtrans: {{ $rental->midtrans_status }}</p>
                                @endif
                            </div>
                        </div>

                        @if ($rental->payment_status !== \App\Models\Rental::PAYMENT_PAID)
                            <form method="POST" action="{{ route('farmer.payments.pay', $rental) }}" class="mt-4">
                                @csrf
                                <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-full bg-forest px-5 text-sm font-medium text-white transition hover:bg-forest/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest">
                                    Bayar sekarang (Midtrans)
                                </button>
                            </form>
                        @endif
                    </article>
                @empty
                    <p class="mt-4 rounded-2xl border border-line bg-white p-6 text-sm text-muted">Belum ada data penyewaan.</p>
                @endforelse
            </div>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('landing') }}" class="inline-flex min-h-11 items-center justify-center rounded-full border border-line bg-white px-5 text-sm font-medium text-forest transition hover:bg-mist">
                    Kembali ke beranda
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-full bg-forest px-5 text-sm font-medium text-white transition hover:bg-forest/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
