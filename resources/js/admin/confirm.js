/**
 * Asks before a destructive action is submitted, in an on page dialog
 * rather than a browser prompt.
 */
export function confirmAction() {
    return {
        open: false,
        form: null,
        ask(event) {
            this.form = event.target.closest('form');
            this.open = true;
        },
        cancel() {
            this.open = false;
            this.form = null;
        },
        proceed() {
            const form = this.form;
            this.open = false;
            if (form) form.submit();
        },
    };
}
