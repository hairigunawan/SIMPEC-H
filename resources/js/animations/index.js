import { gsap, ScrollTrigger } from './motion';
import { initLandingNav } from '../landing-navbar';
import { hero, sections } from './sections';
import { faq } from './faq';

const root = document.querySelector('.landing-page');
const controller = new AbortController();
const { signal } = controller;
const refresh = gsap.delayedCall(.12, () => ScrollTrigger.refresh()).pause();
const schedule = () => { if (!signal.aborted) refresh.restart(true); };

const context = gsap.context(() => {
    initLandingNav(root.querySelector('[data-landing-nav]'), signal);
    faq(signal, schedule);
    root.classList.add('motion-ready');
}, root);

const media = gsap.matchMedia();
media.add('(prefers-reduced-motion: no-preference)', () => {
    hero();
    // Keep the existing moving strip, but only run it while it is visible.
    const viewport = root.querySelector('.problem-cards-viewport');
    const track = viewport.firstElementChild;
    const copy = track.firstElementChild.cloneNode(true);
    copy.inert = true;
    copy.setAttribute('aria-hidden', 'true');
    track.append(copy);
    root.classList.add('page-motion-ready');
    const observer = new IntersectionObserver(([entry]) => {
        track.classList.toggle('is-paused', !entry.isIntersecting);
        if (entry.isIntersecting) track.classList.add('is-running');
    });
    observer.observe(viewport);
    return () => {
        observer.disconnect();
        track.classList.remove('is-running', 'is-paused');
        root.classList.remove('page-motion-ready');
        copy.remove();
    };
}, root);

media.add({
    desktop: '(min-width: 1024px)', mobile: '(max-width: 767px)',
    tablet: '(min-width: 768px) and (max-width: 1023px)',
    fine: '(hover: hover) and (pointer: fine)', reduce: '(prefers-reduced-motion: reduce)',
}, ({ conditions }) => {
    if (conditions.reduce) return;
    const events = new AbortController();
    sections(conditions, events.signal);
    return () => {
        events.abort();
        root.querySelectorAll('[data-counter]').forEach(el => {
            el.textContent = Number(el.dataset.counter).toLocaleString('id-ID');
        });
    };
}, root);

document.fonts.ready.then(schedule);
root.querySelectorAll('img:not([width])').forEach(img => {
    if (!img.complete && getComputedStyle(img).position !== 'absolute') img.addEventListener('load', schedule, { once: true, signal });
});
function dispose() {
    controller.abort();
    refresh.kill();
    media.revert();
    context.revert();
    root.classList.remove('motion-ready');
}
window.addEventListener('pagehide', event => { if (!event.persisted) dispose(); }, { signal });
if (import.meta.hot) import.meta.hot.dispose(dispose);
