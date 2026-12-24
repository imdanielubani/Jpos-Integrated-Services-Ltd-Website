/**
 * Stay search and booking form behaviour.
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
    if (checkin && checkin < today) errors.checkin = 'Check-in cannot be in the past.';
    if (checkout && !checkin) errors.checkin = 'Choose a check-in date.';
    if (checkin && checkout && checkout <= checkin) errors.checkout = 'Check-out must be after check-in.';
    return errors;
}

export function staySearch({ location = '', checkin = '', checkout = '', guests = 2, max = 10 } = {}) {
    return {
        location,
        checkin,
        checkout,
        guests: Number(guests) || 2,
        max,
        today: isoDate(new Date()),
        errors: {},

        get minCheckout() {
            return this.checkin ? addDays(this.checkin, 1) : addDays(this.today, 1);
        },

        // Keep the stay valid when the check-in date moves past check-out.
        onCheckin() {
            this.errors = {};
            if (this.checkin && (!this.checkout || this.checkout <= this.checkin)) {
                this.checkout = addDays(this.checkin, 1);
            }
        },

        validate(event) {
            this.errors = dateErrors(this.checkin, this.checkout, this.today);
            if (this.guests < 1 || this.guests > this.max) this.errors.guests = `Choose between 1 and ${this.max} guests.`;
            if (Object.keys(this.errors).length) {
                event.preventDefault();
                this.$nextTick(() => this.$el.querySelector('[aria-invalid="true"]')?.focus());
            }
        },
    };
}
