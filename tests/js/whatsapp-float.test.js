import { describe, expect, it } from 'vitest';
import { HERO_VISIBLE_RATIO, isOverHero } from '../../resources/js/whatsapp-float.js';

describe('isOverHero', () => {
    it('hides the button while most of the hero is on screen', () => {
        expect(isOverHero({ isIntersecting: true, intersectionRatio: 0.9 })).toBe(true);
        expect(isOverHero({ isIntersecting: true, intersectionRatio: HERO_VISIBLE_RATIO })).toBe(true);
    });

    it('shows the button once the hero has mostly scrolled away', () => {
        expect(isOverHero({ isIntersecting: true, intersectionRatio: 0.1 })).toBe(false);
        expect(isOverHero({ isIntersecting: false, intersectionRatio: 0 })).toBe(false);
        expect(isOverHero(undefined)).toBe(false);
    });
});
