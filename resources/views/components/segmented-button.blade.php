@props([
    'items' => [], // [['value' => 'week', 'label' => 'Minggu'], ...]
    'active' => null,
    'name' => 'segment',
])

<div
    x-data="{ selected: @js($active ?? ($items[0]['value'] ?? '')) }"
    role="group"
    {{ $attributes->merge(['class' => 'inline-flex overflow-hidden rounded-full border border-m3-outline bg-m3-surface']) }}
>
    @foreach ($items as $index => $item)
        @php
            $value = $item['value'];
            $label = $item['label'];
        @endphp
        <button
            type="button"
            @click="selected = '{{ $value }}'; $dispatch('segment-change', { name: '{{ $name }}', value: '{{ $value }}' })"
            :class="selected === '{{ $value }}'
                ? 'bg-m3-primary-container text-m3-on-primary-container font-medium'
                : 'bg-transparent text-m3-on-surface-variant hover:bg-m3-surface-hover'"
            :aria-pressed="selected === '{{ $value }}' ? 'true' : 'false'"
            class="m3-transition m3-focus-ring inline-flex h-10 items-center gap-1.5 px-4 text-sm whitespace-nowrap cursor-pointer {{ $index > 0 ? 'border-l border-m3-outline' : '' }}"
        >
            <span x-show="selected === '{{ $value }}'" class="material-symbols-rounded text-[18px]" aria-hidden="true">check</span>
            <span>{{ $label }}</span>
        </button>
    @endforeach
</div>
