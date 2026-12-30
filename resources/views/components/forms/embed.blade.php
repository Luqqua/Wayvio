@props([
    'formKey' => null,
    'hub' => null,
    'context' => null,
    'title' => null,
    'description' => null,
])

@php
    $formKey = app(\App\Services\Forms\FormCatalog::class)->normalizeKey((string) ($formKey ?? ''));
    $catalog = app(\App\Services\Forms\FormCatalog::class);
    $definition = $catalog->get($formKey);
    $hubModel = $hub ?? null;
    $context = (string) ($context ?? ($definition['source_context'] ?? ''));
    $formsAccess = app(\App\Services\Forms\FormsAccess::class);
    $botProtectionVerifier = app(\App\Services\Forms\FormsBotProtectionVerifier::class);
    $captchaContext = 'forms_' . $formKey;
    $captchaProvider = $botProtectionVerifier->provider();
    $isStudioPreview = request()->boolean('studio_preview');
    $skipCaptchaForPreview = $captchaProvider === 'turnstile' && $isStudioPreview;
    $hasRenderableContext = $definition
        && $hubModel instanceof \App\Models\User
        && $context === ($definition['source_context'] ?? null);
    $canRender = $hasRenderableContext && $formsAccess->formsAllowedForHub($hubModel);
    $honeypotField = (string) config('forms.honeypot_field', 'wayvio_company');
    $formDomId = 'wayvio-form-' . $formKey . '-' . ($hubModel?->id ?? '0') . '-' . substr(hash('sha256', (string) microtime(true)), 0, 8);
    $customTitle = trim(strip_tags((string) ($title ?? '')));
    $customDescription = trim(strip_tags((string) ($description ?? '')));
    $profileOwner = $hubModel instanceof \App\Models\User
        ? app(\App\Services\Domains\DomainUrlResolver::class)->ownerForPageUser($hubModel)
        : null;
    $formLocale = trim((string) app()->getLocale());
    $hubLocale = $hubModel instanceof \App\Models\User ? trim((string) ($hubModel->locale ?? '')) : '';
    $ownerLocale = $profileOwner instanceof \App\Models\User ? trim((string) ($profileOwner->locale ?? '')) : '';
    if ($context !== 'imprint') {
        if ($hubLocale !== '') {
            $formLocale = $hubLocale;
        } elseif ($ownerLocale !== '') {
            $formLocale = $ownerLocale;
        }
    }
    if ($formLocale === '') {
        $formLocale = trim((string) config('app.fallback_locale', 'en'));
    }
    if ($formLocale === '') {
        $formLocale = 'en';
    }
    $privacyUrl = $context === 'imprint' || !$hubModel instanceof \App\Models\User
        ? wayvioPrivacyUrl($formLocale)
        : hubPrivacyUrl($hubModel, $formLocale);
    $resolvedTitle = $formKey === 'imprint_contact'
        ? __('messages.block.title.hub_contact_form', [], $formLocale)
        : ($customTitle !== '' ? $customTitle : __($definition['title'] ?? 'Contact', [], $formLocale));
    $resolvedDescription = $formKey === 'imprint_contact'
        ? ''
        : $customDescription;
    $nameLabel = trans('validation.attributes.name', [], $formLocale);
    $emailLabel = trans('validation.attributes.email', [], $formLocale);
    $subjectLabel = trans('validation.attributes.subject', [], $formLocale);
    $messageLabel = trans('validation.attributes.message', [], $formLocale);
    if (!is_string($nameLabel) || trim($nameLabel) === '' || $nameLabel === 'validation.attributes.name') {
        $nameLabel = __('Name', [], $formLocale);
    }
    if (!is_string($emailLabel) || trim($emailLabel) === '' || $emailLabel === 'validation.attributes.email') {
        $emailLabel = __('Email', [], $formLocale);
    }
    if (!is_string($subjectLabel) || trim($subjectLabel) === '' || $subjectLabel === 'validation.attributes.subject') {
        $subjectLabel = __('Subject', [], $formLocale);
    }
    if (!is_string($messageLabel) || trim($messageLabel) === '' || $messageLabel === 'validation.attributes.message') {
        $messageLabel = __('Message', [], $formLocale);
    }

    $formErrors = isset($errors) ? $errors : new \Illuminate\Support\ViewErrorBag();
    $fieldNames = ['name', 'email', 'subject', 'message'];
    $generalError = collect($formErrors->getMessages())->except($fieldNames)->flatten()->first();
    $invalidAttributes = static fn (string $field): \Illuminate\Support\HtmlString => new \Illuminate\Support\HtmlString(
        $formErrors->has($field) ? 'aria-invalid="true" aria-describedby="' . $formDomId . '-' . $field . '-error"' : ''
    );
@endphp

@if($canRender)
  <section class="hub-form" aria-labelledby="{{ $formDomId }}-title">
    <div>
      <h2 id="{{ $formDomId }}-title" class="hub-form-title">{{ $resolvedTitle }}</h2>
      @if($resolvedDescription !== '')
        <p class="hub-small">{!! nl2br(e($resolvedDescription)) !!}</p>
      @endif
    </div>

    @if(session('forms_success_' . $formKey))
      <p class="hub-alert is-success" role="status" tabindex="-1"><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>{{ session('forms_success_' . $formKey) }}</span></p>
    @endif

    <form
      method="POST"
      action="{{ \Illuminate\Support\Facades\URL::temporarySignedRoute('forms.submit', now()->addHour(), ['hub' => $hubModel->id, 'formKey' => $formKey, 'form_lang' => $formLocale], false) }}"
      autocomplete="off"
      data-autofill-allow="true"
      novalidate
    >
      <input type="hidden" name="source_context" value="{{ $context }}">
      <input type="hidden" name="_forms_started_at" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) time()) }}">
      <div class="hub-form-trap" aria-hidden="true">
        <label for="{{ $formDomId }}-hp">Company</label>
        <input id="{{ $formDomId }}-hp" type="text" name="{{ $honeypotField }}" tabindex="-1" autocomplete="off">
      </div>

      <x-forms.field :id="$formDomId . '-name'" :label="$nameLabel" :error="$formErrors->first('name')">
        <input id="{{ $formDomId }}-name" type="text" name="name" value="{{ old('name') }}" maxlength="120" autocomplete="name" {{ $invalidAttributes('name') }}>
      </x-forms.field>

      <x-forms.field :id="$formDomId . '-email'" :label="$emailLabel . '*'" :error="$formErrors->first('email')">
        <input id="{{ $formDomId }}-email" type="text" name="email" value="{{ old('email') }}" maxlength="254" autocomplete="email" inputmode="email" autocapitalize="none" autocorrect="off" spellcheck="false" aria-required="true" {{ $invalidAttributes('email') }}>
      </x-forms.field>

      <x-forms.field :id="$formDomId . '-subject'" :label="$subjectLabel" :error="$formErrors->first('subject')">
        <input id="{{ $formDomId }}-subject" type="text" name="subject" value="{{ old('subject') }}" maxlength="160" {{ $invalidAttributes('subject') }}>
      </x-forms.field>

      <x-forms.field :id="$formDomId . '-message'" :label="$messageLabel . '*'" :error="$formErrors->first('message')">
        <textarea id="{{ $formDomId }}-message" name="message" maxlength="4000" rows="5" required {{ $invalidAttributes('message') }}>{{ old('message') }}</textarea>
      </x-forms.field>

      <p class="hub-small hub-form-consent">
        {{ __('By submitting, you accept our', [], $formLocale) }}
        <a href="{{ $privacyUrl }}">{{ __('privacy policy', [], $formLocale) }}</a>.
        {{ __('Your data will be used exclusively to process your request.', [], $formLocale) }}
      </p>

      @if(!$skipCaptchaForPreview)
        @if($captchaProvider === 'cap')
          @include('components.forms.cap')
        @elseif($captchaProvider === 'turnstile')
          @include('auth.partials.captcha', ['context' => $captchaContext])
        @endif
      @endif

      @if($generalError)
        <p class="hub-alert" role="alert" tabindex="-1"><i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i><span>{{ $generalError }}</span></p>
      @endif

      <button type="submit" class="hub-submit"><span>{{ __($definition['submit_label'] ?? 'Submit', [], $formLocale) }}</span></button>
    </form>
  </section>

  @once
    <script>
      (function () {
        var forms = document.querySelectorAll('.hub-form form');

        forms.forEach(function (form) {
          var submitButton = form.querySelector('button[type="submit"]');
          var setSending = function (sending) {
            submitButton.disabled = sending;
            submitButton.setAttribute('aria-busy', String(sending));
          };

          form.addEventListener('submit', function () {
            setSending(true);
          });
          // Safari and Firefox bring the page back as it was left
          window.addEventListener('pageshow', function () {
            setSending(false);
          });
        });

        // The answer comes with a new page, it would open at the top
        var answer = document.querySelector('.hub-form [aria-invalid="true"], .hub-form .hub-alert[tabindex]');
        if (answer) {
          answer.focus({ preventScroll: true });
          answer.scrollIntoView({ block: 'center' });
        }
      })();
    </script>
  @endonce
@endif
