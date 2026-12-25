<section id="alur" class="px-5 py-16 sm:px-8 sm:py-32 lg:px-12">
    <div class="mx-auto grid max-w-[1440px] items-start gap-10 lg:grid-cols-[1.1fr_1fr] lg:gap-16">
        <div class="lg:sticky lg:top-28">
            <p class="section-label">Alur penyewaan</p>
            <h2 class="mt-6 max-w-xl text-[clamp(2rem,3.6vw,3.5rem)] leading-[1.08] tracking-[-0.06em]">Dirancang bersama petani dan pengelola alat di Desa Tungkaran.</h2>
            <figure data-image class="mt-8 overflow-hidden rounded-2xl">
                <img src="<?php echo e(asset('images/alat-bg.png')); ?>" width="1781" height="883" class="w-full" loading="lazy"
                     alt="Combine Harvester dan operator di lahan panen">
            </figure>
            <a href="#layanan" class="mt-6 inline-flex items-center gap-3 text-sm text-burnt-green underline decoration-line underline-offset-4">Lihat layanan <span aria-hidden="true">&#8594;</span></a>
        </div>
        <ol data-timeline class="relative">
            <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li data-step class="relative flex gap-5 pb-10 last:pb-0 lg:pb-14">
                    <?php if (! ($loop->last)): ?>
                        <span class="step-track" aria-hidden="true"><span data-progress></span></span>
                    <?php endif; ?>
                    <span class="step-number" aria-hidden="true"><?php echo e(sprintf('%02d', $loop->iteration)); ?></span>
                    <div data-step-copy class="pt-2">
                        <h3 class="flex items-center gap-3 text-lg font-semibold tracking-tight">
                            <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <path d="M4 13l5 5L20 6"/>
                            </svg>
                            <?php echo e($step['title']); ?>

                        </h3>
                        <p class="mt-2 max-w-md text-sm leading-7 text-body"><?php echo e($step['desc']); ?></p>
                    </div>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ol>
    </div>
</section>
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/landing/showcase.blade.php ENDPATH**/ ?>