<?php $__env->startSection('heading', 'Jadwal pemanenan'); ?>

<?php $__env->startSection('content'); ?>
    <div class="grid items-start gap-3 xl:grid-cols-2">
        <section class="sup-card min-w-0 overflow-hidden text-sup-ink" aria-label="Kalender jadwal pemanenan">
            <header class="flex flex-col gap-2.5 border-b border-sup-line px-3 py-2.5 sm:px-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center gap-2">
                    <button type="button" id="calendar-prev" class="grid size-9 shrink-0 place-items-center rounded-full border border-sup-line text-sup-muted transition hover:bg-sup-page hover:text-sup-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sup-primary" aria-label="Bulan sebelumnya">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m14 6-6 6 6 6"/></svg>
                    </button>
                    <div class="min-w-36 flex-1 text-center sm:flex-none sm:text-left">
                        <p id="calendar-month" class="text-sm font-semibold leading-tight tracking-tight text-sup-ink sm:text-base"></p>
                        <p id="calendar-count" class="mt-0.5 text-[11px] leading-tight text-sup-muted"></p>
                    </div>
                    <button type="button" id="calendar-next" class="grid size-9 shrink-0 place-items-center rounded-full border border-sup-line text-sup-muted transition hover:bg-sup-page hover:text-sup-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sup-primary" aria-label="Bulan berikutnya">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m10 6 6 6-6 6"/></svg>
                    </button>
                    <button type="button" id="calendar-today" class="ml-1 inline-flex min-h-9 shrink-0 items-center rounded-full border border-sup-line px-3 text-xs font-medium text-sup-ink transition hover:bg-sup-page focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sup-primary">Hari ini</button>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <div class="inline-flex rounded-full bg-sup-page p-1" role="group" aria-label="Tampilan kalender">
                        <button type="button" data-calendar-view="month" aria-pressed="true" class="min-h-8 rounded-full bg-sup-primary px-3.5 text-xs font-semibold text-white transition">Bulan</button>
                        <button type="button" data-calendar-view="agenda" aria-pressed="false" class="min-h-8 rounded-full px-3.5 text-xs font-semibold text-sup-muted transition">Agenda</button>
                    </div>
                </div>
            </header>

            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 border-b border-sup-line bg-sup-page/60 px-3 py-1.5 text-[11px] text-sup-muted sm:px-4" aria-hidden="true">
                <span class="inline-flex items-center gap-1.5"><span class="size-2 rounded-full bg-sup-primary"></span>Terjadwal</span>
                <span class="inline-flex items-center gap-1.5"><span class="size-2 rounded-full bg-emerald-500"></span>Selesai</span>
                <span class="inline-flex items-center gap-1.5"><span class="grid size-4 place-items-center rounded-full bg-sup-primary text-[8px] font-semibold text-white">•</span>Hari ini</span>
            </div>

            <div id="calendar-month-view">
                <div class="grid grid-cols-7 border-b border-sup-line bg-sup-page text-center text-[10px] font-medium text-sup-muted sm:text-[11px]" aria-hidden="true">
                    <?php $__currentLoopData = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="py-1.5 sm:py-2"><?php echo e($day); ?></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div id="calendar-grid" class="grid grid-cols-7" role="group" aria-label="Tanggal pada bulan terpilih"></div>
            </div>

            <div id="calendar-agenda" class="hidden">
                <div id="agenda-list" class="space-y-4 p-3 sm:p-4"></div>
            </div>
        </section>

        <aside class="sup-card min-w-0 p-4 text-sup-ink xl:sticky xl:top-24" aria-label="Jadwal pada tanggal terpilih">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <h2 class="flex items-center gap-2 text-sm font-semibold text-sup-ink">
                        Jadwal terpilih
                        <span id="selected-count" class="rounded-full bg-sup-page px-2 py-0.5 text-[11px] font-semibold tabular-nums text-sup-muted">0</span>
                    </h2>
                    <p id="selected-date-label" class="mt-1 text-xs leading-5 text-sup-muted">Pilih tanggal pada kalender</p>
                </div>
                <button type="button" data-open-add-schedule class="inline-flex min-h-9 items-center gap-1.5 rounded-full bg-sup-primary px-3.5 text-xs font-semibold text-white transition hover:bg-sup-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sup-primary">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    Tambah Jadwal
                </button>
            </div>
            <div id="selected-schedule-list" class="mt-4 space-y-2.5"></div>
        </aside>
    </div>

    <dialog id="add-schedule-dialog" data-dialog-backdrop class="sup-dialog">
        <form method="POST" action="<?php echo e(route('supervisor.harvests.schedule.store')); ?>" class="p-5">
            <?php echo csrf_field(); ?>
            <div class="flex items-start justify-between gap-3 border-b border-sup-line pb-4">
                <div><h2 class="text-sm font-semibold text-sup-ink">Tambah jadwal pemanenan</h2><p class="mt-1 text-xs text-sup-muted">Tentukan petani, petugas, alat, dan waktu.</p></div>
                <button type="button" data-close-dialog="add-schedule-dialog" class="grid size-8 place-items-center rounded-sup-control border border-sup-line text-lg text-sup-muted transition hover:bg-sup-page">×</button>
            </div>
            <div class="grid gap-4 py-5 sm:grid-cols-2">
                <label class="grid gap-2 text-xs font-medium text-sup-muted sm:col-span-2">Petani
                    <select name="petani_id" required class="sup-input"><option value="">Pilih petani</option><?php $__currentLoopData = $farmers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $farmer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($farmer->id); ?>"><?php echo e($farmer->nama_lengkap); ?> — <?php echo e($farmer->desa); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                </label>
                <label class="grid gap-2 text-xs font-medium text-sup-muted">Operator
                    <select name="operator_id" required class="sup-input"><option value="">Pilih operator</option><?php $__currentLoopData = $operators; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $operator): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($operator->id); ?>"><?php echo e($operator->nama_lengkap); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                </label>
                <label class="grid gap-2 text-xs font-medium text-sup-muted">Pembantu operator / pengarungan
                    <select name="pembantu_id" required class="sup-input"><option value="">Pilih pembantu</option><?php $__currentLoopData = $helpers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $helper): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($helper->id); ?>"><?php echo e($helper->nama_lengkap); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                </label>
                <label class="grid gap-2 text-xs font-medium text-sup-muted sm:col-span-2">Alat
                    <select name="alat_id" required class="sup-input"><option value="">Pilih alat</option><?php $__currentLoopData = $machines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $machine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($machine->id); ?>"><?php echo e($machine->kode_unit); ?> — <?php echo e($machine->nama); ?><?php echo e($machine->status === \App\Models\Machine::STATUS_MAINTENANCE ? ' (perawatan)' : ''); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                </label>
                <label class="grid gap-2 text-xs font-medium text-sup-muted sm:col-span-2">Tanggal dan waktu
                    <input id="schedule-datetime" type="datetime-local" name="dijadwalkan_pada" required min="<?php echo e(now()->format('Y-m-d\\TH:i')); ?>" class="sup-input">
                </label>
                <label class="grid gap-2 text-xs font-medium text-sup-muted sm:col-span-2">Catatan kesepakatan
                    <textarea name="catatan_keputusan" rows="3" maxlength="2000" placeholder="Opsional" class="sup-input"></textarea>
                </label>
            </div>
            <div class="flex justify-end gap-2 border-t border-sup-line pt-4">
                <button type="button" data-close-dialog="add-schedule-dialog" class="min-h-10 rounded-sup-control border border-sup-line px-4 text-sm text-sup-ink transition hover:bg-sup-page">Batal</button>
                <button type="submit" class="sup-btn-primary">Simpan jadwal</button>
            </div>
        </form>
    </dialog>

    <?php $__currentLoopData = $calendarRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($request->status === \App\Models\HarvestRequest::STATUS_SCHEDULED): ?>
            <dialog id="edit-schedule-<?php echo e($request->id); ?>" data-dialog-backdrop class="sup-dialog">
                <form method="POST" action="<?php echo e(route('supervisor.harvests.schedule.update', $request)); ?>" class="p-5">
                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                    <h2 class="border-b border-sup-line pb-4 text-sm font-semibold text-sup-ink">Ubah jadwal — <?php echo e($request->farmer->nama_lengkap); ?></h2>
                    <div class="grid gap-4 py-5 sm:grid-cols-2">
                        <label class="grid gap-2 text-xs font-medium text-sup-muted">Operator
                            <select name="operator_id" required class="sup-input"><?php $__currentLoopData = $operators; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $operator): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($operator->id); ?>" <?php if($request->operator_id === $operator->id): echo 'selected'; endif; ?>><?php echo e($operator->nama_lengkap); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                        </label>
                        <label class="grid gap-2 text-xs font-medium text-sup-muted">Pembantu operator
                            <select name="pembantu_id" required class="sup-input"><?php $__currentLoopData = $helpers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $helper): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($helper->id); ?>" <?php if($request->pembantu_id === $helper->id): echo 'selected'; endif; ?>><?php echo e($helper->nama_lengkap); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                        </label>
                        <label class="grid gap-2 text-xs font-medium text-sup-muted sm:col-span-2">Alat
                            <select name="alat_id" required class="sup-input"><?php $__currentLoopData = $machines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $machine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($machine->id); ?>" <?php if($request->alat_id === $machine->id): echo 'selected'; endif; ?>><?php echo e($machine->kode_unit); ?> — <?php echo e($machine->nama); ?><?php echo e($machine->status === \App\Models\Machine::STATUS_MAINTENANCE ? ' (perawatan)' : ''); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                        </label>
                        <label class="grid gap-2 text-xs font-medium text-sup-muted sm:col-span-2">Tanggal dan waktu
                            <input type="datetime-local" name="dijadwalkan_pada" value="<?php echo e($request->dijadwalkan_pada?->format('Y-m-d\\TH:i')); ?>" required class="sup-input">
                        </label>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-sup-line pt-4">
                        <button type="button" data-close-dialog="edit-schedule-<?php echo e($request->id); ?>" class="min-h-10 rounded-sup-control border border-sup-line px-4 text-sm text-sup-ink transition hover:bg-sup-page">Batal</button>
                        <button type="submit" class="sup-btn-primary">Simpan perubahan</button>
                    </div>
                </form>
            </dialog>

            <dialog id="complete-schedule-<?php echo e($request->id); ?>" data-dialog-backdrop class="sup-dialog">
                <form method="POST" action="<?php echo e(route('supervisor.harvests.complete', $request)); ?>" class="p-5">
                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                    <h2 class="text-sm font-semibold text-sup-ink">Selesaikan panen</h2>
                    <p class="mt-1 text-xs text-sup-muted"><?php echo e($request->farmer->nama_lengkap); ?> · <?php echo e($request->desa); ?></p>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <label class="grid gap-2 text-xs font-medium text-sup-muted">Tanggal panen
                            <input type="date" name="tanggal_panen" value="<?php echo e(now()->toDateString()); ?>" max="<?php echo e(now()->toDateString()); ?>" required class="sup-input">
                        </label>
                        <label class="grid gap-2 text-xs font-medium text-sup-muted sm:col-span-2">Jumlah karung
                            <input type="number" name="jumlah_karung" min="1" max="100000" required placeholder="0" class="sup-input">
                        </label>
                        <label class="grid gap-2 text-xs font-medium text-sup-muted sm:col-span-2">Catatan hasil panen <span class="font-normal">(opsional)</span>
                            <textarea name="catatan" rows="3" maxlength="5000" placeholder="Catatan hasil panen…" class="sup-input"></textarea>
                        </label>
                    </div>
                    <div class="mt-5 flex justify-end gap-2 border-t border-sup-line pt-4">
                        <button type="button" data-close-dialog="complete-schedule-<?php echo e($request->id); ?>" class="min-h-10 rounded-sup-control border border-sup-line px-4 text-sm text-sup-ink transition hover:bg-sup-page">Batal</button>
                        <button type="submit" class="sup-btn-primary">Simpan hasil panen</button>
                    </div>
                </form>
            </dialog>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php
        $calendarEvents = $calendarRequests->map(fn ($item) => [
            'id' => $item->id,
            'title' => $item->farmer->nama_lengkap,
            'desa' => $item->desa,
            'date' => $item->dijadwalkan_pada?->format('Y-m-d'),
            'time' => $item->dijadwalkan_pada?->format('H:i'),
            'status' => $item->status,
            'operator' => $item->operator?->nama_lengkap,
            'helper' => $item->helper?->nama_lengkap,
            'machine' => $item->machine ? trim($item->machine->kode_unit.($item->machine->nama ? ' — '.$item->machine->nama : '')) : null,
        ]);
    ?>

    <?php $__env->startPush('scripts'); ?>
        <script>
            const calendarEvents = <?php echo \Illuminate\Support\Js::from($calendarEvents)->toHtml() ?>;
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
                    : '<span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-sup-primary/10 px-2.5 py-1 text-[10px] font-semibold text-sup-primary"><span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>Terjadwal</span>';
            }

            function eventActions(event) {
                if (event.status !== 'scheduled') return '';
                return `<div class="mt-3 flex gap-2">
                    <button type="button" data-detail-edit="${event.id}" class="inline-flex min-h-9 flex-1 items-center justify-center rounded-sup-control border border-sup-line px-3 text-xs font-medium text-sup-ink transition hover:bg-sup-page focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sup-primary">Ubah</button>
                    <button type="button" data-detail-complete="${event.id}" class="inline-flex min-h-9 flex-1 items-center justify-center rounded-sup-control bg-sup-primary px-3 text-xs font-semibold text-white transition hover:bg-sup-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sup-primary">Selesaikan</button>
                </div>`;
            }

            function eventCardHtml(event) {
                const meta = [
                    event.desa ? `Desa ${event.desa}` : null,
                    event.operator ? `Operator: ${event.operator}` : null,
                    event.helper ? `Pembantu: ${event.helper}` : null,
                    event.machine ? `Alat: ${event.machine}` : null,
                ].filter(Boolean).map(escapeHtml).join(' · ');
                return `<article class="rounded-sup-control border border-sup-line bg-white p-3.5 transition hover:border-sup-ink/20 sm:p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-sup-ink">${escapeHtml(event.title)}</p>
                            <p class="mt-1 flex items-center gap-1.5 text-xs text-sup-muted">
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
                        'relative flex min-h-14 flex-col items-start border-b border-r border-sup-line p-1 text-left align-top transition hover:bg-sup-page focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-sup-primary sm:min-h-16 sm:p-1.5 lg:min-h-[4.25rem]',
                        inMonth ? '' : 'bg-sup-page/40',
                        isSelected ? 'bg-sup-page/70 shadow-[inset_0_0_0_2px_var(--color-sup-ink)]' : '',
                    ].filter(Boolean).join(' ');

                    const numberClasses = [
                        'grid size-5 shrink-0 place-items-center rounded-full text-[11px] tabular-nums sm:size-6 sm:text-xs',
                        isToday ? 'bg-sup-primary font-semibold text-white' : 'font-medium',
                        ! inMonth ? 'text-slate-400' : '',
                        inMonth && ! isToday && isSelected ? 'font-semibold text-sup-ink ring-1 ring-sup-ink' : '',
                        inMonth && ! isToday && ! isSelected && isSunday ? 'text-red-600' : '',
                        inMonth && ! isToday && ! isSelected && ! isSunday ? 'text-sup-ink' : '',
                    ].filter(Boolean).join(' ');

                    let pills = '';
                    if (events.length) {
                        const pillHtml = events.slice(0, 1).map((event) => `
                            <span class="flex min-w-0 items-center gap-1 rounded px-1.5 py-0.5 text-left text-[10px] font-medium ${event.status === 'completed' ? 'bg-emerald-50 text-emerald-700' : 'bg-sup-primary/10 text-sup-primary'}">
                                <span class="shrink-0 font-semibold tabular-nums">${escapeHtml(event.time || '')}</span>
                                <span class="truncate">${escapeHtml(event.title)}</span>
                            </span>`).join('');
                        const more = events.length > 1 ? `<span class="px-1 text-[10px] leading-tight text-sup-muted">+${events.length - 1} lainnya</span>` : '';
                        const dots = events.slice(0, 4).map((event) => `<span class="size-1.5 rounded-full ${event.status === 'completed' ? 'bg-emerald-500' : 'bg-sup-primary'}"></span>`).join('');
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
                    agendaList.innerHTML = `<div class="rounded-sup-control border border-dashed border-sup-line px-4 py-10 text-center">
                        <p class="text-sm font-medium text-sup-ink">Belum ada jadwal pada bulan ini</p>
                        <p class="mx-auto mt-1 max-w-sm text-xs leading-5 text-sup-muted">Gunakan tombol bulan sebelumnya atau berikutnya, atau kembali ke hari ini. Jadwal baru dapat ditambahkan dari tombol Tambah Jadwal.</p>
                    </div>`;
                    return;
                }

                agendaList.innerHTML = [...grouped.keys()].sort().map((key) => {
                    const dayEvents = grouped.get(key);
                    const isToday = key === toDateKey(new Date());
                    return `<section aria-label="${escapeHtml(formatLongDate(key))}">
                        <div class="mb-2 flex flex-wrap items-center gap-2">
                            <h3 class="text-sm font-semibold text-sup-ink">${escapeHtml(formatLongDate(key))}</h3>
                            ${isToday ? '<span class="rounded-full bg-sup-primary px-2 py-0.5 text-[10px] font-semibold text-white">Hari ini</span>' : ''}
                            <span class="rounded-full bg-sup-page px-2 py-0.5 text-[11px] font-medium tabular-nums text-sup-muted">${dayEvents.length} jadwal</span>
                            <button type="button" data-agenda-pick="${key}" class="ml-auto text-[11px] font-medium text-sup-muted transition hover:text-sup-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sup-primary">Lihat di panel</button>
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
                    scheduleList.innerHTML = `<div class="rounded-sup-control border border-dashed border-sup-line px-4 py-8 text-center">
                        <p class="text-xs leading-5 text-sup-muted">Belum ada jadwal pada tanggal ini.</p>
                        <button type="button" data-open-add-schedule class="mt-3 inline-flex min-h-9 items-center justify-center rounded-full bg-sup-primary px-4 text-xs font-medium text-white transition hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sup-primary">Tambah jadwal di tanggal ini</button>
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
                    button.classList.toggle('bg-sup-primary', active);
                    button.classList.toggle('text-white', active);
                    button.classList.toggle('text-sup-muted', ! active);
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
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.supervisor', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/supervisor/harvests/schedule.blade.php ENDPATH**/ ?>