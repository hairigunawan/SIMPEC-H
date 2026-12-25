import gsap from 'gsap';

export function entrance(root, { desktop, mobile }) {
    const find = gsap.utils.selector(root);
    const distance = mobile ? .4 : desktop ? 1 : .7;
    const farmerLogin = root.dataset.authPage === 'login';
    const errors = find('[data-auth-error]');
    const defaults = { ease: 'power3.out', overwrite: 'auto', clearProps: 'transform,opacity' };
    const timeline = gsap.timeline({ defaults });

    function reveal(selector, vars, position) {
        const elements = find(selector);
        if (elements.length) timeline.from(elements, vars, position);
    }

    if (errors.length) {
        timeline.from(errors, { opacity: 0, y: -4 * distance, duration: .3 });
        const field = root.querySelector('[aria-invalid="true"]')?.closest('[data-auth-field]');
        if (field) timeline.to(field, {
            keyframes: { x: [0, -3, 2, -1, 0].map(x => x * distance), easeEach: 'sine.inOut' },
            ease: 'none', duration: .3,
        }, 0);
    } else {
        const backgrounds = find('[data-auth-background]').filter(el => el.getClientRects().length);
        for (const layer of backgrounds) {
            const initial = layer.matches('img')
                ? { scale: mobile ? 1.009 : desktop ? 1.028 : 1.016 }
                : { opacity: 0 };
            gsap.from(layer, { ...defaults, ...initial, duration: mobile ? 1.1 : 1.65, ease: 'sine.inOut' });
        }

        // The farmer login already has a moving photo. Keep its controls stationary.
        if (!farmerLogin) reveal('[data-auth-container]', {
            y: 25 * distance, scale: mobile ? .995 : .98, opacity: 0, duration: .7,
        }, 0);
        if (desktop) reveal('[data-visual-copy]', { opacity: .25, y: 9, duration: .72 }, .08);
        reveal('[data-auth-logo]', { y: -12 * distance, opacity: 0, duration: .55 }, .04);
        reveal('[data-auth-heading] span', { y: 20 * distance, opacity: 0, duration: .6, ease: 'power4.out' }, .1);
        reveal('[data-auth-description]', { opacity: .2, y: 8 * distance, duration: .42 }, .16);

        const fields = find('[data-auth-field]');
        const stagger = mobile ? .04 : .07;
        if (fields.length) timeline.from(fields, {
            y: farmerLogin ? 0 : 15 * distance, opacity: farmerLogin ? .72 : .22,
            duration: .45, stagger,
        }, .2);
        timeline.addLabel('actions', gsap.utils.clamp(.34, .72, .2 + fields.length * stagger));
        reveal('[data-auth-hint]', { opacity: .2, duration: .35 }, 'actions');
        reveal('[data-auth-button]', { opacity: farmerLogin ? .78 : .4, duration: .4 }, 'actions');
        reveal('[data-auth-links]', { opacity: .45, duration: .35, stagger: .025 }, 'actions+=0.04');

        // A flash message often accompanies the initial OTP or reset form.
        reveal('[data-auth-success]', { y: 8 * distance, opacity: 0, duration: .45 }, .16);
        reveal('[data-auth-success] svg', { scale: .9, duration: .4 }, .2);
        const ticks = find('[data-auth-success] path');
        if (ticks.length) timeline.fromTo(ticks, { strokeDasharray: 1, strokeDashoffset: 1 },
            { strokeDashoffset: 0, duration: .4, ease: 'power2.out' }, .24);
    }

    // Settle only the form when typing starts. The photo keeps its own timing.
    const events = new AbortController();
    const finish = () => timeline.progress(1);
    for (const event of ['keydown', 'input', 'submit']) {
        root.addEventListener(event, finish, { signal: events.signal, capture: true });
    }
    const cleanup = () => events.abort();
    timeline.eventCallback('onComplete', cleanup);
    return cleanup;
}

