const HALF_DAY = 12 * 60 * 60 * 1000;

/**
 * Reads the time series the analytics service has already grouped: hours for one day, days up to 30 days, months above.
 *
 * The service stamps days and months with their midnight in its own time zone. Half a day later is the same
 * calendar date in every time zone it may run in, so the date is taken from there.
 *
 * @param {{ts: string, value: number}[]|undefined} series
 * @param {string} range e.g. "30d"
 * @returns {{unit: 'hour'|'day'|'month', points: {ts: string, value: number}[]}}
 */
export function readSeries(series, range) {
    const days = Number.parseInt(range, 10) || 7;
    const unit = days <= 1 ? 'hour' : days <= 30 ? 'day' : 'month';
    const points = (Array.isArray(series) ? series : [])
        .map((point) => ({ time: new Date(point?.ts).getTime(), value: Number(point?.value) }))
        .filter((point) => Number.isFinite(point.time) && Number.isFinite(point.value))
        .sort((a, b) => a.time - b.time)
        .map((point) => ({ ts: pointKey(point.time, unit), value: point.value }));

    return { unit, points };
}

function pointKey(time, unit) {
    if (unit === 'hour') {
        return new Date(time).toISOString().replace('.000Z', 'Z');
    }

    const date = new Date(time + HALF_DAY).toISOString().slice(0, 10);

    return unit === 'month' ? `${date.slice(0, 7)}-01` : date;
}

/**
 * Last completed hour, day or month compared with the average of all before it. The last point is still running and left out.
 *
 * @returns {number|null} 0.39 for 39 % above, null with fewer than two completed points
 */
export function momentum(points) {
    const completed = points.slice(0, -1);
    if (completed.length < 2) {
        return null;
    }

    const current = completed[completed.length - 1].value;
    const before = completed.slice(0, -1);
    const average = before.reduce((sum, point) => sum + point.value, 0) / before.length;
    if (average <= 0) {
        return current > 0 ? 1 : 0;
    }

    return (current - average) / average;
}
