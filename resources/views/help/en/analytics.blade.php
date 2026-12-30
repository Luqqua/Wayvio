@extends('help.article-layout')
@section('meta_title', 'Understanding Analytics — page views, clicks & origin | ' . config('app.name'))
@section('meta_description', 'Understand the Wayvio analytics dashboard: page views, link clicks, click rate and where your visitors come from.')
@section('breadcrumb_trail')<span class="here">Analytics</span>@endsection
@section('art_title')Understanding Analytics — page views, clicks and origin.@endsection
@section('art_lede')
  The analytics dashboard shows how visitors interact with your hub. This guide explains all metrics, shows you how to spot weak points and helps you optimise based on data.
@endsection
@section('content')
  <div class="callout tip"><div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div><div><p class="callout-title">No external tracking required</p><p>{{ config('app.name') }} counts page views and clicks without cookies. You do not need Google Analytics or Meta Pixel — all relevant data is directly in the dashboard.</p></div></div>
  <h2 id="overview">The analytics dashboard overview</h2>
  <p>Open <strong>Analytics</strong>. At the top you see the metrics for the selected period (default: 7 days):</p>
  <div class="table-scroll" role="region" aria-labelledby="overview" tabindex="0">
  <table>
    <thead><tr><th>Metric</th><th>What it means</th><th>Good when…</th></tr></thead>
    <tbody>
      <tr><td><strong>Page Views</strong></td><td>How often your page was opened</td><td>it grows over time</td></tr>
      <tr><td><strong>Link Clicks</strong></td><td>Clicks on all your links together</td><td>it rises with the page views</td></tr>
      <tr><td><strong>CTR</strong></td><td>Clicks divided by page views</td><td>it stays level or rises</td></tr>
      <tr><td><strong>Momentum</strong></td><td>Last completed day compared with the average before it (by hour for “1 day”, by month from 90 days)</td><td>it is positive</td></tr>
      <tr><td><strong>Top Country</strong></td><td>Country with the most views (from Basic)</td><td>it fits your offer</td></tr>
    </tbody>
  </table>
  </div>
  <h2 id="click-details">Analysing clicks per link</h2>
  <p>The <strong>Link Click Ranking</strong> sorts your links by clicks. You can immediately see which ones get attention.</p>
  <h3>What to derive from click data</h3>
  <ul>
    <li><strong>Primary CTA has few clicks</strong> → it's too far down or not prominent enough — move it up or make it more visually distinctive.</li>
    <li><strong>Social links get many clicks, CTA gets few</strong> → visitors want to know more about you before acting — add trust elements (reviews, description).</li>
    <li><strong>One link gets almost all clicks</strong> → this is your conversion driver — add more like it or position it higher.</li>
    <li><strong>No link gets clicks</strong> → visitors are bouncing — check load time, mobile display and whether the first visible content is immediately relevant.</li>
  </ul>
  <h2 id="time-periods">Time periods</h2>
  <p>You choose the period at the top of the page. How far you can look back depends on your plan:</p>
  <ul>
    <li><strong>Free</strong> — 7 days</li>
    <li><strong>Basic</strong> — 90 days</li>
    <li><strong>Pro and Agency</strong> — 365 days</li>
  </ul>
  <h2 id="traffic-sources">Where your visitors come from</h2>
  <ul>
    <li><strong>Country Distribution</strong> — which countries your visitors come from (from Basic)</li>
    <li><strong>Referrer Breakdown</strong> — which websites link to you (from Basic)</li>
    <li><strong>UTM Combinations</strong> — which campaign brings visitors (from Pro)</li>
  </ul>
  <p>Views from bookmarks, typed addresses and many apps have no referrer.</p>
  <div class="callout"><div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div><div><p class="callout-title">Use UTM parameters for campaigns</p><p>Append UTM parameters to links in email newsletters or ads — e.g. <code>?utm_source=instagram&amp;utm_medium=bio</code> — to attribute traffic precisely to a source.</p></div></div>
  <h2 id="optimise">Data-driven optimisation</h2>
  <ol>
    <li><strong>Weekly</strong> — quick check of CTR and the three most clicked links.</li>
    <li><strong>Monthly</strong> — look at how page views develop, test one concrete change.</li>
    <li><strong>Quarterly</strong> — review overall strategy: does the primary conversion goal still match the click data?</li>
  </ol>
@endsection
@section('related')
  <li><a href="{{ route('help.en.seitenaufbau') }}"><b>Recommended page structure</b><span>Getting Started · 5 min · Guide</span></a></li>
  <li><a href="{{ route('help.en.quickstart.user') }}"><b>Quick start for users</b><span>Getting Started · 5 min · Step-by-step</span></a></li>
  <li><a href="{{ route('help.en.seo-meta') }}"><b>SEO &amp; meta data</b><span>SEO · 5 min · Guide</span></a></li>
@endsection
