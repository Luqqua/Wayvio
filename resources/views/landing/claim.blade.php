{{-- Name for the new page. Goes into the registration as a plain GET form. Expects: $claimId, $claimButton, $homeLocale. --}}
<form class="claim" method="GET" action="{{ route('register') }}">
  <input type="hidden" name="lang" value="{{ $homeLocale }}">
  <label for="{{ $claimId }}">{{ __('Your page name') }}</label>
  <div class="claim-row">
    <span class="claim-field">
      <span id="{{ $claimId }}-host">{{ str_replace(['http://', 'https://'], '', url('')) }}/</span>
      <input type="text" id="{{ $claimId }}" name="littlelink_name" placeholder="{{ __('yourname') }}" maxlength="50" pattern="[\p{L}0-9_\-]+" title="{{ __('Letters, numbers, hyphens and underscores') }}" aria-describedby="{{ $claimId }}-host" autocomplete="off" autocapitalize="none" spellcheck="false">
    </span>
    <button type="submit" class="btn {{ $claimButton }} btn-lg">{{ __('Start for free') }}</button>
  </div>
</form>
