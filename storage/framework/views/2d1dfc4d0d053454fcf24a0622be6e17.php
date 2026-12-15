<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'name',
    'title',
    'maxWidth' => 'sm:max-w-[520px]', // 400-560px
    'icon' => null,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'name',
    'title',
    'maxWidth' => 'sm:max-w-[520px]', // 400-560px
    'icon' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div
    x-data="{
        open: false,
        triggerEl: null,
        data: null,
        openDialog(event) {
            if (event?.detail?.name && event.detail.name !== <?php echo \Illuminate\Support\Js::from($name)->toHtml() ?>) return;
            this.triggerEl = document.activeElement;
            this.data = event?.detail?.data ?? <?php echo \Illuminate\Support\Js::from($data ?? null)->toHtml() ?>;
            this.open = true;
            document.body.classList.add('overflow-hidden');
            this.$nextTick(() => {
                const focusables = this.focusables();
                if (focusables.length) focusables[0].focus();
            });
        },
        closeDialog() {
            if (!this.open) return;
            this.open = false;
            document.body.classList.remove('overflow-hidden');
            this.$nextTick(() => this.triggerEl?.focus?.());
        },
        focusables() {
            return Array.from(this.$refs.panel?.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]') ?? [])
                .filter(element => element.getAttribute('tabindex') !== '-1');
        },
        trapTab(event) {
            const list = this.focusables();
            if (!list.length) return;
            const first = list[0];
            const last = list[list.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    }"
    data="{<?php echo \Illuminate\Support\Js::from($data ?? null)->toHtml() ?>}"
    @open-dialog.window="openDialog($event)"
    @close-dialog.window="if (!$event.detail?.name || $event.detail.name === <?php echo \Illuminate\Support\Js::from($name)->toHtml() ?>) closeDialog()"
    @keydown.escape.window="closeDialog()"
>
    <template x-teleport="body">
        <div
            x-show="open"
            x-cloak
            class="fixed inset-0 z-80 flex items-end justify-center sm:items-center sm:p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="dialog-title-<?php echo e($name); ?>"
        >
            <div
                x-show="open"
                x-transition.opacity.duration.200ms
                @click="closeDialog()"
                class="fixed inset-0 bg-m3-scrim"
                aria-hidden="true"
            ></div>

            <div
                x-ref="panel"
                x-show="open"
                x-transition.duration.200ms
                @keydown.tab="trapTab($event)"
                class="relative z-10 w-full rounded-t-m3-dialog bg-m3-surface p-6 shadow-m3-2 sm:min-w-[400px] <?php echo e($maxWidth); ?> sm:rounded-m3-dialog"
            >
                <div class="flex items-start gap-3">
                    <?php if($icon): ?>
                        <span class="material-symbols-rounded mt-0.5 text-[24px] text-m3-primary" aria-hidden="true"><?php echo e($icon); ?></span>
                    <?php endif; ?>
                    <div class="min-w-0 flex-1">
                        <h2 id="dialog-title-<?php echo e($name); ?>" class="text-2xl font-normal leading-8 text-m3-on-surface">
                            <?php echo e($title); ?>

                        </h2>
                    </div>
                </div>

                <div class="mt-4 text-sm text-m3-on-surface-variant">
                    <?php echo e($slot); ?>

                </div>

                <?php if(isset($actions)): ?>
                    <div class="mt-6 flex items-center justify-end gap-2">
                        <?php echo e($actions); ?>

                    </div>
                <?php endif; ?>
            </div>
        </div>
    </template>
</div>
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/components/dialog.blade.php ENDPATH**/ ?>