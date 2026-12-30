@extends('layouts.sidebar')

@php
  $total      = (int) ($list['total'] ?? 0);
  $page       = (int) ($list['page'] ?? 1);
  $perPage    = (int) ($list['per_page'] ?? config('forms.dashboard_per_page', 25));
  $lastPage   = max(1, (int) ceil($total / max(1, $perPage)));
  $newCount   = (int) ($newCountsByForm[$formKey] ?? 0);
  $listAvailable = !empty($list['ok']);
  $pageQuery  = ['form_key' => $formKey];
  $retentionDays    = (int) ($retentionDays ?? config('forms.retention_days', 180));
  $retentionMode    = (string) ($retentionMode ?? 'plan');
  $retentionGraceDays = (int) ($retentionGraceDays ?? config('billing.lifecycle.pending_deletion_grace_days', 1));
  $retentionPendingDeletionAt = trim((string) ($retentionPendingDeletionAt ?? ''));
  $retentionDeleteAfterAt = trim((string) ($retentionDeleteAfterAt ?? ''));
  $retentionDaysUntilPendingDeletion = isset($retentionDaysUntilPendingDeletion) ? (int) $retentionDaysUntilPendingDeletion : null;
  $retentionDaysUntilDelete = isset($retentionDaysUntilDelete) ? (int) $retentionDaysUntilDelete : null;
  $retentionPendingDeletionEstimated = (bool) ($retentionPendingDeletionEstimated ?? false);
  $retentionDeleteAfterEstimated = (bool) ($retentionDeleteAfterEstimated ?? false);
  $formatSubmissionDate = static function (string $value): string {
      if ($value === '') return '-';
      try {
          return displayDateTime(\Carbon\Carbon::parse($value, 'UTC'));
      } catch (\Throwable) {
          return $value;
      }
  };
  $formatRetentionDate = static function (string $value): ?string {
      try {
          return $value === '' ? null : displayDate(\Carbon\Carbon::parse($value));
      } catch (\Throwable) {
          return null;
      }
  };
  $pendingDateHuman = $formatRetentionDate($retentionPendingDeletionAt);
  $deleteDateHuman  = $formatRetentionDate($retentionDeleteAfterAt);
  $hasAtRiskSubmissions = $retentionMode === 'plan' && collect($submissions)->contains(function ($s) {
      $r = trim((string) ($s['retention_until'] ?? ''));
      return $r !== '' && \Carbon\Carbon::parse($r)->lt(now()->addDays(2));
  });
  $selectedPayload  = is_array($selectedSubmission['payload'] ?? null) ? $selectedSubmission['payload'] : null;
  $selectedStatus   = (string) ($selectedSubmission['status'] ?? '');
  $selectedEmail    = $selectedPayload ? (string) ($selectedPayload['email'] ?? '') : '';
  $selectedSubject  = $selectedPayload ? (string) ($selectedPayload['subject'] ?? '') : '';
  $formLabels = [
      'imprint_contact'  => __('Imprint'),
      'hub_contact_block' => __('Contact form'),
  ];
  $detailFields = $selectedPayload
      ? array_filter($selectedPayload, fn ($v) => $v !== '' && $v !== null && (is_string($v) || is_numeric($v)))
      : [];
@endphp

@section('content')
<div class="wv-page">
  <header class="wv-page-head">
    <div>
      <h1>{{ __('Forms') }}</h1>
      <p class="wv-page-note">{{ __('Messages from the forms of the selected hub.') }} {{ '@' . ($selectedHub->littlelink_name ?? $selectedHub->id) }}</p>
    </div>
    <div class="wv-page-actions">
      <a class="btn btn-outline-secondary" href="{{ hubRoute('forms.dashboard.export', ['form_key' => $formKey]) }}"><i class="bi bi-download" aria-hidden="true"></i>{{ __('Export CSV') }}</a>
    </div>
  </header>

  <nav class="wv-segments wv-page-nav" aria-label="{{ __('Choose form') }}">
    @foreach($forms as $key => $definition)
      <a href="{{ hubRoute('forms.dashboard', ['form_key' => $key]) }}"{!! $formKey === $key ? ' aria-current="page"' : '' !!}>{{ $formLabels[$key] ?? __($definition['title'] ?? $key) }}@if(($newCountsByForm[$key] ?? 0) > 0) <span class="badge">{{ $newCountsByForm[$key] }}</span>@endif</a>
    @endforeach
  </nav>

  <div class="wv-panels">
    @if(session('forms_dashboard_status'))
      <div class="alert alert-info" role="status">
        <i class="bi bi-info-circle" aria-hidden="true"></i>
        <div>{{ session('forms_dashboard_status') }}</div>
      </div>
    @endif
    @if(!$listAvailable)
      <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
        <div>{{ __('Forms API is currently unavailable or not configured.') }}</div>
      </div>
    @endif
    @if($retentionMode === 'lifecycle_suspended')
      <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
        <div>
          {{ __('New messages are turned off.') }}
          @if($deleteDateHuman)
            {{ __('Existing messages will be deleted on :date', ['date' => $deleteDateHuman]) }}{{ ($retentionDeleteAfterEstimated ? ' (' . __('expected') . ')' : '') }}.
          @elseif($pendingDateHuman)
            {{ __('Existing messages will be marked for deletion from :date', ['date' => $pendingDateHuman]) }}{{ ($retentionPendingDeletionEstimated ? ' (' . __('expected') . ')' : '') }}.
          @endif
        </div>
      </div>
    @elseif($retentionMode === 'lifecycle_pending_deletion')
      <div class="alert alert-danger">
        <i class="bi bi-exclamation-octagon" aria-hidden="true"></i>
        <div>
          @if($deleteDateHuman)
            {{ __('Messages will be permanently deleted on :date', ['date' => $deleteDateHuman]) }}{{ ($retentionDeleteAfterEstimated ? ' (' . __('expected') . ')' : '') }}.
          @else
            {{ __('Messages will be permanently deleted soon.') }}
          @endif
        </div>
      </div>
    @elseif(!$formsAllowed)
      <div class="alert alert-warning">
        <i class="bi bi-lock" aria-hidden="true"></i>
        <div>{{ __('New messages are turned off for this hub. You can still export or delete the existing ones.') }}</div>
      </div>
    @elseif($hasAtRiskSubmissions)
      <div class="alert alert-warning">
        <i class="bi bi-hourglass-split" aria-hidden="true"></i>
        <div>{{ __('Some messages are older than the :days days your plan keeps them and will be deleted soon. Export them now to keep them.', ['days' => $retentionDays]) }}</div>
      </div>
    @endif

    @if($listAvailable || $selectedPayload)
    <div class="wv-inbox{{ $selectedPayload ? ' has-message' : '' }}">
      <section class="wv-inbox-list" aria-labelledby="inbox-title">
        <div class="wv-list-head">
          <h2 id="inbox-title">{{ __('Submissions') }}@if($listAvailable) <span class="wv-count">{{ number_format($total, 0, '', app()->getLocale() === 'de' ? '.' : ',') }}</span>@endif</h2>
          @if($newCount > 0)
            <form method="POST" action="{{ hubRoute('forms.dashboard.mark-all-read') }}">
              @csrf
              @method('PATCH')
              <input type="hidden" name="form_key" value="{{ $formKey }}">
              <input type="hidden" name="page" value="{{ $page }}">
              <button type="submit" class="btn btn-ghost">{{ __('Mark all as read') }}</button>
            </form>
          @endif
        </div>

        @if(!empty($submissions))
          <ul class="wv-stack">
            @foreach($submissions as $submission)
              @php
                $publicId = (string) ($submission['public_id'] ?? '');
                $isSelected = $publicId !== '' && ($selectedSubmission['public_id'] ?? null) === $publicId;
                $preview = is_array($submission['preview'] ?? null) ? $submission['preview'] : [];
                $isNew = ($submission['status'] ?? '') === 'new';
                $retentionUntil = (string) ($submission['retention_until'] ?? '');
                $isAtRisk = $retentionMode === 'plan' && $retentionUntil !== '' && \Carbon\Carbon::parse($retentionUntil)->lt(now()->addDays(2));
              @endphp
              <li>
                <a class="wv-message-row{{ $isNew ? ' is-new' : '' }}" href="{{ hubRoute('forms.dashboard', array_merge($pageQuery, ['submission' => $publicId, 'page' => $page])) }}"{!! $isSelected ? ' aria-current="true"' : '' !!}>
                  <span class="wv-message-title">{{ trim((string) ($preview['title'] ?? '')) ?: $publicId }}@if($isNew)<span class="visually-hidden"> ({{ __('New') }})</span>@endif</span>
                  <span class="wv-message-date">{{ $formatSubmissionDate((string) ($submission['created_at'] ?? '')) }}</span>
                  @if($isAtRisk)
                    <span class="badge bg-warning">{{ __('Deleted soon') }}</span>
                  @endif
                </a>
              </li>
            @endforeach
          </ul>
        @elseif($listAvailable)
          <div class="card">
            <div class="wv-empty">
              <p>{{ __('No messages for this form yet.') }}</p>
            </div>
          </div>
        @endif

        @if(!empty($submissions) && $lastPage > 1)
          <div class="wv-list-foot">
            <nav class="wv-pager" aria-label="{{ __('Forms pagination') }}">
              <a class="btn btn-outline-secondary{{ $page <= 1 ? ' disabled' : '' }}"@if($page > 1) href="{{ hubRoute('forms.dashboard', array_merge($pageQuery, ['page' => $page - 1])) }}"@else aria-disabled="true"@endif>{{ __('Previous') }}</a>
              <span>{{ $page }} / {{ $lastPage }}</span>
              <a class="btn btn-outline-secondary{{ $page >= $lastPage ? ' disabled' : '' }}"@if($page < $lastPage) href="{{ hubRoute('forms.dashboard', array_merge($pageQuery, ['page' => $page + 1])) }}"@else aria-disabled="true"@endif>{{ __('Next') }}</a>
            </nav>
          </div>
        @endif
      </section>

      @if($selectedPayload)
        <article class="wv-inbox-message" aria-labelledby="message-title">
          <a class="btn btn-ghost wv-inbox-back" href="{{ hubRoute('forms.dashboard', array_merge($pageQuery, ['page' => $page])) }}"><i class="bi bi-arrow-left" aria-hidden="true"></i>{{ __('Back to the list') }}</a>
          <div class="card">
            <div class="card-body">
              <div class="wv-message-head">
                <h2 id="message-title">{{ __('Details') }}</h2>
                @if($selectedStatus === 'new')
                  <span class="wv-status is-on">{{ __('New') }}</span>
                @endif
              </div>
              <dl class="wv-message">
                <dt>{{ __('Received') }}</dt>
                <dd>{{ $formatSubmissionDate((string) ($selectedSubmission['created_at'] ?? '')) }}</dd>
                @foreach($detailFields as $fieldKey => $fieldValue)
                  <dt>
                    {{ match($fieldKey) {
                      'name' => __('Name'),
                      'email' => __('Email'),
                      'subject' => __('Subject'),
                      'message', 'body' => __('Message'),
                      default => ucfirst(str_replace('_', ' ', $fieldKey)),
                    } }}
                  </dt>
                  @if($fieldKey === 'email')
                    <dd><a href="mailto:{{ $fieldValue }}">{{ $fieldValue }}</a></dd>
                  @elseif(in_array($fieldKey, ['message', 'body'], true))
                    <dd class="wv-message-text">{{ trim((string) $fieldValue) }}</dd>
                  @else
                    <dd>{{ $fieldValue }}</dd>
                  @endif
                @endforeach
              </dl>
            </div>
            <div class="card-footer wv-message-actions">
              @if($selectedEmail !== '')
                <a href="{{ 'mailto:' . $selectedEmail . '?subject=' . rawurlencode('Re: ' . ($selectedSubject ?: __('Your message'))) }}" class="btn btn-primary"><i class="bi bi-reply" aria-hidden="true"></i>{{ __('Reply') }}</a>
              @endif
              @if($selectedStatus === 'new')
                <form method="POST" action="{{ hubRoute('forms.dashboard.mark-read', ['publicId' => $selectedSubmission['public_id'] ?? '']) }}">
                  @csrf
                  @method('PATCH')
                  <input type="hidden" name="form_key" value="{{ $formKey }}">
                  <input type="hidden" name="page" value="{{ $page }}">
                  <button type="submit" class="btn btn-outline-secondary">{{ __('Mark as read') }}</button>
                </form>
              @endif
              <form method="POST" action="{{ hubRoute('forms.dashboard.delete', ['publicId' => $selectedSubmission['public_id'] ?? '']) }}"
                    data-wv-confirm="{{ __('Delete this message permanently?') }}"
                    data-wv-confirm-body="{{ __('It cannot be restored.') }}"
                    data-wv-confirm-action="{{ __('Delete permanently') }}" data-wv-confirm-danger>
                @csrf
                @method('DELETE')
                <input type="hidden" name="form_key" value="{{ $formKey }}">
                <button type="submit" class="btn btn-ghost btn-icon is-danger" aria-label="{{ __('Delete permanently') }}" title="{{ __('Delete permanently') }}"><i class="bi bi-trash" aria-hidden="true"></i></button>
              </form>
            </div>
          </div>
        </article>
      @elseif(!empty($submissions))
        <p class="wv-inbox-hint">{{ __('Choose a message to read it.') }}</p>
      @endif
    </div>
    @endif
  </div>
</div>
@endsection
