import assert from 'node:assert/strict';
import test from 'node:test';
import {
    addCalendarDays,
    buildBookingDays,
    formatCalendarDate,
    isDateInWindow,
    normalizeAvailabilityResponse,
    slotsForDate,
} from './bookingAvailability.js';

const hours = {
    sunday: ['09:00', '17:00'],
    monday: ['09:00', '17:00'],
    tuesday: ['09:00', '17:00'],
    wednesday: ['09:00', '17:00'],
    thursday: ['09:00', '17:00'],
    friday: null,
    saturday: null,
};

function withTimezone(timezone, callback) {
    const original = process.env.TZ;
    process.env.TZ = timezone;
    try {
        callback();
    } finally {
        process.env.TZ = original;
    }
}

test('uses the server window when the browser timezone is behind Africa/Cairo', () => {
    withTimezone('America/Los_Angeles', () => {
        const payload = {
            window: { start: '2026-03-01', end: '2026-03-02' },
            timezone: 'Africa/Cairo',
            slots: { '2026-03-01': ['09:00'] },
        };

        const { days } = buildBookingDays(payload, hours, 'en');
        assert.deepEqual(days.map((day) => day.key), ['2026-03-01', '2026-03-02']);
        assert.equal(days[0].weekday, 'Sun');
    });
});

test('uses the server window when the browser timezone is ahead of Africa/Cairo', () => {
    withTimezone('Asia/Tokyo', () => {
        const payload = {
            window: { start: '2026-03-01', end: '2026-03-02' },
            timezone: 'Africa/Cairo',
            slots: { '2026-03-02': ['09:00'] },
        };

        const { days } = buildBookingDays(payload, hours, 'en');
        assert.deepEqual(days.map((day) => day.key), ['2026-03-01', '2026-03-02']);
        assert.equal(days[1].weekday, 'Mon');
    });
});

test('keeps the server start date at a near-midnight boundary', () => {
    withTimezone('America/Los_Angeles', () => {
        const payload = {
            window: { start: '2026-03-01', end: '2026-03-01' },
            timezone: 'Africa/Cairo',
            slots: {},
        };

        const { days } = buildBookingDays(payload, hours, 'en');
        assert.equal(days.length, 1);
        assert.equal(days[0].key, '2026-03-01');
    });
});

test('adds calendar days across month and year rollovers', () => {
    assert.equal(addCalendarDays('2026-01-31', 1), '2026-02-01');
    assert.equal(addCalendarDays('2026-12-31', 1), '2027-01-01');
    assert.equal(addCalendarDays('2028-02-28', 1), '2028-02-29');
});

test('marks closed weekdays using server calendar weekdays', () => {
    const payload = {
        window: { start: '2026-03-01', end: '2026-03-07' },
        timezone: 'Africa/Cairo',
        slots: {},
    };

    const { days } = buildBookingDays(payload, hours, 'en');
    assert.equal(days.find((day) => day.key === '2026-03-06').closed, true);
    assert.equal(days.find((day) => day.key === '2026-03-07').closed, true);
    assert.equal(days.find((day) => day.key === '2026-03-05').closed, false);
});

test('returns no slots for an empty availability response', () => {
    const payload = {
        window: { start: '2026-03-01', end: '2026-03-02' },
        timezone: 'Africa/Cairo',
        slots: {},
    };

    const { days } = buildBookingDays(payload, hours, 'en');
    assert.equal(days.length, 2);
    assert.deepEqual(slotsForDate(payload, '2026-03-01'), []);
});

test('rejects dates outside the server window', () => {
    const payload = {
        window: { start: '2026-03-01', end: '2026-03-02' },
        timezone: 'Africa/Cairo',
        slots: {},
    };

    assert.equal(isDateInWindow('2026-03-02', payload), true);
    assert.equal(isDateInWindow('2026-02-28', payload), false);
    assert.equal(isDateInWindow('2026-03-03', payload), false);
});

test('formats calendar dates without applying the browser timezone', () => {
    withTimezone('Pacific/Auckland', () => {
        assert.equal(formatCalendarDate('2026-03-02', 'en'), 'Monday, March 2, 2026');
    });
});

test('rejects malformed availability responses', () => {
    assert.throws(() => normalizeAvailabilityResponse({ window: { start: '2026-02-30' } }));
    assert.throws(() => normalizeAvailabilityResponse({ window: { start: '2026-03-02', end: '2026-03-01' } }));
    assert.throws(() => normalizeAvailabilityResponse({ window: { start: '2026-03-01', end: '2026-03-02' } }));
});
