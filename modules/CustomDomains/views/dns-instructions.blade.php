@php
    $dnsAiPromptSource = <<<'EOT'
I want to set up a CNAME DNS record for my domain so it connects to a web app.

What I need:
- Record type: CNAME
- Target/Value: :target
- My full domain: :domain

Please help me:
1. Figure out exactly what to enter in the Host/Name field in my DNS provider's dashboard for :domain (this varies by provider – some want the full domain, some want just the part before my main registered domain).
2. Walk me through, step by step, where to click in my provider's control panel to add this CNAME record.
3. If I also want visitors who type just my bare root domain (with nothing in front of it) to reach my page too, help me set up a URL redirect ("domain forwarding") from the root domain to :domain – this is a separate, optional step at my provider.

Important things to watch out for:
- If my DNS provider is Cloudflare: the CNAME record must be set to "DNS only" (grey cloud icon), not "Proxied" (orange cloud) – otherwise the traffic gets double-proxied through two different Cloudflare setups and SSL breaks.
- If there's already a CAA record on my domain, make sure it allows "letsencrypt.org" as a certificate authority, otherwise my SSL certificate can't be issued.
- Make sure no other record (A, AAAA, or CNAME) already exists for this exact host – otherwise the CNAME can't be created; I may need to delete an existing record first.
- After the DNS record is live, it can take a few minutes up to about 30 minutes for it to be detected. SSL is then issued automatically and can take a few more minutes on top.

Please ask me which DNS provider I'm using if you need to know, and then guide me through the exact steps.
EOT;
    $dnsAiPrompt = str_replace(':target', 'customers.wayvio.de', __($dnsAiPromptSource));
@endphp

<x-section id="domain-setup" :title="__('Set up a custom domain')" :note="__('This usually takes about 5 minutes, but can take up to 30 minutes.')">
  <div class="card">
    <ol class="card-body wv-guide">
      <li>
        <p>{{ __('Choose what your domain should look like. All of these work:') }}</p>
        <ul>
          <li><code>{{ __('www.yourdomain.com') }}</code> — {{ __('the most common choice') }}</li>
          <li><code>{{ __('subdomain.yourdomain.com') }}</code> ({{ __('e.g.') }} <code>{{ __('shop.yourdomain.com') }}</code>, <code>{{ __('hub.yourdomain.com') }}</code>) — {{ __('your own name on a subdomain, your main domain stays free for other uses') }}</li>
          <li><code>{{ __('www.subdomain.yourdomain.com') }}</code> — {{ __('a combination of both') }}</li>
        </ul>
        <p class="wv-card-note">{{ __('A bare root domain on its own (:root, with nothing in front of it) cannot be connected directly — always use a subdomain like the ones above.', ['root' => __('yourdomain.com')]) }}</p>
      </li>
      <li>
        <p>{{ __('Create a CNAME record at your DNS provider for exactly the name you chose in step 1:') }}</p>
        <div class="table-responsive" tabindex="0" role="region" aria-label="CNAME">
          <table class="table">
            <thead>
              <tr>
                <th scope="col">{{ __('Your choice') }}</th>
                <th scope="col">{{ __('Host / Name field at your provider') }}</th>
                <th scope="col">{{ __('Target') }}</th>
              </tr>
            </thead>
            <tbody>
              @foreach (['www.yourdomain.com' => 'www', 'shop.yourdomain.com' => 'shop', 'www.shop.yourdomain.com' => 'www.shop'] as $example => $host)
                <tr>
                  <td><code>{{ __($example) }}</code></td>
                  <td><code>{{ $host }}</code></td>
                  <td><strong>customers.wayvio.de</strong></td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <p class="wv-card-note">{{ __('Make sure no other record exists for this host – otherwise the CNAME cannot be created.') }}</p>
      </li>
      <li>
        <p>{{ __('Save the domain in Wayvio – exactly as you spelled it in step 1. The status may initially show as “pending” – this is normal.') }}</p>
        <p class="wv-card-note">{{ __('Only one domain per area (agency or hub) is allowed. Remove the existing domain before adding a new one.') }}</p>
      </li>
      <li>
        <p>{{ __('Click Verify once the DNS change has propagated (usually a few minutes, can take up to 30 minutes).') }}</p>
      </li>
      <li>
        <p>{{ __('Publish the page that the domain points to.') }}</p>
        <p class="wv-card-note">{{ __('A domain only delivers content once the connected page is published. While it is unpublished, visitors get an error page - and so do you, because being logged in only counts on the Wayvio address.') }}</p>
      </li>
      <li>
        <p>{{ __('Optional: set up a redirect for the bare root domain.') }}</p>
        <p class="wv-card-note">{{ __('So visitors who type :root without anything in front of it also reach your page, set up a URL redirect (sometimes called “domain forwarding”) at your provider from :root to the domain you set up in step 1. This happens entirely at your provider – Wayvio is not involved.', ['root' => __('yourdomain.com')]) }}</p>
      </li>
    </ol>
    <div class="card-footer wv-guide-foot">
      <button type="button" class="btn btn-outline-secondary" data-wv-dns-prompt="{{ $dnsAiPrompt }}" data-placeholder="{{ __('yourdomain.com') }}" data-copied="{{ __('Copied!') }}">
        <i class="bi bi-files" aria-hidden="true"></i>{{ __('Copy setup prompt for AI assistant') }}
      </button>
      <p class="wv-card-note">{{ __('Paste this into ChatGPT, Claude, or any AI assistant to get step-by-step help for your specific DNS provider.') }}</p>
    </div>
  </div>
</x-section>
