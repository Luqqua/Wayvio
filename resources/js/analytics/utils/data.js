import { formatCountry, isNumber } from './format.js';
import { readSeries } from './series.js';

function first(...values) {
    return values.find((value) => value !== null && value !== undefined) ?? null;
}

function ranked(rows, limit) {
    return rows
        .map((row) => ({ ...row, value: isNumber(row.value) ? Number(row.value) : 0 }))
        .sort((a, b) => b.value - a.value)
        .slice(0, limit);
}

function utmPart(value) {
    const text = String(value ?? '').trim();

    return text === '' || text.toLowerCase() === 'unknown' ? null : text;
}

/** One shape for the page and the CSV file, whatever the service names its fields. */
export function readAggregates(aggregates, range, { untitled = 'Untitled', unknown = 'Unknown' } = {}) {
    const summary = aggregates?.summary || {};
    const views = first(summary.views, summary.page_views, summary.total_views);
    const clicks = first(summary.clicks, summary.link_clicks);

    return {
        views,
        clicks,
        uniqueVisitors: first(summary.unique_visitors, summary.visitors_unique),
        clickRate: isNumber(views) && isNumber(clicks) && Number(views) > 0 ? Number(clicks) / Number(views) : null,
        series: readSeries(first(aggregates?.timeseries?.views, aggregates?.views_timeseries), range),
        links: ranked((aggregates?.top_links || []).map((link) => ({
            name: link.title || link.name || (link.link_id ? `Link #${link.link_id}` : untitled),
            value: first(link.clicks, link.count),
        })), 12),
        referrers: ranked((aggregates?.referrers || []).map((row) => ({ name: row.domain || row.label || unknown, value: row.count }))),
        countries: ranked((aggregates?.geo?.countries || aggregates?.countries || []).map((row) => ({ name: formatCountry(row.code || row.name) || unknown, value: row.count }))),
        campaigns: ranked((aggregates?.utm_sets || []).map((row) => ({
            name: [row.source, row.medium, row.campaign, row.id ?? row.utm_id, row.term, row.content].map(utmPart).filter(Boolean).join(' / ') || unknown,
            value: row.count,
        }))),
    };
}
