import { gsap, ScrollTrigger } from './animations/motion';

export function initLandingNav(nav, signal) {
    const toggle = nav.querySelector('.harvest-toggle');
    const login = nav.querySelector('.harvest-login button');
    const links = [...nav.querySelectorAll('.harvest-links a')];
    const indicator = nav.querySelector('[data-nav-indicator]');
    const wide = matchMedia('(min-width: 68rem)');
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');
    const open = button => button?.getAttribute('aria-expanded') === 'true';
    const close = () => {
        toggle.setAttribute('aria-expanded', 'false');
        login?.setAttribute('aria-expanded', 'false');
    };

    let entrance;
    toggle.addEventListener('click', () => {
        if (open(toggle)) return close();
        toggle.setAttribute('aria-expanded', 'true');
        if (reduced.matches) return;
        entrance?.progress(1);
        entrance = gsap.fromTo(links, { y: -6, opacity: 0 }, {
            y: 0, opacity: 1, duration: .23, stagger: .06, overwrite: 'auto', clearProps: 'transform,opacity',
        });
    }, { signal });
    login?.addEventListener('click', () => login.setAttribute('aria-expanded', String(!open(login))), { signal });
    nav.addEventListener('keydown', event => {
        if (event.key !== 'Escape') return;
        const button = open(login) ? login : toggle;
        if (open(button)) {
            button.setAttribute('aria-expanded', 'false');
            button.focus();
        }
    }, { signal });
    function dismiss(event) {
        if (!nav.contains(event.target) || (event.type === 'click' && event.target.closest('a'))) close();
        else if (!event.target.closest('.harvest-login')) login?.setAttribute('aria-expanded', 'false');
    }
    document.addEventListener('click', dismiss, { signal });
    document.addEventListener('focusin', dismiss, { signal });
    wide.addEventListener('change', () => { entrance?.progress(1); close(); }, { signal });
    reduced.addEventListener('change', () => entrance?.progress(1), { signal });

    let current = 0;
    let offsets = [];
    function measure() {
        offsets = links.map(link => [link.offsetLeft, link.offsetWidth]);
        move();
    }
    function move() {
        if (!wide.matches || !offsets.length) return;
        const [left, width] = offsets[current];
        indicator.style.transform = 'translateX(' + left + 'px) scaleX(' + width + ')';
    }
    function activate(index) {
        if (index === current) return;
        links[current].removeAttribute('aria-current');
        current = index;
        links[index].setAttribute('aria-current', 'location');
        move();
    }
    const observer = new ResizeObserver(measure);
    observer.observe(nav.querySelector('.harvest-links'));
    measure();
    ScrollTrigger.create({
        start: 24, end: 'max', onEnter: () => nav.classList.add('is-scrolled'),
        onLeaveBack: () => nav.classList.remove('is-scrolled'),
    });
    links.forEach((link, index) => {
        if (!index) return;
        ScrollTrigger.create({
            trigger: link.hash, start: 'clamp(top 116px)', end: 'max',
            onEnter: () => activate(index), onLeaveBack: () => activate(index - 1),
        });
    });
    signal.addEventListener('abort', () => { observer.disconnect(); entrance?.kill(); });
}
