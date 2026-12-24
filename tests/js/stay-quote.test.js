import { describe, expect, it } from 'vitest';
import { overlapsBlocked, quote } from '../../resources/js/stay-quote.js';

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
