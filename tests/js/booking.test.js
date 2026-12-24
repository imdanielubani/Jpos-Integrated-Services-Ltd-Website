import { describe, expect, it } from 'vitest';
import { addDays, dateErrors, nightsBetween } from '../../resources/js/booking.js';

describe('date helpers', () => {
    it('adds days across month and year boundaries', () => {
        expect(addDays('2026-12-31', 1)).toBe('2027-01-01');
        expect(addDays('2027-02-28', 1)).toBe('2027-03-01');
    });

    it('counts nights between two dates', () => {
        expect(nightsBetween('2027-01-10', '2027-01-17')).toBe(7);
        expect(nightsBetween('2027-01-10', '')).toBe(0);
        expect(nightsBetween('2027-01-10', '2027-01-08')).toBe(0);
    });
});

describe('dateErrors', () => {
    const today = '2027-01-05';

    it('accepts a valid future stay', () => {
        expect(dateErrors('2027-01-06', '2027-01-09', today)).toEqual({});
    });

    it('rejects past check-in dates', () => {
        expect(dateErrors('2027-01-04', '2027-01-09', today)).toHaveProperty('checkin');
    });

    it('rejects a check-out on or before check-in', () => {
        expect(dateErrors('2027-01-06', '2027-01-06', today).checkout).toBe('Check-out must be after check-in.');
    });

    it('requires a check-in when a check-out is chosen', () => {
        expect(dateErrors('', '2027-01-09', today)).toHaveProperty('checkin');
    });
});
