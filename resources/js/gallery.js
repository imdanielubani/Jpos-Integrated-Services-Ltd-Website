/**
 * Apartment photo gallery with a full screen lightbox.
 * Keyboard: arrows to move, Escape to close. Swipe on touch screens.
 */
export function gallery(count) {
    return {
        count,
        open: false,
        index: 0,
        touchX: null,

        show(i) {
            this.index = i;
            this.open = true;
        },
        close() {
            this.open = false;
        },
        next() {
            this.index = (this.index + 1) % this.count;
        },
        prev() {
            this.index = (this.index - 1 + this.count) % this.count;
        },
        onTouchStart(event) {
            this.touchX = event.changedTouches[0].clientX;
        },
        onTouchEnd(event) {
            if (this.touchX === null) return;
            const delta = event.changedTouches[0].clientX - this.touchX;
            if (Math.abs(delta) > 40) (delta < 0 ? this.next() : this.prev());
            this.touchX = null;
        },
    };
}
