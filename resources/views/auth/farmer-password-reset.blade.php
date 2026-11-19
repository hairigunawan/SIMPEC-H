@extends('layouts.landing')

@section('hide-navigation', 'true')

@section('title', 'Ubah Password — SIMPEC-H')

@section('content')
    <section class="min-h-screen bg-paper px-5 pb-16 pt-28 sm:px-8 sm:pt-32">
        <x-auth.panel
            title="Ubah password"
            description="Masukkan kode OTP yang dikirim ke WhatsApp Anda, lalu buat password baru. Kode berlaku selama 10 menit."
            width="max-w-lg"
        >
            @if (session('status'))
                <p class="mb-6 rounded-xl bg-green-50 p-4 text-sm leading-6 text-green-800" role="status">{{ session('status') }}</p>
            @endif

            <x-auth.validation-errors heading="Periksa kembali data:" />

            <form action="{{ request()->fullUrl() }}" method="POST" class="mt-8 grid gap-5">
                @csrf

                <x-auth.field
                    label="Kode OTP"
                    name="otp"
                    type="text"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    pattern="[0-9]{6}"
                    minlength="6"
                    maxlength="6"
                    required
                />

                <x-auth.field
                    label="Password baru"
                    name="password"
                    type="password"
                    autocomplete="new-password"
                    minlength="8"
                    required
                />

                <x-auth.field
                    label="Konfirmasi password baru"
                    name="password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    minlength="8"
                    required
                />

                <p class="-mt-3 text-xs text-muted">Minimal 8 karakter dan harus mengandung huruf serta angka.</p>

                <x-auth.submit-button>Simpan password baru</x-auth.submit-button>
            </form>
        </x-auth.panel>
    </section>
@endsection
