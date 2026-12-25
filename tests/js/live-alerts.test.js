import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { IDLE_MS, TOAST_MS, liveAlerts, playChime } from '../../resources/js/admin/live-alerts.js';

const item = (id, title = `Alert ${id}`) => ({ id, title, body: 'Body', url: `/n/${id}` });
const ok = (data) => vi.fn(async () => ({ ok: true, json: async () => data }));

describe('live dashboard alerts', () => {
    beforeEach(() => vi.useFakeTimers());
    afterEach(() => vi.useRealTimers());

    it('shows each new alert once, moves the cursor on and updates the bell', async () => {
        const fetcher = ok({ now: 'T2', unread: 3, sound: false, items: [item('a'), item('b')] });
        const alerts = liveAlerts({ feedUrl: '/feed', since: 'T1', fetcher });

        await alerts.check();
        await alerts.check();

        expect(fetcher.mock.calls[0][0]).toBe('/feed?since=T1');
        expect(fetcher.mock.calls[1][0]).toBe('/feed?since=T2');
        expect(alerts.toasts.map((t) => t.id)).toEqual(['a', 'b']);
        expect(alerts.unread).toBe(3);
        expect(alerts.badge).toBe('3');
    });

    it('closes a toast by itself after a while', () => {
        const alerts = liveAlerts({ feedUrl: '/feed', since: 'T1' });
        alerts.receive({ now: 'T2', unread: 1, sound: false, items: [item('a')] });

        vi.advanceTimersByTime(TOAST_MS + 1);

        expect(alerts.toasts).toEqual([]);
    });

    it('stops checking once nobody has touched the page for a long time', async () => {
        let clock = 0;
        const fetcher = ok({ now: 'T2', unread: 0, items: [] });
        const alerts = liveAlerts({ feedUrl: '/feed', since: 'T1', fetcher, now: () => clock });

        clock = IDLE_MS + 1;
        await alerts.check();

        expect(fetcher).not.toHaveBeenCalled();
    });

    it('waits quietly when the server says no', async () => {
        const fetcher = vi.fn(async () => ({ ok: false, json: async () => ({}) }));
        const alerts = liveAlerts({ feedUrl: '/feed', since: 'T1', unread: 2, fetcher });

        await alerts.check();

        expect(alerts.unread).toBe(2);
        expect(alerts.since).toBe('T1');
    });

    it('shows 99+ for a very full bell', () => {
        const alerts = liveAlerts({ feedUrl: '/feed', since: 'T1', unread: 150 });
        expect(alerts.badge).toBe('99+');
    });

    it('plays two notes when given an audio context', () => {
        const node = () => ({
            connect: vi.fn(function (next) { return next; }),
            start: vi.fn(),
            stop: vi.fn(),
            type: '',
            frequency: { setValueAtTime: vi.fn() },
            gain: { setValueAtTime: vi.fn(), exponentialRampToValueAtTime: vi.fn() },
        });
        const context = { currentTime: 0, destination: {}, createOscillator: vi.fn(node), createGain: vi.fn(node) };

        playChime(context);

        expect(context.createOscillator).toHaveBeenCalledTimes(2);
        expect(() => playChime(null)).not.toThrow();
    });
});
