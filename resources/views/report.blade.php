<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <title>{{ env('CUSTOM_META_TAGS') == 'true' && config('advanced-config.title') != '' ? config('advanced-config.title') : config('app.name') }}</title>
  @include('layouts.guest-head')
</head>
<body>
@include('layouts.color-mode')

{{-- No Wayvio logo: this page is also linked from hubs without Wayvio branding --}}
<main class="wv-access">
  <div class="card">
    <h1>{{ __('messages.report_violation') }}</h1>

    @if(session('success'))
      <x-auth-session-status tone="success" :status="session('success')" />
    @endif
    @if(session('error') || $errors->any())
      <div class="alert alert-danger" role="alert" id="form-errors">
        <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
        <div>
          @if(session('error'))<p>{{ session('error') }}</p>@endif
          @if($errors->any())<p>{{ $errors->first() }}</p>@endif
        </div>
      </div>
    @endif

    <form action="{{ wayvioReportUrl() }}" enctype="multipart/form-data" method="post" autocomplete="off" data-lpignore="true">
      @csrf
      <input type="hidden" name="id" value="{{ old('id', $reportUserId ?? null) }}">
      <div>
        <label for="url" class="form-label">{{ __('messages.url_label') }}*</label>
        <input type="text" @class(['form-control', 'is-invalid' => $errors->has('url')]) id="url" name="url" value="{{ old('url', $reportPageUrl ?? null) }}" autocomplete="new-password" autocapitalize="off" autocorrect="off" spellcheck="false" inputmode="url" aria-autocomplete="none" data-lpignore="true" data-1p-ignore="true" readonly onfocus="this.removeAttribute('readonly')" onpointerdown="this.removeAttribute('readonly')" ontouchstart="this.removeAttribute('readonly')" onblur="this.setAttribute('readonly', 'readonly')">
      </div>
      <div>
        <label for="report-type" class="form-label">{{ __('messages.report_type_label') }}*</label>
        <select id="report-type" @class(['form-select', 'is-invalid' => $errors->has('report-type')]) name="report-type" required>
          <option></option>
          @foreach(['hate_speech', 'violence_threats', 'illegal_activities', 'copyright_infringement', 'misinformation_fake_news', 'identity_theft', 'drug_related_content', 'weapons_harmful_objects', 'child_exploitation', 'fraud_scams', 'privacy_violation', 'impersonation', 'other_specify'] as $reportType)
            <option value="{{ __('messages.'.$reportType) }}" @selected(old('report-type') === __('messages.'.$reportType))>{{ __('messages.'.$reportType) }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label for="message" class="form-label">{{ __('messages.additional_comments_label') }}</label>
        <textarea @class(['form-control', 'is-invalid' => $errors->has('message')]) id="message" name="message" rows="4">{{ old('message') }}</textarea>
      </div>
      @include('auth.partials.captcha', ['context' => \App\Services\Security\CaptchaVerifier::CONTEXT_REPORT])
      <button type="submit" class="btn btn-primary">{{ __('messages.submit_button') }}</button>
    </form>
  </div>
</main>

@include('layouts.autofill-strict-off')
</body>
</html>
