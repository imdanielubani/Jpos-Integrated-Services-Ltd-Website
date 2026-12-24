/**
 * Shows a spinner inside the button that sent a form, and stops the form
 * being sent twice. The button is disabled one tick later so its own name
 * and value still go with the form. Buttons come back when the browser
 * restores the page from its back and forward cache.
 */

const SPINNER_CLASS = 'submit-spinner';

export function markBusy(button) {
    if (!button || button.dataset.busy === 'true') return false;
    button.dataset.busy = 'true';
    button.setAttribute('aria-busy', 'true');
    // Keep the width steady while the spinner is added.
    button.style.minWidth = `${button.offsetWidth}px`;

    const spinner = button.ownerDocument.createElement('span');
    spinner.className = SPINNER_CLASS;
    spinner.setAttribute('aria-hidden', 'true');
    button.prepend(spinner);

    setTimeout(() => {
        button.disabled = true;
    }, 0);
    return true;
}

export function clearBusy(button) {
    if (!button || button.dataset.busy !== 'true') return;
    delete button.dataset.busy;
    button.removeAttribute('aria-busy');
    button.style.minWidth = '';
    button.disabled = false;
    button.querySelector(`.${SPINNER_CLASS}`)?.remove();
}

/** The button to show as busy: the one pressed, or the form's only submit button. */
export function submitButtonFor(event) {
    if (event.submitter) return event.submitter;
    const buttons = event.target.querySelectorAll('button[type="submit"], button:not([type]), input[type="submit"]');
    return buttons.length === 1 ? buttons[0] : null;
}

export function handleSubmit(event) {
    const form = event.target;
    // Forms handled by their own script, or opted out, are left alone.
    if (event.defaultPrevented || !form || form.hasAttribute('data-no-loading')) return;

    if (form.dataset.submitting === 'true') {
        event.preventDefault();
        return;
    }
    form.dataset.submitting = 'true';
    markBusy(submitButtonFor(event));
}

export function resetAll(root) {
    root.querySelectorAll('form[data-submitting]').forEach((form) => delete form.dataset.submitting);
    root.querySelectorAll('[data-busy="true"]').forEach(clearBusy);
}

export function installSubmitLoading(win = window) {
    // Listen on the bubbling phase so a form's own handler can cancel first.
    win.document.addEventListener('submit', handleSubmit);
    win.addEventListener('pageshow', (event) => {
        if (event.persisted) resetAll(win.document);
    });
}
