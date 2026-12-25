@extends('layouts.auth')

@section('title', 'Masuk Pengawas — SIMPEC-H')

@section('content')
    <section class="relative isolate min-h-dvh bg-sup-page px-4 py-10 sm:px-6">
        <div data-auth-background aria-hidden="true"></div>
        <div class="mx-auto flex min-h-[calc(100dvh-5rem)] max-w-md items-center">
            <div data-auth-container class="w-full min-w-0 rounded-sup-card border border-sup-line bg-sup-surface p-6 shadow-[0_8px_30px_rgb(23_37_29/0.08)] sm:p-8">
                <a data-auth-links href="{{ route('landing') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-sup-primary transition hover:text-sup-primary-hover">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 6-6 6 6 6"/></svg>
                    Kembali ke beranda
                </a>

                <div class="mt-6 flex items-center gap-3">
                    <img data-auth-logo src="{{ asset('images/logo2.png') }}" alt="Logo SIMPEC-H" class="h-auto w-28 max-w-[40%]" />
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-sup-primary">Akses pengawas</p>
                        <h1 data-auth-heading class="mt-0.5 text-2xl font-bold tracking-tight text-sup-ink"><span>Panel pengawas</span></h1>
                    </div>
                </div>
                <p data-auth-description class="mt-3 text-sm leading-6 text-sup-muted">Masuk untuk mengelola pengajuan panen, jadwal, keuangan, alat, serta verifikasi pembayaran.</p>

                <x-auth.validation-errors heading="Login pengawas gagal:" />

                <x-auth.form action="{{ route('supervisor.login.store') }}" class="mt-6 grid gap-5">
                    <x-auth.field label="Email" name="email" type="email" :value="old('email')" autocomplete="username" required />
                    <x-auth.field label="Password" name="password" type="password" autocomplete="current-password" required />
                    <x-auth.checkbox name="remember" :checked="old('remember')">Ingat saya</x-auth.checkbox>
                    <x-auth.submit-button class="sup-btn-primary min-h-11 w-full text-sm">Masuk sebagai pengawas</x-auth.submit-button>
                </x-auth.form>

                <div class="mt-6 grid gap-2 border-t border-sup-line pt-5 text-center text-sm text-sup-muted">
                    <p>
                        Petani?
                        <a data-auth-links href="{{ route('login') }}" class="font-semibold text-sup-primary underline underline-offset-4 transition hover:text-sup-primary-hover">Login petani</a>
                    </p>
                    <p>
                        Administrator?
                        <a data-auth-links href="{{ route('admin.login') }}" class="font-semibold text-sup-primary underline underline-offset-4 transition hover:text-sup-primary-hover">Login admin</a>
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
