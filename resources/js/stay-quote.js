/**
 * Live stay estimate on apartment pages.
 * Mirrors App\Booking\StayQuote; the server recalculates on every booking step.
 */
import { addDays, dateErrors, isoDate, nightsBetween } from './booking.js';

export const WEEK = 7;
export const MONTH = 30;

export function quote(rates, nights) {
    if (!rates?.nightly || !nights || nights < 1) return null;

    let band = 'nightly';
    let perNight = rates.nightly;
    if (nights >= MONTH && rates.monthly) {
        band = 'monthly';
        perNight = rates.monthly / MONTH;
    } else if (nights >= WEEK && rates.weekly) {
        band = 'weekly';
        perNight = rates.weekly / WEEK;
    }

    const accommodation = Math.round(perNight * nights);
    const cleaning = rates.cleaning_fee || 0;

    return {
        nights,
        band,
        nightlyRate: Math.round(perNight),
        accommodation,
        cleaningFee: cleaning,
        total: accommodation + cleaning,
        cautionDeposit: rates.caution_deposit || 0,
    };
}

/** True when any night from checkin up to (not including) checkout is blocked. */
export function overlapsBlocked(checkin, checkout, blocked = []) {
    return blocked.some(({ from, to }) => checkin <= to && checkout > from);
}

const naira = new Intl.NumberFormat('en-NG', { style: 'currency', currency: 'NGN', maximumFractionDigits: 0 });

export function stayQuote({ rates = {}, blocked = [], checkin = '', checkout = '', guests = 2, max = 10 } = {}) {
    return {
        rates,
        blocked,
        checkin,
        checkout,
        guests: Number(guests) || 2,
        max,
        today: isoDate(new Date()),
        errors: {},

        get minCheckout() {
            return this.checkin ? addDays(this.checkin, 1) : addDays(this.today, 1);
        },
        get nights() {
            return this.checkin && this.checkout && this.checkout > this.checkin ? nightsBetween(this.checkin, this.checkout) : 0;
        },
        get estimate() {
            return quote(this.rates, this.nights);
        },
        get unavailable() {
            return this.nights > 0 && overlapsBlocked(this.checkin, this.checkout, this.blocked);
        },

        money(amount) {
            return naira.format(amount);
        },

        onCheckin() {
            this.errors = {};
            if (this.checkin && (!this.checkout || this.checkout <= this.checkin)) {
                this.checkout = addDays(this.checkin, 1);
            }
        },

        validate(event) {
            this.errors = dateErrors(this.checkin, this.checkout, this.today);
            if (!this.checkin) this.errors.checkin = 'Choose an arrival date.';
            if (!this.checkout) this.errors.checkout ??= 'Choose a departure date.';
            if (this.unavailable) this.errors.checkout = 'These dates are not available. Please choose others.';
            if (this.guests < 1 || this.guests > this.max) this.errors.guests = `Choose between 1 and ${this.max} guests.`;
            if (Object.keys(this.errors).length) {
                event.preventDefault();
                this.$nextTick(() => this.$el.querySelector('[aria-invalid="true"]')?.focus());
            }
        },
    };
}
