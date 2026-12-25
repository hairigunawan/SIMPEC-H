import { gsap, duration } from './motion';

export function faq(signal, refresh) {
    const tabs = gsap.utils.toArray('[data-faq-tab]');
    const panels = gsap.utils.toArray('[data-faq-panel]');
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const active = new Map();

    function select(tab) {
        tabs.forEach(item => {
            item.setAttribute('aria-selected', String(item === tab));
            item.tabIndex = item === tab ? 0 : -1;
            item.classList.toggle('is-active', item === tab);
        });
        panels.forEach(panel => panel.hidden = panel.dataset.faqPanel !== tab.dataset.faqTab);
        refresh();
    }
    const initial = tabs.find(tab => tab.getAttribute('aria-selected') === 'true');
    panels.forEach(panel => panel.hidden = panel.dataset.faqPanel !== initial.dataset.faqTab);
    tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => select(tab), { signal });
        tab.addEventListener('keydown', event => {
            const offset = { ArrowLeft: -1, ArrowUp: -1, ArrowRight: 1, ArrowDown: 1 }[event.key];
            if (!offset) return;
            event.preventDefault();
            const next = gsap.utils.wrap(tabs, i + offset);
            select(next);
            next.focus();
        }, { signal });
    });

    document.querySelectorAll('.faq-question').forEach(question => {
        const answer = document.getElementById(question.getAttribute('aria-controls'));
        answer.hidden = question.getAttribute('aria-expanded') !== 'true';
        question.addEventListener('click', () => {
            const opening = question.getAttribute('aria-expanded') !== 'true';
            active.get(answer)?.kill();
            question.setAttribute('aria-expanded', String(opening));
            const finish = () => {
                answer.hidden = !opening;
                gsap.set(answer, { clearProps: 'height,opacity,overflow' });
                active.delete(answer);
                refresh();
            };
            if (reduced.matches) return finish();
            if (answer.hidden) {
                gsap.set(answer, { height: 0, opacity: 0 });
                answer.hidden = false;
            }
            active.set(answer, gsap.to(answer, {
                height: opening ? 'auto' : 0, opacity: opening ? 1 : 0, overflow: 'hidden',
                duration: opening ? .35 : duration.micro + .05, ease: 'power2.out',
                overwrite: 'auto', onComplete: finish,
            }));
        }, { signal });
    });
    reduced.addEventListener('change', () => active.forEach(tween => tween.progress(1)), { signal });
    signal.addEventListener('abort', () => active.forEach(tween => tween.kill()));
}
