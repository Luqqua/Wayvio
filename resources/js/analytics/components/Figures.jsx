import React from 'react';

/** Row of key figures, items: { label, value, note, tone, icon } */
export default function Figures({ items }) {
    return (
        <dl className="card wv-figures">
            {items.map((item) => (
                <div key={item.label}>
                    <dt>{item.label}</dt>
                    <dd className={item.tone ? `is-${item.tone}` : undefined}>
                        {item.icon ? <i className={`bi ${item.icon}`} aria-hidden="true"></i> : null}
                        {item.value}
                    </dd>
                    {item.note ? <dd className="wv-figure-note">{item.note}</dd> : null}
                </div>
            ))}
        </dl>
    );
}
