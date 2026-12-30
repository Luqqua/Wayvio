@extends('layouts.sidebar')

@php
    $rangeOptions = $rangeOptions ?? config('analytics.ranges', ['7d', '30d']);
    $payload = [
        'aggregates' => $aggregates,
        'features' => $features,
        'range' => $range,
        'subscriptionUrl' => route('subscription.dashboard'),
        'translations' => [
            'momentum' => __('Momentum'),
            'pageViews' => __('Page Views'),
            'linkClicks' => __('Link Clicks'),
            'ctr' => __('CTR'),
            'clicksDividedByPageViews' => __('Clicks divided by page views'),
            'topCountry' => __('Top Country'),
            'uniqueVisitors' => __('unique visitors'),
            'noGeoData' => __('No geo data for this range.'),
            'visits' => __('visits'),
            'noDataRange' => __('No data available for this range.'),
            'pageViewsOverTime' => __('Page Views Over Time'),
            'trafficVolume' => __('Traffic volume across the selected window'),
            'date' => __('Date'),
            'chart' => __('Chart'),
            'table' => __('Table'),
            'share' => __('Share'),
            'linkClickRanking' => __('Link Click Ranking'),
            'bestPerformingLinks' => __('Best-performing links by click volume'),
            'link' => __('Link'),
            'noClickData' => __('No click data yet.'),
            'countryDistribution' => __('Country Distribution'),
            'whereVisitorsLocated' => __('Where your visitors are located'),
            'country' => __('Country'),
            'noCountryData' => __('No country data available.'),
            'referrerBreakdown' => __('Referrer Breakdown'),
            'domain' => __('Domain'),
            'noReferrerData' => __('No referrer data available.'),
            'utmCombinations' => __('UTM Combinations'),
            'utmCombinationsDesc' => __('Campaign, source, medium, term, and content combinations'),
            'utmCombination' => __('UTM Combination'),
            'noUtmData' => __('No UTM data yet.'),
            'untitled' => __('Untitled'),
            'unknown' => __('Unknown'),
            'momentumBuilds' => __('Momentum builds once at least two complete points exist.'),
            'availableFromBasic' => __('Available from Basic'),
            'availableFromPro' => __('Available from Pro'),
            'upgrade' => __('Upgrade in subscription'),
            'views' => __('Views'),
            'clicks' => __('Clicks'),
        ],
    ];
    $analyticsScript = public_path('js/analytics-dashboard.js');
@endphp

@section('content')
<div class="wv-page">
  <header class="wv-page-head">
    <div>
      <h1>{{ __('Analytics Center') }}</h1>
      <p class="wv-page-note">
        {{ __('Track traffic, conversion, and acquisition quality') }}
        @if(!empty($analyticsSiteSlug))
          · {{ __('Context:') }} {{ '@' . $analyticsSiteSlug }}
        @endif
      </p>
    </div>
    <div class="wv-page-actions">
      <button type="button" class="btn btn-outline-secondary" id="analytics-download-csv"><i class="bi bi-download" aria-hidden="true"></i>{{ __('Download') }}</button>
    </div>
  </header>

  <nav class="wv-segments wv-page-nav" aria-label="{{ __('Range') }}">
    @foreach($rangeOptions as $option)
      <a href="{{ url('/dashboard/analytics') }}?range={{ $option }}"{!! $range === $option ? ' aria-current="page"' : '' !!}>{{ trans_choice('{1} :count day|[2,*] :count days', (int) $option) }}</a>
    @endforeach
  </nav>

  @if($isUnavailable)
    <div class="alert alert-warning mb-4">
      <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
      <div>{{ __('The figures cannot be loaded right now. Please try again in a few minutes.') }}</div>
    </div>
  @endif

  <div class="wv-panels wv-analytics" id="analytics-dashboard-root"></div>
</div>
@endsection

@push('sidebar-scripts')
<script>window.__LS_ANALYTICS__ = @json($payload);</script>
<script src="{{ asset('js/analytics-dashboard.js') }}?v={{ @filemtime($analyticsScript) ?: 0 }}" defer></script>
@endpush
