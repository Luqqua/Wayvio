import React, { useId } from 'react';
import { t } from '../utils/format';

/** Panel with a title. "locked" names the plan the content needs and replaces it. */
export default function Panel({ title, note, action = null, locked = null, upgradeUrl, footer = null, children }) {
    const id = useId();

    return (
        <section className="card" aria-labelledby={id}>
            <div className="card-body wv-panel-head">
                <div>
                    <h2 id={id}>{title}</h2>
                    {note ? <p className="wv-card-note">{note}</p> : null}
                </div>
                {locked ? null : action}
            </div>
            {locked ? (
                <div className="wv-locked wv-card-end">
                    <i className="bi bi-lock" aria-hidden="true"></i>
                    <p>{locked}</p>
                    <a className="btn btn-outline-secondary" href={upgradeUrl}>{t('upgrade')}</a>
                </div>
            ) : children}
            {!locked && footer ? <div className="wv-panel-foot">{footer}</div> : null}
        </section>
    );
}
