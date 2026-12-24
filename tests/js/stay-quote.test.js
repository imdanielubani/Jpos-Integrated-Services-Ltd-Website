import { describe, expect, it } from 'vitest';
import { bookingMessage, overlapsBlocked, quote } from '../../resources/js/stay-quote.js';

const rates = { nightly: 100000, weekly: 630000, monthly: 2400000, cleaning_fee: 15000, caution_deposit: 50000 };

describe('quote', () => {
    it('matches the server for nightly, weekly and monthly stays', () => {
        expect(quote(rates, 3)).toMatchObject({ band: 'nightly', accommodation: 300000, total: 315000 });
        expect(quote(rates, 10)).toMatchObject({ band: 'weekly', nightlyRate: 90000, accommodation: 900000 });
        expect(quote(rates, 30)).toMatchObject({ band: 'monthly', accommodation: 2400000 });
    });

    it('returns null when rates are on request', () => {
        expect(quote({}, 3)).toBeNull();
    });
});

describe('overlapsBlocked', () => {
    const blocked = [{ from: '2027-03-10', to: '2027-03-12' }];

    it('detects stays that include a booked night', () => {
        expect(overlapsBlocked('2027-03-08', '2027-03-11', blocked)).toBe(true);
        expect(overlapsBlocked('2027-03-12', '2027-03-14', blocked)).toBe(true);
    });

    it('allows leaving on the first booked night and arriving after the last', () => {
        expect(overlapsBlocked('2027-03-07', '2027-03-10', blocked)).toBe(false);
        expect(overlapsBlocked('2027-03-13', '2027-03-15', blocked)).toBe(false);
    });
});

describe('bookingMessage', () => {
    const base = { apartment: 'Two Bedroom Duplex', guests: 2 };

    it('includes the dates, nights, guests and estimate when dates are chosen', () => {
        const text = bookingMessage({ ...base, checkin: '2027-02-10', checkout: '2027-02-13', nights: 3, estimate: { total: 495000 } });
        expect(text).toContain('book the Two Bedroom Duplex from 10 February 2027 to 13 February 2027 (3 nights) for 2 guests.');
        expect(text).toMatch(/estimate is .*495,000/);
        expect(text).toMatch(/Is it available\?$/);
    });

    it('asks which dates are free when none are chosen', () => {
        const text = bookingMessage({ ...base, guests: 1, checkin: '', checkout: '', nights: 0, estimate: null });
        expect(text).toBe('Hello Jpos, I would like to book the Two Bedroom Duplex for 1 guest. Which dates are available?');
    });
});

describe('bookingMessage templates', () => {
    it('fills a custom template from the dashboard', () => {
        const text = bookingMessage({
            apartment: 'Studio', guests: 2, checkin: '2027-02-10', checkout: '2027-02-11', nights: 1, estimate: null,
            template: 'Hi, {apartment}{stay}, {guests}.{question}',
        });
        expect(text).toBe('Hi, Studio from 10 February 2027 to 11 February 2027 (1 night), 2 guests. Is it available?');
    });

    it('falls back to the standard wording when the template is empty', () => {
        const text = bookingMessage({ apartment: 'Studio', guests: 1, nights: 0, estimate: null, template: '' });
        expect(text).toBe('Hello Jpos, I would like to book the Studio for 1 guest. Which dates are available?');
    });
});

describe('trackBooking', () => {
    it('does nothing without a tracking address', async () => {
        const { trackBooking } = await import('../../resources/js/stay-quote.js');
        expect(trackBooking('', 't', {})).toBe(false);
    });
});
