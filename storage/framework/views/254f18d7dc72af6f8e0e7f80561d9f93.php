<section id="beranda" data-hero class="hero-section" aria-labelledby="hero-title">
    <div class="hero-copy">
        <p class="hero-identity">SIMPEC-H</p>
        <h1 id="hero-title" class="font-bold">
            <span data-headline class="block">Panen lebih mudah</span>
            <span data-headline class="block"><span class="text-burnt-green">bersama</span> SIMPEC-H</span>
        </h1>
        <p data-intro class="hero-description">Ajukan sewa combine harvester dan pantau jadwal panen dengan lebih mudah.</p>
        <div class="hero-actions">
            <a href="#mulai" data-hero-action class="hero-primary-action">
                <span data-magnetic-target class="inline-flex items-center gap-2">
                    Ajukan Sewa
                    <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 12h16m-7-7 7 7-7 7"/>
                    </svg>
                </span>
            </a>
            <a href="#alur" class="hero-secondary-action">Lihat Cara Kerja <span aria-hidden="true">&rarr;</span></a>
        </div>
    </div>
    <div class="hero-gallery">
        <?php $__currentLoopData = [
            4 => [572, 349, 'Operator mengemudikan combine harvester oranye di sawah'],
            1 => [1536, 1024, 'Petani mengumpulkan gabah di sawah berlatar pegunungan'],
            2 => [640, 428, 'Dua petani di antara padi yang menguning'],
            6 => [700, 466, 'Pisau pemotong combine harvester merah di tengah tanaman padi'],
            3 => [480, 320, 'Petani merontokkan bulir padi secara manual'],
            5 => [675, 450, 'Mesin panen putih menyusuri petak sawah'],
            7 => [738, 369, 'Combine harvester memanen padi di samping jalur yang sudah dipotong'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $number => [$width, $height, $description]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div data-photo class="hero-card hero-card-<?php echo e($number); ?>">
                <img src="<?php echo e(asset("images/bahan-leading-page/foto-{$number}.webp")); ?>"
                    width="<?php echo e($width); ?>" height="<?php echo e($height); ?>" alt="<?php echo e($description); ?>"
                    <?php if($loop->index >= 4): ?> loading="lazy" <?php endif; ?> <?php if($loop->first): ?> fetchpriority="high" <?php endif; ?>>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/landing/hero.blade.php ENDPATH**/ ?>