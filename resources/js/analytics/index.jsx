import React from 'react';
import { createRoot } from 'react-dom/client';
import Figures from './components/Figures';
import Panel from './components/Panel';
import Ranking from './components/Ranking';
import ViewsPanel from './components/ViewsPanel';
import { downloadCsv } from './utils/csv';
import { readAggregates } from './utils/data';
import { formatCount, formatPercent, isNumber, setTexts, t } from './utils/format';
import { momentum } from './utils/series';

function momentumFigure(points) {
    const change = momentum(points);
    if (change === null) {
        return { value: formatPercent(null), note: t('momentumBuilds') };
    }

    const value = formatPercent(change, { signDisplay: 'exceptZero', maximumFractionDigits: Math.abs(change) >= 0.1 ? 0 : 1 });
    if (Math.abs(change) <= 0.005) {
        return { value };
    }

    return change > 0 ? { value, tone: 'good', icon: 'bi-arrow-up-right' } : { value, tone: 'bad', icon: 'bi-arrow-down-right' };
}

function AnalyticsDashboard({ aggregates, features, range, subscriptionUrl }) {
    const has = (feature) => features.includes(feature);
    const data = readAggregates(aggregates, range, { untitled: t('untitled'), unknown: t('unknown') });
    const topCountry = has('geo') ? data.countries[0] : null;
    const fromBasic = t('availableFromBasic');

    const figures = [
        {
            label: t('pageViews'),
            value: formatCount(has('views') ? data.views : null),
            note: has('unique_visitors') && isNumber(data.uniqueVisitors) ? `${formatCount(data.uniqueVisitors)} ${t('uniqueVisitors')}` : null,
        },
        { label: t('linkClicks'), value: formatCount(has('clicks') ? data.clicks : null) },
        { label: t('ctr'), value: formatPercent(has('clicks') ? data.clickRate : null), note: t('clicksDividedByPageViews') },
        { label: t('momentum'), ...momentumFigure(data.series.points) },
        {
            label: t('topCountry'),
            value: topCountry?.name ?? formatCount(null),
            note: !has('geo') ? fromBasic : topCountry ? `${formatCount(topCountry.value)} ${t('visits')}` : t('noGeoData'),
        },
    ];

    return (
        <>
            <Figures items={figures} />
            <ViewsPanel series={data.series} locked={has('views') ? null : fromBasic} upgradeUrl={subscriptionUrl} />
            <div className="wv-panel-grid">
                <Panel title={t('linkClickRanking')} note={t('bestPerformingLinks')} locked={has('top_links') ? null : fromBasic} upgradeUrl={subscriptionUrl}>
                    <Ranking rows={data.links} label={t('link')} valueLabel={t('clicks')} emptyText={t('noClickData')} />
                </Panel>
                <Panel
                    title={t('countryDistribution')}
                    note={t('whereVisitorsLocated')}
                    locked={has('geo') ? null : fromBasic}
                    upgradeUrl={subscriptionUrl}
                    footer={<a href="https://db-ip.com" target="_blank" rel="noopener noreferrer">IP Geolocation by DB-IP</a>}
                >
                    <Ranking rows={data.countries} label={t('country')} valueLabel={t('visits')} withShare emptyText={t('noCountryData')} />
                </Panel>
                <Panel title={t('referrerBreakdown')} locked={has('referrers') ? null : fromBasic} upgradeUrl={subscriptionUrl}>
                    <Ranking rows={data.referrers} label={t('domain')} valueLabel={t('visits')} withShare emptyText={t('noReferrerData')} />
                </Panel>
                <Panel title={t('utmCombinations')} note={t('utmCombinationsDesc')} locked={has('utm') ? null : t('availableFromPro')} upgradeUrl={subscriptionUrl}>
                    <Ranking rows={data.campaigns} label={t('utmCombination')} valueLabel={t('views')} emptyText={t('noUtmData')} />
                </Panel>
            </div>
        </>
    );
}

function mount() {
    const root = document.getElementById('analytics-dashboard-root');
    if (!root) {
        return;
    }

    const payload = { aggregates: {}, features: [], range: '7d', ...window.__LS_ANALYTICS__ };
    setTexts(payload.translations);
    document.getElementById('analytics-download-csv')?.addEventListener('click', () => downloadCsv(payload));
    createRoot(root).render(<AnalyticsDashboard {...payload} />);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mount);
} else {
    mount();
}
