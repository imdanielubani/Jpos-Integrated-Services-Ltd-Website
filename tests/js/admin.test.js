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

import { photoList } from '../../resources/js/admin/photo-list.js';

describe('photo list', () => {
    const library = [
        { src: 'media/1', alt: 'Lounge', thumb: 'a', name: 'lounge.jpg' },
        { src: 'media/2', alt: 'Kitchen', thumb: 'b', name: 'kitchen.jpg' },
    ];

    it('hides photos that are already chosen and filters by name', () => {
        const list = photoList({ photos: [{ src: 'media/1', alt: 'Lounge' }], library });
        expect(list.choices.map((item) => item.src)).toEqual(['media/2']);
        list.filter = 'lounge';
        expect(list.choices).toEqual([]);
    });

    it('adds, reorders and removes without passing the limit', () => {
        const list = photoList({ library, max: 1 });
        list.add(library[0]);
        list.add(library[1]);
        expect(list.photos).toHaveLength(1);
        list.max = 5;
        list.add(library[1]);
        list.up(1);
        expect(list.photos.map((p) => p.src)).toEqual(['media/2', 'media/1']);
        list.remove(0);
        expect(list.photos.map((p) => p.src)).toEqual(['media/1']);
    });
});

import { confirmAction } from '../../resources/js/admin/confirm.js';

describe('confirming a destructive action', () => {
    const buttonIn = (form) => ({ target: { closest: (selector) => (selector === 'form' ? form : null) } });

    it('submits only the form that asked, and only after the person agrees', () => {
        let submitted = 0;
        const form = { submit: () => submitted++ };
        const dialog = confirmAction();

        dialog.ask(buttonIn(form));
        expect(dialog.open).toBe(true);
        expect(submitted).toBe(0);

        dialog.proceed();
        expect(submitted).toBe(1);
        expect(dialog.open).toBe(false);
    });

    it('sends nothing when cancelled, even if proceed is pressed afterwards', () => {
        let submitted = 0;
        const dialog = confirmAction();

        dialog.ask(buttonIn({ submit: () => submitted++ }));
        dialog.cancel();
        dialog.proceed();

        expect(submitted).toBe(0);
        expect(dialog.form).toBeNull();
    });
});

describe('reordering at the edges', () => {
    it('leaves the list unchanged when an item cannot move further', () => {
        expect(moveItem(['a', 'b'], 0, -1)).toEqual(['a', 'b']);
        expect(moveItem(['a', 'b'], 1, 1)).toEqual(['a', 'b']);
    });

    it('returns a new list rather than changing the original', () => {
        const original = ['a', 'b', 'c'];
        const moved = moveItem(original, 2, -1);
        expect(moved).toEqual(['a', 'c', 'b']);
        expect(original).toEqual(['a', 'b', 'c']);
    });
});
