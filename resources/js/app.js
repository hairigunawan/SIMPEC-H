const menuToggle = document.querySelector('#menu-toggle');
const siteNavigation = document.querySelector('#site-navigation');

const heroSection = document.querySelector('.hero-section');
const problemCarouselViewports = Array.from(document.querySelectorAll('.problem-cards-viewport'));
const problemCardGroups = problemCarouselViewports.flatMap((viewport) => Array.from(viewport.querySelectorAll(':scope > .problem-cards-track > .problem-cards')));
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (!prefersReducedMotion) {
    problemCardGroups.forEach((cardGroup) => {
        const duplicate = cardGroup.cloneNode(true);

        duplicate.setAttribute('aria-hidden', 'true');
        duplicate.inert = true;
        duplicate.classList.add('problem-cards-copy');
        cardGroup.after(duplicate);
    });

    const problemCards = new Set(problemCardGroups.flatMap((group) => Array.from(group.querySelectorAll(':scope > article'))));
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
    ].join(', '))).filter((element) => !element.closest('[hidden]') && !problemCards.has(element));

    if (revealTargets.length > 0 || problemCarouselViewports.length > 0) {
        if ('IntersectionObserver' in window) {
            const revealObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach((entry) => {
                    if (problemCarouselViewports.includes(entry.target)) {
                        const track = entry.target.querySelector('.problem-cards-track');

                        if (track && entry.isIntersecting) {
                            track.classList.add('is-running');
                            track.classList.remove('is-paused');
                        } else if (track?.classList.contains('is-running')) {
                            track.classList.add('is-paused');
                        }

                        return;
                    }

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

            problemCarouselViewports.forEach((viewport) => {
                revealObserver.observe(viewport);
            });

            revealTargets.forEach((element, index) => {
                element.dataset.reveal = '';
                element.style.setProperty('--reveal-delay', `${Math.min(index % 5, 4) * 70}ms`);
                revealObserver.observe(element);
            });
        } else {
            revealTargets.forEach((element) => element.classList.add('is-visible'));
            problemCarouselViewports.forEach((viewport) => {
                viewport.querySelector('.problem-cards-track')?.classList.add('is-running');
            });
        }

        document.body.classList.add('page-motion-ready');
    }
}

if (heroSection instanceof HTMLElement && !prefersReducedMotion) {
    const animatedHeadings = heroSection.querySelectorAll('[data-letter-animation]');
    let letterIndex = 0;

    animatedHeadings.forEach((heading) => {
        const textWalker = document.createTreeWalker(heading, NodeFilter.SHOW_TEXT);
        const textNodes = [];

        while (textWalker.nextNode()) {
            textNodes.push(textWalker.currentNode);
        }

        textNodes.forEach((textNode) => {
            const fragment = document.createDocumentFragment();

            Array.from(textNode.textContent ?? '').forEach((character) => {
                if (/\s/.test(character)) {
                    fragment.append(document.createTextNode(character));

                    return;
                }

                const letter = document.createElement('span');

                letter.className = 'letter-reveal';
                letter.setAttribute('aria-hidden', 'true');
                letter.style.setProperty('--letter-index', String(letterIndex));
                letter.textContent = character;
                fragment.append(letter);
                letterIndex += 1;
            });

            textNode.replaceWith(fragment);
        });
    });

    heroSection.classList.add('has-motion');
    requestAnimationFrame(() => {
        heroSection.classList.add('is-entered');
    });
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

const faqTabs = Array.from(document.querySelectorAll('[data-faq-tab]'));
const faqPanels = Array.from(document.querySelectorAll('[data-faq-panel]'));

function selectFaqCategory(category) {
    faqTabs.forEach((tab) => {
        const isSelected = tab.dataset.faqTab === category;

        tab.setAttribute('aria-selected', String(isSelected));
        tab.tabIndex = isSelected ? 0 : -1;
        tab.classList.toggle('is-active', isSelected);
    });

    faqPanels.forEach((panel) => {
        panel.hidden = panel.dataset.faqPanel !== category;
    });
}

faqTabs.forEach((tab, index) => {
    tab.addEventListener('click', () => {
        selectFaqCategory(tab.dataset.faqTab);
    });

    tab.addEventListener('keydown', (event) => {
        if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') {
            return;
        }

        event.preventDefault();
        const offset = event.key === 'ArrowRight' ? 1 : -1;
        const nextTab = faqTabs[(index + offset + faqTabs.length) % faqTabs.length];

        selectFaqCategory(nextTab.dataset.faqTab);
        nextTab.focus();
    });
});

document.querySelectorAll('.faq-question').forEach((question) => {
    question.addEventListener('click', () => {
        const answerId = question.getAttribute('aria-controls');
        const answer = answerId ? document.getElementById(answerId) : null;
        const isExpanded = question.getAttribute('aria-expanded') === 'true';

        if (!(answer instanceof HTMLElement)) {
            return;
        }

        question.setAttribute('aria-expanded', String(!isExpanded));
        answer.hidden = isExpanded;
    });
});
