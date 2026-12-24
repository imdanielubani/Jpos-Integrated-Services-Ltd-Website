import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import collapse from '@alpinejs/collapse';
import { siteHeader } from './navigation.js';
import { heroVideo, heroVideoToggle } from './hero-video.js';
import { stayQuote } from './stay-quote.js';
import { gallery } from './gallery.js';
import { cookieConsent, consentAllows } from './consent.js';
import { whatsappFloat } from './whatsapp-float.js';
import { installSubmitLoading } from './submit-loading.js';

window.Alpine = Alpine;
Alpine.plugin(focus);
Alpine.plugin(collapse);
Alpine.data('siteHeader', siteHeader);
Alpine.data('heroVideo', heroVideo);
Alpine.data('heroVideoToggle', heroVideoToggle);
Alpine.data('stayQuote', stayQuote);
Alpine.data('gallery', gallery);
Alpine.data('cookieConsent', cookieConsent);
Alpine.data('whatsappFloat', whatsappFloat);
window.jposConsentAllows = consentAllows;

// Motion is loaded on demand so pages without animated sections stay light.
if (document.querySelector('[data-motion]')) {
    import('./animations.js').then(({ initMotion }) => initMotion());
}

Alpine.start();
installSubmitLoading();
