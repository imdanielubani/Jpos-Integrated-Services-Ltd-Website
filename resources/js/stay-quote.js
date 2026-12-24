/**
 * Live stay estimate on apartment pages, and the WhatsApp booking message.
 * Bookings are confirmed by the team on WhatsApp; the estimate is a guide.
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
const longDate = new Intl.DateTimeFormat('en-GB', { day: 'numeric', month: 'long', year: 'numeric', timeZone: 'UTC' });

export const DEFAULT_BOOKING_MESSAGE = 'Hello Jpos, I would like to book the {apartment}{stay} for {guests}.{estimate}{question}';

/**
 * The pre-filled WhatsApp message for a booking request. The wording comes
 * from the dashboard; {apartment}, {stay}, {guests}, {estimate} and
 * {question} are filled in here.
 */
export function bookingMessage({ apartment, checkin, checkout, nights, guests, estimate, template = DEFAULT_BOOKING_MESSAGE }) {
    let stay = '';
    if (nights > 0) {
        const from = longDate.format(new Date(`${checkin}T00:00:00Z`));
        const to = longDate.format(new Date(`${checkout}T00:00:00Z`));
        stay = ` from ${from} to ${to} (${nights} ${nights === 1 ? 'night' : 'nights'})`;
    }
    const values = {
        apartment,
        stay,
        guests: `${guests} ${guests === 1 ? 'guest' : 'guests'}`,
        estimate: nights > 0 && estimate ? ` The website estimate is ${naira.format(estimate.total)}.` : '',
        question: nights > 0 ? ' Is it available?' : ' Which dates are available?',
    };
    return (template || DEFAULT_BOOKING_MESSAGE).replace(/\{(apartment|stay|guests|estimate|question)\}/g, (_, key) => values[key]);
}

/**
 * Records the tap as a booking enquiry for the team. It never blocks or
 * delays opening WhatsApp, and a failure is ignored by design.
 */
export function trackBooking(url, token, fields) {
    if (!url || typeof navigator === 'undefined' || !navigator.sendBeacon) return false;
    const data = new FormData();
    data.append('_token', token);
    Object.entries(fields).forEach(([key, value]) => data.append(key, value ?? ''));
    return navigator.sendBeacon(url, data);
}

export function stayQuote({ rates = {}, blocked = [], checkin = '', checkout = '', guests = 2, max = 10, apartment = '', whatsapp = '', template = '', track = '', token = '' } = {}) {
    return {
        apartment,
        whatsapp,
        template,
        track,
        token,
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
        get whatsappHref() {
            const text = bookingMessage({
                apartment: this.apartment,
                checkin: this.checkin,
                checkout: this.checkout,
                nights: this.nights,
                guests: this.guests,
                estimate: this.estimate,
                template: this.template,
            });
            return `https://wa.me/${this.whatsapp}?text=${encodeURIComponent(text)}`;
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

        book(event) {
            this.errors = {};
            if (this.unavailable) {
                event.preventDefault();
                this.errors.checkout = 'These dates are not available. Please choose others.';
                return;
            }
            trackBooking(this.track, this.token, {
                checkin: this.nights > 0 ? this.checkin : '',
                checkout: this.nights > 0 ? this.checkout : '',
                guests: this.guests,
            });
        },
    };
}
