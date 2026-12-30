import React, { useState } from 'react';
import { Area, AreaChart, CartesianGrid, ResponsiveContainer, Tooltip, XAxis, YAxis } from 'recharts';
import Panel from './Panel';
import { formatCount, formatPoint, formatTick, t } from '../utils/format';

const tick = { fill: 'var(--wv-muted)', fontSize: 13 };

function Tip({ active, payload, unit }) {
    if (!active || !payload?.length) {
        return null;
    }

    return (
        <div className="wv-chart-tip">
            <strong>{formatCount(payload[0].value)}</strong> {t('views')}
            <span>{formatPoint(payload[0].payload.ts, unit)}</span>
        </div>
    );
}

function Chart({ unit, points }) {
    return (
        <div className="wv-chart" role="img" aria-label={t('pageViewsOverTime')}>
            <ResponsiveContainer width="100%" height="100%">
                <AreaChart data={points} margin={{ top: 8, right: 8, bottom: 0, left: 0 }}>
                    <CartesianGrid vertical={false} stroke="var(--wv-line)" />
                    <XAxis dataKey="ts" tick={tick} tickFormatter={(ts) => formatPoint(ts, unit)} tickLine={false} axisLine={{ stroke: 'var(--wv-field)' }} tickMargin={10} minTickGap={28} interval="preserveStartEnd" />
                    <YAxis tick={tick} tickFormatter={formatTick} tickLine={false} axisLine={false} width={44} allowDecimals={false} tickCount={5} />
                    <Tooltip content={<Tip unit={unit} />} cursor={{ stroke: 'var(--wv-field)', strokeWidth: 1 }} isAnimationActive={false} />
                    <Area
                        dataKey="value"
                        type="linear"
                        stroke="var(--wv-selected)"
                        strokeWidth={2}
                        strokeLinejoin="round"
                        strokeLinecap="round"
                        fill="var(--wv-selected)"
                        fillOpacity={0.1}
                        dot={false}
                        activeDot={{ r: 5, fill: 'var(--wv-selected)', stroke: 'var(--wv-surface)', strokeWidth: 2 }}
                        isAnimationActive={false}
                    />
                </AreaChart>
            </ResponsiveContainer>
        </div>
    );
}

function PointTable({ unit, points }) {
    return (
        <div className="wv-point-table" tabIndex={0} role="region" aria-label={t('pageViewsOverTime')}>
            <table className="table">
                <thead>
                    <tr>
                        <th scope="col">{t('date')}</th>
                        <th scope="col" className="is-number">{t('views')}</th>
                    </tr>
                </thead>
                <tbody>
                    {points.map((point) => (
                        <tr key={point.ts}>
                            <td>{formatPoint(point.ts, unit)}</td>
                            <td className="is-number">{formatCount(point.value)}</td>
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}

export default function ViewsPanel({ series, locked, upgradeUrl }) {
    const [view, setView] = useState('chart');
    const hasPoints = series.points.length > 0;
    const toggle = hasPoints ? (
        <div className="wv-segments" role="group" aria-label={t('pageViewsOverTime')}>
            {['chart', 'table'].map((name) => (
                <button key={name} type="button" aria-pressed={view === name} onClick={() => setView(name)}>{t(name)}</button>
            ))}
        </div>
    ) : null;

    return (
        <Panel title={t('pageViewsOverTime')} note={t('trafficVolume')} action={toggle} locked={locked} upgradeUrl={upgradeUrl}>
            {!hasPoints ? <p className="wv-panel-empty">{t('noDataRange')}</p> : null}
            {hasPoints && view === 'chart' ? <Chart {...series} /> : null}
            {hasPoints && view === 'table' ? <PointTable {...series} /> : null}
        </Panel>
    );
}
