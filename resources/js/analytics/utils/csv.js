import { readAggregates } from './data.js';

function buildRows({ aggregates, range }) {
    const data = readAggregates(aggregates, range);
    const rows = [['section', 'label', 'value'], ['meta', 'range', range]];

    if (data.views !== null) { rows.push(['summary', 'page_views', data.views]); }
    if (data.uniqueVisitors !== null) { rows.push(['summary', 'unique_visitors', data.uniqueVisitors]); }
    if (data.clicks !== null) { rows.push(['summary', 'link_clicks', data.clicks]); }
    if (data.clickRate !== null) { rows.push(['summary', 'ctr_percent', Math.round(data.clickRate * 100)]); }
    data.series.points.forEach((point) => rows.push(['views_over_time', point.ts, point.value]));
    data.links.forEach((row) => rows.push(['top_links', row.name, row.value]));
    data.referrers.forEach((row) => rows.push(['referrers', row.name, row.value]));
    data.countries.forEach((row) => rows.push(['countries', row.name, row.value]));
    data.campaigns.forEach((row) => rows.push(['utm_combinations', row.name, row.value]));

    return rows;
}

/* Referrers and campaign names come from visitors. Excel and others run a cell that starts like a formula, the apostrophe
   turns it into text. */
export function escapeValue(value) {
    const text = (typeof value === 'string' && /^[=+\-@\t\r\n]/.test(value) ? "'" : '') + String(value ?? '');

    return /[",\n\r]/.test(text) ? `"${text.replace(/"/g, '""')}"` : text;
}

export function downloadCsv(payload) {
    const csv = buildRows(payload).map((row) => row.map(escapeValue).join(',')).join('\n');
    const url = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8;' }));
    const link = document.createElement('a');
    link.href = url;
    link.download = `analytics-${String(payload.range).replace(/[^a-zA-Z0-9-_]+/g, '_')}.csv`;
    document.body.appendChild(link);
    link.click();
    link.remove();
    URL.revokeObjectURL(url);
}
