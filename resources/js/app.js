import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import collapse from '@alpinejs/collapse';
import { siteHeader } from './navigation.js';
import { staySearch } from './booking.js';
import { heroVideo, heroVideoToggle } from './hero-video.js';

window.Alpine = Alpine;
Alpine.plugin(focus);
Alpine.plugin(collapse);
Alpine.data('siteHeader', siteHeader);
Alpine.data('staySearch', staySearch);
Alpine.data('heroVideo', heroVideo);
Alpine.data('heroVideoToggle', heroVideoToggle);

// Motion is loaded on demand so pages without animated sections stay light.
if (document.querySelector('[data-motion]')) {
    import('./animations.js').then(({ initMotion }) => initMotion());
}

Alpine.start();
