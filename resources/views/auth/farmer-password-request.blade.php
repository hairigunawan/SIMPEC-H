@extends('layouts.auth')

@section('title', 'Lupa Password — SIMPEC-H')

@section('content')
    <section class="relative isolate flex min-h-dvh items-center justify-center overflow-x-clip px-5 py-10 sm:px-8">
        <div class="absolute inset-0 -z-10 overflow-hidden">
        <img data-auth-background class="size-full object-cover object-center"
            src="{{ asset('images/alat-bg.png') }}"
            alt=""
            aria-hidden="true"
            fetchpriority="high"
        >
        </div>
        <div class="absolute inset-0 -z-10 bg-gradient-to-br from-forest/35 via-transparent to-black/40" aria-hidden="true"></div>

        <div class="relative z-10 w-full max-w-lg">
            <x-auth.panel
                title="Lupa password?"
                description="Masukkan nomor WhatsApp terdaftar untuk menerima kode OTP. Setelah mengirim, Anda dapat memasukkan kode dan membuat password baru."
                width="max-w-lg"
            >
                <x-auth.status />

                <x-auth.validation-errors heading="Permintaan belum dapat diproses:" />

                <x-auth.form action="{{ route('password.send') }}" class="mt-8 grid gap-5">
                    <x-auth.field
                        label="Nomor WhatsApp"
                        placeholder="628.........."
                        name="no_hp"
                        type="tel"
                        :value="old('no_hp')"
                        autocomplete="tel"
                        inputmode="tel"
                        maxlength="14"
                        required
                    />

                    <x-auth.submit-button>Kirim kode OTP</x-auth.submit-button>
                </x-auth.form>

                <p class="mt-2 text-start mx-2 text-sm text-body">
                    <a data-auth-links href="{{ route('login') }}" class="font-semibold text-forest underline decoration-forest/30 underline-offset-4 transition hover:decoration-forest">Kembali ke login</a>
                </p>
            </x-auth.panel>
        </div>
    </section>
@endsection
