@props([
    'align' => 'right', // left, right
    'width' => 'min-w-[200px]',
])

<div
    x-data="{
        open: false,
        activeIndex: -1,
        menuStyle: '',
        items() {
            return Array.from(this.$refs.menu?.querySelectorAll('[role=menuitem]:not([disabled])') ?? []);
        },
        toggle() {
            this.open ? this.close() : this.openMenu();
        },
        openMenu() {
            this.open = true;
            this.activeIndex = -1;
            this.$nextTick(() => {
                this.positionMenu();
            });
        },
        close() {
            this.open = false;
            this.activeIndex = -1;
        },
        positionMenu() {
            const trigger = this.$refs.trigger;
            const menu = this.$refs.menu;
            if (!trigger || !menu) return;

            const rect = trigger.getBoundingClientRect();
            const menuRect = menu.getBoundingClientRect();
            const vw = window.innerWidth;
            const vh = window.innerHeight;
            const gap = 6;

            let top = rect.bottom + gap;
            if (top + menuRect.height > vh - 12 && rect.top - menuRect.height - gap > 12) {
                top = rect.top - menuRect.height - gap;
            }

            let left = @js($align) === 'left' ? rect.left : rect.right - menuRect.width;
            if (left + menuRect.width > vw - 12) left = vw - menuRect.width - 12;
            if (left < 12) left = 12;

            this.menuStyle = `position: fixed; top: ${top}px; left: ${left}px; z-index: 70;`;
        },
        focusItem(index) {
            const list = this.items();
            if (!list.length) return;
            this.activeIndex = (index + list.length) % list.length;
            list[this.activeIndex]?.focus();
        },
        onKeydown(event) {
            if (!this.open) {
                if (['ArrowDown', 'Enter', ' '].includes(event.key)) {
                    event.preventDefault();
                    this.openMenu();
                    this.$nextTick(() => this.focusItem(0));
                }
                return;
            }
            if (event.key === 'Escape') {
                event.preventDefault();
                this.close();
                this.$refs.trigger?.querySelector('button, a')?.focus();
            } else if (event.key === 'ArrowDown') {
                event.preventDefault();
                this.focusItem(this.activeIndex + 1);
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                this.focusItem(this.activeIndex - 1);
            }
        }
    }"
    @keydown.window="if (open && $event.key === 'Escape') { close(); $refs.trigger?.querySelector('button, a')?.focus(); }"
    @scroll.window="if (open) positionMenu()"
    @resize.window="if (open) positionMenu()"
    @click.outside="close()"
    {{ $attributes->merge(['class' => 'relative inline-flex']) }}
>
    <div x-ref="trigger" @click="toggle()" @keydown="onKeydown($event)">
        {{ $trigger }}
    </div>

    <template x-teleport="body">
        <div
            x-ref="menu"
            x-show="open"
            x-cloak
            x-transition.opacity.duration.150ms
            :style="menuStyle"
            @click.outside="close()"
            @keydown="onKeydown($event)"
            role="menu"
            class="{{ $width }} overflow-hidden rounded-m3-dropdown bg-m3-surface-secondary py-2 shadow-m3-2"
        >
            {{ $slot }}
        </div>
    </template>
</div>
