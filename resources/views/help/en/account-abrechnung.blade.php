@extends('help.article-layout')
@section('meta_title', 'Account & Billing — plan, invoices, 2FA & cancellation | ' . config('app.name'))
@section('meta_description', 'Upgrade or downgrade plan, download invoices, change payment method, set up two-factor authentication and cancel.')
@section('breadcrumb_trail')<span class="here">Account &amp; Billing</span>@endsection
@section('art_title')Account & Billing — plan, invoices, security and cancellation.@endsection
@section('art_lede')
  Everything about your {{ config('app.name') }} account: upgrade or downgrade plans, download invoices, update payment method, set up two-factor authentication and cancel your account if needed.
@endsection
@section('content')
  <h2 id="plan-change">Upgrading or downgrading plans</h2>
  <p>Manage your plan under <strong>Subscription</strong>. There you can see your current plan, all available options and the next billing date. Billing is monthly.</p>
  <h3>Upgrade</h3>
  <p>Upgrades take effect immediately. You pay pro-rata for the remaining days of the current billing period.</p>
  <h3>Downgrade</h3>
  <p>Downgrades take effect at the end of the current billing period. Until then you retain all features of your current plan. Make sure your page still fits the new plan, e.g. your own domain or the number of blocks. Form submissions and analytics data beyond the new plan are no longer visible after the downgrade. Save such data beforehand — form submissions are deleted after 30 days.</p>
  <h2 id="invoices">Payment &amp; invoices</h2>
  <p>Under <strong>Subscription → Payment &amp; invoices</strong> you can see your payments, download invoices as PDF and change your payment method.</p>
  <h2 id="2fa">Two-factor authentication (2FA)</h2>
  <p>Two-factor authentication protects your account even if someone knows your password. You switch it on and off under <strong>Settings</strong>.</p>
  <div class="callout warn"><div class="ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div><div><p class="callout-title">Store recovery codes safely</p><p>If you lose your device and have no recovery codes, you may lose access to your account. Store the codes in a password manager or print and secure them.</p></div></div>
  <h2 id="cancellation">Cancel your subscription or delete your account</h2>
  <p>You cancel your subscription under <strong>Subscription → Cancel subscription</strong> or with <strong>Cancel contracts here</strong> at the bottom of the website. It ends with the current billing period, until then you keep full access and can take the cancellation back under <strong>Subscription</strong>.</p>
  <p><strong>Cancel for a later date.</strong> You can also choose a date within the next 11 months. Until then your subscription renews as usual, after that it runs to the end of the month you have paid for. The confirmation tells you the exact end and the last charge. Another cancellation can only bring the end forward. For a later end, take the cancellation back and cancel again.</p>
  <p><strong>Withdraw from a purchase or upgrade.</strong> As a consumer you can withdraw within 14 days without giving a reason, under <strong>Subscription → Withdraw from contract here</strong> or by email. We confirm receipt by email immediately.</p>
  <p><strong>Cancel or withdraw without signing in.</strong> All you need is your name and the email address of your account. This also works while you are signed in to another account. The confirmation always goes to this address. If someone else has cancelled for you, take the cancellation back right from that email.</p>
  <p><strong>Your customer number</strong> is in the emails about your subscription, under <strong>Subscription</strong> and in the <strong>Settings</strong>. Mention it when you write to us, so that we find your account faster.</p>
  <p>You delete your account under <strong>Settings → Delete your account</strong>. This also ends a running subscription immediately, and all data is permanently deleted.</p>
@endsection
@section('related')
  <li><a href="{{ route('help.en.quickstart.user') }}"><b>Quick start for users</b><span>Getting Started · 5 min · Step-by-step</span></a></li>
  <li><a href="{{ route('help.en.quickstart.agency') }}"><b>Quick start for agencies</b><span>Agency · 8 min · Step-by-step</span></a></li>
  <li><a href="{{ route('help.en.faq') }}"><b>FAQ</b><span>Q&amp;A · All answers</span></a></li>
@endsection
