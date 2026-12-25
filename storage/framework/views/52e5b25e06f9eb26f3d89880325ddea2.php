<footer id="kontak" data-animate="footer" class="overflow-hidden px-5 pt-16 text-white sm:px-8 sm:pt-20 lg:px-12">
    <div class="mx-auto max-w-[1440px]">
        <div class="grid gap-12 border-b border-white/15 pb-12 lg:grid-cols-[0.7fr_1.3fr] lg:gap-16">
            <div>
                <a href="#beranda" class="text-xl font-semibold tracking-[-0.05em] text-white">SIMPEC-H<span class="text-white/45">.</span></a>
                <p class="mt-5 max-w-xs text-sm leading-6 text-white/65">Sistem Informasi Manajemen Penyewaan Alat Combine Harvester Desa Tungkaran.</p>
                <a class="mt-6 inline-flex items-center gap-2 text-sm text-white/85 underline decoration-white/30 underline-offset-4 transition hover:text-white" href="https://wa.me/?text=Halo%20SIMPEC-H%2C%20saya%20ingin%20bertanya%20tentang%20penyewaan%20Combine%20Harvester." target="_blank" rel="noreferrer">
                    Hubungi lewat WhatsApp
                    <span aria-hidden="true">↗</span>
                </a>
            </div>

            <div>
                <h2 class="text-xs font-medium tracking-[0.14em] text-white/75 uppercase">Wilayah Layanan</h2>
                <div class="mt-6 grid grid-cols-2 gap-x-5 gap-y-8 sm:grid-cols-4">
                    <?php $__currentLoopData = [
                        'Tungkaran',
                        'Panggung',
                        'Kramat',
                        'Panjaratan',
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $desa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div>
                            <h3 class="text-sm font-medium"><?php echo e($desa); ?></h3>
                            <p class="mt-2 text-xs leading-5 text-white/75">Kec. Pelaihari,<br>Kab. Tanah Laut</p>
                            <a class="mt-3 inline-block text-xs text-white/75 underline decoration-white/25 underline-offset-4 hover:text-white" href="https://www.google.com/maps/search/?api=1&amp;query=<?php echo e(rawurlencode($desa . ', Kecamatan Pelaihari, Kabupaten Tanah Laut, Kalimantan Selatan')); ?>" target="_blank" rel="noreferrer">Lihat Peta</a>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        <nav class="flex flex-wrap gap-x-6 gap-y-3 border-b border-white/15 py-6 text-xs text-white/65" aria-label="Navigasi footer">
            <a class="hover:text-white" href="#beranda">Beranda</a>
            <a class="hover:text-white" href="#tentang">Tentang</a>
            <a class="hover:text-white" href="#layanan">Layanan</a>
            <a class="hover:text-white" href="#alur">Alur</a>
            <a class="hover:text-white" href="#faq">FAQ</a>
        </nav>

        <p class="footer-watermark select-none" aria-hidden="true">SIMPEC-H</p>

        <div class="flex flex-col gap-3 border-t border-white/15 pt-5 pb-12 text-xs leading-5 text-white/75 md:flex-row md:items-center md:justify-between">
            <p>Dibangun untuk Desa Tungkaran</p>
            <p>© 2026 SIMPEC-H — Tugas Akhir Politeknik Negeri Tanah Laut</p>
            <p>Panen rapi, hasil terbagi.</p>
        </div>
    </div>
</footer>
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/landing/footer.blade.php ENDPATH**/ ?>