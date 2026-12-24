import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';

window.Alpine = Alpine;
Alpine.plugin(focus);

// Motion is loaded on demand so pages without animated sections stay light.
if (document.querySelector('[data-motion]')) {
    import('./animations.js').then(({ initMotion }) => initMotion());
}

Alpine.start();
