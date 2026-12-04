@extends('layouts.landing')

@section('hide-navigation', 'true')

@section('title', 'Masuk Admin — SIMPEC-H')

@section('content')
    <section class="grid min-h-dvh place-items-center bg-paper px-4 py-6 sm:px-6 sm:py-10">
        <div class="w-full max-w-md rounded-3xl border border-line bg-white p-5 shadow-[0_16px_50px_rgba(28,37,34,0.08)] sm:p-8">
            <a href="{{ route('landing') }}" class="text-sm font-medium text-forest hover:underline">Kembali ke beranda</a>
            <p class="mt-6 text-xs font-semibold tracking-[0.18em] text-forest uppercase sm:mt-8">Akses administrator</p>
            <h1 class="mt-2 text-2xl leading-tight font-semibold tracking-tight text-ink sm:text-3xl">Masuk Admin SIMPEC-H</h1>
            <p class="mt-2 text-sm leading-6 text-body sm:mt-3">Gunakan email dan password admin yang dikonfigurasi untuk instalasi ini.</p>

            <x-auth.validation-errors heading="Login admin gagal:" />

            <x-auth.form action="{{ route('admin.login.store') }}" class="mt-5 grid gap-4 sm:mt-6 sm:gap-5">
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

            <div class="mt-5 grid gap-2 border-t border-line pt-4 text-center text-sm text-body sm:mt-6 sm:pt-5">
                <p>
                    Masuk sebagai petani?
                    <a href="{{ route('login') }}" class="font-semibold text-forest underline underline-offset-4">Login petani</a>
                </p>
                <p>
                    Pengawas?
                    <a href="{{ route('supervisor.login') }}" class="font-semibold text-forest underline underline-offset-4">Login pengawas</a>
                </p>
            </div>
        </div>
    </section>
@endsection
