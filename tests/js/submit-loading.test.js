import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { clearBusy, handleSubmit, markBusy, resetAll, submitButtonFor } from '../../resources/js/submit-loading.js';

function fakeButton() {
    const children = [];
    const attributes = {};
    const button = {
        dataset: {},
        style: {},
        disabled: false,
        offsetWidth: 120,
        children,
        setAttribute: (name, value) => (attributes[name] = value),
        removeAttribute: (name) => delete attributes[name],
        getAttribute: (name) => attributes[name] ?? null,
        prepend: (node) => children.unshift(node),
        querySelector: () => children.find((c) => c.className === 'submit-spinner') ?? null,
        ownerDocument: {
            createElement: () => {
                const node = { className: '', setAttribute() {}, remove: () => children.splice(children.indexOf(node), 1) };
                return node;
            },
        },
    };
    return button;
}

function fakeForm(buttons, attrs = {}) {
    return {
        dataset: {},
        hasAttribute: (name) => name in attrs,
        querySelectorAll: () => buttons,
    };
}

describe('loading state on form buttons', () => {
    beforeEach(() => vi.useFakeTimers());
    afterEach(() => vi.useRealTimers());

    it('adds a spinner, marks the button busy and disables it after the form data is taken', () => {
        const button = fakeButton();
        expect(markBusy(button)).toBe(true);

        expect(button.getAttribute('aria-busy')).toBe('true');
        expect(button.children[0].className).toBe('submit-spinner');
        expect(button.style.minWidth).toBe('120px');
        expect(button.disabled).toBe(false); // still sends its own name and value
        vi.runAllTimers();
        expect(button.disabled).toBe(true);
    });

    it('does not add a second spinner to a busy button', () => {
        const button = fakeButton();
        markBusy(button);
        expect(markBusy(button)).toBe(false);
        expect(button.children).toHaveLength(1);
    });

    it('restores the button exactly as it was', () => {
        const button = fakeButton();
        markBusy(button);
        vi.runAllTimers();
        clearBusy(button);

        expect(button.disabled).toBe(false);
        expect(button.getAttribute('aria-busy')).toBeNull();
        expect(button.children).toHaveLength(0);
        expect(button.style.minWidth).toBe('');
    });

    it('stops a second submit of the same form', () => {
        const button = fakeButton();
        const form = fakeForm([button]);
        const first = { target: form, submitter: button, defaultPrevented: false, preventDefault: vi.fn() };
        const second = { target: form, submitter: button, defaultPrevented: false, preventDefault: vi.fn() };

        handleSubmit(first);
        handleSubmit(second);

        expect(first.preventDefault).not.toHaveBeenCalled();
        expect(second.preventDefault).toHaveBeenCalled();
    });

    it('leaves forms alone that opt out or are handled by their own script', () => {
        const button = fakeButton();
        handleSubmit({ target: fakeForm([button], { 'data-no-loading': '' }), submitter: button, defaultPrevented: false });
        handleSubmit({ target: fakeForm([button]), submitter: button, defaultPrevented: true });

        expect(button.dataset.busy).toBeUndefined();
    });

    it('uses the only submit button when the form was sent with the Enter key', () => {
        const only = fakeButton();
        expect(submitButtonFor({ submitter: null, target: fakeForm([only]) })).toBe(only);
        expect(submitButtonFor({ submitter: null, target: fakeForm([fakeButton(), fakeButton()]) })).toBeNull();
    });

    it('resets every busy form and button when the page comes back from history', () => {
        const button = fakeButton();
        markBusy(button);
        const form = { dataset: { submitting: 'true' } };
        resetAll({ querySelectorAll: (selector) => (selector.startsWith('form') ? [form] : [button]) });

        expect(form.dataset.submitting).toBeUndefined();
        expect(button.dataset.busy).toBeUndefined();
    });
});
