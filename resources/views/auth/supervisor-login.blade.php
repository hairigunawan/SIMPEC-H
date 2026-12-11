@extends('layouts.landing')

@section('hide-navigation', 'true')

@section('title', 'Masuk Pengawas — SIMPEC-H')

@section('content')
    <section class="min-h-dvh bg-paper px-4 py-10 sm:px-6">
        <div class="mx-auto flex min-h-[calc(100dvh-5rem)] max-w-xl items-center">
            <div class="w-full rounded-3xl border border-line bg-white p-6 shadow-sm sm:p-10">
                <a href="{{ route('landing') }}" class="text-sm font-medium text-forest hover:underline">Kembali ke beranda</a>
                <p class="mt-8 text-xs font-semibold tracking-[0.18em] text-forest uppercase">Akses pengawas</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight text-ink">Panel pengawas</h1>
                <p class="mt-3 text-sm leading-6 text-body">Masuk untuk mengelola pengajuan panen, jadwal, keuangan, alat, serta verifikasi pembayaran.</p>

                <x-auth.validation-errors heading="Login pengawas gagal:" />

                <x-auth.form action="{{ route('supervisor.login.store') }}" class="mt-6 grid gap-5">
                    <x-auth.field label="Email" name="email" type="email" :value="old('email')" autocomplete="username" required />
                    <x-auth.field label="Password" name="password" type="password" autocomplete="current-password" required />
                    <x-auth.checkbox name="remember" :checked="old('remember')">Ingat saya</x-auth.checkbox>
                    <x-auth.submit-button class="w-full">Masuk sebagai pengawas</x-auth.submit-button>
                </x-auth.form>

                <div class="mt-6 grid gap-2 border-t border-line pt-5 text-center text-sm text-body">
                    <p>
                        Petani?
                        <a href="{{ route('login') }}" class="font-semibold text-forest underline underline-offset-4">Login petani</a>
                    </p>
                    <p>
                        Administrator?
                        <a href="{{ route('admin.login') }}" class="font-semibold text-forest underline underline-offset-4">Login admin</a>
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
