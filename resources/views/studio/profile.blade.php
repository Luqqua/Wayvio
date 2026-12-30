@extends('layouts.sidebar')

@section('content')
@php
    $account = $profile->first();
    $status = strtolower($tierInfo['status'] ?? 'free');
    [$statusClass, $statusLabel] = match ($status) {
        'active' => ['bg-success', __('messages.Active')],
        'in grace period' => ['bg-warning', __('messages.In grace period')],
        'expired' => ['bg-danger', __('messages.Expired')],
        default => ['bg-secondary', __('messages.Free')],
    };
    $expiresAt = $tierInfo['expires_at'] ?? null;
    $localeLabels = ['en' => __('messages.English'), 'de' => __('messages.German')];
    $selectedLocale = old('locale', $userLocale ?? '');
    $deleteWarnings = [
        __('messages.Delete account popup subscription warning'),
        __('messages.Delete account popup refund warning'),
        __('messages.Delete account popup access warning'),
        __('messages.Delete account popup data warning'),
    ];
@endphp

<div class="wv-page">
  <div class="wv-page-head">
    <h1>{{ __('messages.Account Settings') }}</h1>
  </div>

  <div class="wv-sections">
    <x-feedback />

    <x-section id="account-plan" :title="__('messages.Current Plan')">
      <div class="card">
        <div class="card-body wv-section-switch">
          <div>
            <h3 class="mb-0">{{ $tierInfo['name'] ?? 'Free' }}</h3>
            <p class="wv-card-note">{{ __('messages.Expires') }}: {{ $expiresAt ? displayDate(\Illuminate\Support\Carbon::parse($expiresAt)) : __('messages.No expiry (free or lifetime)') }}</p>
          </div>
          <span class="badge {{ $statusClass }}">{{ $statusLabel }}</span>
        </div>
      </div>
    </x-section>

    <x-section id="account-customer-number" :title="__('contract.labels.customer_number')" :note="__('contract.customer_number_note')">
      <div class="card">
        <div class="card-body">{{ \App\Services\Contract\CustomerNumber::of((int) auth()->id()) }}</div>
      </div>
    </x-section>

    <x-section id="account-scheme" :title="__('messages.Scheme')">
      <div class="card">
        <div class="card-body">
          <div class="wv-segments" role="group" aria-labelledby="account-scheme-title">
            @foreach (['auto' => __('messages.Auto'), 'light' => __('messages.Light'), 'dark' => __('messages.Dark')] as $scheme => $schemeLabel)
              <button type="button" data-setting="color-mode" data-name="color" data-value="{{ $scheme }}" aria-pressed="false">{{ $schemeLabel }}</button>
            @endforeach
          </div>
        </div>
      </div>
    </x-section>

    <x-section id="account-language" :title="__('messages.Language preference')" :note="__('messages.Language preference description')">
      <form class="card" action="{{ route('profile.locale') }}" method="post">
        @csrf
        <div class="card-body">
          <x-field :label="__('messages.Language')" for="locale">
            <div class="wv-inline">
              <select class="form-select" name="locale" id="locale">
                <option value="">{{ __('messages.Automatic (browser)') }}</option>
                @foreach ($supportedLocales as $locale)
                  <option value="{{ $locale }}" @selected($selectedLocale === $locale)>{{ $localeLabels[$locale] ?? strtoupper($locale) }}</option>
                @endforeach
              </select>
              <button type="submit" class="btn btn-primary">{{ __('messages.Save') }}</button>
            </div>
          </x-field>
        </div>
      </form>
    </x-section>

    <x-section id="account-email" :title="__('messages.Email')" :note="__('messages.Email change description')">
      <form class="card" action="{{ route('profile.email') }}" method="post">
        @csrf
        <div class="card-body wv-fields">
          @if (!empty($pendingEmail))
            <div class="alert alert-info">
              <i class="bi bi-envelope" aria-hidden="true"></i>
              <div>{{ __('messages.Pending email change to') }} {{ $pendingEmail }}. {{ __('messages.Check your inbox to confirm the change') }} {{ __('messages.Email pending description') }}</div>
            </div>
          @endif
          <x-field :label="__('messages.Current email address')" for="current_email">
            <input type="email" class="form-control" id="current_email" value="{{ $account->email }}" disabled>
          </x-field>
          <x-field :label="__('messages.New email address')" for="new_email" :hint="__('messages.Check your inbox to confirm the change')" :error="$errors->first('new_email')">
            <input type="email" class="form-control" id="new_email" name="new_email" value="{{ old('new_email', $pendingEmail) }}" aria-describedby="new_email-hint" required>
          </x-field>
          <x-field :label="__('messages.Current Password')" for="current_email_password">
            <input type="password" class="form-control" id="current_email_password" name="current_password" autocomplete="current-password" required>
          </x-field>
          <div class="wv-form-actions">
            <button type="submit" class="btn btn-primary">{{ __('messages.Send verification link') }}</button>
          </div>
        </div>
      </form>
    </x-section>

    <x-section id="account-password" :title="__('messages.Password')">
      <form class="card" action="{{ route('profile.password') }}" method="post">
        @csrf
        <div class="card-body wv-fields">
          <x-field :label="__('messages.Current Password')" for="current_password">
            <input type="password" name="current_password" id="current_password" class="form-control" autocomplete="current-password" required>
          </x-field>
          <x-field :label="__('messages.New Password')" for="new_password" :hint="__('messages.Password must be at least 10 characters with uppercase and a number')" :error="$errors->first('password')">
            <input type="password" name="password" id="new_password" class="form-control" autocomplete="new-password" aria-describedby="new_password-hint" required>
          </x-field>
          <x-field :label="__('messages.Confirm Password')" for="password_confirmation">
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" autocomplete="new-password" required>
          </x-field>
          <div class="wv-form-actions">
            <button type="submit" class="btn btn-primary">{{ __('messages.Change password') }}</button>
          </div>
        </div>
      </form>
    </x-section>

    <x-section id="account-two-factor" :title="__('messages.Two-factor authentication')">
      <div class="card">
        <div class="card-body">
          <span class="wv-status {{ $twoFactorEnabled ? 'is-on' : '' }}">{{ $twoFactorEnabled ? __('messages.Enabled') : __('messages.Disabled') }}</span>
        </div>

        @if (!$twoFactorEnabled && empty($twoFactorSecret))
          <form class="card-body wv-fields" action="{{ route('two-factor.enable') }}" method="post">
            @csrf
            <x-field :label="__('messages.Current Password')" for="enable_password">
              <input type="password" name="current_password" id="enable_password" class="form-control" autocomplete="current-password" required>
            </x-field>
            <div class="wv-form-actions">
              <button type="submit" class="btn btn-primary">{{ __('messages.Enable two-factor authentication') }}</button>
            </div>
          </form>
        @endif

        @if (!empty($twoFactorSecret))
          <div class="card-body wv-two-factor">
            @if (!empty($twoFactorQr))
              <div class="wv-setup-qr">{!! $twoFactorQr !!}</div>
            @endif
            <div>
              <p>{{ __('messages.Scan this QR code or use the setup key below') }}</p>
              <p class="mb-0"><strong>{{ __('messages.Setup Key') }}:</strong> <code>{{ $twoFactorSecret }}</code></p>
            </div>
          </div>
        @endif

        @if (!empty($twoFactorRecoveryCodes))
          <div class="card-body wv-fields">
            <div>
              <h3 class="mb-1">{{ __('messages.Recovery Codes') }}</h3>
              <p class="wv-card-note">{{ __('messages.Store these codes somewhere safe. Each code can be used once.') }}</p>
            </div>
            <ul class="wv-codes">
              @foreach ($twoFactorRecoveryCodes as $code)
                <li><code>{{ $code }}</code></li>
              @endforeach
            </ul>
          </div>
        @endif

        @if (!$twoFactorEnabled && !empty($twoFactorSecret))
          <form class="card-body wv-fields" action="{{ route('two-factor.confirm') }}" method="post">
            @csrf
            <x-field :label="__('messages.Authentication code')" for="two_factor_code" :error="$errors->first('code')">
              <input type="text" class="form-control" id="two_factor_code" name="code" inputmode="numeric" pattern="[0-9]*" required>
            </x-field>
            <div class="wv-form-actions">
              <button type="submit" class="btn btn-primary">{{ __('messages.Confirm and enable') }}</button>
            </div>
          </form>
        @endif

        @if ($twoFactorEnabled)
          <form class="card-body wv-fields" action="{{ route('two-factor.recovery') }}" method="post">
            @csrf
            <x-field :label="__('messages.Current Password')" for="regenerate_password">
              <input type="password" name="current_password" id="regenerate_password" class="form-control" autocomplete="current-password" required>
            </x-field>
            <div class="wv-form-actions">
              <button type="submit" class="btn btn-outline-secondary">{{ __('messages.Generate new recovery codes') }}</button>
            </div>
          </form>
          <form class="card-body wv-fields" action="{{ route('two-factor.disable') }}" method="post">
            @csrf
            <x-field :label="__('messages.Current Password')" for="disable_password">
              <input type="password" name="current_password" id="disable_password" class="form-control" autocomplete="current-password" required>
            </x-field>
            <div class="wv-form-actions">
              <button type="submit" class="btn btn-outline-danger">{{ __('messages.Disable two-factor authentication') }}</button>
            </div>
          </form>
        @endif
      </div>
    </x-section>

    <x-section id="account-delete" :title="__('messages.Delete your account')" :note="__('messages.Delete account description')">
      <form class="card" method="POST" id="delete-account-form" action="{{ route('deleteUser', ['id' => Auth::id()]) }}"
            data-wv-confirm="{{ __('messages.Delete account popup title') }}" data-wv-confirm-body="{{ implode("\n", $deleteWarnings) }}"
            data-wv-confirm-action="{{ __('messages.Delete account') }}" data-wv-confirm-danger>
        @csrf
        @method('DELETE')
        <div class="card-body wv-fields">
          <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
            <div>
              @foreach ($deleteWarnings as $warning)
                <div>@if ($loop->first)<strong>{{ $warning }}</strong>@else{{ $warning }}@endif</div>
              @endforeach
            </div>
          </div>
          @if (config('compliance.user_export_enabled'))
            <p>
              <a href="{{ route('exportAll') }}">{{ __('messages.Export all data') }}</a>
              {{ __('messages.Delete account export note') }}
            </p>
          @endif
          @error('delete_account')
            <div class="alert alert-danger">
              <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
              <div>{{ $message }}</div>
            </div>
          @enderror
          <x-field :label="__('messages.Type DELETE to confirm')" for="delete_confirmation" :error="$errors->first('delete_confirmation')">
            <input type="text" class="form-control" id="delete_confirmation" name="delete_confirmation" value="{{ old('delete_confirmation') }}" autocomplete="off" autocapitalize="characters" spellcheck="false" required>
          </x-field>
          <x-field :label="__('messages.Current Password')" for="delete_current_password">
            <input type="password" class="form-control" id="delete_current_password" name="current_password" autocomplete="current-password" required>
          </x-field>
          @if ($twoFactorEnabled)
            <x-field :label="__('messages.Authentication code')" for="delete_2fa_code" :hint="__('messages.Delete account two-factor description')" :error="$errors->first('delete_2fa_code')">
              <input type="text" class="form-control" id="delete_2fa_code" name="delete_2fa_code" inputmode="text" autocomplete="one-time-code" placeholder="{{ __('messages.auth.code_placeholder') }}" aria-describedby="delete_2fa_code-hint" required>
            </x-field>
          @endif
          <div class="wv-form-actions">
            <button type="submit" class="btn btn-danger">{{ __('messages.Delete account') }}</button>
          </div>
        </div>
      </form>
    </x-section>
  </div>
</div>
@endsection
