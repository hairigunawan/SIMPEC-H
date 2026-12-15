@extends('layouts.supervisor')

@section('title', 'Jadwal Pemanenan — SIMPEC-H')
@section('eyebrow', 'Jadwal disepakati')
@section('heading', 'Jadwal pemanenan')
@section('description', 'Pilih tanggal untuk melihat petugas dan alat, atau buka tampilan Agenda untuk semua jadwal pada bulan yang sedang ditampilkan.')

@section('content')
    <div class="grid items-start gap-3 xl:grid-cols-[minmax(0,1fr)_300px]">
        <section class="min-w-0 overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface text-admin-ink shadow-admin-card" aria-label="Kalender jadwal pemanenan">
            <header class="flex flex-col gap-2.5 border-b border-admin-line px-3 py-2.5 sm:px-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center gap-2">
                    <button type="button" id="calendar-prev" class="grid size-9 shrink-0 place-items-center rounded-full border border-admin-line text-admin-muted transition hover:bg-admin-page hover:text-admin-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue" aria-label="Bulan sebelumnya">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m14 6-6 6 6 6"/></svg>
                    </button>
                    <div class="min-w-36 flex-1 text-center sm:flex-none sm:text-left">
                        <p id="calendar-month" class="text-sm font-semibold leading-tight tracking-tight text-admin-ink sm:text-base"></p>
                        <p id="calendar-count" class="mt-0.5 text-[11px] leading-tight text-admin-muted"></p>
                    </div>
                    <button type="button" id="calendar-next" class="grid size-9 shrink-0 place-items-center rounded-full border border-admin-line text-admin-muted transition hover:bg-admin-page hover:text-admin-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue" aria-label="Bulan berikutnya">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m10 6 6 6-6 6"/></svg>
                    </button>
                    <button type="button" id="calendar-today" class="ml-1 inline-flex min-h-9 shrink-0 items-center rounded-full border border-admin-line px-3 text-xs font-medium text-admin-ink transition hover:bg-admin-page focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">Hari ini</button>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <div class="inline-flex rounded-full bg-admin-page p-1" role="group" aria-label="Tampilan kalender">
                        <button type="button" data-calendar-view="month" aria-pressed="true" class="min-h-8 rounded-full bg-admin-ink px-3.5 text-xs font-semibold text-white transition">Bulan</button>
                        <button type="button" data-calendar-view="agenda" aria-pressed="false" class="min-h-8 rounded-full px-3.5 text-xs font-semibold text-admin-muted transition">Agenda</button>
                    </div>
                    <button type="button" data-open-add-schedule class="inline-flex min-h-9 items-center gap-1.5 rounded-full bg-admin-blue px-3.5 text-xs font-semibold text-white transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                        Tambah Jadwal
                    </button>
                </div>
            </header>

            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 border-b border-admin-line bg-admin-page/60 px-3 py-1.5 text-[11px] text-admin-muted sm:px-4" aria-hidden="true">
                <span class="inline-flex items-center gap-1.5"><span class="size-2 rounded-full bg-admin-blue"></span>Terjadwal</span>
                <span class="inline-flex items-center gap-1.5"><span class="size-2 rounded-full bg-emerald-500"></span>Selesai</span>
                <span class="inline-flex items-center gap-1.5"><span class="grid size-4 place-items-center rounded-full bg-admin-ink text-[8px] font-semibold text-white">•</span>Hari ini</span>
            </div>

            <div id="calendar-month-view">
                <div class="grid grid-cols-7 border-b border-admin-line bg-admin-page text-center text-[10px] font-medium text-admin-muted sm:text-[11px]" aria-hidden="true">
                    @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $day)
                        <div class="py-1.5 sm:py-2">{{ $day }}</div>
                    @endforeach
                </div>
                <div id="calendar-grid" class="grid grid-cols-7" role="group" aria-label="Tanggal pada bulan terpilih"></div>
            </div>

            <div id="calendar-agenda" class="hidden">
                <div id="agenda-list" class="space-y-4 p-3 sm:p-4"></div>
            </div>
        </section>

        <aside class="min-w-0 rounded-admin-card border border-admin-line bg-admin-surface p-4 text-admin-ink shadow-admin-card xl:sticky xl:top-24" aria-label="Jadwal pada tanggal terpilih">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <h2 class="flex items-center gap-2 text-sm font-semibold text-admin-ink">
                        Jadwal terpilih
                        <span id="selected-count" class="rounded-full bg-admin-page px-2 py-0.5 text-[11px] font-semibold tabular-nums text-admin-muted">0</span>
                    </h2>
                    <p id="selected-date-label" class="mt-1 text-xs leading-5 text-admin-muted">Pilih tanggal pada kalender</p>
                </div>
            </div>
            <div id="selected-schedule-list" class="mt-4 space-y-2.5"></div>
        </aside>
    </div>

    <dialog id="add-schedule-dialog" class="fixed inset-0 m-auto max-h-[calc(100dvh-2rem)] w-[min(520px,calc(100vw-2rem))] overflow-y-auto rounded-admin-card border border-admin-line bg-admin-surface p-0 shadow-2xl backdrop:bg-slate-950/70">
        <form method="POST" action="{{ route('supervisor.harvests.schedule.store') }}" class="p-5">
            @csrf
            <div class="flex items-start justify-between gap-3 border-b border-admin-line pb-4">
                <div><h2 class="text-sm font-semibold text-admin-ink">Tambah jadwal pemanenan</h2><p class="mt-1 text-xs text-admin-muted">Tentukan petani, petugas, alat, dan waktu.</p></div>
                <button type="button" data-close-dialog="add-schedule-dialog" class="grid size-8 place-items-center rounded-admin-control border border-admin-line text-lg text-admin-muted transition hover:bg-admin-page">×</button>
            </div>
            <div class="grid gap-4 py-5 sm:grid-cols-2">
                <label class="grid gap-2 text-xs font-medium text-admin-muted sm:col-span-2">Petani
                    <select name="farmer_id" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm"><option value="">Pilih petani</option>@foreach ($farmers as $farmer)<option value="{{ $farmer->id }}">{{ $farmer->nama_lengkap }} — {{ $farmer->desa }}</option>@endforeach</select>
                </label>
                <label class="grid gap-2 text-xs font-medium text-admin-muted">Operator
                    <select name="operator_id" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm"><option value="">Pilih operator</option>@foreach ($operators as $operator)<option value="{{ $operator->id }}">{{ $operator->nama_lengkap }}</option>@endforeach</select>
                </label>
                <label class="grid gap-2 text-xs font-medium text-admin-muted">Pembantu operator / pengarungan
                    <select name="helper_id" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm"><option value="">Pilih pembantu</option>@foreach ($helpers as $helper)<option value="{{ $helper->id }}">{{ $helper->nama_lengkap }}</option>@endforeach</select>
                </label>
                <label class="grid gap-2 text-xs font-medium text-admin-muted sm:col-span-2">Alat
                    <select name="machine_id" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm"><option value="">Pilih alat</option>@foreach ($machines as $machine)<option value="{{ $machine->id }}">{{ $machine->unit_code }} — {{ $machine->name }}</option>@endforeach</select>
                </label>
                <label class="grid gap-2 text-xs font-medium text-admin-muted sm:col-span-2">Tanggal dan waktu
                    <input id="schedule-datetime" type="datetime-local" name="scheduled_at" required min="{{ now()->format('Y-m-d\\TH:i') }}" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
                </label>
                <label class="grid gap-2 text-xs font-medium text-admin-muted sm:col-span-2">Catatan kesepakatan
                    <textarea name="decision_notes" rows="3" maxlength="2000" placeholder="Opsional" class="rounded-admin-control border border-admin-line px-3 py-2 text-sm"></textarea>
                </label>
            </div>
            <div class="flex justify-end gap-2 border-t border-admin-line pt-4">
                <button type="button" data-close-dialog="add-schedule-dialog" class="min-h-10 rounded-admin-control border border-admin-line px-4 text-sm text-admin-ink transition hover:bg-admin-page">Batal</button>
                <button type="submit" class="min-h-10 rounded-admin-control bg-admin-blue px-4 text-sm font-semibold text-white transition hover:bg-blue-700">Simpan jadwal</button>
            </div>
        </form>
    </dialog>

    @foreach ($calendarRequests as $request)
        @if ($request->status === \App\Models\HarvestRequest::STATUS_SCHEDULED)
            <dialog id="edit-schedule-{{ $request->id }}" class="fixed inset-0 m-auto max-h-[calc(100dvh-2rem)] w-[min(520px,calc(100vw-2rem))] overflow-y-auto rounded-admin-card border border-admin-line bg-admin-surface p-0 shadow-2xl backdrop:bg-slate-950/70">
                <form method="POST" action="{{ route('supervisor.harvests.schedule.update', $request) }}" class="p-5">
                    @csrf @method('PATCH')
                    <h2 class="border-b border-admin-line pb-4 text-sm font-semibold text-admin-ink">Ubah jadwal — {{ $request->farmer->nama_lengkap }}</h2>
                    <div class="grid gap-4 py-5 sm:grid-cols-2">
                        <label class="grid gap-2 text-xs font-medium text-admin-muted">Operator
                            <select name="operator_id" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">@foreach ($operators as $operator)<option value="{{ $operator->id }}" @selected($request->operator_id === $operator->id)>{{ $operator->nama_lengkap }}</option>@endforeach</select>
                        </label>
                        <label class="grid gap-2 text-xs font-medium text-admin-muted">Pembantu operator
                            <select name="helper_id" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">@foreach ($helpers as $helper)<option value="{{ $helper->id }}" @selected($request->helper_id === $helper->id)>{{ $helper->nama_lengkap }}</option>@endforeach</select>
                        </label>
                        <label class="grid gap-2 text-xs font-medium text-admin-muted sm:col-span-2">Alat
                            <select name="machine_id" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">@foreach ($machines as $machine)<option value="{{ $machine->id }}" @selected($request->machine_id === $machine->id)>{{ $machine->unit_code }} — {{ $machine->name }}</option>@endforeach</select>
                        </label>
                        <label class="grid gap-2 text-xs font-medium text-admin-muted sm:col-span-2">Tanggal dan waktu
                            <input type="datetime-local" name="scheduled_at" value="{{ $request->scheduled_at?->format('Y-m-d\\TH:i') }}" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
                        </label>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-admin-line pt-4">
                        <button type="button" data-close-dialog="edit-schedule-{{ $request->id }}" class="min-h-10 rounded-admin-control border border-admin-line px-4 text-sm text-admin-ink transition hover:bg-admin-page">Batal</button>
                        <button type="submit" class="min-h-10 rounded-admin-control bg-admin-blue px-4 text-sm font-semibold text-white transition hover:bg-blue-700">Simpan perubahan</button>
                    </div>
                </form>
            </dialog>

            <dialog id="complete-schedule-{{ $request->id }}" class="fixed inset-0 m-auto max-h-[calc(100dvh-2rem)] w-[min(440px,calc(100vw-2rem))] overflow-y-auto rounded-admin-card border border-admin-line bg-admin-surface p-0 shadow-2xl backdrop:bg-slate-950/70">
                <form method="POST" action="{{ route('supervisor.harvests.complete', $request) }}" class="p-5">
                    @csrf @method('PATCH')
                    <h2 class="text-sm font-semibold text-admin-ink">Selesaikan panen</h2>
                    <p class="mt-1 text-xs text-admin-muted">{{ $request->farmer->nama_lengkap }} · {{ $request->village }}</p>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <label class="grid gap-2 text-xs font-medium text-admin-muted">Tanggal panen
                            <input type="date" name="harvest_date" value="{{ now()->toDateString() }}" max="{{ now()->toDateString() }}" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
                        </label>
                        <label class="grid gap-2 text-xs font-medium text-admin-muted">Jumlah karung
                            <input type="number" name="bag_count" min="1" max="100000" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
                        </label>
                        <label class="grid gap-2 text-xs font-medium text-admin-muted sm:col-span-2">Hasil panen (kg)
                            <input type="number" name="harvest_kg" min="0.01" max="1000000" step="0.01" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
                        </label>
                    </div>
                    <div class="mt-5 flex justify-end gap-2 border-t border-admin-line pt-4">
                        <button type="button" data-close-dialog="complete-schedule-{{ $request->id }}" class="min-h-10 rounded-admin-control border border-admin-line px-4 text-sm text-admin-ink transition hover:bg-admin-page">Batal</button>
                        <button type="submit" class="min-h-10 rounded-admin-control bg-admin-blue px-4 text-sm font-semibold text-white transition hover:bg-blue-700">Simpan hasil panen</button>
                    </div>
                </form>
            </dialog>
        @endif
    @endforeach

    @php
        $calendarEvents = $calendarRequests->map(fn ($item) => [
            'id' => $item->id,
            'title' => $item->farmer->nama_lengkap,
            'village' => $item->village,
            'date' => $item->scheduled_at?->format('Y-m-d'),
            'time' => $item->scheduled_at?->format('H:i'),
            'status' => $item->status,
            'operator' => $item->operator?->nama_lengkap,
            'helper' => $item->helper?->nama_lengkap,
            'machine' => $item->machine ? trim($item->machine->unit_code.($item->machine->name ? ' — '.$item->machine->name : '')) : null,
        ]);
    @endphp

    @push('scripts')
        <script>
            const calendarEvents = @js($calendarEvents);
            const monthLabel = document.getElementById('calendar-month');
            const monthCount = document.getElementById('calendar-count');
            const grid = document.getElementById('calendar-grid');
            const monthView = document.getElementById('calendar-month-view');
            const agendaView = document.getElementById('calendar-agenda');
            const agendaList = document.getElementById('agenda-list');
            const dateLabel = document.getElementById('selected-date-label');
            const selectedCount = document.getElementById('selected-count');
            const scheduleList = document.getElementById('selected-schedule-list');
            const viewButtons = document.querySelectorAll('[data-calendar-view]');
            let visibleMonth = new Date();
            visibleMonth.setDate(1);
            let selectedDateKey = toDateKey(new Date());
            let viewMode = storedViewMode();

            function storedViewMode() {
                let stored = null;
                try {
                    stored = localStorage.getItem('simpec_calendar_view');
                } catch (error) {
                    stored = null;
                }
                if (stored === 'month' || stored === 'agenda') return stored;
                return window.innerWidth < 640 ? 'agenda' : 'month';
            }

            function toDateKey(date) {
                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            }

            function parseKey(key) {
                return new Date(`${key}T12:00:00`);
            }

            function formatLongDate(key) {
                return new Intl.DateTimeFormat('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }).format(parseKey(key));
            }

            function escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, (char) => ({
                    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;',
                }[char]));
            }

            function eventsOn(key) {
                return calendarEvents.filter((event) => event.date === key);
            }

            function monthPrefix() {
                return `${visibleMonth.getFullYear()}-${String(visibleMonth.getMonth() + 1).padStart(2, '0')}`;
            }

            function eventsInVisibleMonth() {
                const prefix = monthPrefix();
                return calendarEvents.filter((event) => typeof event.date === 'string' && event.date.startsWith(prefix));
            }

            function updateMonthHeader() {
                monthLabel.textContent = new Intl.DateTimeFormat('id-ID', { month: 'long', year: 'numeric' }).format(visibleMonth);
                monthCount.textContent = `${eventsInVisibleMonth().length} jadwal bulan ini`;
            }

            function statusPill(event) {
                return event.status === 'completed'
                    ? '<span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-semibold text-emerald-700"><span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>Selesai</span>'
                    : '<span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-admin-blue/10 px-2.5 py-1 text-[10px] font-semibold text-admin-blue"><span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>Terjadwal</span>';
            }

            function eventActions(event) {
                if (event.status !== 'scheduled') return '';
                return `<div class="mt-3 flex gap-2">
                    <button type="button" data-detail-edit="${event.id}" class="inline-flex min-h-9 flex-1 items-center justify-center rounded-admin-control border border-admin-line px-3 text-xs font-medium text-admin-ink transition hover:bg-admin-page focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">Ubah</button>
                    <button type="button" data-detail-complete="${event.id}" class="inline-flex min-h-9 flex-1 items-center justify-center rounded-admin-control bg-admin-blue px-3 text-xs font-semibold text-white transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">Selesaikan</button>
                </div>`;
            }

            function eventCardHtml(event) {
                const meta = [
                    event.village ? `Desa ${event.village}` : null,
                    event.operator ? `Operator: ${event.operator}` : null,
                    event.helper ? `Pembantu: ${event.helper}` : null,
                    event.machine ? `Alat: ${event.machine}` : null,
                ].filter(Boolean).map(escapeHtml).join(' · ');
                return `<article class="rounded-admin-control border border-admin-line bg-white p-3.5 transition hover:border-admin-ink/20 sm:p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-admin-ink">${escapeHtml(event.title)}</p>
                            <p class="mt-1 flex items-center gap-1.5 text-xs text-admin-muted">
                                <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                <span class="tabular-nums">${escapeHtml(event.time || 'Waktu belum ditentukan')}</span>
                            </p>
                        </div>
                        ${statusPill(event)}
                    </div>
                    ${meta ? `<p class="mt-2 text-[11px] leading-5 text-slate-600">${meta}</p>` : ''}
                    ${eventActions(event)}
                </article>`;
            }

            function renderCalendar() {
                updateMonthHeader();
                const year = visibleMonth.getFullYear();
                const month = visibleMonth.getMonth();
                const todayKey = toDateKey(new Date());
                const first = new Date(year, month, 1);
                const mondayOffset = (first.getDay() + 6) % 7;
                const start = new Date(year, month, 1 - mondayOffset);
                const daysInMonth = new Date(year, month + 1, 0).getDate();
                const totalCells = Math.ceil((mondayOffset + daysInMonth) / 7) * 7;
                grid.innerHTML = '';

                for (let index = 0; index < totalCells; index++) {
                    const date = new Date(start);
                    date.setDate(start.getDate() + index);
                    const key = toDateKey(date);
                    const events = eventsOn(key);
                    const inMonth = date.getMonth() === month;
                    const isToday = key === todayKey;
                    const isSelected = key === selectedDateKey;
                    const isSunday = date.getDay() === 0;

                    const cell = document.createElement('button');
                    cell.type = 'button';
                    cell.dataset.date = key;
                    cell.setAttribute('aria-pressed', String(isSelected));
                    cell.setAttribute('aria-label', `${formatLongDate(key)}${events.length ? `, ${events.length} jadwal` : ', tidak ada jadwal'}`);
                    if (isToday) cell.setAttribute('aria-current', 'date');
                    cell.className = [
                        'relative flex min-h-14 flex-col items-start border-b border-r border-admin-line p-1 text-left align-top transition hover:bg-admin-page focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-admin-blue sm:min-h-16 sm:p-1.5 lg:min-h-[4.25rem]',
                        inMonth ? '' : 'bg-admin-page/40',
                        isSelected ? 'bg-admin-page/70 shadow-[inset_0_0_0_2px_var(--color-admin-ink)]' : '',
                    ].filter(Boolean).join(' ');

                    const numberClasses = [
                        'grid size-5 shrink-0 place-items-center rounded-full text-[11px] tabular-nums sm:size-6 sm:text-xs',
                        isToday ? 'bg-admin-ink font-semibold text-white' : 'font-medium',
                        ! inMonth ? 'text-slate-400' : '',
                        inMonth && ! isToday && isSelected ? 'font-semibold text-admin-ink ring-1 ring-admin-ink' : '',
                        inMonth && ! isToday && ! isSelected && isSunday ? 'text-red-600' : '',
                        inMonth && ! isToday && ! isSelected && ! isSunday ? 'text-admin-ink' : '',
                    ].filter(Boolean).join(' ');

                    let pills = '';
                    if (events.length) {
                        const pillHtml = events.slice(0, 1).map((event) => `
                            <span class="flex min-w-0 items-center gap-1 rounded px-1.5 py-0.5 text-left text-[10px] font-medium ${event.status === 'completed' ? 'bg-emerald-50 text-emerald-700' : 'bg-admin-blue/10 text-admin-blue'}">
                                <span class="shrink-0 font-semibold tabular-nums">${escapeHtml(event.time || '')}</span>
                                <span class="truncate">${escapeHtml(event.title)}</span>
                            </span>`).join('');
                        const more = events.length > 1 ? `<span class="px-1 text-[10px] leading-tight text-admin-muted">+${events.length - 1} lainnya</span>` : '';
                        const dots = events.slice(0, 4).map((event) => `<span class="size-1.5 rounded-full ${event.status === 'completed' ? 'bg-emerald-500' : 'bg-admin-blue'}"></span>`).join('');
                        pills = `<span class="mt-1 hidden w-full flex-col gap-0.5 sm:flex">${pillHtml}${more}</span><span class="mt-1 flex flex-wrap gap-1 sm:hidden" aria-hidden="true">${dots}</span>`;
                    }

                    cell.innerHTML = `<span class="${numberClasses}">${date.getDate()}</span>${pills}`;
                    cell.addEventListener('click', () => selectDate(key));
                    grid.appendChild(cell);
                }
            }

            function renderAgenda() {
                updateMonthHeader();
                const grouped = new Map();
                eventsInVisibleMonth().forEach((event) => {
                    if (! grouped.has(event.date)) grouped.set(event.date, []);
                    grouped.get(event.date).push(event);
                });

                if (! grouped.size) {
                    agendaList.innerHTML = `<div class="rounded-admin-control border border-dashed border-admin-line px-4 py-10 text-center">
                        <p class="text-sm font-medium text-admin-ink">Belum ada jadwal pada bulan ini</p>
                        <p class="mx-auto mt-1 max-w-sm text-xs leading-5 text-admin-muted">Gunakan tombol bulan sebelumnya atau berikutnya, atau kembali ke hari ini. Jadwal baru dapat ditambahkan dari tombol Tambah Jadwal.</p>
                    </div>`;
                    return;
                }

                agendaList.innerHTML = [...grouped.keys()].sort().map((key) => {
                    const dayEvents = grouped.get(key);
                    const isToday = key === toDateKey(new Date());
                    return `<section aria-label="${escapeHtml(formatLongDate(key))}">
                        <div class="mb-2 flex flex-wrap items-center gap-2">
                            <h3 class="text-sm font-semibold text-admin-ink">${escapeHtml(formatLongDate(key))}</h3>
                            ${isToday ? '<span class="rounded-full bg-admin-ink px-2 py-0.5 text-[10px] font-semibold text-white">Hari ini</span>' : ''}
                            <span class="rounded-full bg-admin-page px-2 py-0.5 text-[11px] font-medium tabular-nums text-admin-muted">${dayEvents.length} jadwal</span>
                            <button type="button" data-agenda-pick="${key}" class="ml-auto text-[11px] font-medium text-admin-muted transition hover:text-admin-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">Lihat di panel</button>
                        </div>
                        <div class="grid gap-2.5 sm:grid-cols-2">${dayEvents.map(eventCardHtml).join('')}</div>
                    </section>`;
                }).join('');
            }

            function renderSelected() {
                const events = eventsOn(selectedDateKey);
                dateLabel.textContent = formatLongDate(selectedDateKey);
                selectedCount.textContent = events.length;
                if (! events.length) {
                    scheduleList.innerHTML = `<div class="rounded-admin-control border border-dashed border-admin-line px-4 py-8 text-center">
                        <p class="text-xs leading-5 text-admin-muted">Belum ada jadwal pada tanggal ini.</p>
                        <button type="button" data-open-add-schedule class="mt-3 inline-flex min-h-9 items-center justify-center rounded-full bg-admin-ink px-4 text-xs font-medium text-white transition hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">Tambah jadwal di tanggal ini</button>
                    </div>`;
                    bindOpenAddButtons(scheduleList);
                    return;
                }
                scheduleList.innerHTML = events.map(eventCardHtml).join('');
            }

            function selectDate(key) {
                selectedDateKey = key;
                const hadGridFocus = grid.contains(document.activeElement);
                renderCalendar();
                renderSelected();
                if (hadGridFocus) {
                    grid.querySelector(`[data-date="${key}"]`)?.focus({ preventScroll: true });
                }
            }

            function setView(mode, save = true) {
                viewMode = mode;
                const isMonth = mode === 'month';
                monthView.classList.toggle('hidden', ! isMonth);
                agendaView.classList.toggle('hidden', isMonth);
                viewButtons.forEach((button) => {
                    const active = button.dataset.calendarView === mode;
                    button.setAttribute('aria-pressed', String(active));
                    button.classList.toggle('bg-admin-ink', active);
                    button.classList.toggle('text-white', active);
                    button.classList.toggle('text-admin-muted', ! active);
                });
                if (save) {
                    try {
                        localStorage.setItem('simpec_calendar_view', mode);
                    } catch (error) {
                        // Pilihan tampilan tetap berlaku selama halaman terbuka.
                    }
                }
            }

            function showMonth(offset) {
                visibleMonth = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth() + offset, 1);
                renderCalendar();
                renderAgenda();
            }

            function bindOpenAddButtons(scope) {
                scope.querySelectorAll('[data-open-add-schedule]').forEach((button) => {
                    if (button.dataset.bound === 'true') return;
                    button.dataset.bound = 'true';
                    button.addEventListener('click', () => {
                        const input = document.getElementById('schedule-datetime');
                        if (input && selectedDateKey) input.value = `${selectedDateKey}T08:00`;
                        document.getElementById('add-schedule-dialog').showModal();
                    });
                });
            }

            document.getElementById('calendar-prev').addEventListener('click', () => showMonth(-1));
            document.getElementById('calendar-next').addEventListener('click', () => showMonth(1));
            document.getElementById('calendar-today').addEventListener('click', () => {
                visibleMonth = new Date();
                visibleMonth.setDate(1);
                renderCalendar();
                renderAgenda();
                selectDate(toDateKey(new Date()));
            });

            viewButtons.forEach((button) => {
                button.addEventListener('click', () => setView(button.dataset.calendarView));
            });

            function handleDetailActions(event) {
                const editButton = event.target.closest('[data-detail-edit]');
                if (editButton) {
                    document.getElementById(`edit-schedule-${editButton.dataset.detailEdit}`)?.showModal();
                    return;
                }
                const completeButton = event.target.closest('[data-detail-complete]');
                if (completeButton) {
                    document.getElementById(`complete-schedule-${completeButton.dataset.detailComplete}`)?.showModal();
                    return;
                }
                const pickButton = event.target.closest('[data-agenda-pick]');
                if (pickButton) {
                    selectDate(pickButton.dataset.agendaPick);
                    if (window.innerWidth < 1280) {
                        document.querySelector('aside[aria-label="Jadwal pada tanggal terpilih"]')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }
            }

            scheduleList.addEventListener('click', handleDetailActions);
            agendaList.addEventListener('click', handleDetailActions);

            document.querySelectorAll('[data-close-dialog]').forEach((button) => {
                button.addEventListener('click', () => document.getElementById(button.dataset.closeDialog).close());
            });

            bindOpenAddButtons(document);
            renderCalendar();
            renderAgenda();
            renderSelected();
            setView(viewMode, false);
        </script>
    @endpush
@endsection
