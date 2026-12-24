import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import { siteHeader } from './navigation.js';

window.Alpine = Alpine;
Alpine.plugin(focus);
Alpine.data('siteHeader', siteHeader);

// Motion is loaded on demand so pages without animated sections stay light.
if (document.querySelector('[data-motion]')) {
    import('./animations.js').then(({ initMotion }) => initMotion());
}

Alpine.start();
