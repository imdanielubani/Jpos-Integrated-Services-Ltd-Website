import { describe, expect, it } from 'vitest';
import { photoList } from '../../resources/js/admin/photo-list.js';

const library = [
    { src: 'media/1', alt: '', thumb: 'a.webp', name: 'One' },
    { src: 'media/2', alt: 'Second', thumb: 'b.webp', name: 'Two' },
];

describe('photo picker', () => {
    it('swaps a single picture for the new choice and keeps its description', () => {
        const list = photoList({ photos: [{ src: 'apartments/a', alt: 'Lounge', thumb: 'x.webp' }], library, max: 1 });
        list.picking = true;

        list.add(library[0]);

        expect(list.photos).toEqual([{ src: 'media/1', alt: 'Lounge', thumb: 'a.webp' }]);
        expect(list.picking).toBe(false);
    });

    it('adds up to the limit when several photos are allowed', () => {
        const list = photoList({ photos: [], library, max: 2 });

        list.add(library[0]);
        list.add(library[1]);
        list.add(library[0]);

        expect(list.photos.map((p) => p.src)).toEqual(['media/1', 'media/2']);
    });
});
