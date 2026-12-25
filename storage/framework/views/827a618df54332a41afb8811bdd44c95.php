<header class="harvest-nav" data-landing-nav>
    <a class="harvest-brand" href="#beranda" aria-label="SIMPEC-H, ke beranda">
        <img src="<?php echo e(asset('images/logo.png')); ?>" alt="SIMPEC-H">
    </a>
    <button class="harvest-toggle" type="button" aria-label="Menu utama" aria-expanded="false" aria-controls="harvest-panel">
        <span></span><span></span><span></span>
    </button>
    <nav id="harvest-panel" aria-label="Navigasi utama">
        <div class="harvest-links">
            <span data-nav-indicator aria-hidden="true"></span>
            <?php $__currentLoopData = ['beranda' => 'Beranda', 'tentang' => 'Tentang', 'layanan' => 'Layanan', 'alur' => 'Alur', 'faq' => 'FAQ']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="#<?php echo e($id); ?>" <?php if($loop->first): ?> aria-current="location" <?php endif; ?>><?php echo e($label); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="harvest-actions">
            <?php if(auth()->guard()->guest()): ?>
                <div class="harvest-login">
                    <button type="button" aria-expanded="false" aria-controls="harvest-roles">
                        Masuk
                        <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div id="harvest-roles">
                        <a href="<?php echo e(route('login')); ?>" aria-label="Login Petani">Petani</a>
                        <a href="<?php echo e(route('supervisor.login')); ?>" aria-label="Login Pengawas">Pengawas</a>
                        <a href="<?php echo e(route('admin.login')); ?>" aria-label="Login Admin">Admin</a>
                    </div>
                </div>
                <a class="harvest-cta" href="<?php echo e(route('register')); ?>">
                    Daftar Petani
                    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 19 19 5M6 5h13v13"/></svg>
                </a>
            <?php else: ?>
                <a class="harvest-cta" href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
            <?php endif; ?>
        </div>
    </nav>
</header>
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/components/landing/navbar.blade.php ENDPATH**/ ?>