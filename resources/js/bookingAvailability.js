const DATE_PATTERN = /^(\d{4})-(\d{2})-(\d{2})$/;
const DAY_MS = 86400000;

export const WEEKDAYS = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];

export function parseCalendarDate(value) {
    const match = DATE_PATTERN.exec(value ?? '');
    if (!match) {
        throw new TypeError(`Invalid calendar date: ${value}`);
    }

    const year = Number(match[1]);
    const month = Number(match[2]);
    const day = Number(match[3]);
    const date = new Date(0);
    date.setUTCHours(0, 0, 0, 0);
    date.setUTCFullYear(year, month - 1, day);

    if (
        date.getUTCFullYear() !== year
        || date.getUTCMonth() !== month - 1
        || date.getUTCDate() !== day
    ) {
        throw new TypeError(`Invalid calendar date: ${value}`);
    }

    return { year, month, day, timestamp: date.getTime() };
}

export function addCalendarDays(value, days) {
    const parsed = parseCalendarDate(value);
    const date = new Date(parsed.timestamp + (Number(days) * DAY_MS));
    return [
        String(date.getUTCFullYear()).padStart(4, '0'),
        String(date.getUTCMonth() + 1).padStart(2, '0'),
        String(date.getUTCDate()).padStart(2, '0'),
    ].join('-');
}

export function calendarWeekdayIndex(value) {
    return new Date(parseCalendarDate(value).timestamp).getUTCDay();
}

export function formatCalendarDate(value, locale = 'en') {
    const parsed = parseCalendarDate(value);
    return new Intl.DateTimeFormat(locale === 'ar' ? 'ar' : 'en', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        timeZone: 'UTC',
    }).format(new Date(parsed.timestamp));
}

export function normalizeAvailabilityResponse(payload) {
    if (!payload || typeof payload !== 'object' || Array.isArray(payload)) {
        throw new TypeError('Invalid availability response');
    }

    const window = payload.window;
    if (!window || typeof window.start !== 'string' || typeof window.end !== 'string') {
        throw new TypeError('Invalid availability window');
    }

    parseCalendarDate(window.start);
    parseCalendarDate(window.end);
    if (window.end < window.start) {
        throw new TypeError('Invalid availability window');
    }

    if (typeof payload.timezone !== 'string' || !payload.timezone.trim()) {
        throw new TypeError('Invalid availability timezone');
    }

    const sourceSlots = payload.slots && typeof payload.slots === 'object' && !Array.isArray(payload.slots)
        ? payload.slots
        : {};
    const slots = Object.fromEntries(
        Object.entries(sourceSlots)
            .filter(([date, times]) => date >= window.start && date <= window.end && Array.isArray(times))
            .map(([date, times]) => [date, times.filter((time) => typeof time === 'string')])
    );

    return {
        window: { start: window.start, end: window.end },
        timezone: payload.timezone,
        slots,
    };
}

export function buildBookingDays(payload, hours = {}, locale = 'en') {
    const availability = normalizeAvailabilityResponse(payload);
    const start = parseCalendarDate(availability.window.start).timestamp;
    const end = parseCalendarDate(availability.window.end).timestamp;
    const totalDays = Math.round((end - start) / DAY_MS);
    const days = [];

    for (let offset = 0; offset <= totalDays; offset++) {
        const key = addCalendarDays(availability.window.start, offset);
        const weekdayIndex = calendarWeekdayIndex(key);
        days.push({
            key,
            weekday: new Intl.DateTimeFormat(locale === 'ar' ? 'ar' : 'en', {
                weekday: 'short',
                timeZone: 'UTC',
            }).format(new Date(start + (offset * DAY_MS))),
            dayNum: parseCalendarDate(key).day,
            closed: !hours[WEEKDAYS[weekdayIndex]],
        });
    }

    return { availability, days };
}

export function isDateInWindow(value, payload) {
    const availability = normalizeAvailabilityResponse(payload);
    return value >= availability.window.start && value <= availability.window.end;
}

export function slotsForDate(payload, value) {
    const availability = normalizeAvailabilityResponse(payload);
    return availability.slots[value] ?? [];
}
