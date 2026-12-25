<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, interactive-widget=resizes-content">
    <meta name="theme-color" content="#F3EEE3">
    <title><?php echo $__env->yieldContent('title'); ?></title>
    <style>@view-transition { navigation: auto; }</style>
    <script>
        (() => {
            function direction(previous, current) {
                const { login, register, recovery, admin, supervisor, otp } = document.body.dataset;
                const accounts = [login, admin, supervisor];
                if (accounts.includes(previous) && accounts.includes(current) && previous !== current) {
                    return accounts.indexOf(previous) < accounts.indexOf(current) ? 'forward' : 'backward';
                }
                if (previous === otp && current === register) return 'backward';
                if (previous === login && current === register) return 'forward';
                if (previous === register && current === login) return 'backward';
                if (previous === login && current === recovery) return 'up';
                if (previous === recovery && current === login) return 'down';
            }

            window.addEventListener('pagereveal', event => {
                const root = document.body;
                const transition = event.viewTransition;
                if (!transition || !root) return;
                const previous = window.navigation?.activation?.from?.url;
                const move = previous && direction(new URL(previous).pathname, location.pathname);
                if (!move || root.querySelector('[data-auth-error], [data-auth-success]') ||
                    matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    // Skipping intentionally rejects ready in Chromium.
                    transition.ready.catch(() => {});
                    transition.skipTransition();
                    return;
                }
                document.documentElement.dataset.authTransition = move;
                const clear = () => delete document.documentElement.dataset.authTransition;
                transition.finished.then(clear, clear);
            });
        })();
    </script>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/css/auth-motion.css', 'resources/js/app.js', 'resources/js/animations/auth/index.js']); ?>
</head>
<body class="min-h-dvh bg-cream font-sans text-ink antialiased" data-auth-page="<?php echo e(request()->route()->getName()); ?>"
      data-login="<?php echo e(route('login', [], false)); ?>" data-register="<?php echo e(route('register', [], false)); ?>"
      data-admin="<?php echo e(route('admin.login', [], false)); ?>" data-supervisor="<?php echo e(route('supervisor.login', [], false)); ?>"
      data-otp="<?php echo e(route('register.otp', [], false)); ?>" data-recovery="<?php echo e(route('password.request', [], false)); ?>">
    <a class="skip-link" href="#konten-utama">Lewati ke konten utama</a>
    <main id="konten-utama">
        <div data-auth-surface>
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>
</body>
</html>
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/layouts/auth.blade.php ENDPATH**/ ?>