@props([
    'tabs' => [], // [['id' => 'tab1', 'label' => 'Semua', 'badge' => null]]
    'active' => null,
])

@php
    $initialTab = $active ?? ($tabs[0]['id'] ?? '');
@endphp

<div x-data="{ activeTab: @js($initialTab) }" {{ $attributes }}>
    <div role="tablist" class="flex gap-1 overflow-x-auto border-b border-m3-outline-variant">
        @foreach ($tabs as $tab)
            <button
                type="button"
                role="tab"
                @click="activeTab = '{{ $tab['id'] }}'"
                :aria-selected="activeTab === '{{ $tab['id'] }}' ? 'true' : 'false'"
                :class="activeTab === '{{ $tab['id'] }}'
                    ? 'border-m3-primary text-m3-primary font-medium'
                    : 'border-transparent text-m3-on-surface-variant hover:bg-m3-surface-hover hover:text-m3-on-surface'"
                class="m3-transition m3-focus-ring relative inline-flex h-12 shrink-0 items-center gap-2 border-b-[3px] px-4 text-sm whitespace-nowrap cursor-pointer"
            >
                <span>{{ $tab['label'] }}</span>
                @if (! empty($tab['badge']))
                    <span class="rounded-full bg-m3-primary-container px-2 py-0.5 text-xs font-medium text-m3-on-primary-container">
                        {{ $tab['badge'] }}
                    </span>
                @endif
            </button>
        @endforeach
    </div>

    <div class="pt-4">
        {{ $slot }}
    </div>
</div>
