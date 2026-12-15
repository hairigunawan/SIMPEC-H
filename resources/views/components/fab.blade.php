@props([
    'icon' => 'add',
    'label' => 'Catat Karung',
    'href' => null,
])

@if ($href)
    <a
        href="{{ $href }}"
        aria-label="{{ $label }}"
        {{ $attributes->merge(['class' => 'm3-transition m3-focus-ring fixed right-4 bottom-6 z-40 inline-flex h-14 items-center gap-3 rounded-m3-fab bg-m3-primary-container px-5 text-sm font-medium text-m3-on-primary-container shadow-m3-2 hover:brightness-95 active:scale-[0.98] min-[840px]:hidden']) }}
    >
        <span class="material-symbols-rounded text-[24px]" aria-hidden="true">{{ $icon }}</span>
        <span>{{ $label }}</span>
    </a>
@else
    <button
        type="button"
        aria-label="{{ $label }}"
        {{ $attributes->merge(['class' => 'm3-transition m3-focus-ring fixed right-4 bottom-6 z-40 inline-flex h-14 items-center gap-3 rounded-m3-fab bg-m3-primary-container px-5 text-sm font-medium text-m3-on-primary-container shadow-m3-2 hover:brightness-95 active:scale-[0.98] min-[840px]:hidden cursor-pointer']) }}
    >
        <span class="material-symbols-rounded text-[24px]" aria-hidden="true">{{ $icon }}</span>
        <span>{{ $label }}</span>
    </button>
@endif
