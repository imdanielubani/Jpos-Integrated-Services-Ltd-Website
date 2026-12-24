/**
 * Cookie consent under the Nigeria Data Protection Act.
 *
 * The site sets only essential cookies today. The visitor's choice is still
 * recorded ("essential" or "all") so that any optional tool added later can
 * check consentAllows('optional') before it loads.
 */
export const CONSENT_COOKIE = 'jpos_cookie_consent';
const MAX_AGE_DAYS = 180;

export function readConsent(cookies = document.cookie) {
    const match = cookies.split('; ').find((part) => part.startsWith(`${CONSENT_COOKIE}=`));
    const value = match ? decodeURIComponent(match.split('=')[1]) : null;
    return value === 'all' || value === 'essential' ? value : null;
}

export function consentAllows(kind, value = readConsent()) {
    return kind === 'essential' || value === 'all';
}

export function cookieConsent() {
    return {
        choice: readConsent(),
        reopened: false,
        get open() {
            return this.reopened || this.choice === null;
        },
        reopen() {
            this.reopened = true;
        },
        choose(value) {
            const secure = location.protocol === 'https:' ? '; Secure' : '';
            document.cookie = `${CONSENT_COOKIE}=${value}; Max-Age=${MAX_AGE_DAYS * 86400}; Path=/; SameSite=Lax${secure}`;
            this.choice = value;
            this.reopened = false;
            window.dispatchEvent(new CustomEvent('jpos:consent', { detail: value }));
        },
    };
}
