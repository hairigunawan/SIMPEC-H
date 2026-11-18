

<?php $__env->startSection('hide-navigation', 'true'); ?>

<?php $__env->startSection('title', 'Verifikasi WhatsApp — SIMPEC-H'); ?>

<?php $__env->startSection('content'); ?>
    <section class="min-h-screen bg-paper px-5 pb-16 pt-28 sm:px-8 sm:pt-32">
        <div class="mx-auto max-w-lg rounded-3xl border border-line bg-white p-6 shadow-sm sm:p-10">
            <a href="<?php echo e(route('register')); ?>" class="text-sm font-medium text-forest hover:underline">Kembali ke pendaftaran</a>
            <p class="section-label mt-8">Verifikasi nomor</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-ink">Masukkan kode OTP</h1>
            <p class="mt-3 text-sm leading-6 text-body">
                Kode 6 digit dikirim ke WhatsApp dengan nomor berakhiran <strong class="text-ink"><?php echo e($phoneSuffix); ?></strong>.
                Kode berlaku selama 5 menit.
            </p>

            <?php if(session('status')): ?>
                <p class="mt-5 rounded-xl bg-green-50 p-4 text-sm text-green-800" role="status"><?php echo e(session('status')); ?></p>
            <?php endif; ?>

            <?php $__errorArgs = ['otp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

            <form action="<?php echo e(route('register.verify')); ?>" method="POST" class="mt-8 grid gap-5">
                <?php echo csrf_field(); ?>
                <div>
                    <label for="otp" class="mb-2 block text-sm font-medium text-ink">Kode OTP</label>
                    <input id="otp" name="otp" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" minlength="6" maxlength="6" required autofocus class="min-h-14 w-full rounded-xl border border-line bg-white px-4 text-center text-2xl font-semibold tracking-[0.5em] text-ink focus:border-forest focus:outline-none focus:ring-2 focus:ring-forest/20">
                </div>
                <button type="submit" class="inline-flex min-h-12 items-center justify-center rounded-full bg-forest px-6 text-sm font-semibold text-white transition hover:bg-forest/90 focus-visible:outline-offset-4">
                    Verifikasi dan masuk
                </button>
            </form>

            <div class="mt-6 border-t border-line pt-5">
                <p id="otp-resend-countdown" class="mb-3 text-center text-sm text-muted" aria-live="polite"></p>
                <form action="<?php echo e(route('register.resend')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button id="otp-resend-button" type="submit" data-wait-seconds="<?php echo e($resendWaitSeconds); ?>" class="inline-flex min-h-11 w-full items-center justify-center rounded-full border border-line px-5 text-sm font-medium text-forest transition hover:bg-paper disabled:cursor-not-allowed disabled:opacity-50">
                        Kirim ulang kode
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.landing', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\MyBook Hype\SIMPEC-H\resources\views/auth/farmer-otp.blade.php ENDPATH**/ ?>