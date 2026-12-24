/**
 * Site header: scroll state and dropdown menus.
 */
const SCROLLED_AT = 24;

export function siteHeader() {
    return {
        scrolled: false,
        open: null,
        openedBy: null,
        menuOpen: false,
        closeTimer: null,

        init() {
            this.onScroll();
        },

        onScroll() {
            this.scrolled = window.scrollY > SCROLLED_AT;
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
