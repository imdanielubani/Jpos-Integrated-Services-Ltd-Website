/**
 * Motion system.
 *
 * Declarative, attribute-driven animation built on GSAP + ScrollTrigger:
 *   data-reveal              fade up as the element enters the viewport
 *   data-reveal="lines"      headline revealed line by line behind a mask
 *   data-reveal="mask"       image uncovered from below with a gentle settle
 *   data-reveal="fade"       opacity only
 *   data-stagger             children with [data-reveal-item] enter in sequence
 *   data-parallax="0.12"     subtle vertical drift relative to scroll
 *   data-hero                the homepage hero entrance timeline
 *
 * Nothing runs when the visitor prefers reduced motion; content is then
 * shown immediately (see animations.css).
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { SplitText } from 'gsap/SplitText';

const EASE = 'expo.out';
// clamp() keeps triggers reachable on short pages, so nothing stays hidden.
const START = 'clamp(top 86%)';

export function initMotion() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.documentElement.classList.add('motion-reduced');
        return;
    }

    gsap.registerPlugin(ScrollTrigger, SplitText);
    document.documentElement.classList.add('motion-ok');

    // Line splitting depends on final font metrics.
    document.fonts.ready.then(() => {
        initHero();
        initLines();
        initReveals();
        initMasks();
        initStaggers();
        initParallax();
        ScrollTrigger.refresh();
        restoreHashTarget();
    });
}

// Re-apply an in-page anchor once layout has settled after the refresh.
function restoreHashTarget() {
    if (!window.location.hash) return;
    const target = document.getElementById(decodeURIComponent(window.location.hash.slice(1)));
    target?.scrollIntoView({ behavior: 'instant', block: 'start' });
}

function initHero() {
    const hero = document.querySelector('[data-hero]');
    if (!hero) return;

    const tl = gsap.timeline({ defaults: { ease: EASE } });
    const media = hero.querySelector('[data-hero-media]');
    const title = hero.querySelector('[data-hero-title]');

    if (media) {
        tl.fromTo(media, { scale: 1.12, clipPath: 'inset(8% 6% 8% 6%)' }, { scale: 1, clipPath: 'inset(0% 0% 0% 0%)', duration: 1.8, ease: 'expo.inOut' }, 0);
    }

    if (title) {
        const split = SplitText.create(title, { type: 'lines', mask: 'lines', linesClass: 'split-line' });
        tl.from(split.lines, { yPercent: 110, duration: 1.3, stagger: 0.09 }, 0.45);
    }

    tl.from(hero.querySelectorAll('[data-hero-item]'), { y: 26, autoAlpha: 0, duration: 1.1, stagger: 0.1 }, 0.85);

    // Slow drift of the hero image as the page scrolls away.
    if (media) {
        gsap.to(media.querySelector('img') ?? media, {
            yPercent: 8,
            ease: 'none',
            scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true },
        });
    }
}

function initLines() {
    gsap.utils.toArray('[data-reveal="lines"]').forEach((el) => {
        const split = SplitText.create(el, { type: 'lines', mask: 'lines', linesClass: 'split-line' });
        gsap.set(el, { autoAlpha: 1 });
        gsap.from(split.lines, {
            yPercent: 105,
            duration: 1.15,
            stagger: 0.08,
            ease: EASE,
            scrollTrigger: { trigger: el, start: START, once: true },
        });
    });
}

function initReveals() {
    const items = gsap.utils.toArray('[data-reveal=""], [data-reveal="up"], [data-reveal="fade"]')
        .filter((el) => !el.closest('[data-stagger]'));

    ScrollTrigger.batch(items, {
        start: START,
        once: true,
        onEnter: (batch) => gsap.fromTo(batch,
            { autoAlpha: 0, y: (i, el) => (el.dataset.reveal === 'fade' ? 0 : 28) },
            { autoAlpha: 1, y: 0, duration: 1.05, ease: EASE, stagger: 0.08, overwrite: true }),
    });
}

function initMasks() {
    gsap.utils.toArray('[data-reveal="mask"]').forEach((el) => {
        const img = el.querySelector('img');
        const tl = gsap.timeline({ scrollTrigger: { trigger: el, start: 'clamp(top 88%)', once: true } });

        tl.fromTo(el, { autoAlpha: 1, clipPath: 'inset(100% 0% 0% 0%)' }, { clipPath: 'inset(0% 0% 0% 0%)', duration: 1.4, ease: 'expo.inOut' });
        if (img) tl.fromTo(img, { scale: 1.18 }, { scale: 1, duration: 1.8, ease: EASE }, 0);
    });
}

function initStaggers() {
    gsap.utils.toArray('[data-stagger]').forEach((group) => {
        const children = group.querySelectorAll('[data-reveal-item]');
        if (!children.length) return;

        gsap.fromTo(children, { autoAlpha: 0, y: 36 }, {
            autoAlpha: 1,
            y: 0,
            duration: 1.1,
            ease: EASE,
            stagger: Number(group.dataset.stagger) || 0.12,
            scrollTrigger: { trigger: group, start: START, once: true },
        });
    });
}

function initParallax() {
    // Parallax is reserved for wider screens where it reads as depth, not jitter.
    gsap.matchMedia().add('(min-width: 1024px)', () => {
        gsap.utils.toArray('[data-parallax]').forEach((el) => {
            const amount = Number(el.dataset.parallax) || 0.1;
            gsap.fromTo(el, { yPercent: -amount * 50 }, {
                yPercent: amount * 50,
                ease: 'none',
                scrollTrigger: { trigger: el.parentElement, start: 'top bottom', end: 'bottom top', scrub: true },
            });
        });
    });
}
