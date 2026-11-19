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
