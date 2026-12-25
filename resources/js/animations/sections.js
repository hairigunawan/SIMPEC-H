import { gsap, ScrollTrigger, once, duration, timelineAnimation, fadeUp, fadeIn,
    staggerReveal, textReveal, imageReveal, parallaxEffect, magneticInteraction, counterAnimation } from './motion';

export function hero() {
    if (location.hash || scrollY > 24) return;
    timelineAnimation()
        .from('[data-landing-nav]', { y: -30, opacity: 0, duration: .8, clearProps: 'transform,opacity' }, .1)
        .from('.hero-copy', { y: 12, opacity: 0, duration: .55, clearProps: 'transform,opacity' }, 0)
        .from('[data-photo]', { y: 10, opacity: 0, duration: .45, stagger: .045, clearProps: 'transform,opacity' }, .08);
}

export function sections({ mobile, desktop, fine }, signal) {
    const distance = desktop ? 24 : mobile ? 10 : 16;

    textReveal('[data-animate="text"] :is(h2,p)', distance, '#tentang');
    const stats = document.querySelector('.landing-stats');
    const statsTimeline = timelineAnimation({ scrollTrigger: once(stats) });
    statsTimeline.from(stats.querySelectorAll('article'), { y: distance, opacity: 0, stagger: .09 });
    counterAnimation(stats.querySelector('[data-counter]'), statsTimeline, 0);

    fadeUp('#layanan h2', distance, { scrollTrigger: once('#layanan h2') });
    const services = gsap.utils.toArray('[data-service]');
    gsap.set(services, { opacity: 0, y: desktop ? 30 : distance });
    ScrollTrigger.batch(services, {
        start: 'top 92%', once: true, interval: .08,
        onEnter: batch => !signal.aborted && gsap.to(batch, {
            y: 0, opacity: 1, stagger: desktop ? .12 : .08, duration: duration.reveal,
            ease: 'power3.out', overwrite: 'auto', clearProps: 'transform,opacity',
        }),
    });

    fadeUp('#alur h2', distance, { scrollTrigger: once('#alur h2') });
    imageReveal(document.querySelector('[data-image]'), mobile);
    rentalTimeline(distance);
    harvest(distance);
    fadeIn('.landing-findings h2', { scrollTrigger: once('.landing-findings h2') });
    fadeUp('#faq h2', distance, { scrollTrigger: once('#faq h2') });
    textReveal('#mulai .relative > :is(p,h2,form)', distance, '#mulai');
    if (!mobile) parallaxEffect('[data-parallax]', '#mulai', desktop ? 18 : 9);
    if (fine) {
        const primaryAction = document.querySelector('[data-hero-action]');
        magneticInteraction(primaryAction, signal, primaryAction.querySelector('[data-magnetic-target]'));
        document.querySelectorAll('[data-photo]').forEach(card => {
            magneticInteraction(card, signal, card.querySelector('img'));
        });
        if (desktop) magneticInteraction(document.querySelector('[data-magnetic]'), signal, undefined, duration.button);
    }
    staggerReveal('[data-animate="footer"] > div > *', 12, .07, { scrollTrigger: once('#kontak', 'clamp(top 88%)') });
}

function rentalTimeline(distance) {
    const steps = gsap.utils.toArray('[data-step]');
    const line = timelineAnimation({
        scrollTrigger: { trigger: '[data-timeline]', start: 'top 70%', end: 'bottom 65%', scrub: .8 },
    });
    steps.forEach((step, i) => {
        const progress = step.querySelector('[data-progress]');
        if (progress) line.fromTo(progress, { scaleY: 0 }, { scaleY: 1, ease: 'none', duration: 1 }, i);
        line.set(step, { attr: { 'data-reached': 'yes' } }, i);
        fadeUp(step.querySelector('[data-step-copy]'), distance, { scrollTrigger: once(step, 'top 92%') });
    });
}

function harvest(distance) {
    const block = document.querySelector('[data-harvest]');
    if (!block) return;
    const tl = timelineAnimation({ scrollTrigger: once(block) });
    tl.fromTo('[data-sack]', { y: distance, opacity: 0 }, { y: 0, opacity: 1, ease: 'power2.out' }, 0)
        .fromTo('[data-share-icon]', { scale: .4, opacity: 0 }, { scale: 1, opacity: 1, stagger: .1 }, .1)
        .fromTo('[data-bar]', { scaleX: 0 }, { scaleX: 1, stagger: .1, duration: .85 }, .1);
    block.querySelectorAll('[data-counter]').forEach((counter, i) => counterAnimation(counter, tl, .1 + i * .1));
}
