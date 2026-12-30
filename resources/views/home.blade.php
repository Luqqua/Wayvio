<!doctype html>
@php
  $GLOBALS['themeName'] = config('advanced-config.home_theme');
  $locale = (string) app()->getLocale();
  $isGerman = str_starts_with($locale, 'de');
  $homeLocale = $isGerman ? 'de' : 'en';
  $homeUrl = wayvioHomeUrl($homeLocale);
  $registerEnabled = app(\App\Services\Security\RegistrationGate::class)->isOpen();

  $metaDescription = __('Choose blocks, stack them, done in 5 minutes. Your own website or link-in-bio page, start for free, hosted in Germany.');

  $formatPrice = static function ($amount) use ($isGerman): string {
      $value = max(0, (int) $amount) / 100;
      return $isGerman
          ? number_format($value, 2, ',', '.')
          : number_format($value, 2, '.', ',');
  };

  $plans = collect(config('tiers.plans', []))->keyBy('slug');
  $orderedPlans = collect(config('tiers.order', ['free', 'basic', 'pro', 'agency']))
      ->map(fn ($slug) => $plans->get($slug))
      ->filter();

  $registerTarget = route('register', ['lang' => $homeLocale]);

  // Language toggle URLs for the landing page
  $currentUrlBase = url()->current();
  $langToggleDE = $currentUrlBase . '?lang=de';
  $langToggleEN = $currentUrlBase . '?lang=en';

  $navLocale = $homeLocale;
  $footerLocale = $locale;
  $sectionBase = '';
  $languageUrls = ['de' => $langToggleDE, 'en' => $langToggleEN];

  $planNames = [
      'free' => $plans->get('free')['name'] ?? 'Free',
      'basic' => $plans->get('basic')['name'] ?? 'Basic',
      'pro' => $plans->get('pro')['name'] ?? 'Pro',
      'agency' => $plans->get('agency')['name'] ?? 'Agency',
  ];
  $pageHost = str_replace(['http://', 'https://'], '', url(''));

  // Blocks of the sketch in the hero, in the order of the shelf
  $sketchBlocks = [
      'links' => __('Links'),
      'hours' => __('Opening hours'),
      'menu' => __('Menu'),
      'map' => __('Map'),
      'reviews' => __('Reviews'),
      'form' => __('Contact form'),
      'video' => __('Video'),
  ];
  $sketchPage = ['hours', 'links', 'map', 'form', 'video'];

  $legalTools = [
      ['title' => __('Imprint'), 'copy' => __('You enter your details. Wayvio creates the imprint and links it at the bottom of your page.')],
      ['title' => __('Privacy notice'), 'copy' => __('Created from the features you actually use.')],
      ['title' => __('Consent'), 'copy' => __('Services like Instagram or YouTube only load once your visitors agree.')],
  ];

  $questions = [
      __('Does the :free plan stay free?', $planNames) => __('Yes. It includes one hub, that is what your page is called at Wayvio, with up to :count blocks. The Wayvio logo is then shown at the bottom of the page.', ['count' => max(1, (int) ($plans->get('free')['limits']['max_links_per_page'] ?? 10))]),
      __('Do I need to know how to code?') => __('No. You choose ready-made blocks, fill them in and drag them into the order you want.'),
      __('Do I build a link in bio or a website with it?') => __('Both. Your page can be a few links, or opening hours, a menu and a contact form. It always stays one page to scroll, without subpages of its own.'),
      __('Can I use my own domain?') => __('Yes, from the :pro plan, for example www.yourname.com. Without your own domain, your page is at :address.', $planNames + ['address' => $pageHost . '/' . __('yourname')]),
      __('Does my page appear on Google?') => __('With :pro and :agency you can open it to search engines. With :free and :basic it does not appear there.', $planNames),
      __('Are imprint and privacy notice included?') => __('Yes. You enter your details, Wayvio creates both pages and links them at the bottom of your page. You check yourself whether everything is correct.'),
      __('How do I cancel?') => __('In your account or with “Cancel contracts here” at the bottom of the page, to the end of the month you have paid for. Your plan stays active until then.'),
  ];

  $steps = [
      __('Choose a name') => __('Create your account and pick your address.'),
      __('Stack blocks') => __('Fill them in and choose a template to match.'),
      __('Publish') => __('Share the link or print the QR code.'),
  ];

  $helpRoute = $isGerman ? 'help.index' : 'help.en.index';
  $previewImage = 'assets/landingpage/preview-' . $homeLocale . '.png';
  $shareImage = file_exists(base_path('assets/wayvio/images/') . findFile('avatar'))
      ? asset('assets/wayvio/images/' . findFile('avatar'))
      : asset($previewImage) . '?v=' . filemtime(base_path($previewImage));
@endphp
<html lang="{{ $locale }}">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
@if(env('CUSTOM_META_TAGS') == 'true' and config('advanced-config.title') != '')
  <title>{{ config('advanced-config.title') }}</title>
@else
  <title>{{ config('app.name') }} - {{ __('Website builder & link-in-bio tool') }}</title>
@endif

<meta name="description" content="{{ strip_tags($metaDescription) }}">
<meta name="robots" content="index,follow">
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:url" content="{{ url('') }}">
<meta property="og:type" content="website">
<meta property="og:title" content="{{ config('app.name') }} - {{ __('Website builder & link-in-bio tool') }}">
<meta property="og:locale" content="{{ $isGerman ? 'de_DE' : 'en_US' }}">
<meta property="og:description" content="{{ strip_tags($metaDescription) }}">
<meta property="og:image" content="{{ $shareImage }}">
<meta name="twitter:card" content="summary_large_image">
<meta property="twitter:domain" content="{{ url('') }}">
<meta property="twitter:url" content="{{ url('') }}">
<meta name="twitter:title" content="{{ config('app.name') }} - {{ __('Website builder & link-in-bio tool') }}">
<meta name="twitter:description" content="{{ strip_tags($metaDescription) }}">
<meta name="twitter:image" content="{{ $shareImage }}">
@if(file_exists(base_path('assets/wayvio/images/').findFile('favicon')))
  <link rel="icon" type="image/png" href="{{ asset('assets/wayvio/images/'.findFile('favicon')) }}">
@else
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/wayvio/images/logo.svg') }}">
@endif

@include('layouts.public-styles')
</head>
<body>
@include('layouts.public-nav')

<main id="main" tabindex="-1">
<section class="hero">
  <div class="container">
    <div class="hero-words">
      <h1 class="hero-title">{{ __('Your page, block by block.') }}</h1>
      <p class="hero-sub">{{ __('Wayvio is a website builder and link-in-bio tool in one. Choose blocks, stack them, done in 5 minutes.') }}</p>
      @if($registerEnabled)
        @include('landing.claim', ['claimId' => 'claim-hero', 'claimButton' => 'btn-accent'])
      @endif
      <p class="hero-more"><a href="#showcase" class="btn btn-ghost btn-lg">{{ __('View examples') }}</a></p>
      <p class="hero-note">{{ __('The Free plan stays free. Hosted in Germany, no coding required.') }}</p>
    </div>

    {{-- Without JavaScript the shelf stays a picture: its buttons are switched on by the script below --}}
    <div class="stage" data-added="{{ __(':block added') }}" data-removed="{{ __(':block removed') }}">
      <ul class="shelf" aria-label="{{ __('Blocks to try out') }}">
        @foreach($sketchBlocks as $block => $blockName)
          <li><button type="button" class="shelf-block of-{{ $block }}" data-add="{{ $block }}" aria-pressed="{{ in_array($block, $sketchPage, true) ? 'true' : 'false' }}" disabled>{{ $blockName }}</button></li>
        @endforeach
      </ul>
      <div class="stack" role="img" aria-label="{{ __('Sketch: a page stacked from blocks') }}">
        <div class="stack-page">
          <div class="block block-head"><i></i><span><b>{{ __('Your name') }}</b><span>{{ __('What you do') }}</span></span></div>
          @foreach($sketchPage as $block)
            @include('landing.block', ['lifted' => $loop->first])
          @endforeach
        </div>
      </div>
      <p class="sr-only" role="status"></p>
      @foreach(array_diff(array_keys($sketchBlocks), $sketchPage) as $block)
        <template>@include('landing.block', ['lifted' => false])</template>
      @endforeach
    </div>
  </div>
</section>
<script>
  // A click on the shelf puts the block on the page or takes it off again
  (() => {
    const stage = document.querySelector('.stage');
    const page = stage.querySelector('.stack-page');
    const status = stage.querySelector('[role="status"]');
    const calm = matchMedia('(prefers-reduced-motion: reduce)');
    const blocks = {};
    page.querySelectorAll('[data-block]').forEach((block) => { blocks[block.dataset.block] = block; });
    stage.querySelectorAll('template').forEach((template) => {
      const block = template.content.firstElementChild;
      blocks[block.dataset.block] = block;
    });
    stage.querySelectorAll('[data-add]').forEach((button) => { button.disabled = false; });

    stage.addEventListener('click', (event) => {
      const button = event.target.closest('[data-add]');
      if (!button) { return; }
      const block = blocks[button.dataset.add];
      const add = button.getAttribute('aria-pressed') !== 'true';
      const before = new Map([...page.children].map((child) => [child, child.getBoundingClientRect().top]));
      page.querySelector('.is-lifted')?.classList.remove('is-lifted');
      button.setAttribute('aria-pressed', String(add));
      if (add) {
        block.classList.add('is-lifted');
        page.firstElementChild.after(block);
      } else {
        block.remove();
      }
      status.textContent = (add ? stage.dataset.added : stage.dataset.removed).replace(':block', button.textContent);
      if (calm.matches) { return; }
      const timing = { duration: 220, easing: 'cubic-bezier(.2, .8, .2, 1)' };
      [...page.children].forEach((child) => {
        if (!before.has(child)) {
          child.animate([{ transform: 'translateX(-2.5rem)', opacity: 0 }, { transform: 'none', opacity: 1 }], timing);
          return;
        }
        const moved = before.get(child) - child.getBoundingClientRect().top;
        if (moved) { child.animate([{ transform: `translateY(${moved}px)` }, { transform: 'none' }], timing); }
      });
    });
  })();
</script>

<section class="section on-petrol" id="showcase">
  <div class="container">
    <div class="section-head">
      <h2 class="section-title">{{ __('Link in bio or a whole website.') }}</h2>
      <p class="section-sub">{{ __('Three example pages, built with Wayvio.') }}</p>
    </div>
    <div class="examples">
      <figure class="example is-narrow">
        <x-landing-shot name="example-link-in-bio" width="780" height="1484" :alt="__('Example page of an illustrator with a profile picture, four links and social media icons')" />
        <figcaption><b>{{ __('Link in Bio') }}</b>{{ __('All your links in one place, in your colors.') }}</figcaption>
      </figure>
      <figure class="example">
        <x-landing-shot name="example-cafe" width="1520" height="1400" :narrow="[780, 1480]" :alt="__('Example page of a café with table booking, opening hours and menu')" />
        <figcaption><b>{{ __('Café') }}</b>{{ __('Opening hours, menu and directions on one page.') }}</figcaption>
      </figure>
      <figure class="example">
        <x-landing-shot name="example-joinery" width="1520" height="1240" :narrow="[780, 1480]" :alt="__('Example page of a joinery with a call button and benefits')" />
        <figcaption><b>{{ __('Trades') }}</b>{{ __('Call, fixed prices and a form for requests.') }}</figcaption>
      </figure>
      @if($registerEnabled)
        <div class="examples-end">
          <p>{{ __('A different page, the same blocks.') }}</p>
          <a href="{{ $registerTarget }}" class="btn btn-accent btn-lg">{{ __('Start for free') }}</a>
        </div>
      @endif
    </div>
  </div>
</section>

<section class="section" id="features">
  <div class="container">
    <div class="section-head">
      <h2 class="section-title">{{ __('Everything your page needs.') }}</h2>
    </div>
    <div class="features">
      <article class="feature is-full is-mint">
        <div class="feature-text">
          <h3>{{ __('Stack blocks instead of building layouts') }}</h3>
          <p>{{ __('Pick a block, fill it in and drag it into place. Next to it you see what your page looks like.') }}</p>
        </div>
        <div class="feature-shot"><x-landing-shot name="blocks" width="2112" height="1280" :narrow="[860, 1156]" :alt="__('List of blocks in the dashboard with a preview of the page next to it')" /></div>
      </article>
      <article class="feature is-wide is-templates">
        <div class="feature-text">
          <h3>{{ __('Start with a template') }}</h3>
          <p>{{ __('Every plan includes all templates. Some have fixed colors, others you adjust yourself.') }}</p>
        </div>
        <div class="feature-shot">
          <x-landing-shot name="template-navy" width="780" height="1060" :alt="__('Example page of a photo studio in a dark blue template')" />
          <x-landing-shot name="template-mist" width="780" height="1060" :alt="__('The same page in a light grey template')" />
        </div>
      </article>
      <article class="feature is-name">
        <div class="feature-text">
          <h3>{{ __('Under your own name') }}</h3>
          <p>{{ __('Without the Wayvio logo from :basic, with your own domain from :pro.', $planNames) }}</p>
        </div>
        <div class="feature-shot">
          <x-landing-shot name="example-link-in-bio" width="780" height="1484" />
          <x-landing-shot name="domain" width="868" height="172" :front="true" :alt="__('Connected domain with the status “Active & secure”')" />
        </div>
      </article>
      <article class="feature">
        <div class="feature-text">
          <h3>{{ __('Requests in your inbox') }}</h3>
          <p>{{ __('From :basic, you read messages from your contact form right in the dashboard.', $planNames) }}</p>
        </div>
        <div class="feature-shot"><x-landing-shot name="inbox" width="868" height="512" :alt="__('Inbox with four messages, two of them unread')" /></div>
      </article>
      <article class="feature is-wide">
        <div class="feature-text">
          <h3>{{ __('Numbers without cookies') }}</h3>
          <p>{{ __('See how often your page is viewed and what people click.') }}</p>
        </div>
        <div class="feature-shot"><x-landing-shot name="analytics" width="1368" height="736" :alt="__('Chart of page views over 30 days')" /></div>
      </article>
    </div>
    <p class="features-also"><b>{{ __('Also included:') }}</b> {{ __('QR code, digital business card, customer reviews and content from YouTube, Instagram, Spotify, Google Maps and Calendly.') }}</p>
  </div>
</section>

<section class="section legal" id="legal">
  <div class="container legal-grid">
    <div>
      <h2 class="section-title">{{ __('Built with imprint and privacy in mind.') }}</h2>
      <dl class="facts">
        @foreach($legalTools as $legalTool)
          <div>
            <dt>{{ $legalTool['title'] }}</dt>
            <dd>{{ $legalTool['copy'] }}</dd>
          </div>
        @endforeach
      </dl>
      <p class="legal-note"><strong>{{ __('Note:') }}</strong> {{ __('The tools are a support. Wayvio assumes no liability for completeness or accuracy. The final review of your information is your responsibility.') }}</p>
    </div>
    {{-- The two languages show different excerpts here, so their descriptions differ as well --}}
    <div class="overlap">
      <x-landing-shot name="legal" width="1336" height="1280" :narrow="[716, 1120]" :alt="__('Form for the details in the imprint')" />
      @if($isGerman)
        <x-landing-shot name="legal-front" width="780" height="860" :front="true" alt="Hinweis auf einer Seite: Externe Medien nur nach Zustimmung" />
      @else
        <x-landing-shot name="legal-front" width="696" height="600" :front="true" alt="Finished imprint with provider and contact details" />
      @endif
    </div>
  </div>
</section>

<section class="section on-petrol agencies" id="agencies">
  <div class="container">
    <div class="agencies-head">
      <div>
        <h2 class="section-title">{{ __('White-label for agencies and managements.') }}</h2>
        <p class="section-sub">{{ __('Your domain, your logo, your price. Visitors see your brand instead of Wayvio, and you manage all client pages in one place.') }}</p>
      </div>
      <a href="#pricing" class="btn btn-accent btn-lg">{{ __('See the :plan plan', ['plan' => $planNames['agency']]) }}</a>
    </div>
    <div class="overlap">
      <x-landing-shot name="agency" width="2128" height="1290" :narrow="[780, 1120]" :alt="__('Hub management of an agency with client pages under its own domain')" />
      <x-landing-shot name="agency-client" width="780" height="1040" :front="true" :alt="__('Bottom of a client page with the logo of the agency instead of Wayvio')" />
    </div>
  </div>
</section>

<section class="section pricing" id="pricing">
  <div class="container">
    <div class="section-head">
      <h2 class="section-title">{{ __('Start free. Grow when you are ready.') }}</h2>
      <p class="section-sub">{{ __('Four plans, transparent pricing. Cancel any month.') }}</p>
    </div>

    <div class="sheet price-grid">
      @foreach($orderedPlans as $plan)
        @php
          $slug = $plan['slug'] ?? '';
          $isFreePlan = $slug === 'free' || ($plan['price_1m'] ?? 0) == 0;
          $isProPlan = ($slug === 'pro');
          $priceRaw = $formatPrice($plan['price_1m'] ?? 0);
          $sep = $isGerman ? ',' : '.';
          $priceParts = explode($sep, $priceRaw, 2);
          $priceInt = $priceParts[0] ?? '0';
          $priceDec = isset($priceParts[1]) ? $sep . $priceParts[1] : ($sep . '00');
          $name = $plan['name'] ?? ucfirst($slug);
          $blockCount = max(1, (int) ($plan['limits']['max_links_per_page'] ?? 10));
          $planFeatures = match($slug) {
            'free' => [
              __('1 hub included'),
              __('Up to :count blocks per hub', ['count' => $blockCount]),
              __('Drag-and-drop block editor'),
              __('Header and hero blocks'),
              __('Basic analytics'),
            ],
            'basic' => [
              __('Everything in Free, plus:'),
              __('Up to :count blocks per hub', ['count' => $blockCount]),
              __('Contact forms (90-day submission history)'),
              __('Remove Wayvio branding'),
              __('Advanced analytics (90-day history)'),
            ],
            'pro' => [
              __('Everything in Basic, plus:'),
              __('Own domain'),
              __('Full SEO control (meta tags)'),
              __('UTM parameter analysis'),
              __('365-day analytics retention'),
              __('Form submissions (365-day history)'),
            ],
            'agency' => [
              __('Everything in Pro, plus:'),
              __(':count hubs included, up to :max total', ['count' => $plan['included_hubs'] ?? 2, 'max' => $plan['max_hubs'] ?? 10]),
              __('White-label: your domain and logo for all hubs'),
              __('Managed hubs for teams and clients'),
            ],
            default => [],
          };
          $desc = match($slug) {
            'free' => __('Ideal to get to know Wayvio.'),
            'basic' => __('For creators who take their branding seriously.'),
            'pro' => __('Perfect for professionals and growing brands.'),
            'agency' => __('The complete solution for teams and agencies.'),
            default => '',
          };
        @endphp
        <article class="price {{ $isProPlan ? 'featured' : '' }}">
          <h3 class="price-name">{{ $name }}@if($isProPlan)<span class="price-tag">{{ __('Popular') }}</span>@endif</h3>
          <p class="price-amount"><sup>€</sup><b>{{ $isFreePlan ? '0' : $priceInt }}</b>{{ $isFreePlan ? ($sep.'00') : $priceDec }} / {{ __('month') }}</p>
          <p class="price-per">{{ $isFreePlan ? __('Free forever') : __('Billed monthly') }}</p>
          <p class="price-desc">{{ $desc }}</p>
          <ul class="price-list">
            @foreach($planFeatures as $feature)
              <li>{{ $feature }}</li>
            @endforeach
          </ul>
          @if($registerEnabled)
            <a href="{{ $registerTarget }}" class="btn {{ $isProPlan ? 'btn-accent' : 'btn-ghost' }}">{{ $isFreePlan ? __('Start for free') : __('Get started') }}</a>
          @endif
        </article>
      @endforeach
    </div>
  </div>
</section>

<section class="section" id="faq">
  <div class="container faq-grid">
    <div>
      <h2 class="section-title">{{ __('Frequently asked questions') }}</h2>
      @if(Route::has($helpRoute))
        <p class="section-sub">{!! __('You find more answers in the :link.', ['link' => '<a class="text-link" href="' . e(route($helpRoute)) . '">' . e(__('Help center')) . '</a>']) !!}</p>
      @endif
    </div>
    <div class="faq">
      @foreach($questions as $question => $answer)
        <details>
          <summary>{{ $question }}<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></summary>
          <p>{{ $answer }}</p>
        </details>
      @endforeach
    </div>
  </div>
</section>

<section class="section on-teal closing" id="start">
  <div class="container">
    <div class="section-head">
      <h2 class="section-title">{{ __('Done in 5 minutes.') }}</h2>
    </div>
    <ol class="steps">
      @foreach($steps as $step => $stepCopy)
        <li><b>{{ $step }}</b><p>{{ $stepCopy }}</p></li>
      @endforeach
    </ol>
    @if($registerEnabled)
      @include('landing.claim', ['claimId' => 'claim-end', 'claimButton' => 'btn-primary'])
    @endif
  </div>
</section>
</main>

@include('layouts.public-footer')
</body>
</html>
