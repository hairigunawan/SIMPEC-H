@props([
    'name',
    'title',
    'maxWidth' => 'sm:max-w-[520px]', // 400-560px
    'icon' => null,
])

<div
    x-data="{
        open: false,
        triggerEl: null,
        data: null,
        openDialog(event) {
            if (event?.detail?.name && event.detail.name !== @js($name)) return;
            this.triggerEl = document.activeElement;
            this.data = event?.detail?.data ?? @js($data ?? null);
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
    data="{@js($data ?? null)}"
    @open-dialog.window="openDialog($event)"
    @close-dialog.window="if (!$event.detail?.name || $event.detail.name === @js($name)) closeDialog()"
    @keydown.escape.window="closeDialog()"
>
    <template x-teleport="body">
        <div
            x-show="open"
            x-cloak
            class="fixed inset-0 z-80 flex items-end justify-center sm:items-center sm:p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="dialog-title-{{ $name }}"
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
                class="relative z-10 w-full rounded-t-m3-dialog bg-m3-surface p-6 shadow-m3-2 sm:min-w-[400px] {{ $maxWidth }} sm:rounded-m3-dialog"
            >
                <div class="flex items-start gap-3">
                    @if ($icon)
                        <span class="material-symbols-rounded mt-0.5 text-[24px] text-m3-primary" aria-hidden="true">{{ $icon }}</span>
                    @endif
                    <div class="min-w-0 flex-1">
                        <h2 id="dialog-title-{{ $name }}" class="text-2xl font-normal leading-8 text-m3-on-surface">
                            {{ $title }}
                        </h2>
                    </div>
                </div>

                <div class="mt-4 text-sm text-m3-on-surface-variant">
                    {{ $slot }}
                </div>

                @isset($actions)
                    <div class="mt-6 flex items-center justify-end gap-2">
                        {{ $actions }}
                    </div>
                @endisset
            </div>
        </div>
    </template>
</div>
