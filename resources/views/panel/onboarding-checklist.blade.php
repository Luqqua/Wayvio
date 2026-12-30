@if(!empty($checklist))
@if($checklist['completed'])
  <section class="card wv-steps wv-home-wide" role="status">
    <div class="wv-steps-done">
      <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
      <h2>{{ __('messages.onboarding.completed_title') }}</h2>
      <button type="button" class="btn-close" aria-label="{{ __('messages.onboarding.close') }}" onclick="this.closest('.wv-steps').remove();"></button>
    </div>
    <div class="wv-steps-share">
      <a href="{{ $checklist['page_url'] }}" target="_blank" rel="noopener" class="btn btn-primary">{{ __('messages.View Page') }}</a>
      <button type="button" class="btn btn-outline-secondary share-button" data-share="{{ $checklist['page_url'] }}"><i class="bi bi-share" aria-hidden="true"></i> {{ __('messages.onboarding.share_link') }}</button>
      <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><i class="bi bi-qr-code-scan" aria-hidden="true"></i> {{ __('messages.QR Code') }}</button>
    </div>
  </section>
@else
  @php
    $onboardingPercent = $checklist['total'] > 0 ? (int) round($checklist['done_count'] / $checklist['total'] * 100) : 0;
    $onboardingProgress = __('messages.onboarding.progress', ['done' => $checklist['done_count'], 'total' => $checklist['total']]);
  @endphp
  <section class="card wv-steps is-strip wv-home-wide" id="onboardingChecklist">
    <h2 class="m-0">
      <button type="button" class="wv-steps-toggle" data-bs-toggle="collapse" data-bs-target="#onboardingChecklistBody" aria-expanded="true" aria-controls="onboardingChecklistBody">
        <strong>{{ __('messages.onboarding.title') }}</strong>
        <span>{{ $onboardingProgress }}</span>
        <i class="bi bi-chevron-up" aria-hidden="true"></i>
      </button>
    </h2>
    <div class="progress" role="progressbar" aria-label="{{ __('messages.onboarding.title') }}" aria-valuenow="{{ $onboardingPercent }}" aria-valuemin="0" aria-valuemax="100" aria-valuetext="{{ $onboardingProgress }}">
      <div class="progress-bar" style="width: {{ $onboardingPercent }}%;"></div>
    </div>
    <div class="collapse show" id="onboardingChecklistBody">
      <ul>
        @foreach($checklist['steps'] as $step)
          <li>
            @if($step['done'])
              <div class="wv-step is-done">
                <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                <span>{{ __('messages.onboarding.step.'.$step['key']) }}<span class="visually-hidden">, {{ __('messages.onboarding.done') }}</span></span>
              </div>
            @elseif($step['key'] === 'publish')
              <div class="wv-step">
                <i class="bi bi-circle" aria-hidden="true"></i>
                <span>{{ __('messages.onboarding.step.publish') }}</span>
                <form method="POST" action="{{ hubRoute('page.publication') }}" data-wv-confirm="{{ __('messages.hub.publish.confirm_publish_title') }}" data-wv-confirm-body="{{ __('messages.hub.publish.confirm_publish_body') }}" data-wv-confirm-action="{{ __('messages.hub.publish.action_publish') }}">
                  @csrf
                  <input type="hidden" name="publish" value="1">
                  <button type="submit" class="btn btn-sm btn-outline-secondary">{{ __('messages.hub.publish.action_publish') }}</button>
                </form>
              </div>
            @else
              <a href="{{ $step['url'] }}" class="wv-step">
                <i class="bi bi-circle" aria-hidden="true"></i>
                <span>{{ __('messages.onboarding.step.'.$step['key']) }}</span>
                <i class="bi bi-chevron-right" aria-hidden="true"></i>
              </a>
            @endif
          </li>
        @endforeach
      </ul>
    </div>
  </section>
  <script>
    (function () {
      var storageKey = 'wayvio.onboardingChecklist.collapsed';
      var body = document.getElementById('onboardingChecklistBody');
      var toggle = document.querySelector('#onboardingChecklist .wv-steps-toggle');
      if (!body || !toggle) { return; }
      try {
        if (window.localStorage.getItem(storageKey) === '1') {
          body.classList.remove('show');
          toggle.setAttribute('aria-expanded', 'false');
        }
      } catch (e) {}
      body.addEventListener('shown.bs.collapse', function () {
        try { window.localStorage.removeItem(storageKey); } catch (e) {}
      });
      body.addEventListener('hidden.bs.collapse', function () {
        try { window.localStorage.setItem(storageKey, '1'); } catch (e) {}
      });
    })();
  </script>
@endif
@endif
