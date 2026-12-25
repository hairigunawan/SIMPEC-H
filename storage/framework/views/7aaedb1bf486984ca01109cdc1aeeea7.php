<?php if(session('status')): ?>
    <div data-auth-success role="status" class="mt-4 flex items-start gap-3 rounded-xl bg-green-50 p-4 text-sm leading-6 text-green-900">
        <svg aria-hidden="true" class="size-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"/>
            <path pathLength="1" d="m7 12 3.5 3.5 6.5-7"/>
        </svg>
        <span><?php echo e(session('status')); ?></span>
    </div>
<?php endif; ?>
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/components/auth/status.blade.php ENDPATH**/ ?>