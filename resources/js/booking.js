/**
 * Date helpers for the apartment stay panel.
 * Dates use ISO strings (YYYY-MM-DD) so they compare correctly as text.
 */
const DAY_MS = 86_400_000;

export function isoDate(date) {
    const local = new Date(date.getTime() - date.getTimezoneOffset() * 60_000);
    return local.toISOString().slice(0, 10);
}

export function addDays(iso, days) {
    const [y, m, d] = iso.split('-').map(Number);
    return isoDate(new Date(y, m - 1, d + days));
}

export function nightsBetween(checkin, checkout) {
    if (!checkin || !checkout) return 0;
    const [a, b] = [checkin, checkout].map((iso) => {
        const [y, m, d] = iso.split('-').map(Number);
        return Date.UTC(y, m - 1, d);
    });
    return Math.max(0, Math.round((b - a) / DAY_MS));
}

/** Shared date rules for search and booking forms. */
export function dateErrors(checkin, checkout, today) {
    const errors = {};
    if (checkin && checkin < today) errors.checkin = 'Arrival cannot be in the past.';
    if (checkout && !checkin) errors.checkin = 'Choose an arrival date.';
    if (checkin && checkout && checkout <= checkin) errors.checkout = 'Departure must be after arrival.';
    return errors;
}
