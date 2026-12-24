import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import collapse from '@alpinejs/collapse';
import { confirmAction } from './admin/confirm.js';
import { sortableList } from './admin/sortable.js';
import { contrastChecker } from './admin/contrast.js';
import { photoList } from './admin/photo-list.js';
import { installSubmitLoading } from './submit-loading.js';

window.Alpine = Alpine;
Alpine.plugin(focus);
Alpine.plugin(collapse);
Alpine.data('confirmAction', confirmAction);
Alpine.data('sortableList', sortableList);
Alpine.data('contrastChecker', contrastChecker);
Alpine.data('photoList', photoList);
Alpine.start();
installSubmitLoading();
