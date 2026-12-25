<section id="mulai" class="cta-section relative overflow-hidden px-5 py-24 text-white sm:px-8 sm:py-32 lg:px-12">
    <img
        data-parallax class="absolute inset-0 size-full object-cover object-center"
        src="<?php echo e(asset('images/hero-combine.jpg')); ?>"
        alt=""
        loading="lazy"
        aria-hidden="true"
    >
    <div class="absolute inset-0 cta-tint" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-3xl text-center">
        <p class="text-xs font-medium tracking-[0.08em]">Mulai dari sini</p>
        <h2 class="mt-5 text-[clamp(2.25rem,5vw,4.75rem)] leading-[1.04] font-normal tracking-[-0.06em] text-balance">Siap menyewa untuk musim panen berikutnya?</h2>
        <p class="mx-auto mt-5 max-w-xl text-sm leading-6">Daftar sekarang dan pantau seluruh proses sewa dari satu tempat.</p>

        <form class="mx-auto mt-6 flex max-w-xl flex-col gap-3 rounded-2xl bg-white p-2 sm:flex-row sm:rounded-full" action="<?php echo e(route('register')); ?>" method="GET">
            <label for="nomor-whatsapp" class="sr-only">Nomor WhatsApp</label>
            <input id="nomor-whatsapp" name="no_hp" type="tel" autocomplete="tel" inputmode="tel" placeholder="Nomor WhatsApp" class="min-h-12 min-w-0 flex-1 rounded-xl border-0 px-4 text-sm text-ink placeholder:text-muted sm:rounded-full" required>
            <button data-magnetic type="submit" class="inline-flex min-h-12 items-center justify-center rounded-full px-6 text-sm transition-colors">Mulai Daftar <span aria-hidden="true" class="ml-2">&#8594;</span></button>
        </form>
    </div>
</section>
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/landing/cta.blade.php ENDPATH**/ ?>