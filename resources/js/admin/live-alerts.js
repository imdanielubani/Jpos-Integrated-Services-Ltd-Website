/**
 * Live dashboard alerts. While a dashboard page is open it asks the server
 * every half minute for anything new, shows each new alert as a toast that
 * opens the record, plays a short chime and keeps the bell count current.
 *
 * Checks pause while the tab is hidden, and stop after a long spell without
 * anyone touching the page, so an unattended screen does not keep the
 * session signed in for ever.
 */

export const POLL_MS = 30_000;
export const IDLE_MS = 30 * 60_000;
export const TOAST_MS = 12_000;
const MAX_TOASTS = 4;

/** Plays two soft notes with the Web Audio API, so no sound file is needed. */
export function playChime(context) {
    if (!context) return;
    const start = context.currentTime;
    [880, 1320].forEach((frequency, i) => {
        const oscillator = context.createOscillator();
        const gain = context.createGain();
        const at = start + i * 0.14;
        oscillator.type = 'sine';
        oscillator.frequency.setValueAtTime(frequency, at);
        gain.gain.setValueAtTime(0.0001, at);
        gain.gain.exponentialRampToValueAtTime(0.18, at + 0.02);
        gain.gain.exponentialRampToValueAtTime(0.0001, at + 0.35);
        oscillator.connect(gain).connect(context.destination);
        oscillator.start(at);
        oscillator.stop(at + 0.4);
    });
}

export function liveAlerts({ feedUrl, since, unread = 0, sound = true, fetcher = null, now = () => Date.now() } = {}) {
    return {
        feedUrl,
        since,
        unread,
        sound,
        toasts: [],
        seen: new Set(),
        lastActivity: now(),
        timer: null,
        audio: null,
        busy: false,

        init() {
            const touch = () => {
                const wasIdle = this.isIdle();
                this.lastActivity = now();
                this.unlockAudio();
                if (wasIdle) this.check();
            };
            ['pointerdown', 'keydown', 'scroll', 'touchstart'].forEach((name) =>
                window.addEventListener(name, touch, { passive: true }),
            );
            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'visible') this.check();
            });
            this.timer = setInterval(() => this.check(), POLL_MS);
        },

        isIdle() {
            return now() - this.lastActivity > IDLE_MS;
        },

        /** Browsers only allow sound after the person has clicked or typed once. */
        unlockAudio() {
            if (this.audio || typeof window === 'undefined') return;
            const Context = window.AudioContext || window.webkitAudioContext;
            if (Context) this.audio = new Context();
        },

        async check() {
            if (this.busy || this.isIdle()) return;
            if (typeof document !== 'undefined' && document.visibilityState === 'hidden') return;
            this.busy = true;
            try {
                const url = `${this.feedUrl}?since=${encodeURIComponent(this.since)}`;
                const get = fetcher ?? ((u) => fetch(u, { headers: { Accept: 'application/json' }, credentials: 'same-origin' }));
                const response = await get(url);
                // A signed out session or a slow server just waits for the next check.
                if (!response.ok) return;
                this.receive(await response.json());
            } catch {
                // Offline for a moment: try again on the next check.
            } finally {
                this.busy = false;
            }
        },

        receive(data) {
            this.since = data.now ?? this.since;
            this.unread = Number(data.unread ?? this.unread);
            this.sound = data.sound ?? this.sound;

            const fresh = (data.items ?? []).filter((item) => !this.seen.has(item.id));
            fresh.forEach((item) => {
                this.seen.add(item.id);
                this.show(item);
            });
            if (fresh.length && this.sound) {
                try {
                    playChime(this.audio);
                } catch {
                    // Sound is a nicety; the toast is already showing.
                }
            }
            return fresh.length;
        },

        show(item) {
            this.toasts.push(item);
            while (this.toasts.length > MAX_TOASTS) this.toasts.shift();
            setTimeout(() => this.dismiss(item.id), TOAST_MS);
        },

        dismiss(id) {
            this.toasts = this.toasts.filter((toast) => toast.id !== id);
        },

        get badge() {
            return this.unread > 99 ? '99+' : String(this.unread);
        },
    };
}
