<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#F3EEE3">
    <meta name="description" content="SIMPEC-H membantu petani Desa Tungkaran dan wilayah layanan mengajukan sewa Combine Harvester, memantau pembayaran, dan melihat bagi hasil secara transparan.">
    <title><?php echo $__env->yieldContent('title', 'SIMPEC-H — Penyewaan Combine Harvester Desa Tungkaran'); ?></title>
    <?php if(request()->routeIs('landing')): ?>
        <link rel="preload" as="image" href="<?php echo e(asset('images/bahan-leading-page/foto-4.webp')); ?>" fetchpriority="high">
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/css/landing-motion.css', 'resources/js/animations/index.js']); ?>
    <?php else: ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php endif; ?>
</head>
<body class="<?php echo e(request()->routeIs('landing') ? 'landing-page' : 'backdrop-blur-sm cursor-all-scroll'); ?> min-h-screen bg-cream font-sans text-ink antialiased">
    <a class="skip-link" href="#konten-utama">Lewati ke konten utama</a>

    <?php if (empty(trim($__env->yieldContent('hide-navigation')))): ?>
    <?php if(request()->routeIs('landing')): ?>
        <?php if (isset($component)) { $__componentOriginal07378711808f32dedec5e6e0492d9127 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal07378711808f32dedec5e6e0492d9127 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.landing.navbar','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('landing.navbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal07378711808f32dedec5e6e0492d9127)): ?>
<?php $attributes = $__attributesOriginal07378711808f32dedec5e6e0492d9127; ?>
<?php unset($__attributesOriginal07378711808f32dedec5e6e0492d9127); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal07378711808f32dedec5e6e0492d9127)): ?>
<?php $component = $__componentOriginal07378711808f32dedec5e6e0492d9127; ?>
<?php unset($__componentOriginal07378711808f32dedec5e6e0492d9127); ?>
<?php endif; ?>
    <?php else: ?>
    <header class="site-header absolute inset-x-0 top-0 z-40 px-4 pt-4 sm:px-8 lg:px-12">
        <div class="site-header-inner mx-auto flex max-w-[1440px] items-center justify-between gap-4 <?php echo e(request()->routeIs('landing') ? 'px-0 py-0' : 'rounded-full border border-white/15 bg-burnt-green/95 px-4 py-3 shadow-lg shadow-black/10 backdrop-blur-xl sm:px-6'); ?>">
            <a href="#beranda" aria-label="SIMPEC-H, ke beranda">
                <img src="<?php echo e(asset(request()->routeIs('landing') ? 'images/logo.png' : 'images/logo2.png')); ?>" alt="Logo SIMPEC-H" class="h-9 w-auto sm:h-10">
            </a>

            <nav id="site-navigation" data-open="false" class="site-navigation" aria-label="Navigasi utama">
                <a href="#beranda">Beranda</a>
                <a href="#tentang">Tentang</a>
                <a href="#layanan">Layanan</a>
                <a href="#alur">Alur</a>
                <a href="#faq">FAQ</a>
                <?php if(auth()->guard()->guest()): ?>
                    <a href="<?php echo e(route('login')); ?>" class="site-navigation-account site-navigation-account-first xl:hidden">Masuk sebagai petani</a>
                    <a href="<?php echo e(route('supervisor.login')); ?>" class="site-navigation-account xl:hidden">Masuk sebagai pengawas</a>
                    <a href="<?php echo e(route('admin.login')); ?>" class="site-navigation-account xl:hidden">Masuk sebagai admin</a>
                <?php else: ?>
                    <a href="<?php echo e(route('dashboard')); ?>" class="site-navigation-account xl:hidden">Dashboard</a>
                <?php endif; ?>
            </nav>

            <div class="flex items-center gap-2 sm:gap-3">
                <div class="hidden items-center gap-2 xl:flex">
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('dashboard')); ?>" class="site-header-register inline-flex min-h-10 items-center justify-center whitespace-nowrap rounded-full px-5 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 <?php echo e(request()->routeIs('landing') ? 'bg-burnt-green text-white hover:bg-forest focus-visible:outline-landing-navy' : 'bg-cream text-burnt-green hover:bg-white focus-visible:outline-cream'); ?>">Dashboard</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="site-header-account inline-flex min-h-10 items-center justify-center whitespace-nowrap rounded-full px-4 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 <?php echo e(request()->routeIs('landing') ? 'text-landing-navy hover:bg-landing-navy/10 hover:text-landing-navy focus-visible:outline-landing-navy' : 'text-white/90 hover:bg-white/10 hover:text-white focus-visible:outline-cream'); ?>">Masuk</a>
                        <a href="<?php echo e(route('supervisor.login')); ?>" class="site-header-account inline-flex min-h-10 items-center justify-center whitespace-nowrap rounded-full px-4 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 <?php echo e(request()->routeIs('landing') ? 'text-landing-navy hover:bg-landing-navy/10 hover:text-landing-navy focus-visible:outline-landing-navy' : 'text-white/90 hover:bg-white/10 hover:text-white focus-visible:outline-cream'); ?>">Pengawas</a>
                        <a href="<?php echo e(route('admin.login')); ?>" class="site-header-account inline-flex min-h-10 items-center justify-center whitespace-nowrap rounded-full px-4 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 <?php echo e(request()->routeIs('landing') ? 'text-landing-navy hover:bg-landing-navy/10 hover:text-landing-navy focus-visible:outline-landing-navy' : 'text-white/90 hover:bg-white/10 hover:text-white focus-visible:outline-cream'); ?>">Admin</a>
                        <a href="<?php echo e(route('register')); ?>" class="site-header-register inline-flex min-h-10 items-center justify-center whitespace-nowrap rounded-full px-5 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 <?php echo e(request()->routeIs('landing') ? 'bg-burnt-green text-white hover:bg-forest focus-visible:outline-landing-navy' : 'bg-cream text-burnt-green hover:bg-white focus-visible:outline-cream'); ?>">Daftar Petani</a>
                    <?php endif; ?>
                </div>
                <button id="menu-toggle" type="button" class="grid size-10 place-items-center rounded-full border transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 xl:hidden <?php echo e(request()->routeIs('landing') ? 'border-landing-navy/30 text-landing-navy hover:bg-landing-navy/10 focus-visible:outline-landing-navy' : 'border-white/30 text-white hover:bg-white/10 focus-visible:outline-cream'); ?>" aria-label="Buka menu" aria-expanded="false" aria-controls="site-navigation">
                    <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round">
                        <path d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </header>
    <?php endif; ?>
    <?php endif; ?>

    <main id="konten-utama">
        <?php echo $__env->yieldContent('content'); ?>
    </main>
</body>
</html>
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/layouts/landing.blade.php ENDPATH**/ ?>