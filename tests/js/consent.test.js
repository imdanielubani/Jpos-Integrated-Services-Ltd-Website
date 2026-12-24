import { describe, expect, it } from 'vitest';
import { consentAllows, cookieConsent, readConsent } from '../../resources/js/consent.js';

describe('readConsent', () => {
    it('reads a valid stored choice', () => {
        expect(readConsent('a=1; jpos_cookie_consent=essential')).toBe('essential');
        expect(readConsent('jpos_cookie_consent=all')).toBe('all');
    });

    it('ignores missing or unexpected values', () => {
        expect(readConsent('a=1')).toBeNull();
        expect(readConsent('jpos_cookie_consent=yes')).toBeNull();
    });
});

describe('consentAllows', () => {
    it('always allows essential cookies', () => {
        expect(consentAllows('essential', null)).toBe(true);
    });

    it('allows optional cookies only after accepting all', () => {
        expect(consentAllows('optional', null)).toBe(false);
        expect(consentAllows('optional', 'essential')).toBe(false);
        expect(consentAllows('optional', 'all')).toBe(true);
    });
});

describe('cookieConsent', () => {
    it('opens again from cookie settings after a choice, and closes on a new choice', () => {
        globalThis.document = { cookie: '' };
        globalThis.location = { protocol: 'http:' };
        globalThis.window = { dispatchEvent: () => {} };
        globalThis.CustomEvent = class { constructor(type, init) { this.type = type; this.detail = init?.detail; } };

        const notice = cookieConsent();
        expect(notice.open).toBe(true);

        notice.choose('essential');
        expect(notice.open).toBe(false);

        notice.reopen();
        expect(notice.open).toBe(true);

        notice.choose('all');
        expect(notice.open).toBe(false);
        expect(notice.choice).toBe('all');
    });
});
