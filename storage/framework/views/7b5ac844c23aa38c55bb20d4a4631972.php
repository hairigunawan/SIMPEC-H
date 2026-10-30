<section id="mulai" class="cta-section relative overflow-hidden bg-forest px-5 py-24 text-white sm:px-8 sm:py-32 lg:px-12">
    <img
        class="absolute inset-0 size-full object-cover object-center"
        src="<?php echo e(asset('images/hero-combine.jpg')); ?>"
        alt=""
        loading="lazy"
        aria-hidden="true"
    >
    <div class="absolute inset-0 bg-forest/75" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-3xl text-center">
        <p class="text-xs font-medium tracking-[0.16em] text-white/70 uppercase">Mulai dari sini</p>
        <h2 class="mt-5 text-[clamp(2.25rem,5vw,4.75rem)] leading-[1.04] font-normal tracking-[-0.06em] text-balance">Siap menyewa untuk musim panen berikutnya?</h2>
        <p class="mx-auto mt-5 max-w-xl text-sm leading-6 text-white/80 sm:text-base">Daftar sekarang dan pantau seluruh proses sewa dari satu tempat.</p>

        <form class="mx-auto mt-9 flex max-w-xl flex-col gap-3 rounded-2xl bg-white p-2 sm:flex-row sm:rounded-full" action="<?php echo e(Route::has('register') ? route('register') : '#'); ?>" method="GET">
            
            <label for="nomor-whatsapp" class="sr-only">Nomor WhatsApp</label>
            <input id="nomor-whatsapp" name="phone" type="tel" autocomplete="tel" inputmode="tel" placeholder="Nomor WhatsApp" class="min-h-12 min-w-0 flex-1 rounded-xl border-0 px-4 text-sm text-ink placeholder:text-muted sm:rounded-full" required>
            <button type="submit" class="inline-flex min-h-12 items-center justify-center rounded-full bg-forest px-6 text-sm font-medium text-white transition hover:bg-forest/90">Mulai Daftar</button>
        </form>
    </div>
</section>
<?php /**PATH C:\Users\MyBook Hype\SIMPEC-H\resources\views/landing/cta.blade.php ENDPATH**/ ?>