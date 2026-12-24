/**
 * The floating WhatsApp button steps aside while the home page hero is in
 * view, because the hero carries its own WhatsApp booking button.
 */
export const HERO_VISIBLE_RATIO = 0.3;

export function isOverHero(entry) {
    return Boolean(entry?.isIntersecting) && entry.intersectionRatio >= HERO_VISIBLE_RATIO;
}

export function whatsappFloat() {
    return {
        overHero: false,

        init() {
            const hero = document.querySelector('[data-hero]');
            if (!hero || !('IntersectionObserver' in window)) return;

            const observer = new IntersectionObserver(([entry]) => {
                this.overHero = isOverHero(entry);
            }, { threshold: [0, HERO_VISIBLE_RATIO, 1] });
            observer.observe(hero);
        },
    };
}
