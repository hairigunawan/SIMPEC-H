import gsap from 'gsap';
import { bindForms, bindPasswords } from './controls';
import { entrance } from './entrance';

const root = document.querySelector('[data-auth-page]');
if (root) initAuth(root);

function initAuth(root) {
    const events = new AbortController();
    const { signal } = events;
    const media = gsap.matchMedia();

    bindForms(root, signal);
    bindPasswords(root, signal);

    const invalid = root.querySelector('[aria-invalid="true"]');
    if (invalid && document.activeElement === document.body) invalid.focus();

    let didEnter = false;
    media.add({
        desktop: '(min-width: 1024px)',
        tablet: '(min-width: 768px) and (max-width: 1023px)',
        mobile: '(max-width: 767px)',
        reduced: '(prefers-reduced-motion: reduce)',
    }, ({ conditions }) => {
        if (didEnter) return;
        didEnter = true;
        if (conditions.reduced || performance.getEntriesByType('navigation')[0]?.type === 'back_forward') return;
        return entrance(root, conditions);
    }, root);

    function dispose() {
        events.abort();
        media.revert();
    }
    window.addEventListener('pagehide', event => {
        if (!event.persisted) dispose();
    }, { signal });
    if (import.meta.hot) import.meta.hot.dispose(dispose);
}
