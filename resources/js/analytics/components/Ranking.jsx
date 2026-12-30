import React from 'react';
import { formatCount, formatPercent, t } from '../utils/format';

/** Ranked rows as a table, each with a bar for its size next to the others. */
export default function Ranking({ rows, label, valueLabel, withShare = false, emptyText }) {
    if (!rows.length) {
        return <p className="wv-panel-empty">{emptyText}</p>;
    }

    const largest = Math.max(1, ...rows.map((row) => row.value));
    const total = rows.reduce((sum, row) => sum + row.value, 0);

    return (
        <table className="table wv-ranking">
            <thead>
                <tr>
                    <th scope="col">{label}</th>
                    <th scope="col" className="is-number">{valueLabel}</th>
                    {withShare ? <th scope="col" className="is-number">{t('share')}</th> : null}
                </tr>
            </thead>
            <tbody>
                {rows.map((row, index) => (
                    <tr key={index}>
                        <th scope="row">
                            {row.name}
                            <span className="wv-bar" style={{ width: `${(row.value / largest) * 100}%` }}></span>
                        </th>
                        <td className="is-number">{formatCount(row.value)}</td>
                        {withShare ? <td className="is-number">{formatPercent(total ? row.value / total : null)}</td> : null}
                    </tr>
                ))}
            </tbody>
        </table>
    );
}
