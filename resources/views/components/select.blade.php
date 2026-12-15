@props([
    'name',
    'label',
    'options' => [], // [['value' => '...', 'label' => '...', 'icon' => null]]
    'value' => '',
    'required' => false,
    'disabled' => false,
    'error' => null,
])

@php
    $selectedValue = (string) old($name, $value);
    $fieldError = $error ?? ($errors->has($name) ? $errors->first($name) : null);
@endphp

<div
    x-data="{
        open: false,
        selected: @js($selectedValue),
        options: @js($options),
        activeIndex: -1,
        menuStyle: '',
        get selectedLabel() {
            const found = this.options.find(o => String(o.value) === String(this.selected));
            return found ? found.label : '';
        },
        toggle() {
            if (@js($disabled)) return;
            this.open ? this.close() : this.openMenu();
        },
        openMenu() {
            this.open = true;
            this.activeIndex = Math.max(0, this.options.findIndex(o => String(o.value) === String(this.selected)));
            this.$nextTick(() => this.positionMenu());
        },
        close() {
            this.open = false;
        },
        choose(opt) {
            this.selected = String(opt.value);
            this.close();
            this.$refs.button?.focus();
            this.$dispatch('select-change', { name: @js($name), value: this.selected });
        },
        positionMenu() {
            const trigger = this.$refs.button;
            const menu = this.$refs.menu;
            if (!trigger || !menu) return;
            const rect = trigger.getBoundingClientRect();
            const vh = window.innerHeight;
            let top = rect.bottom + 6;
            const maxH = 260;
            if (top + maxH > vh - 12 && rect.top - maxH - 6 > 12) {
                top = rect.top - Math.min(menu.scrollHeight, maxH) - 6;
            }
            this.menuStyle = `position: fixed; top: ${top}px; left: ${rect.left}px; width: ${Math.max(rect.width, 200)}px; z-index: 70;`;
        },
        onKeydown(event) {
            if (!this.open) {
                if (['ArrowDown', 'Enter', ' '].includes(event.key)) {
                    event.preventDefault();
                    this.openMenu();
                }
                return;
            }
            if (event.key === 'Escape') {
                event.preventDefault();
                this.close();
                this.$refs.button?.focus();
            } else if (event.key === 'ArrowDown') {
                event.preventDefault();
                this.activeIndex = (this.activeIndex + 1) % this.options.length;
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                this.activeIndex = (this.activeIndex - 1 + this.options.length) % this.options.length;
            } else if (event.key === 'Enter' && this.activeIndex >= 0) {
                event.preventDefault();
                this.choose(this.options[this.activeIndex]);
            }
        }
    }"
    @scroll.window="if (open) positionMenu()"
    @resize.window="if (open) positionMenu()"
    {{ $attributes->merge(['class' => 'w-full']) }}
>
    <input type="hidden" name="{{ $name }}" :value="selected" />

    <div class="relative">
        <button
            x-ref="button"
            type="button"
            @click="toggle()"
            @keydown="onKeydown($event)"
            @disabled($disabled)
            aria-haspopup="listbox"
            :aria-expanded="open ? 'true' : 'false'"
            class="m3-transition m3-focus-ring flex h-14 w-full items-center justify-between rounded-m3-input border bg-transparent px-4 pt-2 pb-1 text-left text-sm text-m3-on-surface cursor-pointer {{ $fieldError ? 'border-m3-danger' : 'border-m3-outline hover:border-m3-on-surface' }} {{ $disabled ? 'opacity-40 cursor-not-allowed' : '' }}"
        >
            <span class="truncate" x-text="selectedLabel || ''"></span>
            <span class="material-symbols-rounded text-[20px] text-m3-on-surface-variant m3-transition" :class="open ? 'rotate-180' : ''" aria-hidden="true">arrow_drop_down</span>
        </button>

        <span
            class="m3-transition pointer-events-none absolute bg-m3-surface px-1 text-m3-on-surface-variant"
            :class="(selected !== '' || open) ? 'top-0 left-3 -translate-y-1/2 text-xs text-m3-primary' : 'top-1/2 left-3 -translate-y-1/2 text-sm'"
        >
            {{ $label }}@if ($required)<span aria-hidden="true"> *</span>@endif
        </span>
    </div>

    <template x-teleport="body">
        <ul
            x-ref="menu"
            x-show="open"
            x-cloak
            x-transition.opacity.duration.150ms
            :style="menuStyle"
            @click.outside="close()"
            role="listbox"
            class="max-h-64 overflow-y-auto rounded-m3-dropdown bg-m3-surface-secondary py-2 shadow-m3-2"
        >
            <template x-for="(opt, idx) in options" :key="opt.value">
                <li
                    role="option"
                    :aria-selected="String(selected) === String(opt.value) ? 'true' : 'false'"
                    @click="choose(opt)"
                    @mouseenter="activeIndex = idx"
                    :class="{
                        'bg-m3-primary-container/60 text-m3-on-primary-container': String(selected) === String(opt.value),
                        'bg-m3-surface-hover': activeIndex === idx && String(selected) !== String(opt.value),
                    }"
                    class="m3-transition flex min-h-12 cursor-pointer items-center justify-between gap-3 px-4 text-sm text-m3-on-surface"
                >
                    <span class="flex items-center gap-3 truncate">
                        <span x-show="opt.icon" class="material-symbols-rounded text-[18px] text-m3-on-surface-variant" x-text="opt.icon" aria-hidden="true"></span>
                        <span x-text="opt.label"></span>
                    </span>
                    <span x-show="String(selected) === String(opt.value)" class="material-symbols-rounded text-[18px] text-m3-primary" aria-hidden="true">check</span>
                </li>
            </template>
        </ul>
    </template>

    @if ($fieldError)
        <p class="mt-1.5 flex items-center gap-1 px-4 text-xs text-m3-danger" role="alert">
            <span class="material-symbols-rounded text-[14px]" aria-hidden="true">error</span>
            <span>{{ $fieldError }}</span>
        </p>
    @endif
</div>
