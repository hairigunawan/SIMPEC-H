@extends('layouts.auth')

@section('title', 'Masuk — SIMPEC-H')

@section('content')
    <section class="min-h-dvh p-2 sm:p-3 lg:p-4">
        <div class="login-layout mx-auto grid min-h-[calc(100dvh-1rem)] max-w-full sm:min-h-[calc(100dvh-1.5rem)] lg:min-h-[calc(100dvh-2rem)] rounded-[24px] bg-white shadow-sm">
            <div class="flex min-w-0 w-full items-center justify-center px-2 py-3 sm:px-4 sm:py-4 lg:px-4 xl:px-7">
                <div class="w-full max-w-2xl">
                    <div data-auth-container class="rounded-3xl border border-line bg-white p-4 shadow-[0_16px_50px_rgba(28,37,34,0.08)] sm:p-8">
                        <div class="flex items-center justify-between gap-4">
                            <p class="text-[10px] uppercase">Akun petani</p>
                            <a href="{{ route('landing') }}" class="flex w-28 justify-end" aria-label="Kembali ke beranda"><img data-auth-logo src="{{ asset('images/logo.png') }}" alt="SIMPEC-H" class="w-full"></a>
                        </div>
                        <h1 data-auth-heading class="mt-2 text-2xl font-semibold tracking-[-0.055em] text-ink sm:mt-3 sm:text-4xl"><span>Masuk ke SIMPEC-H</span></h1>
                        <p data-auth-description class="mt-2 text-xs leading-5 text-body sm:mt-3 sm:text-sm sm:leading-6">Selamat datang kembali. Masuk untuk mengelola pengajuan sewa combine harvester Anda.</p>

                        <x-auth.status />
                        <x-auth.validation-errors heading="Login gagal:" />

                        <x-auth.form action="{{ route('login.store') }}" class="mt-2 grid gap-3 sm:mt-4 sm:gap-3">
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

                            <p class="-mt-1 text-right text-sm text-body">
                                <a data-auth-links href="{{ route('password.request') }}" class="font-semibold text-forest underline decoration-forest/30 underline-offset-4 transition hover:decoration-forest">Lupa password?</a>
                            </p>

                            <x-auth.checkbox name="remember" :checked="old('remember')">
                                Ingat saya
                            </x-auth.checkbox>

                            <x-auth.submit-button class="w-full shadow-lg shadow-forest/15 hover:-translate-y-0.5 hover:shadow-xl">
                                Masuk ke akun
                            </x-auth.submit-button>
                        </x-auth.form>

                        <div class="mt-2 flex flex-wrap items-center justify-center gap-2 text-sm text-body sm:mt-2">
                            Belum punya akun?
                            <a data-auth-links href="{{ route('register') }}" class="inline-flex min-h-10 items-center px-4 py-2 font-semibold text-forest">Daftar petani</a>
                        </div>
                        <p class="mt-3 text-center text-sm text-body">
                            Administrator?
                            <a data-auth-links href="{{ route('admin.login') }}" class="font-semibold text-forest underline underline-offset-4">Masuk di sini</a>
                        </p>
                    </div>
                </div>
            </div>

            <aside class="relative isolate hidden min-h-0 overflow-hidden rounded-[20px] bg-forest text-white lg:block lg:min-h-full lg:rounded-[20px]">
                <img data-auth-background
                    src="{{ asset('images/hero-combine.jpg') }}"
                    alt="Combine harvester bekerja di sawah"
                    class="absolute inset-0 -z-20 size-full object-cover object-center"
                >
                <div class="absolute inset-0 -z-10 bg-gradient-to-b from-[#10251f]/80 via-[#10251f]/35 to-[#10251f]/90" aria-hidden="true"></div>
                <div class="absolute inset-0 -z-10 bg-gradient-to-tr from-forest/35 via-transparent to-white/10" aria-hidden="true"></div>

                <div class="flex min-h-full flex-col justify-between p-6 sm:p-9 lg:p-8 xl:p-12">
                    <div data-visual-copy class="max-w-xl py-6 lg:py-8">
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
