import Alpine from 'alpinejs';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.store('snackbar', {
        open: false,
        message: '',
        timer: null,
        show(message) {
            this.message = message;
            this.open = true;
            if (this.timer) {
                clearTimeout(this.timer);
            }
            this.timer = setTimeout(() => {
                this.open = false;
            }, 5000);
        },
        close() {
            this.open = false;
            if (this.timer) {
                clearTimeout(this.timer);
                this.timer = null;
            }
        },
    });

    Alpine.store('sidebar', {
        collapsed: localStorage.getItem('simpec_sidebar_collapsed') === 'true',
        mobileOpen: false,
        toggleCollapse() {
            this.collapsed = !this.collapsed;
            localStorage.setItem('simpec_sidebar_collapsed', String(this.collapsed));
        },
        openMobile() {
            this.mobileOpen = true;
            document.body.classList.add('overflow-hidden');
        },
        closeMobile() {
            this.mobileOpen = false;
            document.body.classList.remove('overflow-hidden');
        },
    });
});

Alpine.start();

const menuToggle = document.querySelector('#menu-toggle');
const siteNavigation = document.querySelector('#site-navigation');

const adminLayout = document.querySelector('[data-admin-layout]');
const adminSidebar = document.querySelector('[data-sidebar-panel]');
const sidebarOverlay = document.querySelector('[data-sidebar-overlay]');
const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
const sidebarCollapse = document.querySelector('[data-sidebar-collapse]');
const sidebarSearch = document.querySelector('[data-sidebar-nav-search]');
const seasonYearSelect = document.querySelector('[data-season-year]');
const notificationsToggle = document.querySelector('[data-notifications-toggle]');
const notificationsDialog = document.querySelector('[data-notifications-dialog]');
const notificationsClose = document.querySelector('[data-notifications-close]');

function setSidebarOpen(isOpen) {
    if (!(adminSidebar instanceof HTMLElement) || !(sidebarOverlay instanceof HTMLElement)) {
        return;
    }

    adminSidebar.classList.toggle('translate-x-0', isOpen);
    adminSidebar.classList.toggle('-translate-x-full', !isOpen);
    sidebarOverlay.classList.toggle('hidden', !isOpen);
    sidebarToggle?.setAttribute('aria-expanded', String(isOpen));
    document.body.classList.toggle('overflow-hidden', isOpen);
}

sidebarToggle?.addEventListener('click', () => {
    setSidebarOpen(sidebarToggle.getAttribute('aria-expanded') !== 'true');
});

sidebarOverlay?.addEventListener('click', () => setSidebarOpen(false));

document.querySelectorAll('[data-sidebar-close]').forEach((button) => {
    button.addEventListener('click', () => setSidebarOpen(false));
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        setSidebarOpen(false);
    }

    if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k' && sidebarSearch instanceof HTMLInputElement) {
        event.preventDefault();
        sidebarSearch.focus();
    }
});

sidebarCollapse?.addEventListener('click', () => {
    if (!(adminLayout instanceof HTMLElement)) {
        return;
    }

    const isCollapsed = adminLayout.classList.toggle('admin-sidebar-collapsed');

    sidebarCollapse.setAttribute('aria-label', isCollapsed ? 'Lebarkan sidebar' : 'Ciutkan sidebar');
    sidebarCollapse.setAttribute('title', isCollapsed ? 'Lebarkan sidebar' : 'Ciutkan sidebar');
});

sidebarSearch?.addEventListener('input', () => {
    const searchTerm = sidebarSearch.value.trim().toLocaleLowerCase('id');
    const searchableItems = Array.from(adminSidebar?.querySelectorAll('[data-searchable]') ?? []);

    searchableItems.forEach((item) => {
        item.hidden = !item.textContent?.toLocaleLowerCase('id').includes(searchTerm);
    });

    adminSidebar?.querySelectorAll('[data-sidebar-group]').forEach((group) => {
        const groupItems = Array.from(group.querySelectorAll('[data-searchable]'));

        group.hidden = searchTerm !== '' && !groupItems.some((item) => !item.hidden);
    });
});

adminSidebar?.querySelectorAll('nav a').forEach((link) => {
    link.addEventListener('click', () => setSidebarOpen(false));
});

seasonYearSelect?.addEventListener('change', () => {
    seasonYearSelect.closest('form')?.requestSubmit();
});

if (notificationsToggle instanceof HTMLButtonElement && notificationsDialog instanceof HTMLDialogElement) {
    notificationsToggle.addEventListener('click', () => {
        notificationsDialog.showModal();
    });

    notificationsClose?.addEventListener('click', () => {
        notificationsDialog.close();
    });

    notificationsDialog.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            event.preventDefault();
            notificationsDialog.close();
        }
    });

    notificationsDialog.addEventListener('click', (event) => {
        if (event.target === notificationsDialog) {
            notificationsDialog.close();
        }
    });
}

document.querySelectorAll('[data-open-dialog]').forEach((button) => {
    button.addEventListener('click', () => {
        const dialog = document.getElementById(button.dataset.openDialog ?? '');

        if (dialog instanceof HTMLDialogElement && !dialog.open) {
            dialog.showModal();
        }
    });
});

document.querySelectorAll('[data-close-dialog]').forEach((button) => {
    button.addEventListener('click', () => {
        const dialog = button.closest('dialog');

        if (dialog instanceof HTMLDialogElement && dialog.open) {
            dialog.close();
        }
    });
});

document.querySelectorAll('dialog[data-dialog-backdrop]').forEach((dialog) => {
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog && dialog instanceof HTMLDialogElement) {
            dialog.close();
        }
    });
});

// Tampilkan ringkasan pilihan pada popup konfirmasi persetujuan panen
// sebelum formulir benar-benar dikirim.
document.querySelectorAll('[data-approve-open]').forEach((button) => {
    button.addEventListener('click', () => {
        const form = document.getElementById(button.dataset.approveForm ?? '');
        const dialog = document.getElementById(button.dataset.approveDialog ?? '');

        if (!(form instanceof HTMLFormElement) || !(dialog instanceof HTMLDialogElement)) {
            return;
        }

        const fieldText = (name) => {
            const field = form.querySelector(`[name="${name}"]`);

            if (field instanceof HTMLSelectElement) {
                return field.selectedOptions[0]?.textContent?.trim() ?? '';
            }

            return field instanceof HTMLInputElement ? field.value : '';
        };

        const scheduledValue = fieldText('dijadwalkan_pada');
        const scheduledDate = scheduledValue ? new Date(scheduledValue) : null;

        const summary = {
            operator: fieldText('operator_id'),
            helper: fieldText('pembantu_id'),
            machine: fieldText('alat_id'),
            scheduled: scheduledDate && !Number.isNaN(scheduledDate.getTime())
                ? scheduledDate.toLocaleString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' })
                : (scheduledValue || 'Belum dipilih'),
        };

        dialog.querySelectorAll('[data-summary]').forEach((element) => {
            const key = element.dataset.summary;

            if (key && key in summary) {
                element.textContent = summary[key] || 'Belum dipilih';
            }
        });

        if (!dialog.open) {
            dialog.showModal();
        }
    });
});

document.querySelectorAll('[data-approve-submit]').forEach((button) => {
    button.addEventListener('click', () => {
        const form = document.getElementById(button.dataset.approveSubmit ?? '');

        if (form instanceof HTMLFormElement) {
            form.requestSubmit();
        }
    });
});

// Pilih alat terlebih dahulu pada popup catat biaya ketika popup dibuka
// dari detail alat tertentu.
document.querySelectorAll('[data-preset-machine]').forEach((button) => {
    button.addEventListener('click', () => {
        const dialog = document.getElementById(button.dataset.presetMachineFor ?? '');
        const machineSelect = dialog?.querySelector('[name="alat_id"]');

        if (machineSelect instanceof HTMLSelectElement) {
            machineSelect.value = button.dataset.presetMachine ?? '';
        }
    });
});

const selectAllCheckbox = document.querySelector('[data-select-all]');
const rentalSelectionCheckboxes = Array.from(document.querySelectorAll('[data-row-checkbox]'));

function syncSelectAllCheckbox() {
    if (!(selectAllCheckbox instanceof HTMLInputElement)) {
        return;
    }

    const selectedCount = rentalSelectionCheckboxes.filter((checkbox) => checkbox.checked).length;

    selectAllCheckbox.checked = rentalSelectionCheckboxes.length > 0 && selectedCount === rentalSelectionCheckboxes.length;
    selectAllCheckbox.indeterminate = selectedCount > 0 && selectedCount < rentalSelectionCheckboxes.length;
}

selectAllCheckbox?.addEventListener('change', () => {
    rentalSelectionCheckboxes.forEach((checkbox) => {
        checkbox.checked = selectAllCheckbox.checked;
    });
});

rentalSelectionCheckboxes.forEach((checkbox) => {
    checkbox.addEventListener('change', syncSelectAllCheckbox);
});

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (!prefersReducedMotion) {
    const revealTargets = Array.from(document.querySelectorAll([
        'main > section:not(.hero-section) .section-label',
        'main > section:not(.hero-section) h2',
        'main > section:not(.hero-section) h3',
        'main > section:not(.hero-section) p',
        'main > section:not(.hero-section) article',
        'main > section:not(.hero-section) img',
        'main > section:not(.hero-section) nav',
        'main > section:not(.hero-section) a',
        'main > section:not(.hero-section) form',
        'footer h2',
        'footer h3',
        'footer p',
        'footer a',
        'footer nav',
        'footer .footer-watermark',
    ].join(', '))).filter((element) => !element.closest('[hidden]') && !element.closest('.admin-layout'));

    if (revealTargets.length > 0) {
        if ('IntersectionObserver' in window) {
            const revealObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                });
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -40px 0px',
            });

            revealTargets.forEach((element, index) => {
                element.dataset.reveal = '';
                element.style.setProperty('--reveal-delay', `${Math.min(index % 5, 4) * 70}ms`);
                revealObserver.observe(element);
            });
        } else {
            revealTargets.forEach((element) => element.classList.add('is-visible'));
        }

        document.body.classList.add('page-motion-ready');
    }
}

if (menuToggle instanceof HTMLButtonElement && siteNavigation instanceof HTMLElement) {
    menuToggle.addEventListener('click', () => {
        const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';

        menuToggle.setAttribute('aria-expanded', String(!isExpanded));
        menuToggle.setAttribute('aria-label', isExpanded ? 'Buka menu' : 'Tutup menu');
        siteNavigation.dataset.open = String(!isExpanded);
    });

    siteNavigation.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            menuToggle.setAttribute('aria-expanded', 'false');
            menuToggle.setAttribute('aria-label', 'Buka menu');
            siteNavigation.dataset.open = 'false';
        });
    });
}

const supervisorSidebar = document.querySelector('[data-supervisor-sidebar]');
const supervisorSidebarToggle = document.querySelector('[data-supervisor-sidebar-toggle]');

function setSupervisorSidebarOpen(isOpen) {
    if (!(supervisorSidebar instanceof HTMLElement)) {
        return;
    }

    supervisorSidebar.classList.toggle('-translate-x-full', !isOpen);
    supervisorSidebar.classList.toggle('translate-x-0', isOpen);
    document.body.classList.toggle('overflow-hidden', isOpen);
}

supervisorSidebarToggle?.addEventListener('click', () => {
    const isOpen = supervisorSidebar?.classList.contains('translate-x-0') === false;
    setSupervisorSidebarOpen(isOpen);
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        setSupervisorSidebarOpen(false);
    }

    if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
        const searchInput = document.querySelector('#supervisor-search');

        if (searchInput instanceof HTMLInputElement) {
            event.preventDefault();
            searchInput.focus();
        }
    }
});

const villageCoordinatesData = document.querySelector('[data-desa-coordinates]');
const villageSelect = document.querySelector('[data-desa-select]');
const villageLatitudeInput = document.querySelector('[data-desa-lintang]');
const villageLongitudeInput = document.querySelector('[data-desa-bujur]');

if (villageCoordinatesData instanceof HTMLScriptElement
    && villageSelect instanceof HTMLSelectElement
    && villageLatitudeInput instanceof HTMLInputElement
    && villageLongitudeInput instanceof HTMLInputElement) {
    let villageCoordinates = {};

    try {
        villageCoordinates = JSON.parse(villageCoordinatesData.textContent ?? '{}');
    } catch {
        villageCoordinates = {};
    }

    const syncVillageCoordinates = () => {
        const coordinates = villageCoordinates[villageSelect.value] ?? null;

        villageLatitudeInput.value = coordinates?.lintang ?? '';
        villageLongitudeInput.value = coordinates?.bujur ?? '';
    };

    villageSelect.addEventListener('change', syncVillageCoordinates);

    if (villageLatitudeInput.value === '' && villageLongitudeInput.value === '' && villageSelect.value !== '') {
        syncVillageCoordinates();
    }
}
