const pendingText = {
    login: 'Memproses…',
    register: 'Mengirim kode…',
    'register.otp': 'Memverifikasi…',
    'password.request': 'Mengirim…',
    'password.reset': 'Menyimpan…',
};

export function bindForms(root, signal) {
    let pending;
    function restore() {
        if (!pending) return;
        const { form, button } = pending;
        form.removeAttribute('aria-busy');
        button.removeAttribute('aria-disabled');
        button.removeAttribute('aria-busy');
        button.querySelector('[data-submit-label]')?.removeAttribute('aria-hidden');
        const busyLabel = button.querySelector('[data-busy-label]');
        if (busyLabel) busyLabel.hidden = true;
        pending = null;
    }

    signal.addEventListener('abort', restore);
    for (const button of root.querySelectorAll('[data-auth-submit]')) {
        if (!button.querySelector('[data-submit-label]')) continue;

        const message = document.createElement('span');
        message.hidden = true;
        message.dataset.busyLabel = '';
        message.textContent = button.id === 'otp-resend-button'
            ? 'Mengirim ulang…'
            : pendingText[root.dataset.authPage] ?? 'Memproses…';
        button.append(message);
        signal.addEventListener('abort', () => message.remove());
    }

    root.addEventListener('submit', event => {
        if (event.defaultPrevented) return;
        if (pending) {
            event.preventDefault();
            return;
        }
        const form = event.target;
        const button = event.submitter ?? form.querySelector('[data-auth-submit]');
        if (!button?.hasAttribute('data-auth-submit')) return;
        const submitLabel = button.querySelector('[data-submit-label]');
        const busyLabel = button.querySelector('[data-busy-label]');
        if (!submitLabel || !busyLabel) return;

        // Keep the native submitter enabled so its form data is included.
        pending = { form, button };
        form.setAttribute('aria-busy', 'true');
        button.setAttribute('aria-disabled', 'true');
        button.setAttribute('aria-busy', 'true');
        submitLabel.setAttribute('aria-hidden', 'true');
        busyLabel.hidden = false;
        queueMicrotask(() => { if (event.defaultPrevented) restore(); });
    }, { signal });

    window.addEventListener('pageshow', restore, { signal });
    window.navigation?.addEventListener('navigateerror', restore, { signal });

}

export function bindPasswords(root, signal) {
    for (const button of root.querySelectorAll('[data-password-toggle]')) {
        const inputId = button.getAttribute('aria-controls');
        const input = inputId ? document.getElementById(inputId) : null;
        if (!input) continue;

        const reveal = visible => {
            input.type = visible ? 'text' : 'password';
            button.dataset.visible = String(visible);
            button.setAttribute('aria-label', (visible ? 'Sembunyikan ' : 'Tampilkan ') + button.dataset.label);
        };
        button.hidden = false;
        button.addEventListener('mousedown', event => {
            if (document.activeElement === input) event.preventDefault();
        }, { signal });
        button.addEventListener('click', event => {
            const { selectionStart, selectionEnd, selectionDirection } = input;
            reveal(input.type === 'password');
            if (event.detail) input.focus({ preventScroll: true });
            input.setSelectionRange(selectionStart, selectionEnd, selectionDirection);
        }, { signal });
        window.addEventListener('pagehide', () => reveal(false), { signal });
        signal.addEventListener('abort', () => {
            reveal(false);
            button.hidden = true;
        });
    }
}
