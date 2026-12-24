/**
 * Background video in the homepage hero.
 *
 * The poster image is the LCP element; the video only starts loading once the
 * page has finished loading, and never for visitors who prefer reduced motion
 * or have data saving switched on.
 */
const reduceMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const saveData = () => Boolean(navigator.connection?.saveData);

export function heroVideo() {
    return {
        init() {
            if (reduceMotion() || saveData()) return;

            const start = () => {
                const video = this.$el;
                video.preload = 'auto';
                video.addEventListener('playing', () => {
                    video.classList.add('is-playing');
                    window.dispatchEvent(new CustomEvent('hero-video', { detail: { playing: true } }));
                }, { once: true });
                video.play().catch(() => {});
            };

            if (document.readyState === 'complete') start();
            else window.addEventListener('load', start, { once: true });
        },
    };
}

export function heroVideoToggle() {
    return {
        available: false,
        playing: false,
        init() {
            window.addEventListener('hero-video', (event) => {
                this.available = true;
                this.playing = event.detail.playing;
            });
        },
        toggle() {
            const video = document.querySelector('.hero-video');
            if (!video) return;
            if (video.paused) video.play().catch(() => {});
            else video.pause();
            this.playing = !video.paused;
        },
    };
}
