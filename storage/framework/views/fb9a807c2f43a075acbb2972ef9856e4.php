<?php $__env->startSection('title', 'Jadwal Pemanenan — SIMPEC-H'); ?>
<?php $__env->startSection('eyebrow', 'Jadwal disepakati'); ?>
<?php $__env->startSection('heading', 'Jadwal pemanenan'); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session('status')): ?>
        <p class="mb-4 rounded-admin-control border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700" role="status"><?php echo e(session('status')); ?></p>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="mb-4 rounded-admin-control border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p><?php echo e($error); ?></p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <div class="grid mt-5 gap-4 xl:grid-cols-[minmax(0,1fr)_300px]">
        <section class="overflow-hidden rounded-admin-card border border-slate-700 bg-slate-900 text-white">
            <header class="flex items-center justify-between border-b border-slate-700 px-3 py-3 sm:px-4">
                <button type="button" id="calendar-prev" class="grid size-8 place-items-center rounded-full border border-slate-600 text-slate-200" aria-label="Bulan sebelumnya">‹</button>
                <div class="text-center">
                    <p id="calendar-month" class="text-sm font-semibold text-white"></p>
                    <button type="button" id="calendar-today" class="mt-1 text-xs text-slate-300 hover:text-white">Hari ini</button>
                </div>
                <button type="button" id="calendar-next" class="grid size-8 place-items-center rounded-full border border-slate-600 text-slate-200" aria-label="Bulan berikutnya">›</button>
            </header>

            <div class="grid grid-cols-7 border-b border-slate-700 bg-slate-800 text-center text-[11px] font-medium text-slate-300">
                <?php $__currentLoopData = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="py-2.5"><?php echo e($day); ?></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div id="calendar-grid" class="grid grid-cols-7"></div>
        </section>

        <aside class="h-fit rounded-admin-card border border-slate-700 bg-slate-900 p-4 text-white">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-semibold text-white">Jadwal terpilih</h2>
                    <p id="selected-date-label" class="mt-1 text-xs text-slate-300">Pilih tanggal pada kalender</p>
                </div>
                <button type="button" id="open-add-schedule" class="min-h-9 rounded-admin-control bg-admin-blue px-3 text-xs font-semibold text-admin-ink">+ Jadwal</button>
            </div>
            <div id="selected-schedule-list" class="mt-4 space-y-2">
                <p class="rounded-admin-control border border-dashed border-admin-line px-4 py-8 text-center text-xs text-admin-muted">Belum ada jadwal dipilih.</p>
            </div>
        </aside>
    </div>

    <dialog id="add-schedule-dialog" class="fixed inset-0 m-auto max-h-[calc(100dvh-2rem)] w-[min(520px,calc(100vw-2rem))] overflow-y-auto rounded-admin-card border border-slate-700 bg-white p-0 shadow-2xl backdrop:bg-slate-950/70">
        <form method="POST" action="<?php echo e(route('supervisor.harvests.schedule.store')); ?>" class="p-5">
            <?php echo csrf_field(); ?>
            <div class="flex items-start justify-between gap-3 border-b border-admin-line pb-4">
                <div><h2 class="text-sm font-semibold text-admin-ink">Tambah jadwal pemanenan</h2><p class="mt-1 text-xs text-admin-muted">Tentukan petani, petugas, alat, dan waktu.</p></div>
                <button type="button" data-close-dialog="add-schedule-dialog" class="grid size-8 place-items-center rounded-full border border-admin-line text-lg">×</button>
            </div>
            <div class="grid gap-4 py-5 sm:grid-cols-2">
                <label class="grid gap-2 text-xs font-medium text-slate-600 sm:col-span-2">Petani
                    <select name="farmer_id" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm"><option value="">Pilih petani</option><?php $__currentLoopData = $farmers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $farmer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($farmer->id); ?>"><?php echo e($farmer->nama_lengkap); ?> — <?php echo e($farmer->desa); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                </label>
                <label class="grid gap-2 text-xs font-medium text-slate-600">Operator
                    <select name="operator_id" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm"><option value="">Pilih operator</option><?php $__currentLoopData = $operators; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $operator): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($operator->id); ?>"><?php echo e($operator->nama_lengkap); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                </label>
                <label class="grid gap-2 text-xs font-medium text-slate-600">Pembantu operator / pengarungan
                    <select name="helper_id" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm"><option value="">Pilih pembantu</option><?php $__currentLoopData = $helpers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $helper): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($helper->id); ?>"><?php echo e($helper->nama_lengkap); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                </label>
                <label class="grid gap-2 text-xs font-medium text-slate-600 sm:col-span-2">Alat
                    <select name="machine_id" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm"><option value="">Pilih alat</option><?php $__currentLoopData = $machines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $machine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($machine->id); ?>"><?php echo e($machine->unit_code); ?> — <?php echo e($machine->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                </label>
                <label class="grid gap-2 text-xs font-medium text-slate-600 sm:col-span-2">Tanggal dan waktu
                    <input id="schedule-datetime" type="datetime-local" name="scheduled_at" required min="<?php echo e(now()->format('Y-m-d\\TH:i')); ?>" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
                </label>
                <label class="grid gap-2 text-xs font-medium text-slate-600 sm:col-span-2">Catatan kesepakatan
                    <textarea name="decision_notes" rows="3" maxlength="2000" placeholder="Opsional" class="rounded-admin-control border border-admin-line px-3 py-2 text-sm"></textarea>
                </label>
            </div>
            <div class="flex justify-end gap-2 border-t border-admin-line pt-4">
                <button type="button" data-close-dialog="add-schedule-dialog" class="min-h-10 rounded-admin-control border border-admin-line px-4 text-sm">Batal</button>
                <button type="submit" class="min-h-10 rounded-admin-control bg-admin-blue px-4 text-sm font-semibold text-admin-ink">Simpan jadwal</button>
            </div>
        </form>
    </dialog>

    <?php $__currentLoopData = $calendarRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($request->status === \App\Models\HarvestRequest::STATUS_SCHEDULED): ?>
            <dialog id="edit-schedule-<?php echo e($request->id); ?>" class="fixed inset-0 m-auto max-h-[calc(100dvh-2rem)] w-[min(520px,calc(100vw-2rem))] overflow-y-auto rounded-admin-card border border-slate-700 p-0 shadow-2xl backdrop:bg-slate-950/70">
                <form method="POST" action="<?php echo e(route('supervisor.harvests.schedule.update', $request)); ?>" class="p-5">
                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                    <h2 class="border-b border-admin-line pb-4 text-sm font-semibold text-admin-ink">Ubah jadwal — <?php echo e($request->farmer->nama_lengkap); ?></h2>
                    <div class="grid gap-4 py-5 sm:grid-cols-2">
                        <label class="grid gap-2 text-xs font-medium text-slate-600">Operator
                            <select name="operator_id" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm"><?php $__currentLoopData = $operators; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $operator): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($operator->id); ?>" <?php if($request->operator_id === $operator->id): echo 'selected'; endif; ?>><?php echo e($operator->nama_lengkap); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                        </label>
                        <label class="grid gap-2 text-xs font-medium text-slate-600">Pembantu operator
                            <select name="helper_id" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm"><?php $__currentLoopData = $helpers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $helper): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($helper->id); ?>" <?php if($request->helper_id === $helper->id): echo 'selected'; endif; ?>><?php echo e($helper->nama_lengkap); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                        </label>
                        <label class="grid gap-2 text-xs font-medium text-slate-600 sm:col-span-2">Alat
                            <select name="machine_id" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm"><?php $__currentLoopData = $machines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $machine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($machine->id); ?>" <?php if($request->machine_id === $machine->id): echo 'selected'; endif; ?>><?php echo e($machine->unit_code); ?> — <?php echo e($machine->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                        </label>
                        <label class="grid gap-2 text-xs font-medium text-slate-600 sm:col-span-2">Tanggal dan waktu
                            <input type="datetime-local" name="scheduled_at" value="<?php echo e($request->scheduled_at?->format('Y-m-d\\TH:i')); ?>" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
                        </label>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-admin-line pt-4">
                        <button type="button" data-close-dialog="edit-schedule-<?php echo e($request->id); ?>" class="min-h-10 rounded-admin-control border border-admin-line px-4 text-sm">Batal</button>
                        <button type="submit" class="min-h-10 rounded-admin-control bg-admin-blue px-4 text-sm font-semibold text-admin-ink">Simpan perubahan</button>
                    </div>
                </form>
            </dialog>

            <dialog id="complete-schedule-<?php echo e($request->id); ?>" class="fixed inset-0 m-auto max-h-[calc(100dvh-2rem)] w-[min(440px,calc(100vw-2rem))] overflow-y-auto rounded-admin-card border border-slate-700 p-0 shadow-2xl backdrop:bg-slate-950/70">
                <form method="POST" action="<?php echo e(route('supervisor.harvests.complete', $request)); ?>" class="p-5">
                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                    <h2 class="text-sm font-semibold text-admin-ink">Selesaikan panen</h2>
                    <p class="mt-1 text-xs text-admin-muted"><?php echo e($request->farmer->nama_lengkap); ?> · <?php echo e($request->village); ?></p>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <label class="grid gap-2 text-xs font-medium text-slate-600">Tanggal panen
                            <input type="date" name="harvest_date" value="<?php echo e(now()->toDateString()); ?>" max="<?php echo e(now()->toDateString()); ?>" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
                        </label>
                        <label class="grid gap-2 text-xs font-medium text-slate-600">Jumlah karung
                            <input type="number" name="bag_count" min="1" max="100000" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
                        </label>
                        <label class="grid gap-2 text-xs font-medium text-slate-600 sm:col-span-2">Hasil panen (kg)
                            <input type="number" name="harvest_kg" min="0.01" max="1000000" step="0.01" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
                        </label>
                    </div>
                    <div class="mt-5 flex justify-end gap-2 border-t border-admin-line pt-4">
                        <button type="button" data-close-dialog="complete-schedule-<?php echo e($request->id); ?>" class="min-h-10 rounded-admin-control border border-admin-line px-4 text-sm">Batal</button>
                        <button type="submit" class="min-h-10 rounded-admin-control bg-admin-blue px-4 text-sm font-semibold text-admin-ink">Simpan hasil panen</button>
                    </div>
                </form>
            </dialog>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php
        $calendarEvents = $calendarRequests->map(fn ($item) => [
            'id' => $item->id,
            'title' => $item->farmer->nama_lengkap,
            'date' => $item->scheduled_at?->format('Y-m-d'),
            'time' => $item->scheduled_at?->format('H:i'),
            'status' => $item->status,
            'operator' => $item->operator?->nama_lengkap,
            'helper' => $item->helper?->nama_lengkap,
            'machine' => $item->machine?->unit_code,
        ]);
    ?>

    <?php $__env->startPush('scripts'); ?>
        <script>
            const calendarEvents = <?php echo \Illuminate\Support\Js::from($calendarEvents)->toHtml() ?>;
            const monthLabel = document.getElementById('calendar-month');
            const grid = document.getElementById('calendar-grid');
            const dateLabel = document.getElementById('selected-date-label');
            const scheduleList = document.getElementById('selected-schedule-list');
            let visibleMonth = new Date();
            let selectedDateKey = toDateKey(new Date());

            function toDateKey(date) {
                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            }

            function renderCalendar() {
                const year = visibleMonth.getFullYear();
                const month = visibleMonth.getMonth();
                monthLabel.textContent = new Intl.DateTimeFormat('id-ID', { month: 'long', year: 'numeric' }).format(visibleMonth);

                const first = new Date(year, month, 1);
                const mondayOffset = (first.getDay() + 6) % 7;
                const start = new Date(year, month, 1 - mondayOffset);
                grid.innerHTML = '';

                for (let index = 0; index < 42; index++) {
                    const date = new Date(start);
                    date.setDate(start.getDate() + index);
                    const key = toDateKey(date);
                    const events = calendarEvents.filter((event) => event.date === key);
                    const cell = document.createElement('div');
                    cell.dataset.date = key;
                    cell.className = 'min-h-16 cursor-pointer border-b border-r border-slate-700 p-1.5 text-left align-top transition hover:bg-slate-700';
                    if (date.getMonth() !== month) cell.classList.add('bg-slate-950/30', 'text-slate-500');
                    cell.innerHTML = `<span class="text-xs font-medium ${toDateKey(new Date()) === key ? 'grid size-6 place-items-center rounded-full bg-admin-blue text-admin-ink' : ''}">${date.getDate()}</span>`;

                    const dots = document.createElement('div');
                    dots.className = 'mt-2 flex flex-wrap gap-1.5';
                    events.slice(0, 6).forEach((event) => {
                        const dot = document.createElement('button');
                        dot.type = 'button';
                        dot.dataset.scheduleId = event.id;
                        dot.title = `${event.title} - ${event.time || 'Waktu belum ditentukan'}`;
                        dot.className = `size-2.5 rounded-full ring-2 ring-slate-900 ${event.status === 'completed' ? 'bg-emerald-400' : 'bg-red-500'}`;
                        dot.addEventListener('click', (clickEvent) => {
                            clickEvent.stopPropagation();
                            selectDate(key, event.id);
                        });
                        dots.appendChild(dot);
                    });
                    cell.addEventListener('click', () => selectDate(key));
                    cell.appendChild(dots);
                    grid.appendChild(cell);
                }
            }

            function selectDate(key, scheduleId = null) {
                selectedDateKey = key;
                const date = new Date(`${key}T12:00:00`);
                dateLabel.textContent = new Intl.DateTimeFormat('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }).format(date);
                const events = calendarEvents.filter((event) => event.date === key);
                if (! events.length) {
                    scheduleList.innerHTML = '<p class="rounded-admin-control border border-dashed border-admin-line px-4 py-8 text-center text-xs text-admin-muted">Belum ada jadwal pada tanggal ini.</p>';
                    return;
                }
                const selectedEvents = scheduleId
                    ? events.filter((event) => String(event.id) === String(scheduleId))
                    : events;
                scheduleList.innerHTML = selectedEvents.map((event) => `
                    <article class="rounded-admin-control border border-admin-line bg-white p-3">
                        <div class="flex items-start justify-between gap-2">
                            <div><p class="text-sm font-semibold text-admin-ink">${event.title}</p><p class="mt-1 text-xs text-admin-muted">${event.time || 'Waktu belum ditentukan'}</p></div>
                            <span class="rounded-full px-2 py-1 text-[10px] ${event.status === 'completed' ? 'bg-emerald-50 text-emerald-700' : 'bg-admin-blue/20 text-admin-ink'}">${event.status === 'completed' ? 'Selesai' : 'Terjadwal'}</span>
                        </div>
                        <p class="mt-2 text-[11px] text-slate-600">Operator: ${event.operator || '—'}<br>Pembantu: ${event.helper || '—'}<br>Alat: ${event.machine || '—'}</p>
                        ${event.status === 'scheduled' ? `
                            <div class="mt-3 flex gap-2">
                                <button type="button" data-detail-edit="${event.id}" class="min-h-8 flex-1 rounded-admin-control border border-admin-line px-2 text-[11px] font-medium text-admin-ink">Ubah</button>
                                <button type="button" data-detail-complete="${event.id}" class="min-h-8 flex-1 rounded-admin-control bg-admin-blue px-2 text-[11px] font-semibold text-admin-ink">Selesaikan</button>
                            </div>
                        ` : ''}
                    </article>
                `).join('');
                scheduleList.querySelectorAll('[data-detail-edit]').forEach((button) => {
                    button.addEventListener('click', () => document.getElementById(`edit-schedule-${button.dataset.detailEdit}`).showModal());
                });
                scheduleList.querySelectorAll('[data-detail-complete]').forEach((button) => {
                    button.addEventListener('click', () => document.getElementById(`complete-schedule-${button.dataset.detailComplete}`).showModal());
                });
            }

            document.getElementById('calendar-prev').addEventListener('click', () => {
                visibleMonth = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth() - 1, 1);
                renderCalendar();
            });
            document.getElementById('calendar-next').addEventListener('click', () => {
                visibleMonth = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth() + 1, 1);
                renderCalendar();
            });
            document.getElementById('calendar-today').addEventListener('click', () => {
                visibleMonth = new Date();
                renderCalendar();
                selectDate(toDateKey(visibleMonth));
            });

            document.getElementById('open-add-schedule').addEventListener('click', () => {
                if (selectedDateKey) document.getElementById('schedule-datetime').value = `${selectedDateKey}T08:00`;
                document.getElementById('add-schedule-dialog').showModal();
            });

            document.querySelectorAll('[data-edit-schedule]').forEach((button) => {
                button.addEventListener('click', () => document.getElementById(`edit-schedule-${button.dataset.editSchedule}`).showModal());
            });
            document.querySelectorAll('[data-close-dialog]').forEach((button) => {
                button.addEventListener('click', () => document.getElementById(button.dataset.closeDialog).close());
            });

            grid.addEventListener('click', (event) => {
                const cell = event.target.closest('[data-date]');
                if (! cell) return;
                grid.querySelectorAll('[data-date]').forEach((item) => item.removeAttribute('data-selected'));
                cell.dataset.selected = 'true';
            });

            renderCalendar();
            selectDate(toDateKey(new Date()));
        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/supervisor/harvests/schedule.blade.php ENDPATH**/ ?>