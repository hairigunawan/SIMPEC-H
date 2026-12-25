import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);
export { gsap, ScrollTrigger };

export const duration = { micro: .2, button: .28, reveal: .7, hero: .9, cinematic: 1.25 };
export const timelineAnimation = options => gsap.timeline({
    defaults: { ease: 'power3.out', duration: duration.reveal, overwrite: 'auto' },
    ...options,
});
export const once = (trigger, start = 'top 80%') => ({ trigger, start, once: true });
export const fadeIn = (target, options = {}) => gsap.from(target, {
    opacity: 0, duration: duration.reveal, ease: 'power3.out', clearProps: 'opacity,transform', ...options,
});
export const fadeUp = (target, y, options) => fadeIn(target, { y, ...options });
export const staggerReveal = (targets, y, stagger, options) => fadeUp(targets, y, { stagger, ...options });
export const textReveal = (targets, y, trigger) => staggerReveal(targets, y, .1, { scrollTrigger: once(trigger) });
export function imageReveal(frame, mobile) {
    if (mobile) return fadeUp(frame, 10, { scrollTrigger: once(frame) });
    // Opposing transforms reveal the photo without scaling or cropping the final frame.
    return timelineAnimation({ scrollTrigger: once(frame) })
        .from(frame, { yPercent: 15, opacity: 0, duration: 1.1 }, 0)
        .from(frame.querySelector('img'), { yPercent: -15, duration: 1.1 }, 0);
}
export function parallaxEffect(target, trigger, y, start = 'top bottom') {
    return gsap.to(target, { y, ease: 'none', scrollTrigger: { trigger, start, end: 'bottom top', scrub: 1 } });
}
const formatter = new Intl.NumberFormat('id-ID');
export function counterAnimation(element, timeline, position) {
    const value = Number(element.dataset.counter);
    // Pre-format a short reel. Only the transform changes while it runs.
    // The real value remains in the DOM for screen readers and reserves its final width.
    const steps = Math.min(value, 12);
    if (!steps) return;
    const label = document.createElement('span');
    label.textContent = formatter.format(value);
    const mask = document.createElement('span');
    mask.className = 'counter-mask';
    mask.setAttribute('aria-hidden', 'true');
    const strip = document.createElement('span');
    strip.className = 'counter-strip';
    strip.textContent = Array.from({ length: steps + 1 }, (_, i) =>
        formatter.format(Math.round(i * value / steps))).join('\n');
    mask.append(strip);
    element.replaceChildren(label, mask);
    label.style.opacity = '0';
    timeline.to(strip, {
        yPercent: -100 * steps / (steps + 1), duration: .85, ease: 'power2.out',
        onComplete: () => { label.style.opacity = ''; mask.remove(); },
    }, position);
}

export function magneticInteraction(element, signal, target = element, seconds = .4) {
    const follow = axis => gsap.quickTo(target, axis, { duration: seconds, ease: 'power3.out' });
    const x = follow('x'), y = follow('y');
    const limit = gsap.utils.clamp(-4, 4);
    let bounds;
    element.addEventListener('pointerenter', () => bounds = element.getBoundingClientRect(), { signal });
    element.addEventListener('pointermove', event => {
        if (!bounds || event.pointerType !== 'mouse') return;
        x(limit((event.clientX - bounds.left - bounds.width / 2) * .075));
        y(limit((event.clientY - bounds.top - bounds.height / 2) * .15));
    }, { signal });
    const reset = () => { bounds = null; x(0); y(0); };
    element.addEventListener('pointerleave', reset, { signal });
    element.addEventListener('pointercancel', reset, { signal });
}
