import { markBusy } from '../submit-loading.js';

/**
 * Asks before a destructive action is submitted, in an on page dialog
 * rather than a browser prompt. Once agreed, the button that asked shows
 * the loading spinner while the form is sent.
 */
export function confirmAction() {
    return {
        open: false,
        form: null,
        trigger: null,
        ask(event) {
            this.form = event.target.closest('form');
            this.trigger = event.target.closest('button');
            this.open = true;
        },
        cancel() {
            this.open = false;
            this.form = null;
            this.trigger = null;
        },
        proceed() {
            const form = this.form;
            this.open = false;
            if (!form) return;
            if (this.trigger) markBusy(this.trigger);
            form.submit();
        },
    };
}
