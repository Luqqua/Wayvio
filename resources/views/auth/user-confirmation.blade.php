<x-guest-layout>
    @php
        $isGerman = str_starts_with(strtolower((string) app()->getLocale()), 'de');
        $domain = str_replace(['http://', 'https://'], '', url(''));
    @endphp

    <div class="mb-4 text-sm text-gray-600">
        @if ($isGerman)
            <h2>Ein neuer Benutzer hat sich auf {{ $domain }} registriert und wartet auf Bestätigung.</h2>
            <p>
                Der Benutzer <i>{{ $user }}</i> (<i>{{ $email }}</i>) hat ein neues Konto auf {{ url('') }} registriert und wartet auf die Freischaltung durch einen Administrator.
            </p>
            <p>Freischalten kannst du das Konto im internen Admin: Admin Ops, Bereich „Users“, nach der E-Mail-Adresse suchen, „Update user state“ mit dem Status „no (active)“.</p>
        @else
            <h2>A new user has registered on {{ $domain }} and is awaiting verification.</h2>
            <p>
                The user <i>{{ $user }}</i> (<i>{{ $email }}</i>) has registered a new account on {{ url('') }} and is awaiting confirmation by an admin.
            </p>
            <p>You can activate the account in the internal admin: Admin Ops, area “Users”, search for the e-mail address, “Update user state” with the status “no (active)”.</p>
        @endif
    </div>

    @include('emails.partials.footer')
</x-guest-layout>
