/**
 * The menu under the dashboard bell. It opens on hover with a mouse, and on
 * click or tap everywhere, and lists the newest notifications with their
 * date. It asks the server again each time it opens, so it is never stale.
 */

export const HOVER_CLOSE_MS = 250;

export function notificationMenu({ latestUrl, fetcher = null } = {}) {
    return {
        latestUrl,
        open: false,
        loading: false,
        failed: false,
        items: [],
        closeTimer: null,

        async load() {
            if (this.loading) return;
            this.loading = true;
            this.failed = false;
            try {
                const get = fetcher ?? ((u) => fetch(u, { headers: { Accept: 'application/json' }, credentials: 'same-origin' }));
                const response = await get(this.latestUrl);
                if (!response.ok) throw new Error(`HTTP ${response.status}`);
                const data = await response.json();
                this.items = Array.isArray(data.items) ? data.items : [];
            } catch {
                this.failed = true;
            } finally {
                this.loading = false;
            }
        },

        show() {
            clearTimeout(this.closeTimer);
            if (!this.open) {
                this.open = true;
                this.load();
            }
        },

        hideSoon() {
            clearTimeout(this.closeTimer);
            this.closeTimer = setTimeout(() => { this.open = false; }, HOVER_CLOSE_MS);
        },

        hide() {
            clearTimeout(this.closeTimer);
            this.open = false;
        },

        toggle() {
            if (this.open) this.hide();
            else this.show();
        },

        /** Hover only opens the menu for a real mouse, so a tap is not read twice. */
        hover(event) {
            if (event.pointerType === 'mouse') this.show();
        },

        leave(event) {
            if (event.pointerType === 'mouse') this.hideSoon();
        },
    };
}
