@extends('layouts.auth')

@section('title', 'Verifikasi WhatsApp — SIMPEC-H')

@section('content')
    <section class="grid min-h-dvh place-items-center bg-paper px-4 py-8">
        <div data-auth-container class="mx-auto w-full min-w-0 max-w-lg p-6 sm:p-9 rounded-3xl border border-line bg-white shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <a data-auth-links href="{{ route('register') }}" class="text-sm font-medium text-forest hover:underline">Kembali ke pendaftaran</a>
                <x-auth.logo />
            </div>
            <p class="section-label mt-5 sm:mt-7">Verifikasi nomor</p>
            <h1 data-auth-heading class="mt-2 text-2xl font-semibold tracking-tight text-ink sm:text-3xl"><span>Masukkan kode OTP</span></h1>
            <p data-auth-description class="mt-2 text-sm leading-5 text-body sm:mt-3 sm:leading-6">
                Kode 6 digit dikirim ke WhatsApp dengan nomor berakhiran <strong class="text-ink">{{ $phoneSuffix }}</strong>.
                Kode berlaku selama 5 menit.
            </p>

            <x-auth.status />

            @error('otp')
                <p class="mt-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800 sm:mt-5 sm:p-4" data-auth-error id="auth-error-otp" role="alert">{{ $message }}</p>
            @enderror

            <form action="{{ route('register.verify') }}" method="POST" class="mt-5 grid gap-4 sm:mt-7 sm:gap-5">
                @csrf
                <div data-auth-field>
                    <label for="otp" class="mb-2 block text-sm font-medium text-ink">Kode OTP</label>
                    <input id="otp" @error('otp') aria-invalid="true" aria-describedby="auth-error-otp" @enderror name="otp" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" minlength="6" maxlength="6" required autofocus class="min-h-12 w-full rounded-xl border border-line bg-white px-4 text-center text-2xl font-semibold tracking-[0.5em] text-ink focus:border-forest focus:outline-none focus:ring-2 focus:ring-forest/20 sm:min-h-14">
                </div>
                <button type="submit" data-auth-submit data-auth-button class="inline-flex min-h-11 items-center justify-center rounded-full bg-forest px-6 text-sm font-semibold text-white transition hover:bg-forest/90 focus-visible:outline-offset-4 sm:min-h-12">
                    <span data-submit-label>Verifikasi dan masuk</span>
                </button>
            </form>

            <div class="mt-5 border-t border-line pt-4 sm:mt-6 sm:pt-5">
                <p id="otp-resend-countdown" class="mb-2 text-center text-sm text-muted" aria-live="polite"></p>
                <form action="{{ route('register.resend') }}" method="POST">
                    @csrf
                    <button id="otp-resend-button" type="submit" data-auth-submit data-auth-button data-wait-seconds="{{ $resendWaitSeconds }}" class="inline-flex min-h-10 w-full items-center justify-center rounded-full border border-line px-5 text-sm font-medium text-forest transition hover:bg-paper disabled:cursor-not-allowed disabled:opacity-50 sm:min-h-11">
                        <span data-submit-label>Kirim ulang kode</span>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <script>
        const resendButton = document.querySelector('#otp-resend-button');
        const resendCountdown = document.querySelector('#otp-resend-countdown');
        let resendSeconds = Number(resendButton?.dataset.waitSeconds ?? 0);

        if (resendButton && resendCountdown && resendSeconds > 0) {
            resendButton.disabled = true;
            const updateCountdown = () => {
                if (resendSeconds <= 0) {
                    resendButton.disabled = false;
                    resendCountdown.textContent = 'Anda dapat meminta kode OTP baru.';
                    window.clearInterval(countdownTimer);
                    return;
                }

                resendCountdown.textContent = `Kirim ulang tersedia dalam ${resendSeconds} detik.`;
                resendSeconds -= 1;
            };
            const countdownTimer = window.setInterval(updateCountdown, 1000);
            updateCountdown();
        }
    </script>
@endsection
