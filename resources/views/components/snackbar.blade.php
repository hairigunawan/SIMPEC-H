@props([
    'initialMessage' => null,
])

<div
    x-data
    x-init="
        @if ($initialMessage)
            $store.snackbar.show(@js($initialMessage));
        @endif
    "
    x-show="$store.snackbar.open"
    x-cloak
    x-transition.opacity.duration.200ms
    role="status"
    aria-live="polite"
    class="fixed bottom-6 left-6 z-90 flex min-h-12 max-w-[calc(100vw-3rem)] items-center justify-between gap-4 rounded-xl bg-m3-inverse-surface px-4 py-3 text-sm text-m3-inverse-on-surface shadow-m3-2 sm:min-w-[320px]"
>
    <span x-text="$store.snackbar.message"></span>
    <button
        type="button"
        @click="$store.snackbar.close()"
        aria-label="Tutup notifikasi"
        class="m3-focus-ring inline-flex size-8 shrink-0 items-center justify-center rounded-full text-m3-inverse-on-surface/80 hover:bg-white/10 hover:text-white cursor-pointer"
    >
        <span class="material-symbols-rounded text-[18px]" aria-hidden="true">close</span>
    </button>
</div>
