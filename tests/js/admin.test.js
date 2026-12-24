import { describe, expect, it } from 'vitest';
import { contrastRatio, luminance } from '../../resources/js/admin/contrast.js';
import { moveItem } from '../../resources/js/admin/sortable.js';

describe('contrast checks', () => {
    it('measures black on white as the maximum ratio', () => {
        expect(contrastRatio('#000000', '#ffffff')).toBe(21);
    });

    it('matches the documented brand ratio for ink on cream', () => {
        expect(contrastRatio('#12171c', '#f6f2ea')).toBeGreaterThan(16);
    });

    it('rejects values that are not six digit colours', () => {
        expect(luminance('red')).toBeNull();
        expect(contrastRatio('#fff', '#000000')).toBeNull();
    });
});

describe('reordering', () => {
    it('swaps an item with its neighbour', () => {
        expect(moveItem(['a', 'b', 'c'], 1, -1)).toEqual(['b', 'a', 'c']);
    });

    it('leaves the list unchanged at the edges and does not mutate it', () => {
        const list = ['a', 'b'];
        expect(moveItem(list, 0, -1)).toBe(list);
        expect(moveItem(list, 0, 1)).toEqual(['b', 'a']);
        expect(list).toEqual(['a', 'b']);
    });
});
