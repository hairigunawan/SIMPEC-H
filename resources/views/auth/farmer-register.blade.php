@extends('layouts.landing')

@section('hide-navigation', 'true')

@section('title', 'Daftar Petani — SIMPEC-H')

@section('content')
    <section class="min-h-screen bg-paper px-5 pb-16 pt-28 sm:px-8 sm:pt-32">
        <x-auth.panel
            title="Buat akun SIMPEC-H"
            description="Isi data dengan benar. Kami akan mengirim kode verifikasi ke WhatsApp Anda."
            width="max-w-2xl"
        >
            <x-auth.validation-errors heading="Periksa kembali data pendaftaran:" />

            <x-auth.form action="{{ route('register.store') }}" class="mt-8 grid gap-5">
                <x-auth.field
                    label="Nama lengkap"
                    name="nama_lengkap"
                    :value="old('nama_lengkap')"
                    autocomplete="name"
                    maxlength="255"
                    required
                />

                <x-auth.field
                    label="NIK"
                    name="nik"
                    :value="old('nik')"
                    inputmode="numeric"
                    autocomplete="off"
                    maxlength="16"
                    minlength="16"
                    pattern="[0-9]{16}"
                    required
                >
                    Masukkan tepat 16 digit.
                </x-auth.field>

                <x-auth.field
                    label="Nomor WhatsApp"
                    name="no_hp"
                    type="tel"
                    :value="old('no_hp', $phone)"
                    autocomplete="tel"
                    inputmode="tel"
                    maxlength="20"
                    required
                >
                    Contoh: 081234567890. Nomor akan disimpan dengan kode negara Indonesia.
                </x-auth.field>

                <x-auth.select-field
                    label="Desa"
                    name="desa"
                    :options="$villages"
                    :selected="old('desa')"
                    placeholder="Pilih desa"
                    required
                />

                <div class="grid gap-5 sm:grid-cols-2">
                    <x-auth.field
                        label="Password"
                        name="password"
                        type="password"
                        autocomplete="new-password"
                        minlength="8"
                        required
                    />
                    <x-auth.field
                        label="Konfirmasi password"
                        name="password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        minlength="8"
                        required
                    />
                </div>
                <p class="-mt-3 text-xs text-muted">Minimal 8 karakter dan harus mengandung huruf serta angka.</p>

                <x-auth.checkbox name="otp_consent" :checked="old('otp_consent')" alignment="start" required>
                    Saya setuju menerima kode verifikasi dan informasi terkait pendaftaran melalui WhatsApp ke nomor di atas.
                </x-auth.checkbox>

                <x-auth.submit-button>Kirim kode verifikasi</x-auth.submit-button>
            </x-auth.form>
        </x-auth.panel>
    </section>
@endsection
