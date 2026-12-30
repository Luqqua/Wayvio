{{-- Who sends the declaration. Expects: $user (null for a guest), $emailLabel. The account tells if someone else has signed in since. --}}
<x-auth-field id="name" name="name" :label="__('contract.labels.name')" value="{{ old('name', $user?->name) }}" maxlength="120" required autocomplete="name" />
<x-auth-field id="email" name="email" type="email" :label="$user ? $emailLabel : __('contract.guest.email')" value="{{ old('email', $user?->email) }}" maxlength="255" required autocomplete="email" />
@if($user)
    <input type="hidden" name="account" value="{{ $user->id }}">
@endif
