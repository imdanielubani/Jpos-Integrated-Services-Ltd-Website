/**
 * Site header: scroll state, hide-on-scroll and dropdown menus.
 */
const SCROLLED_AT = 24;
const HIDE_AFTER = 320;

export function siteHeader({ overlay = false } = {}) {
    return {
        overlay,
        scrolled: false,
        hidden: false,
        open: null,
        openedBy: null,
        menuOpen: false,
        lastY: 0,
        closeTimer: null,

        init() {
            this.onScroll();
        },

        onScroll() {
            const y = window.scrollY;
            this.scrolled = y > SCROLLED_AT;
            // Hide while scrolling down past the fold, reveal as soon as the visitor scrolls up.
            this.hidden = y > HIDE_AFTER && y > this.lastY && this.open === null;
            this.lastY = Math.max(y, 0);
        },

        openMenu(index) {
            clearTimeout(this.closeTimer);
            if (this.open !== index) this.openedBy = 'hover';
            this.open = index;
        },

        closeMenu(index) {
            clearTimeout(this.closeTimer);
            if (this.openedBy === 'click') return;
            this.closeTimer = setTimeout(() => {
                if (this.open === index) this.open = null;
            }, 120);
        },

        // A click after hovering pins the menu open; a second click closes it.
        toggleMenu(index) {
            if (this.open === index && this.openedBy === 'click') {
                this.closeAll();
                return;
            }
            this.open = index;
            this.openedBy = 'click';
        },

        closeAll() {
            this.open = null;
            this.openedBy = null;
        },
    };
}
