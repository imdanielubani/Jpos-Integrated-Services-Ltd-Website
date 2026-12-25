import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { HOVER_CLOSE_MS, notificationMenu } from '../../resources/js/admin/notification-menu.js';

const ok = (data) => vi.fn(async () => ({ ok: true, json: async () => data }));

describe('notification menu under the bell', () => {
    beforeEach(() => vi.useFakeTimers());
    afterEach(() => vi.useRealTimers());

    it('loads the newest notifications each time it opens', async () => {
        const fetcher = ok({ unread: 1, items: [{ id: 'a', title: 'New lead', when: 'Today, 10:00', ago: '1 minute ago', read: false }] });
        const menu = notificationMenu({ latestUrl: '/latest', fetcher });

        menu.show();
        await vi.waitFor(() => expect(menu.loading).toBe(false));
        menu.hide();
        menu.show();
        await vi.waitFor(() => expect(menu.loading).toBe(false));

        expect(fetcher).toHaveBeenCalledTimes(2);
        expect(menu.items[0].title).toBe('New lead');
        expect(menu.open).toBe(true);
    });

    it('opens on mouse hover, stays while moving into it, and closes after leaving', () => {
        const menu = notificationMenu({ latestUrl: '/latest', fetcher: ok({ items: [] }) });

        menu.hover({ pointerType: 'mouse' });
        menu.leave({ pointerType: 'mouse' });
        menu.hover({ pointerType: 'mouse' });
        vi.advanceTimersByTime(HOVER_CLOSE_MS + 1);
        expect(menu.open).toBe(true);

        menu.leave({ pointerType: 'mouse' });
        vi.advanceTimersByTime(HOVER_CLOSE_MS + 1);
        expect(menu.open).toBe(false);
    });

    it('ignores touch hover so a tap toggles it once', () => {
        const menu = notificationMenu({ latestUrl: '/latest', fetcher: ok({ items: [] }) });

        menu.hover({ pointerType: 'touch' });
        expect(menu.open).toBe(false);
        menu.toggle();
        expect(menu.open).toBe(true);
        menu.toggle();
        expect(menu.open).toBe(false);
    });

    it('says so when the list cannot be loaded', async () => {
        const menu = notificationMenu({ latestUrl: '/latest', fetcher: vi.fn(async () => ({ ok: false })) });

        await menu.load();

        expect(menu.failed).toBe(true);
        expect(menu.items).toEqual([]);
    });
});
