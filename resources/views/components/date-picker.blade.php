@props([
    'name' => 'date',
    'value' => null,
    'occupiedDates' => [], // ['2026-12-15', '2026-12-18']
    'label' => 'Pilih tanggal panen',
])

@php
    $initialDate = $value ?: now()->format('Y-m-d');
@endphp

<div
    x-data="{
        selected: @js($value ?? ''),
        occupied: @js($occupiedDates),
        viewYear: Number(@js(substr($initialDate, 0, 4))),
        viewMonth: Number(@js(substr($initialDate, 5, 2))) - 1,
        months: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
        daysHeader: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
        get monthLabel() {
            return `${this.months[this.viewMonth]} ${this.viewYear}`;
        },
        get cells() {
            const firstDay = new Date(this.viewYear, this.viewMonth, 1);
            const startOffset = (firstDay.getDay() + 6) % 7;
            const daysInMonth = new Date(this.viewYear, this.viewMonth + 1, 0).getDate();
            const list = [];
            for (let i = 0; i < startOffset; i++) list.push(null);
            for (let d = 1; d <= daysInMonth; d++) {
                const mm = String(this.viewMonth + 1).padStart(2, '0');
                const dd = String(d).padStart(2, '0');
                const iso = `${this.viewYear}-${mm}-${dd}`;
                list.push({
                    day: d,
                    iso,
                    isOccupied: this.occupied.includes(iso),
                    isSelected: this.selected === iso,
                });
            }
            return list;
        },
        prevMonth() {
            if (this.viewMonth === 0) {
                this.viewMonth = 11;
                this.viewYear--;
            } else {
                this.viewMonth--;
            }
        },
        nextMonth() {
            if (this.viewMonth === 11) {
                this.viewMonth = 0;
                this.viewYear++;
            } else {
                this.viewMonth++;
            }
        },
        pick(iso) {
            this.selected = iso;
            this.$dispatch('date-selected', { name: @js($name), value: iso });
        }
    }"
    class="w-full max-w-[340px] rounded-m3-card bg-m3-surface-secondary p-4 text-m3-on-surface"
>
    <input type="hidden" name="{{ $name }}" :value="selected" />

    <p class="px-2 text-xs font-medium text-m3-on-surface-variant">{{ $label }}</p>

    <div class="mt-2 flex items-center justify-between px-1">
        <span class="text-sm font-medium text-m3-on-surface" x-text="monthLabel"></span>
        <div class="flex items-center gap-1">
            <x-icon-button icon="chevron_left" label="Bulan sebelumnya" @click="prevMonth()" />
            <x-icon-button icon="chevron_right" label="Bulan berikutnya" @click="nextMonth()" />
        </div>
    </div>

    <div class="mt-2 grid grid-cols-7 text-center text-xs font-medium text-m3-on-surface-variant">
        <template x-for="h in daysHeader" :key="h">
            <div class="py-1.5" x-text="h"></div>
        </template>
    </div>

    <div class="mt-1 grid grid-cols-7 gap-y-1 text-center text-sm">
        <template x-for="(cell, idx) in cells" :key="idx">
            <div class="flex items-center justify-center">
                <template x-if="cell">
                    <button
                        type="button"
                        @click="pick(cell.iso)"
                        :aria-pressed="cell.isSelected ? 'true' : 'false'"
                        :aria-label="cell.iso + (cell.isOccupied ? ' (Sudah terisi jadwal)' : '')"
                        :class="{
                            'bg-m3-primary text-white font-medium': cell.isSelected,
                            'bg-m3-primary-container text-m3-on-primary-container font-medium': !cell.isSelected && cell.isOccupied,
                            'text-m3-on-surface hover:bg-m3-surface-hover': !cell.isSelected && !cell.isOccupied,
                        }"
                        class="m3-transition m3-focus-ring relative flex size-9 flex-col items-center justify-center rounded-full text-xs cursor-pointer"
                    >
                        <span x-text="cell.day"></span>
                        <span
                            x-show="cell.isOccupied"
                            :class="cell.isSelected ? 'bg-white' : 'bg-m3-primary'"
                            class="absolute bottom-1 size-1 rounded-full"
                            aria-hidden="true"
                        ></span>
                    </button>
                </template>
            </div>
        </template>
    </div>

    <div class="mt-3 flex items-center gap-4 border-t border-m3-outline-variant px-2 pt-3 text-xs text-m3-on-surface-variant">
        <span class="inline-flex items-center gap-1.5">
            <span class="size-2 rounded-full bg-m3-primary" aria-hidden="true"></span>
            Tanggal terisi jadwal
        </span>
    </div>
</div>
