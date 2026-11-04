@extends('layouts.landing')

@section('hide-navigation', 'true')

@section('title', 'Masuk — SIMPEC-H')

@section('content')
    <section class="min-h-screen p-2 sm:p-2 lg:p-4">
        <div class="login-layout mx-auto grid min-h-full max-w-full overflow-hidden rounded-[24px] bg-white shadow-sm sm:min-h-[calc(100svh-2rem)] lg:min-h-[calc(100svh-3rem)]">
            <div class="flex items-center w-full h-full justify-center px-2 py-4 sm:px-4 sm:py-4 lg:px-4 xl:px-7">
                <div class="w-full">
                    <div class="rounded-3xl border border-line bg-white p-6 shadow-[0_16px_50px_rgba(28,37,34,0.08)] sm:p-9">
                        <p class="text-[10px] uppercase">Akun petani</p>
                        <h1 class="mt-3 text-3xl font-semibold tracking-[-0.055em] text-ink sm:text-4xl">Masuk ke SIMPEC-H</h1>
                        <p class="mt-3 text-sm leading-6 text-body">Selamat datang kembali. Masuk untuk mengelola pengajuan sewa combine harvester Anda.</p>

                        <x-auth.validation-errors heading="Login gagal:" />

                        <x-auth.form action="{{ route('login.store') }}" class="mt-7 grid gap-5">
                            <x-auth.field
                                label="Nomor WhatsApp"
                                name="no_hp"
                                type="tel"
                                :value="old('no_hp')"
                                autocomplete="tel"
                                inputmode="tel"
                                maxlength="20"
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

                            <x-auth.submit-button class="w-full shadow-lg shadow-forest/15 hover:-translate-y-0.5 hover:shadow-xl">
                                Masuk ke akun
                            </x-auth.submit-button>
                        </x-auth.form>

                        <p class="mt-6 text-center text-sm text-body">
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="font-semibold text-forest underline decoration-forest/30 underline-offset-4 transition hover:decoration-forest">Daftar petani</a>
                        </p>
                    </div>

                    <p class="mt-6 text-center text-xs leading-5 text-muted">
                        Sistem penyewaan combine harvester
                        <span class="mx-1 text-line" aria-hidden="true">|</span>
                        Desa Tungkaran
                    </p>
                </div>
            </div>

            <aside class="relative isolate min-h-[200px] overflow-hidden rounded-[20px] bg-forest text-white sm:min-h-80 lg:min-h-full lg:rounded-[20px]">
                <img
                    src="{{ asset('images/hero-combine.jpg') }}"
                    alt="Combine harvester bekerja di sawah"
                    class="absolute inset-0 -z-20 size-full object-cover object-center"
                >
                <div class="absolute inset-0 -z-10 bg-gradient-to-b from-[#10251f]/80 via-[#10251f]/35 to-[#10251f]/90" aria-hidden="true"></div>
                <div class="absolute inset-0 -z-10 bg-gradient-to-tr from-forest/35 via-transparent to-white/10" aria-hidden="true"></div>

                <div class="flex min-h-[320px] flex-col justify-between p-6 sm:min-h-[380px] sm:p-9 lg:min-h-full lg:p-12 xl:p-16">
                    <div class="flex items-center justify-between gap-4">
                        <img src="{{ asset('images/logo2.png') }}" alt="SIMPEC-H" class="h-auto w-36 sm:w-44">
                        <span class="rounded-full border border-white/25 bg-white/10 px-3 py-1.5 text-[10px] font-medium tracking-[0.12em] text-white/90 uppercase backdrop-blur-sm">Desa Tungkaran</span>
                    </div>

                    <div class="max-w-xl py-10 lg:py-16">
                        <p class="mb-4 text-xs font-semibold tracking-[0.18em] text-white/75 uppercase">Panen lebih terencana</p>
                        <h2 class="text-[clamp(2rem,4.2vw,4.5rem)] leading-[1.03] font-medium tracking-[-0.06em] text-balance">
                            Panen lebih cepat,
                            <span class="text-white/75">bagi hasil lebih transparan.</span>
                        </h2>
                        <p class="mt-5 max-w-md text-sm leading-6 text-white/80 sm:text-base sm:leading-7">
                            Dari pengajuan sewa sampai informasi pembayaran, semua tercatat dalam satu alur yang mudah dipantau.
                        </p>
                    </div>
                </div>
            </aside>
        </div>
    </section>
@endsection
