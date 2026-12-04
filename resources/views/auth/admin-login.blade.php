@extends('layouts.landing')

@section('hide-navigation', 'true')

@section('title', 'Masuk Admin — SIMPEC-H')

@section('content')
    <section class="min-h-dvh bg-paper px-4 py-10 sm:px-6">
        <div class="mx-auto flex min-h-[calc(100dvh-5rem)] max-w-xl items-center">
            <div class="w-full rounded-3xl border border-line bg-white p-6 shadow-sm sm:p-10">
                <a href="{{ route('landing') }}" class="text-sm font-medium text-forest hover:underline">Kembali ke beranda</a>
                <p class="mt-8 text-xs font-semibold tracking-[0.18em] text-forest uppercase">Akses administrator</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight text-ink">Masuk Admin SIMPEC-H</h1>
                <p class="mt-3 text-sm leading-6 text-body">Gunakan email dan password admin yang dikonfigurasi untuk instalasi ini.</p>

                <x-auth.validation-errors heading="Login admin gagal:" />

                <x-auth.form action="{{ route('admin.login.store') }}" class="mt-6 grid gap-5">
                    <x-auth.field
                        label="Email admin"
                        name="email"
                        type="email"
                        :value="old('email')"
                        autocomplete="username"
                        class="border-line transition focus:border-forest focus:outline-none focus:ring-1"
                        required
                    />

                    <x-auth.field
                        label="Password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        class="border-line transition focus:border-forest focus:outline-none focus:ring-1"
                        required
                    />

                    <x-auth.checkbox name="remember" :checked="old('remember')">
                        Ingat saya
                    </x-auth.checkbox>

                    <x-auth.submit-button class="w-full">
                        Masuk ke panel admin
                    </x-auth.submit-button>
                </x-auth.form>

                <p class="mt-6 text-center text-sm text-body">
                    Masuk sebagai petani?
                    <a href="{{ route('login') }}" class="font-semibold text-forest underline underline-offset-4">Login petani</a>
                </p>
                <p class="mt-3 text-center text-sm text-body">
                    Pengawas?
                    <a href="{{ route('supervisor.login') }}" class="font-semibold text-forest underline underline-offset-4">Login pengawas</a>
                </p>
            </div>
        </div>
    </section>
@endsection
