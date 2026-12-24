import { moveItem } from './sortable.js';

/**
 * An ordered list of photos for a record. Photos are chosen from the media
 * library; each keeps its own description and can be moved or removed.
 */
export function photoList({ photos = [], library = [], max = 30 } = {}) {
    return {
        photos,
        library,
        max,
        picking: false,
        filter: '',
        get choices() {
            const term = this.filter.trim().toLowerCase();
            const chosen = new Set(this.photos.map((photo) => photo.src));
            return this.library.filter(
                (item) => !chosen.has(item.src) && (!term || `${item.name} ${item.alt}`.toLowerCase().includes(term)),
            );
        },
        add(item) {
            const photo = { src: item.src, alt: item.alt || this.photos[0]?.alt || '', thumb: item.thumb };
            // A single picture is swapped for the new choice, keeping its description.
            if (this.max === 1) {
                this.photos = [photo];
                this.picking = false;
                return;
            }
            if (this.photos.length >= this.max) return;
            this.photos = [...this.photos, photo];
        },
        remove(index) {
            this.photos = this.photos.filter((_, i) => i !== index);
        },
        up(index) {
            this.photos = moveItem(this.photos, index, -1);
        },
        down(index) {
            this.photos = moveItem(this.photos, index, 1);
        },
    };
}
