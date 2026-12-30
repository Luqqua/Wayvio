const locale = document.documentElement.lang || undefined;
const count = new Intl.NumberFormat(locale);
const compact = new Intl.NumberFormat(locale, { notation: 'compact', maximumFractionDigits: 1 });
const regions = typeof Intl.DisplayNames === 'function' ? new Intl.DisplayNames(locale, { type: 'region' }) : null;
const DASH = '—';

let texts = {};

export function setTexts(translations) {
    texts = translations || {};
}

export function t(key) {
    return texts[key] ?? key;
}

export function isNumber(value) {
    return value !== null && value !== undefined && value !== '' && Number.isFinite(Number(value));
}

export function formatCount(value) {
    return isNumber(value) ? count.format(Number(value)) : DASH;
}

/** Axis values: in full below 10,000, shortened above. */
export function formatTick(value) {
    return Math.abs(value) >= 10000 ? compact.format(value) : count.format(value);
}

/** @param {number|null} ratio 0.31 becomes "31 %" */
export function formatPercent(ratio, options = {}) {
    if (!isNumber(ratio)) {
        return DASH;
    }

    return new Intl.NumberFormat(locale, { style: 'percent', maximumFractionDigits: 0, ...options }).format(ratio);
}

/** @param {string} code "DE" becomes "Deutschland" or "Germany", anything else stays as it is */
export function formatCountry(code) {
    return regions && /^[A-Z]{2}$/.test(code) ? regions.of(code) : code;
}

/** Hours are moments and shown in local time. Days and months are calendar dates, so no time zone may move them. */
export function formatPoint(ts, unit) {
    const date = new Date(ts);
    if (unit === 'hour') {
        return date.toLocaleTimeString(locale, { hour: '2-digit', minute: '2-digit' });
    }
    if (unit === 'month') {
        return date.toLocaleDateString(locale, { month: 'short', year: 'numeric', timeZone: 'UTC' });
    }

    return date.toLocaleDateString(locale, { day: 'numeric', month: 'short', timeZone: 'UTC' });
}
