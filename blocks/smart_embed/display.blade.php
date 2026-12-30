@php
    $serviceDefinitions = [
        'youtube' => [
            'name' => 'YouTube',
            'badge' => 'YT',
            'ratio' => '16 / 9',
            'min_height' => 220,
            'allow' => 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share',
            'consent_provider' => 'youtube',
        ],
        'instagram' => [
            'name' => 'Instagram',
            'badge' => 'IG',
            'ratio' => '3 / 5',
            'min_height' => 760,
            'allow' => '',
            'consent_provider' => 'instagram',
        ],
        'google_maps' => [
            'name' => 'Google Maps',
            'badge' => 'MAP',
            'ratio' => '16 / 9',
            'min_height' => 240,
            'allow' => 'geolocation',
            'consent_provider' => 'google_maps',
        ],
        'spotify' => [
            'name' => 'Spotify',
            'badge' => 'SP',
            'ratio' => '16 / 9',
            'min_height' => 352,
            'allow' => 'autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture',
            'consent_provider' => 'spotify',
        ],
        'calendly' => [
            'name' => 'Calendly',
            'badge' => 'CA',
            'ratio' => '3 / 5',
            'min_height' => 780,
            'allow' => '',
            'consent_provider' => 'calendly',
        ],
        'tally' => [
            'name' => 'Tally',
            'badge' => 'TA',
            'ratio' => '4 / 5',
            'min_height' => 520,
            'allow' => '',
            'consent_provider' => 'tally',
        ],
        'gumroad' => [
            'name' => 'Gumroad',
            'badge' => 'GR',
            'ratio' => '4 / 5',
            'min_height' => 520,
            'allow' => '',
            'consent_provider' => 'gumroad',
        ],
        'kit' => [
            'name' => 'Kit',
            'badge' => 'KT',
            'ratio' => '4 / 5',
            'min_height' => 300,
            'allow' => '',
            'consent_provider' => 'kit',
        ],
        'resmio_booking' => [
            'name' => __('messages.smart_embed.name.resmio_booking'),
            'badge' => 'RS',
            'ratio' => '43 / 60',
            'min_height' => 600,
            'allow' => '',
            'consent_provider' => 'resmio',
        ],
        'resmio_menu' => [
            'name' => __('messages.smart_embed.name.resmio_menu'),
            'badge' => 'RM',
            'ratio' => '4 / 5',
            'min_height' => 805,
            'allow' => '',
            'consent_provider' => 'resmio',
        ],
    ];

    $serviceKey = is_string($link->embed_service ?? null) ? strtolower(trim($link->embed_service)) : '';
    $service = $serviceDefinitions[$serviceKey] ?? null;
    $embedId = is_string($link->embed_id ?? null) ? trim($link->embed_id) : '';

    $buildUrlsFromId = static function (string $service, string $embedId): ?array {
        if ($service === 'youtube') {
            if (preg_match('/^[A-Za-z0-9_-]{11}$/', $embedId) === 1) {
                return [
                    'embed_url' => 'https://www.youtube-nocookie.com/embed/' . $embedId,
                    'source_url' => 'https://www.youtube.com/watch?v=' . rawurlencode($embedId),
                ];
            }

            if (preg_match('/^playlist:([A-Za-z0-9_-]{10,})$/', $embedId, $matches) === 1) {
                return [
                    'embed_url' => 'https://www.youtube-nocookie.com/embed/videoseries?list=' . rawurlencode($matches[1]),
                    'source_url' => 'https://www.youtube.com/playlist?list=' . rawurlencode($matches[1]),
                ];
            }

            return null;
        }

        if ($service === 'google_maps') {
            if (preg_match('/^pb:(.+)$/', $embedId, $matches) === 1) {
                return [
                    'embed_url' => 'https://www.google.com/maps/embed?pb=' . rawurlencode(trim($matches[1])),
                    'source_url' => 'https://www.google.com/maps/embed?pb=' . rawurlencode(trim($matches[1])),
                ];
            }

            if (preg_match('/^place_id:([A-Za-z0-9_-]{8,220})$/', $embedId, $matches) === 1) {
                return [
                    'embed_url' => 'https://www.google.com/maps?q=' . rawurlencode('place_id:' . $matches[1]) . '&output=embed',
                    'source_url' => 'https://www.google.com/maps/search/?api=1&query_place_id=' . rawurlencode($matches[1]),
                ];
            }

            if (preg_match('/^cid:([0-9]{6,25})$/', $embedId, $matches) === 1) {
                return [
                    'embed_url' => 'https://www.google.com/maps?cid=' . rawurlencode($matches[1]) . '&output=embed',
                    'source_url' => 'https://www.google.com/maps?cid=' . rawurlencode($matches[1]),
                ];
            }

            if (preg_match('/^short:([A-Za-z0-9_-]{8,64})$/', $embedId, $matches) === 1) {
                $shortUrl = 'https://maps.app.goo.gl/' . $matches[1];
                return [
                    'embed_url' => 'https://www.google.com/maps?q=' . rawurlencode($shortUrl) . '&output=embed',
                    'source_url' => $shortUrl,
                ];
            }

            return null;
        }

        if ($service === 'spotify' && preg_match('/^(track|album|artist|playlist|episode|show):([A-Za-z0-9]{10,64})$/', $embedId, $matches) === 1) {
            return [
                'embed_url' => 'https://open.spotify.com/embed/' . $matches[1] . '/' . $matches[2],
                'source_url' => 'https://open.spotify.com/' . $matches[1] . '/' . $matches[2],
            ];
        }

        if ($service === 'instagram' && preg_match('/^[A-Za-z0-9_-]{5,64}$/', $embedId) === 1) {
            return [
                'embed_url' => 'https://www.instagram.com/p/' . rawurlencode($embedId) . '/embed/',
                'source_url' => 'https://www.instagram.com/p/' . rawurlencode($embedId) . '/',
            ];
        }

        if ($service === 'calendly' && preg_match('/^[A-Za-z0-9._-]+(?:\/[A-Za-z0-9._-]+){0,3}$/', $embedId) === 1) {
            return [
                'embed_url' => 'https://calendly.com/' . $embedId,
                'source_url' => 'https://calendly.com/' . $embedId,
            ];
        }

        if ($service === 'tally' && preg_match('/^(r|form|forms|embed):([A-Za-z0-9]{4,64})$/', $embedId, $matches) === 1) {
            return [
                'embed_url' => 'https://tally.so/' . $matches[1] . '/' . $matches[2],
                'source_url' => 'https://tally.so/' . $matches[1] . '/' . $matches[2],
            ];
        }

        if ($service === 'tally' && preg_match('/^[A-Za-z0-9]{4,64}$/', $embedId) === 1) {
            return [
                'embed_url' => 'https://tally.so/r/' . $embedId,
                'source_url' => 'https://tally.so/r/' . $embedId,
            ];
        }

        if ($service === 'gumroad' && preg_match('/^([A-Za-z0-9-]+(?:\.[A-Za-z0-9-]+)+)\/l\/([A-Za-z0-9_-]{2,120})$/', $embedId, $matches) === 1) {
            $productUrl = 'https://' . strtolower($matches[1]) . '/l/' . rawurlencode($matches[2]);
            return [
                'embed_url' => $productUrl,
                'source_url' => $productUrl,
            ];
        }

        if ($service === 'kit' && preg_match('/^([a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?):([a-f0-9]{8,64})$/', $embedId, $matches) === 1) {
            $kitUrl = 'https://' . strtolower($matches[1]) . '.kit.com/' . strtolower($matches[2]);
            return [
                'embed_url' => $kitUrl,
                'source_url' => $kitUrl,
            ];
        }

        if ($service === 'resmio_booking' && preg_match('/^[A-Za-z0-9][A-Za-z0-9_-]{1,80}$/', $embedId) === 1) {
            $slug = strtolower($embedId);
            $bookingUrl = 'https://app.resmio.com/' . rawurlencode($slug) . '/widget';
            return [
                'embed_url' => $bookingUrl,
                'source_url' => $bookingUrl,
            ];
        }

        if ($service === 'resmio_menu' && preg_match('/^[A-Za-z0-9][A-Za-z0-9_-]{1,80}$/', $embedId) === 1) {
            $slug = strtolower($embedId);
            $menuUrl = 'https://app.resmio.com/' . rawurlencode($slug) . '/menu-widget';
            return [
                'embed_url' => $menuUrl,
                'source_url' => $menuUrl,
            ];
        }

        return null;
    };

    $resolvedUrls = $service !== null && $embedId !== '' ? $buildUrlsFromId($serviceKey, $embedId) : null;
    $embedUrl = is_array($resolvedUrls) ? (string) ($resolvedUrls['embed_url'] ?? '') : '';
    $sourceUrl = is_array($resolvedUrls) ? (string) ($resolvedUrls['source_url'] ?? '') : '';
    $isSecureEmbed = $embedUrl !== '' && preg_match('/^https:\/\//i', $embedUrl) === 1;

    $isRenderable = $service !== null && $isSecureEmbed;
    $embedAllow = is_string($link->embed_allow ?? null) && $link->embed_allow !== ''
        ? trim($link->embed_allow)
        : ($service['allow'] ?? '');

    $consentProvider = is_string($service['consent_provider'] ?? null) ? $service['consent_provider'] : '';
    $requiresCentralConsent = $consentProvider !== '';

    $displayTitle = trim((string) ($link->title ?? ''));
    if ($displayTitle === '') {
        $displayTitle = __('messages.smart_embed.title', ['service' => $service['name'] ?? '']);
    }

    $externalUrl = $sourceUrl !== '' ? $sourceUrl : $embedUrl;
    $placeholderDescription = $requiresCentralConsent
        ? __('messages.smart_embed.placeholder_consent', ['service' => $service['name'] ?? ''])
        : __('messages.smart_embed.placeholder_auto', ['service' => $service['name'] ?? '']);
    $hubAppearance = $hubAppearance ?? hubAppearance($userinfo->id ?? null, ($GLOBALS['themeName'] ?? null) ?: ($userinfo->theme ?? null));
    $linkButtonStyle = $hubAppearance->buttonStyle($hubAppearance->globalButtonCss);

    $privacyPolicyUrl = hubPrivacyUrl($userinfo);
@endphp

@once
@push('wayvio-body-end')
<section class="hub-consent" data-consent-banner role="dialog" tabindex="-1" aria-labelledby="hub-consent-title" aria-describedby="hub-consent-description" hidden>
    <h2 id="hub-consent-title">{{ __('messages.consent.title') }}</h2>
    <p id="hub-consent-description">{{ __('messages.consent.description') }}</p>
    <p data-consent-used-providers hidden></p>

    <div class="hub-consent-actions">
        <button type="button" data-consent-action="reject-all">{{ __('messages.consent.reject_all') }}</button>
        <button type="button" data-consent-action="accept-all">{{ __('messages.consent.accept_all') }}</button>
        <button type="button" class="is-plain" data-consent-action="adjust-selection">{{ __('messages.consent.adjust') }}</button>
    </div>

    <div class="hub-consent-selection" data-consent-selection hidden>
        <ul data-consent-provider-list></ul>
        <button type="button" data-consent-action="confirm-selection">{{ __('messages.consent.confirm') }}</button>
    </div>

    <a href="{{ $privacyPolicyUrl }}" target="_blank" rel="noopener noreferrer nofollow">{{ __('messages.consent.privacy_details') }}</a>
    <p class="hub-consent-status" data-consent-status aria-live="polite"></p>
</section>
@endpush

@php
    $consentScopeSegments = [];
    $consentScopeUserId = isset($userinfo->id) ? (int) $userinfo->id : (isset($link->user_id) ? (int) $link->user_id : 0);
    $consentScopeSlug = trim((string) ($littlelink_name ?? ($userinfo->littlelink_name ?? '')));
    if ($consentScopeUserId > 0) {
        $consentScopeSegments[] = 'user:' . $consentScopeUserId;
    }
    if ($consentScopeSlug !== '') {
        $consentScopeSegments[] = 'slug:' . strtolower($consentScopeSlug);
    }
    $consentScopeToken = implode('|', $consentScopeSegments);
    $consentTexts = [
        'loading' => __('messages.smart_embed.loading'),
        'used' => __('messages.consent.used'),
        'savedAt' => __('messages.consent.saved_at'),
        'unknownTime' => __('messages.consent.unknown_time'),
        'allEnabled' => __('messages.consent.all_enabled'),
        'allDisabled' => __('messages.consent.all_disabled'),
        'saved' => __('messages.consent.saved'),
        'withdrawn' => __('messages.consent.withdrawn'),
    ];
@endphp
@push('wayvio-body-end')
<script>
(function () {
    if (window.__wayvioSmartEmbedReady) {
        return;
    }
    window.__wayvioSmartEmbedReady = true;

    function init() {
        // Consent payload is versioned, so text/policy updates can force a fresh choice.
        var CONSENT_STORAGE_KEY_BASE = 'wayvio_external_media_consent';
        var CONSENT_SCOPE_TOKEN = @json($consentScopeToken);
        var CONSENT_VERSION = '2026-03-31.1';
        var TEXTS = @json($consentTexts);
        var GUMROAD_EMBED_SCRIPT_URL = 'https://gumroad.com/js/gumroad-embed.js';
        var RESMIO_BOOKING_SCRIPT_BASE = 'https://static.resmio.com/static/de/widget.js';
        var EAGER_EMBED_LIMIT = 4;
        var LAZY_EMBED_ROOT_MARGIN = '200px 0px';
        var MANAGED_PROVIDERS = ['youtube', 'instagram', 'google_maps', 'spotify', 'calendly', 'tally', 'gumroad', 'kit', 'resmio'];
        var PROVIDER_LABELS = {
            youtube: 'YouTube',
            instagram: 'Instagram',
            google_maps: 'Google Maps',
            spotify: 'Spotify',
            calendly: 'Calendly',
            tally: 'Tally',
            gumroad: 'Gumroad',
            kit: 'Kit',
            resmio: 'Resmio',
        };
        var supportsIntersectionObserver = typeof window.IntersectionObserver === 'function';
        var lazyEmbedObserver = null;

        function toArray(nodeList) {
            return Array.prototype.slice.call(nodeList || []);
        }

        function nowIso() {
            return new Date().toISOString();
        }

        function readableTime(iso) {
            var date = new Date(iso);

            return isNaN(date.getTime()) ? TEXTS.unknownTime : date.toLocaleString(document.documentElement.lang || undefined, { dateStyle: 'medium', timeStyle: 'short' });
        }

        function normalizeScopeToken(rawScopeToken) {
            if (typeof rawScopeToken !== 'string') {
                return '';
            }

            var scopeToken = rawScopeToken.trim().toLowerCase();
            return scopeToken.replace(/\s+/g, '');
        }

        function normalizePathForScope(pathname) {
            if (typeof pathname !== 'string') {
                return '/';
            }

            var normalizedPath = pathname.trim().toLowerCase();
            if (normalizedPath === '') {
                return '/';
            }

            normalizedPath = normalizedPath.replace(/\/+$/, '');
            return normalizedPath === '' ? '/' : normalizedPath;
        }

        function resolveConsentStorageKey() {
            var normalizedScopeToken = normalizeScopeToken(CONSENT_SCOPE_TOKEN);
            if (normalizedScopeToken !== '') {
                return CONSENT_STORAGE_KEY_BASE + ':' + normalizedScopeToken;
            }

            var fallbackPath = normalizePathForScope(window.location && window.location.pathname);
            return CONSENT_STORAGE_KEY_BASE + ':path:' + encodeURIComponent(fallbackPath);
        }

        var CONSENT_STORAGE_KEY = resolveConsentStorageKey();

        function assignEmbedLoadingModes() {
            toArray(document.querySelectorAll('[data-smart-embed-root]')).forEach(function (embedRoot, index) {
                var shouldLazyLoad = supportsIntersectionObserver && index >= EAGER_EMBED_LIMIT;
                embedRoot.dataset.embedLoadMode = shouldLazyLoad ? 'lazy' : 'eager';
                embedRoot.dataset.embedIndex = String(index);
                embedRoot.dataset.observing = '0';
            });
        }

        function baseConsentState() {
            return {
                version: CONSENT_VERSION,
                decisionMade: false,
                decidedAt: null,
                updatedAt: null,
                selection: 'unset',
                providers: {
                    youtube: false,
                    instagram: false,
                    google_maps: false,
                    spotify: false,
                    calendly: false,
                    tally: false,
                    gumroad: false,
                    kit: false,
                    resmio: false,
                },
            };
        }

        function normalizeConsent(raw) {
            var normalized = baseConsentState();
            if (!raw || typeof raw !== 'object') {
                return normalized;
            }

            var providers = raw.providers && typeof raw.providers === 'object' ? raw.providers : {};
            MANAGED_PROVIDERS.forEach(function (provider) {
                normalized.providers[provider] = providers[provider] === true;
            });

            normalized.version = typeof raw.version === 'string' ? raw.version : CONSENT_VERSION;
            normalized.decisionMade = raw.decisionMade === true;
            normalized.decidedAt = typeof raw.decidedAt === 'string' ? raw.decidedAt : null;
            normalized.updatedAt = typeof raw.updatedAt === 'string' ? raw.updatedAt : null;
            normalized.selection = typeof raw.selection === 'string' ? raw.selection : 'unset';

            if (normalized.version !== CONSENT_VERSION) {
                return baseConsentState();
            }

            return normalized;
        }

        var memoryConsent = null;

        function readConsent() {
            try {
                var stored = window.localStorage.getItem(CONSENT_STORAGE_KEY);
                if (!stored) {
                    return memoryConsent ? normalizeConsent(memoryConsent) : baseConsentState();
                }
                return normalizeConsent(JSON.parse(stored));
            } catch (error) {
                return memoryConsent ? normalizeConsent(memoryConsent) : baseConsentState();
            }
        }

        function writeConsent(consentState) {
            var payload = normalizeConsent(consentState);
            memoryConsent = payload;

            try {
                window.localStorage.setItem(CONSENT_STORAGE_KEY, JSON.stringify(payload));
            } catch (error) {
                // localStorage blocked: in-memory fallback remains active
            }
        }

        function clearConsent() {
            memoryConsent = null;
            try {
                window.localStorage.removeItem(CONSENT_STORAGE_KEY);
            } catch (error) {
                // localStorage blocked
            }
        }

        function clearDynamicEmbedContent(mountNode) {
            if (!mountNode) {
                return;
            }

            toArray(mountNode.querySelectorAll('[data-smart-embed-dynamic]')).forEach(function (dynamicNode) {
                dynamicNode.remove();
            });
        }

        function setPlaceholderVisibility(rootElement, shouldShow) {
            if (!rootElement) {
                return;
            }

            var placeholder = rootElement.querySelector('[data-smart-embed-placeholder]');
            if (!placeholder) {
                return;
            }

            if (shouldShow) {
                placeholder.hidden = false;
                placeholder.style.removeProperty('display');
                return;
            }

            placeholder.hidden = true;
            placeholder.style.setProperty('display', 'none', 'important');
        }

        function ensureGumroadEmbedScript() {
            if (window.GumroadEmbed) {
                return Promise.resolve();
            }

            if (window.__wayvioGumroadEmbedPromise) {
                return window.__wayvioGumroadEmbedPromise;
            }

            window.__wayvioGumroadEmbedPromise = new Promise(function (resolve) {
                var existingScript = document.querySelector('script[src="' + GUMROAD_EMBED_SCRIPT_URL + '"]');
                if (existingScript) {
                    if (existingScript.dataset.wayvioLoaded === '1' || window.GumroadEmbed) {
                        existingScript.dataset.wayvioLoaded = '1';
                        resolve();
                        return;
                    }

                    existingScript.addEventListener('load', function () {
                        existingScript.dataset.wayvioLoaded = '1';
                        resolve();
                    }, { once: true });

                    existingScript.addEventListener('error', function () {
                        resolve();
                    }, { once: true });

                    return;
                }

                var scriptElement = document.createElement('script');
                scriptElement.src = GUMROAD_EMBED_SCRIPT_URL;
                scriptElement.async = true;
                scriptElement.addEventListener('load', function () {
                    scriptElement.dataset.wayvioLoaded = '1';
                    resolve();
                }, { once: true });
                scriptElement.addEventListener('error', function () {
                    resolve();
                }, { once: true });
                document.body.appendChild(scriptElement);
            });

            return window.__wayvioGumroadEmbedPromise;
        }

        function loadIframeInto(rootElement) {
            if (!rootElement) {
                return;
            }

            var serviceKey = (rootElement.dataset.serviceKey || '').toLowerCase();

            if (rootElement.dataset.loaded === '1') {
                setPlaceholderVisibility(rootElement, false);
                return;
            }

            var mountNode = rootElement.querySelector('[data-smart-embed-frame]');
            var embedUrl = rootElement.dataset.embedUrl || '';
            if (!mountNode || !/^https:\/\//i.test(embedUrl)) {
                return;
            }

            var existingIframe = mountNode.querySelector('iframe[data-smart-embed-dynamic="iframe"]');
            if (existingIframe) {
                rootElement.dataset.loaded = '1';
                setPlaceholderVisibility(rootElement, false);
                return;
            }

            clearDynamicEmbedContent(mountNode);

            var iframe = document.createElement('iframe');
            iframe.className = 'hub-media-iframe';
            iframe.src = embedUrl;
            iframe.loading = rootElement.dataset.embedLoadMode === 'lazy' ? 'lazy' : 'eager';
            iframe.referrerPolicy = 'strict-origin-when-cross-origin';
            iframe.setAttribute('data-smart-embed-dynamic', 'iframe');
            iframe.title = rootElement.dataset.frameTitle;
            if (serviceKey === 'instagram' || serviceKey === 'calendly') {
                iframe.setAttribute('scrolling', 'no');
                iframe.style.overflow = 'hidden';
            }

            var allowValue = rootElement.dataset.embedAllow || '';
            if (allowValue) {
                iframe.setAttribute('allow', allowValue);
            }

            iframe.setAttribute('allowfullscreen', 'allowfullscreen');
            mountNode.appendChild(iframe);
            rootElement.dataset.loaded = '1';
            setPlaceholderVisibility(rootElement, false);
        }

        function applyNoScrollToGumroadFrames(rootElement) {
            if (!rootElement) {
                return;
            }

            var mountNode = rootElement.querySelector('[data-smart-embed-frame]');
            if (!mountNode) {
                return;
            }

            toArray(mountNode.querySelectorAll('.hub-media-gumroad iframe')).forEach(function (iframe) {
                iframe.setAttribute('scrolling', 'no');
                iframe.style.overflow = 'hidden';
                iframe.style.display = 'block';
                iframe.style.width = '100%';
                iframe.style.maxWidth = '100%';
                iframe.style.border = '0';
            });
        }

        function scheduleGumroadNoScroll(rootElement) {
            var attempts = 0;
            var maxAttempts = 14;

            function tick() {
                applyNoScrollToGumroadFrames(rootElement);
                attempts += 1;

                if (attempts < maxAttempts && rootElement && rootElement.dataset.loaded === '1') {
                    window.setTimeout(tick, 140);
                }
            }

            tick();
        }

        function watchGumroadFrames(rootElement, gumroadWrapper) {
            if (!rootElement || !gumroadWrapper || typeof MutationObserver === 'undefined') {
                return;
            }

            if (rootElement.__wayvioGumroadObserver && typeof rootElement.__wayvioGumroadObserver.disconnect === 'function') {
                rootElement.__wayvioGumroadObserver.disconnect();
            }

            var observer = new MutationObserver(function () {
                applyNoScrollToGumroadFrames(rootElement);
            });

            observer.observe(gumroadWrapper, {
                childList: true,
                subtree: true,
            });

            rootElement.__wayvioGumroadObserver = observer;
        }

        function loadGumroadInto(rootElement) {
            if (!rootElement) {
                return;
            }

            if (rootElement.dataset.loaded === '1') {
                setPlaceholderVisibility(rootElement, false);
                return;
            }

            var mountNode = rootElement.querySelector('[data-smart-embed-frame]');
            var embedUrl = rootElement.dataset.embedUrl || '';
            if (!mountNode || !/^https:\/\//i.test(embedUrl)) {
                return;
            }

            var existingGumroadEmbed = mountNode.querySelector('[data-smart-embed-dynamic="gumroad"]');
            if (existingGumroadEmbed) {
                rootElement.dataset.loaded = '1';
                setPlaceholderVisibility(rootElement, false);
                return;
            }

            clearDynamicEmbedContent(mountNode);

            var gumroadWrapper = document.createElement('div');
            gumroadWrapper.className = 'hub-media-gumroad';
            gumroadWrapper.setAttribute('data-smart-embed-dynamic', 'gumroad');

            var gumroadEmbed = document.createElement('div');
            gumroadEmbed.className = 'gumroad-product-embed';

            var gumroadLink = document.createElement('a');
            gumroadLink.href = embedUrl;
            gumroadLink.textContent = TEXTS.loading;

            gumroadEmbed.appendChild(gumroadLink);
            gumroadWrapper.appendChild(gumroadEmbed);
            mountNode.appendChild(gumroadWrapper);
            rootElement.dataset.loaded = '1';
            watchGumroadFrames(rootElement, gumroadWrapper);
            scheduleGumroadNoScroll(rootElement);
            setPlaceholderVisibility(rootElement, false);

            ensureGumroadEmbedScript().then(function () {
                if (window.GumroadEmbed && typeof window.GumroadEmbed.reload === 'function') {
                    window.GumroadEmbed.reload();
                    return;
                }

                if (window.GumroadEmbed && typeof window.GumroadEmbed.init === 'function') {
                    window.GumroadEmbed.init();
                }

                scheduleGumroadNoScroll(rootElement);
                setPlaceholderVisibility(rootElement, false);
            });
        }

        function normalizeKitFormMargins(rootElement) {
            if (!rootElement) {
                return;
            }

            toArray(rootElement.querySelectorAll('.hub-media-kit .formkit-form')).forEach(function (formElement) {
                formElement.style.marginTop = '0';
                formElement.style.marginBottom = '0';
                formElement.style.marginLeft = 'auto';
                formElement.style.marginRight = 'auto';
                formElement.style.maxWidth = '100%';
            });
        }

        function watchKitEmbeds(rootElement, kitWrapper) {
            if (!rootElement || !kitWrapper || typeof MutationObserver === 'undefined') {
                return;
            }

            if (rootElement.__wayvioKitObserver && typeof rootElement.__wayvioKitObserver.disconnect === 'function') {
                rootElement.__wayvioKitObserver.disconnect();
            }

            var observer = new MutationObserver(function () {
                normalizeKitFormMargins(rootElement);
            });

            observer.observe(kitWrapper, {
                childList: true,
                subtree: true,
            });

            rootElement.__wayvioKitObserver = observer;
        }

        function loadKitInto(rootElement) {
            if (!rootElement) {
                return;
            }

            if (rootElement.dataset.loaded === '1') {
                setPlaceholderVisibility(rootElement, false);
                return;
            }

            var mountNode = rootElement.querySelector('[data-smart-embed-frame]');
            if (!mountNode) {
                return;
            }

            var embedId = (rootElement.dataset.embedId || '').toLowerCase();
            var idMatch = embedId.match(/^([a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?):([a-f0-9]{8,64})$/);
            if (!idMatch) {
                loadIframeInto(rootElement);
                return;
            }

            var accountHandle = idMatch[1];
            var formUid = idMatch[2];
            var scriptUrl = 'https://' + accountHandle + '.kit.com/' + formUid + '/index.js';

            var existingKitEmbed = mountNode.querySelector('[data-smart-embed-dynamic="kit"]');
            if (existingKitEmbed) {
                rootElement.dataset.loaded = '1';
                normalizeKitFormMargins(rootElement);
                setPlaceholderVisibility(rootElement, false);
                return;
            }

            clearDynamicEmbedContent(mountNode);

            var kitWrapper = document.createElement('div');
            kitWrapper.className = 'hub-media-kit';
            kitWrapper.setAttribute('data-smart-embed-dynamic', 'kit');

            var kitScript = document.createElement('script');
            kitScript.async = true;
            kitScript.src = scriptUrl;
            kitScript.setAttribute('data-uid', formUid);
            kitScript.setAttribute('data-smart-embed-dynamic', 'kit-script');
            kitScript.addEventListener('error', function () {
                rootElement.dataset.loaded = '0';
                clearDynamicEmbedContent(mountNode);
                loadIframeInto(rootElement);
            }, { once: true });

            kitWrapper.appendChild(kitScript);
            mountNode.appendChild(kitWrapper);
            rootElement.dataset.loaded = '1';
            watchKitEmbeds(rootElement, kitWrapper);
            normalizeKitFormMargins(rootElement);
            setPlaceholderVisibility(rootElement, false);
        }

        function normalizeResmioSlug(rawEmbedId) {
            var embedId = (rawEmbedId || '').trim().toLowerCase();
            if (!/^[a-z0-9][a-z0-9_-]{1,80}$/.test(embedId)) {
                return '';
            }

            return embedId;
        }

        function loadResmioBookingInto(rootElement) {
            if (!rootElement) {
                return;
            }

            if (rootElement.dataset.loaded === '1') {
                setPlaceholderVisibility(rootElement, false);
                return;
            }

            var mountNode = rootElement.querySelector('[data-smart-embed-frame]');
            var embedUrl = rootElement.dataset.embedUrl || '';
            var embedId = normalizeResmioSlug(rootElement.dataset.embedId || '');
            if (!mountNode || embedId === '') {
                return;
            }

            var existingBookingEmbed = mountNode.querySelector('[data-smart-embed-dynamic="resmio-booking"]');
            if (existingBookingEmbed) {
                rootElement.dataset.loaded = '1';
                setPlaceholderVisibility(rootElement, false);
                return;
            }

            clearDynamicEmbedContent(mountNode);

            var bookingWrapper = document.createElement('div');
            bookingWrapper.className = 'hub-media-resmio';
            bookingWrapper.setAttribute('data-smart-embed-dynamic', 'resmio-booking');

            var bookingContainer = document.createElement('div');
            bookingContainer.id = 'resmio-' + embedId;
            bookingContainer.setAttribute('data-smart-embed-dynamic', 'resmio-booking-target');
            bookingWrapper.appendChild(bookingContainer);
            mountNode.appendChild(bookingWrapper);

            var bookingScript = document.createElement('script');
            bookingScript.async = true;
            bookingScript.src = RESMIO_BOOKING_SCRIPT_BASE + '#id=' + encodeURIComponent(embedId) + '&height=600&width=430&fontSize=14px';
            bookingScript.setAttribute('data-smart-embed-dynamic', 'resmio-booking-script');
            bookingScript.addEventListener('error', function () {
                rootElement.dataset.loaded = '0';
                clearDynamicEmbedContent(mountNode);
                if (/^https:\/\//i.test(embedUrl)) {
                    loadIframeInto(rootElement);
                }
            }, { once: true });

            mountNode.appendChild(bookingScript);
            rootElement.dataset.loaded = '1';
            setPlaceholderVisibility(rootElement, false);
        }

        function loadEmbedInto(rootElement) {
            var serviceKey = (rootElement && rootElement.dataset ? rootElement.dataset.serviceKey : '') || '';
            if (serviceKey.toLowerCase() === 'gumroad') {
                loadGumroadInto(rootElement);
                return;
            }

            if (serviceKey.toLowerCase() === 'kit') {
                loadKitInto(rootElement);
                return;
            }

            if (serviceKey.toLowerCase() === 'resmio_booking') {
                loadResmioBookingInto(rootElement);
                return;
            }

            if (serviceKey.toLowerCase() === 'resmio_menu') {
                // Resmio menu.js appends source=<current-page>; this can be denied by CloudFront
                // on localhost/private/unlisted domains. Direct iframe avoids this hard 403.
                loadIframeInto(rootElement);
                return;
            }

            loadIframeInto(rootElement);
        }

        function stopObservingEmbed(rootElement) {
            if (!rootElement) {
                return;
            }

            if (lazyEmbedObserver) {
                lazyEmbedObserver.unobserve(rootElement);
            }

            rootElement.dataset.observing = '0';
        }

        function ensureLazyObserver() {
            if (!supportsIntersectionObserver || lazyEmbedObserver) {
                return;
            }

            lazyEmbedObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting && entry.intersectionRatio <= 0) {
                        return;
                    }

                    var embedRoot = entry.target;
                    stopObservingEmbed(embedRoot);
                    loadEmbedInto(embedRoot);
                });
            }, {
                root: null,
                rootMargin: LAZY_EMBED_ROOT_MARGIN,
                threshold: 0.01,
            });
        }

        function scheduleEmbedLoad(rootElement) {
            if (!rootElement) {
                return;
            }

            if (rootElement.dataset.loaded === '1') {
                stopObservingEmbed(rootElement);
                setPlaceholderVisibility(rootElement, false);
                return;
            }

            if (!supportsIntersectionObserver || rootElement.dataset.embedLoadMode !== 'lazy') {
                stopObservingEmbed(rootElement);
                loadEmbedInto(rootElement);
                return;
            }

            setPlaceholderVisibility(rootElement, true);
            ensureLazyObserver();
            if (lazyEmbedObserver && rootElement.dataset.observing !== '1') {
                lazyEmbedObserver.observe(rootElement);
                rootElement.dataset.observing = '1';
            }
        }

        function unloadEmbedFrom(rootElement) {
            if (!rootElement) {
                return;
            }

            if (rootElement.__wayvioGumroadObserver && typeof rootElement.__wayvioGumroadObserver.disconnect === 'function') {
                rootElement.__wayvioGumroadObserver.disconnect();
            }
            rootElement.__wayvioGumroadObserver = null;
            if (rootElement.__wayvioKitObserver && typeof rootElement.__wayvioKitObserver.disconnect === 'function') {
                rootElement.__wayvioKitObserver.disconnect();
            }
            rootElement.__wayvioKitObserver = null;
            stopObservingEmbed(rootElement);

            var mountNode = rootElement.querySelector('[data-smart-embed-frame]');
            if (mountNode) {
                clearDynamicEmbedContent(mountNode);
            }

            rootElement.dataset.loaded = '0';
            setPlaceholderVisibility(rootElement, true);
        }

        function applyManagedEmbeds(consentState) {
            var managedEmbeds = toArray(document.querySelectorAll('[data-smart-embed-root][data-consent-provider]'));
            managedEmbeds.forEach(function (embedRoot) {
                var provider = embedRoot.dataset.consentProvider || '';
                var providerAllowed = consentState.decisionMade === true && consentState.providers[provider] === true;

                var wrapper = embedRoot.closest('[data-smart-embed-wrapper]');
                var card = wrapper ? wrapper.querySelector('[data-smart-embed-card]') : null;
                var linkFallback = wrapper ? wrapper.querySelector('[data-smart-embed-link]') : null;

                if (providerAllowed) {
                    if (linkFallback) {
                        linkFallback.hidden = true;
                    }
                    if (card) {
                        card.hidden = false;
                    }
                    scheduleEmbedLoad(embedRoot);
                    return;
                }

                unloadEmbedFrom(embedRoot);
                if (linkFallback) {
                    linkFallback.hidden = false;
                }
                if (card && linkFallback) {
                    card.hidden = true;
                }
            });
        }

        function applyUnmanagedEmbeds() {
            toArray(document.querySelectorAll('[data-smart-embed-root]:not([data-consent-provider])')).forEach(function (embedRoot) {
                var wrapper = embedRoot.closest('[data-smart-embed-wrapper]');
                var card = wrapper ? wrapper.querySelector('[data-smart-embed-card]') : null;
                if (card) {
                    card.hidden = false;
                }

                scheduleEmbedLoad(embedRoot);
            });
        }

        function applyLegacyClickToLoad() {
            // Manual override for non-managed providers that expose a local "load now" button.
            document.addEventListener('click', function (event) {
                var trigger = event.target.closest('[data-smart-embed-load]');
                if (!trigger) {
                    return;
                }

                var embedRoot = trigger.closest('[data-smart-embed-root]');
                if (!embedRoot || embedRoot.hasAttribute('data-consent-provider')) {
                    return;
                }

                stopObservingEmbed(embedRoot);
                loadEmbedInto(embedRoot);
            });
        }

        function collectUsedProviders() {
            var used = [];
            var seen = {};

            toArray(document.querySelectorAll('[data-smart-embed-root][data-consent-provider]')).forEach(function (embedRoot) {
                var provider = (embedRoot.dataset.consentProvider || '').trim();
                if (MANAGED_PROVIDERS.indexOf(provider) === -1 || seen[provider]) {
                    return;
                }

                seen[provider] = true;
                used.push(provider);
            });

            return used;
        }

        var usedProviders = collectUsedProviders();
        var consentBanner = document.querySelector('[data-consent-banner]');
        var consentStatus = consentBanner ? consentBanner.querySelector('[data-consent-status]') : null;
        var consentSelection = consentBanner ? consentBanner.querySelector('[data-consent-selection]') : null;
        var providerList = consentBanner ? consentBanner.querySelector('[data-consent-provider-list]') : null;
        var usedProvidersInfo = consentBanner ? consentBanner.querySelector('[data-consent-used-providers]') : null;

        var acceptAllButton = consentBanner
            ? consentBanner.querySelector('[data-consent-action="accept-all"]')
            : null;

        var adjustSelectionButton = consentBanner
            ? consentBanner.querySelector('[data-consent-action="adjust-selection"]')
            : null;

        var rejectAllButton = consentBanner
            ? consentBanner.querySelector('[data-consent-action="reject-all"]')
            : null;

        var confirmSelectionButton = consentBanner
            ? consentBanner.querySelector('[data-consent-action="confirm-selection"]')
            : null;

        var settingsLinks = toArray(document.querySelectorAll('[data-open-consent-settings]'));
        var hasManagedEmbeds = usedProviders.length > 0;

        if (usedProvidersInfo) {
            if (hasManagedEmbeds) {
                var providerNames = usedProviders.map(function (provider) {
                    return PROVIDER_LABELS[provider] || provider;
                });
                usedProvidersInfo.textContent = TEXTS.used.replace(':providers', providerNames.join(', '));
                usedProvidersInfo.hidden = false;
            } else {
                usedProvidersInfo.hidden = true;
            }
        }

        function setStatus(message) {
            if (!consentStatus) {
                return;
            }
            consentStatus.textContent = message;
        }

        function renderProviderList(consentState) {
            if (!providerList) {
                return;
            }

            providerList.innerHTML = '';

            usedProviders.forEach(function (provider) {
                var item = document.createElement('li');
                var label = document.createElement('label');
                var input = document.createElement('input');
                var text = document.createElement('span');

                input.type = 'checkbox';
                input.setAttribute('data-consent-provider-toggle', provider);
                input.checked = consentState.providers[provider] === true;
                text.textContent = PROVIDER_LABELS[provider] || provider;

                label.appendChild(input);
                label.appendChild(text);
                item.appendChild(label);
                providerList.appendChild(item);
            });
        }

        function openSelection(consentState) {
            if (!consentSelection) {
                return;
            }

            renderProviderList(consentState);
            consentSelection.hidden = false;
            if (adjustSelectionButton) {
                adjustSelectionButton.hidden = true;
            }
        }

        function closeSelection() {
            if (consentSelection) {
                consentSelection.hidden = true;
            }

            if (adjustSelectionButton) {
                adjustSelectionButton.hidden = false;
            }
        }

        function focusBanner() {
            // After sending the form the answer keeps the focus
            if (!document.activeElement || !document.activeElement.closest('.hub-form')) {
                consentBanner.focus({ preventScroll: true });
            }
        }

        function openBanner() {
            if (!consentBanner) {
                return;
            }

            closeSelection();
            consentBanner.hidden = false;
            setTimeout(focusBanner, 0);
        }

        function closeBanner() {
            if (!consentBanner) {
                return;
            }

            closeSelection();
            consentBanner.hidden = true;
        }

        function buildSelectionFromToggles(previousState) {
            var nextState = normalizeConsent(previousState);
            nextState.decisionMade = true;
            nextState.decidedAt = nextState.decidedAt || nowIso();
            nextState.updatedAt = nowIso();

            var acceptedCount = 0;
            usedProviders.forEach(function (provider) {
                var toggle = providerList
                    ? providerList.querySelector('[data-consent-provider-toggle="' + provider + '"]')
                    : null;
                var checked = !!(toggle && toggle.checked);
                nextState.providers[provider] = checked;
                if (checked) {
                    acceptedCount += 1;
                }
            });

            if (acceptedCount === usedProviders.length && usedProviders.length > 0) {
                nextState.selection = 'accept_all';
            } else if (acceptedCount === 0) {
                nextState.selection = 'reject_all';
            } else {
                nextState.selection = 'custom';
            }

            return nextState;
        }

        function acceptAllConsent(currentState) {
            var nextState = baseConsentState();
            var timestamp = nowIso();

            nextState.decisionMade = true;
            nextState.decidedAt = currentState.decidedAt || timestamp;
            nextState.updatedAt = timestamp;
            nextState.selection = 'accept_all';
            MANAGED_PROVIDERS.forEach(function (provider) {
                nextState.providers[provider] = true;
            });

            return nextState;
        }

        function rejectAllConsent(currentState) {
            var nextState = baseConsentState();
            var timestamp = nowIso();

            nextState.decisionMade = true;
            nextState.decidedAt = currentState.decidedAt || timestamp;
            nextState.updatedAt = timestamp;
            nextState.selection = 'reject_all';

            return nextState;
        }

        assignEmbedLoadingModes();
        applyLegacyClickToLoad();
        applyUnmanagedEmbeds();

        if (!consentBanner) {
            applyManagedEmbeds(baseConsentState());
            return;
        }

        var currentConsent = readConsent();

        if (currentConsent.decisionMade) {
            setStatus(TEXTS.savedAt.replace(':time', readableTime(currentConsent.updatedAt || currentConsent.decidedAt)).replace(':version', currentConsent.version));
        }

        applyManagedEmbeds(currentConsent);

        if (hasManagedEmbeds && currentConsent.decisionMade !== true) {
            openBanner();
        }

        if (acceptAllButton) {
            acceptAllButton.addEventListener('click', function () {
                currentConsent = acceptAllConsent(currentConsent);
                writeConsent(currentConsent);
                applyManagedEmbeds(currentConsent);
                setStatus(TEXTS.allEnabled);
                closeBanner();
            });
        }

        if (adjustSelectionButton) {
            adjustSelectionButton.addEventListener('click', function () {
                openSelection(currentConsent);
            });
        }

        if (rejectAllButton) {
            rejectAllButton.addEventListener('click', function () {
                currentConsent = rejectAllConsent(currentConsent);
                writeConsent(currentConsent);
                applyManagedEmbeds(currentConsent);
                setStatus(TEXTS.allDisabled);
                closeBanner();
            });
        }

        if (confirmSelectionButton) {
            confirmSelectionButton.addEventListener('click', function () {
                currentConsent = buildSelectionFromToggles(currentConsent);
                writeConsent(currentConsent);
                applyManagedEmbeds(currentConsent);
                setStatus(TEXTS.saved);
                closeBanner();
            });
        }

        settingsLinks.forEach(function (settingsLink) {
            settingsLink.addEventListener('click', function (event) {
                event.preventDefault();
                // Requirement: revocation must clear stored consent and unload all active iframes.
                clearConsent();
                currentConsent = baseConsentState();
                applyManagedEmbeds(currentConsent);
                setStatus(TEXTS.withdrawn);
                openBanner();
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init, { once: true });
        return;
    }

    init();
})();
</script>
@endpush
@endonce

<div class="hub-embed" data-smart-embed-wrapper>
    @if($isRenderable)
        @if($requiresCentralConsent && $externalUrl !== '')
            <a
                id="{{ $link->id }}"
                class="hub-button button-click"
                data-smart-embed-link
                href="{{ $externalUrl }}"
                @if($linkButtonStyle !== '') style="{{ $linkButtonStyle }}" @endif
                target="_blank"
                rel="noopener noreferrer nofollow ugc noindex"
                aria-label="{{ __('messages.smart_embed.open_external', ['title' => $displayTitle]) }}"
            >
                <span class="hub-button-label">{{ $displayTitle }}</span>
            </a>
        @endif

        <section
            class="hub-media is-{{ $serviceKey }}"
            data-smart-embed-card
            aria-label="{{ $displayTitle }}"
            @if($requiresCentralConsent && $externalUrl !== '')
                hidden
            @endif
            style="--hub-media-ratio: {{ $service['ratio'] ?? '16 / 9' }}; --hub-media-height: {{ $service['min_height'] ?? 220 }}px;"
        >
            <div
                data-smart-embed-root
                data-embed-url="{{ $embedUrl }}"
                data-embed-id="{{ $embedId }}"
                data-service-key="{{ $serviceKey }}"
                data-frame-title="{{ __('messages.smart_embed.title', ['service' => $service['name']]) }}"
                data-embed-allow="{{ $embedAllow }}"
                data-loaded="0"
                @if($requiresCentralConsent)
                    data-consent-provider="{{ $consentProvider }}"
                @endif
            >
                <div class="hub-media-frame" data-smart-embed-frame>
                    <div class="hub-media-placeholder" data-smart-embed-placeholder>
                        <h3>{{ $displayTitle }}</h3>
                        <p class="hub-small">{{ $placeholderDescription }}</p>
                        @if(!$requiresCentralConsent)
                            <button type="button" class="hub-submit" data-smart-embed-load>{{ __('messages.smart_embed.load') }}</button>
                        @endif
                        @if($externalUrl !== '')
                            <a href="{{ $externalUrl }}" target="_blank" rel="noopener noreferrer nofollow ugc">{{ __('messages.smart_embed.original') }}</a>
                        @endif
                    </div>
                </div>
                <noscript>
                    <p class="hub-small">{{ __('messages.smart_embed.no_script') }}</p>
                    @if($externalUrl !== '')
                        <a href="{{ $externalUrl }}" target="_blank" rel="noopener noreferrer nofollow ugc">{{ __('messages.smart_embed.no_script_link') }}</a>
                    @endif
                </noscript>
            </div>
        </section>
    @else
        <p class="hub-text">{{ __('messages.smart_embed.unavailable') }}</p>
    @endif
</div>
