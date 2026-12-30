@php
    $currentButtonId = (int) ($button_id ?? 0);
    $showWebsiteIcon = old('GetSiteIcon') !== null
        ? old('GetSiteIcon') == '1'
        : $currentButtonId === 2;

    $rawStoredIcon = old('custom_icon', $custom_icon ?? '');
    $rawStoredIcon = is_string($rawStoredIcon) ? trim($rawStoredIcon) : '';
    $isAdultLink = old('is_adult', $is_adult ?? false) == '1';

    if ($rawStoredIcon === 'ls-hidden-icon') {
        $rawStoredIcon = '';
    }

    // Legacy links used this as default; for website buttons we now treat it as "use favicon".
    if ($rawStoredIcon === 'fa-external-link' && $showWebsiteIcon && old('custom_icon') === null) {
        $rawStoredIcon = '';
    }

    $showIcon = old('show_icon') !== null
        ? old('show_icon') == '1'
        : (!$showWebsiteIcon && (($custom_icon ?? '') !== 'ls-hidden-icon'));

    // Grouped for the picker UI; the flat $iconPresets list below is derived from it
    // and stays the single source for validation and the stored value.
    $iconGroups = [
        [
            'label' => __('messages.link.icon.group.basics'),
            'items' => [
                ['value' => '', 'label' => __('messages.link.icon.auto'), 'preview' => 'fa-magic'],
                ['value' => 'fa-external-link', 'label' => __('messages.link.icon.external_link')],
                ['value' => 'fa-link', 'label' => __('messages.link.icon.link')],
                ['value' => 'fa-globe', 'label' => __('messages.link.icon.website')],
                ['value' => 'fa-house', 'label' => __('messages.link.icon.home')],
                ['value' => 'fa-star', 'label' => __('messages.link.icon.featured')],
                ['value' => 'fa-heart', 'label' => __('messages.link.icon.support')],
                ['value' => 'fa-fire', 'label' => __('messages.link.icon.trending')],
                ['value' => 'fa-bolt', 'label' => __('messages.link.icon.fast')],
            ],
        ],
        [
            'label' => __('messages.link.icon.group.contact'),
            'items' => [
                ['value' => 'fa-envelope', 'label' => __('messages.link.icon.email')],
                ['value' => 'fa-phone', 'label' => __('messages.link.icon.phone')],
                ['value' => 'fa-comment', 'label' => __('messages.link.icon.chat')],
                ['value' => 'fa-comments', 'label' => __('messages.link.icon.comments')],
                ['value' => 'fa-comment-dots', 'label' => __('messages.link.icon.messenger')],
                ['value' => 'fa-paper-plane', 'label' => __('messages.link.icon.send')],
                ['value' => 'fa-at', 'label' => __('messages.link.icon.mention')],
                ['value' => 'fa-bell', 'label' => __('messages.link.icon.notification')],
                ['value' => 'fa-address-card', 'label' => __('messages.link.icon.contact_card')],
                ['value' => 'fa-mobile-screen', 'label' => __('messages.link.icon.mobile')],
                ['value' => 'fa-user', 'label' => __('messages.link.icon.profile')],
                ['value' => 'fa-users', 'label' => __('messages.link.icon.community')],
                ['value' => 'fa-handshake', 'label' => __('messages.link.icon.partner')],
                ['value' => 'fa-thumbs-up', 'label' => __('messages.link.icon.like')],
                ['value' => 'fa-hashtag', 'label' => __('messages.link.icon.hashtag')],
                ['value' => 'fa-share-alt', 'label' => __('messages.link.icon.share')],
            ],
        ],
        [
            'label' => __('messages.link.icon.group.appointments'),
            'items' => [
                ['value' => 'fa-calendar', 'label' => __('messages.link.icon.event')],
                ['value' => 'fa-calendar-check', 'label' => __('messages.link.icon.booking')],
                ['value' => 'fa-clock', 'label' => __('messages.link.icon.hours')],
            ],
        ],
        [
            'label' => __('messages.link.icon.group.shop'),
            'items' => [
                ['value' => 'fa-shopping-cart', 'label' => __('messages.link.icon.shop')],
                ['value' => 'fa-bag-shopping', 'label' => __('messages.link.icon.shopping_bag')],
                ['value' => 'fa-credit-card', 'label' => __('messages.link.icon.payment')],
                ['value' => 'fa-tag', 'label' => __('messages.link.icon.offer')],
                ['value' => 'fa-tags', 'label' => __('messages.link.icon.prices')],
                ['value' => 'fa-gift', 'label' => __('messages.link.icon.gift')],
                ['value' => 'fa-truck', 'label' => __('messages.link.icon.shipping')],
                ['value' => 'fa-box', 'label' => __('messages.link.icon.package')],
                ['value' => 'fa-receipt', 'label' => __('messages.link.icon.invoice')],
                ['value' => 'fa-ticket', 'label' => __('messages.link.icon.tickets')],
                ['value' => 'fa-briefcase', 'label' => __('messages.link.icon.business')],
                ['value' => 'fa-building', 'label' => __('messages.link.icon.company')],
                ['value' => 'fa-chart-line', 'label' => __('messages.link.icon.statistics')],
                ['value' => 'fa-clipboard-list', 'label' => __('messages.link.icon.catalog')],
                ['value' => 'fa-hand-holding-heart', 'label' => __('messages.link.icon.donation')],
                ['value' => 'fa-screwdriver-wrench', 'label' => __('messages.link.icon.services')],
            ],
        ],
        [
            'label' => __('messages.link.icon.group.media'),
            'items' => [
                ['value' => 'fa-play', 'label' => __('messages.link.icon.play')],
                ['value' => 'fa-music', 'label' => __('messages.link.icon.music')],
                ['value' => 'fa-headphones', 'label' => __('messages.link.icon.audio')],
                ['value' => 'fa-podcast', 'label' => __('messages.link.icon.podcast')],
                ['value' => 'fa-microphone', 'label' => __('messages.link.icon.microphone')],
                ['value' => 'fa-guitar', 'label' => __('messages.link.icon.band')],
                ['value' => 'fa-camera', 'label' => __('messages.link.icon.photo')],
                ['value' => 'fa-image', 'label' => __('messages.link.icon.image')],
                ['value' => 'fa-video-camera', 'label' => __('messages.link.icon.video')],
                ['value' => 'fa-film', 'label' => __('messages.link.icon.film')],
                ['value' => 'fa-palette', 'label' => __('messages.link.icon.design')],
                ['value' => 'fa-paintbrush', 'label' => __('messages.link.icon.art')],
                ['value' => 'fa-pen-nib', 'label' => __('messages.link.icon.writing')],
                ['value' => 'fa-scissors', 'label' => __('messages.link.icon.hairdresser')],
            ],
        ],
        [
            'label' => __('messages.link.icon.group.food'),
            'items' => [
                ['value' => 'fa-utensils', 'label' => __('messages.link.icon.restaurant')],
                ['value' => 'fa-mug-hot', 'label' => __('messages.link.icon.cafe')],
                ['value' => 'fa-pizza-slice', 'label' => __('messages.link.icon.pizza')],
                ['value' => 'fa-burger', 'label' => __('messages.link.icon.burger')],
                ['value' => 'fa-bowl-food', 'label' => __('messages.link.icon.food')],
                ['value' => 'fa-wine-glass', 'label' => __('messages.link.icon.drinks')],
                ['value' => 'fa-cake-candles', 'label' => __('messages.link.icon.celebration')],
            ],
        ],
        [
            'label' => __('messages.link.icon.group.health'),
            'items' => [
                ['value' => 'fa-dumbbell', 'label' => __('messages.link.icon.fitness')],
                ['value' => 'fa-heart-pulse', 'label' => __('messages.link.icon.health')],
                ['value' => 'fa-person-running', 'label' => __('messages.link.icon.running')],
                ['value' => 'fa-spa', 'label' => __('messages.link.icon.wellness')],
                ['value' => 'fa-stethoscope', 'label' => __('messages.link.icon.medical')],
            ],
        ],
        [
            'label' => __('messages.link.icon.group.nature'),
            'items' => [
                ['value' => 'fa-leaf', 'label' => __('messages.link.icon.nature')],
                ['value' => 'fa-seedling', 'label' => __('messages.link.icon.sustainability')],
                ['value' => 'fa-paw', 'label' => __('messages.link.icon.animals')],
            ],
        ],
        [
            'label' => __('messages.link.icon.group.travel'),
            'items' => [
                ['value' => 'fa-map-marker', 'label' => __('messages.link.icon.location')],
                ['value' => 'fa-location-arrow', 'label' => __('messages.link.icon.directions')],
                ['value' => 'fa-map', 'label' => __('messages.link.icon.map')],
                ['value' => 'fa-compass', 'label' => __('messages.link.icon.discover')],
                ['value' => 'fa-plane', 'label' => __('messages.link.icon.travel')],
                ['value' => 'fa-car', 'label' => __('messages.link.icon.car')],
                ['value' => 'fa-bicycle', 'label' => __('messages.link.icon.bike')],
                ['value' => 'fa-bed', 'label' => __('messages.link.icon.accommodation')],
                ['value' => 'fa-suitcase-rolling', 'label' => __('messages.link.icon.trip')],
            ],
        ],
        [
            'label' => __('messages.link.icon.group.documents'),
            'items' => [
                ['value' => 'fa-file-lines', 'label' => __('messages.link.icon.document')],
                ['value' => 'fa-file-pdf', 'label' => __('messages.link.icon.pdf')],
                ['value' => 'fa-folder-open', 'label' => __('messages.link.icon.folder')],
                ['value' => 'fa-download', 'label' => __('messages.link.icon.download')],
                ['value' => 'fa-book', 'label' => __('messages.link.icon.book')],
                ['value' => 'fa-newspaper', 'label' => __('messages.link.icon.news')],
                ['value' => 'fa-bookmark', 'label' => __('messages.link.icon.bookmark')],
                ['value' => 'fa-list', 'label' => __('messages.link.icon.list')],
            ],
        ],
        [
            'label' => __('messages.link.icon.group.knowledge'),
            'items' => [
                ['value' => 'fa-graduation-cap', 'label' => __('messages.link.icon.education')],
                ['value' => 'fa-lightbulb', 'label' => __('messages.link.icon.ideas')],
                ['value' => 'fa-flask', 'label' => __('messages.link.icon.research')],
                ['value' => 'fa-trophy', 'label' => __('messages.link.icon.success')],
                ['value' => 'fa-award', 'label' => __('messages.link.icon.award')],
                ['value' => 'fa-certificate', 'label' => __('messages.link.icon.certificate')],
                ['value' => 'fa-rocket', 'label' => __('messages.link.icon.launch')],
            ],
        ],
        [
            'label' => __('messages.link.icon.group.tech'),
            'items' => [
                ['value' => 'fa-code', 'label' => __('messages.link.icon.code')],
                ['value' => 'fa-gamepad', 'label' => __('messages.link.icon.gaming')],
                ['value' => 'fa-wifi', 'label' => __('messages.link.icon.wifi')],
                ['value' => 'fa-cloud', 'label' => __('messages.link.icon.cloud')],
                ['value' => 'fa-gear', 'label' => __('messages.link.icon.settings')],
                ['value' => 'fa-lock', 'label' => __('messages.link.icon.secure')],
                ['value' => 'fa-shield-halved', 'label' => __('messages.link.icon.protection')],
                ['value' => 'fa-key', 'label' => __('messages.link.icon.access')],
                ['value' => 'fa-info-circle', 'label' => __('messages.link.icon.info')],
                ['value' => 'fa-question-circle', 'label' => __('messages.link.icon.help')],
            ],
        ],
    ];

    $iconPresets = [];
    foreach ($iconGroups as $iconGroup) {
        foreach ($iconGroup['items'] as $groupedPreset) {
            $iconPresets[] = $groupedPreset;
        }
    }

    $presetValues = [];
    foreach ($iconPresets as $preset) {
        $presetValues[] = strtolower((string) ($preset['value'] ?? ''));
    }
    $normalizedStoredIcon = strtolower($rawStoredIcon);
    $legacyPresetMap = [
        'fa-newspaper-o' => 'fa-newspaper',
        'fa-file-text-o' => 'fa-file-lines',
        'fa-lightbulb-o' => 'fa-lightbulb',
    ];
    if (isset($legacyPresetMap[$normalizedStoredIcon])) {
        $normalizedStoredIcon = $legacyPresetMap[$normalizedStoredIcon];
    }
    $selectedPresetIcon = '';
    if (!$showWebsiteIcon && $showIcon) {
        $selectedPresetIcon = in_array($normalizedStoredIcon, $presetValues, true)
            ? $normalizedStoredIcon
            : 'fa-external-link';
    }
@endphp

<x-field :label="__('messages.Title')" for="title">
    <input type="text" id="title" name="title" value="{{ old('title', $title) }}" class="form-control" required>
</x-field>

<x-field :label="__('messages.URL')" for="link-url">
    <x-https-field name="link" id="link-url" :value="old('link', $link)" required />
</x-field>

<div class="wv-checks" id="custom-link-icon-editor">
    <div class="form-check">
        <input type="hidden" name="GetSiteIcon" value="0">
        <input type="checkbox" class="form-check-input" id="GetSiteIcon" name="GetSiteIcon" value="1" @checked($showWebsiteIcon)>
        <label class="form-check-label" for="GetSiteIcon">{{ __('messages.Show website icon on button') }}</label>
    </div>

    <div class="form-check">
        <input type="hidden" name="show_icon" value="0">
        <input type="checkbox" class="form-check-input" id="show-icon" name="show_icon" value="1" @checked($showIcon)>
        <label class="form-check-label" for="show-icon">{{ __('messages.link.editor.use_custom_icon') }}</label>
    </div>

    <div class="wv-icons" data-icon-gallery-wrap role="group" aria-labelledby="icon-picker-title">
        <div class="wv-icons-head">
            <span class="form-label" id="icon-picker-title">{{ __('messages.link.editor.choose_icon') }}</span>
            <input
                type="search"
                class="form-control"
                data-icon-search-input
                placeholder="{{ __('messages.link.icon.search_placeholder') }}"
                aria-label="{{ __('messages.link.icon.search_placeholder') }}"
            >
        </div>
        <div class="wv-icons-grid" data-icon-gallery>
            @foreach($iconGroups as $groupIndex => $group)
                @php $groupLabel = (string) ($group['label'] ?? ''); @endphp
                <div class="wv-icons-group" data-icon-group="{{ $groupIndex }}">{{ $groupLabel }}</div>
                @foreach($group['items'] as $preset)
                    @php
                        $iconValue = strtolower((string) ($preset['value'] ?? ''));
                        $iconLabel = (string) ($preset['label'] ?? 'Icon');
                        $previewClass = strtolower((string) ($preset['preview'] ?? ($iconValue !== '' ? $iconValue : 'fa-magic')));
                    @endphp
                    <button
                        type="button"
                        class="wv-icon-option{{ $selectedPresetIcon === $iconValue ? ' is-active' : '' }}"
                        data-icon-option
                        data-icon-group-ref="{{ $groupIndex }}"
                        data-icon-value="{{ $iconValue }}"
                        data-icon-search="{{ $iconLabel }} {{ $iconValue }} {{ $groupLabel }}"
                        title="{{ $iconLabel }}"
                        aria-label="{{ $iconLabel }}"
                        aria-pressed="{{ $selectedPresetIcon === $iconValue ? 'true' : 'false' }}"
                    >
                        <i class="fa {{ $previewClass }}" aria-hidden="true"></i>
                    </button>
                @endforeach
            @endforeach
        </div>
        <p class="form-text" data-icon-empty role="status" hidden>{{ __('messages.link.icon.no_results') }}</p>
    </div>

    <div class="form-check">
        <input type="hidden" name="is_adult" value="0">
        <input type="checkbox" class="form-check-input" id="is_adult" name="is_adult" value="1" @checked($isAdultLink)>
        <label class="form-check-label" for="is_adult">{{ __('messages.link.editor.mark_18') }}</label>
    </div>

    <input type="hidden" id="custom-icon" name="custom_icon" value="{{ $selectedPresetIcon }}">
</div>

<script>
(() => {
    const initCustomLinkIconEditor = () => {
        const root = document.getElementById('custom-link-icon-editor');
        if (!root || root.dataset.bound === '1') {
            return;
        }
        root.dataset.bound = '1';

        const showIconInput = root.querySelector('#show-icon');
        const iconInput = root.querySelector('#custom-icon');
        const websiteIconToggle = document.getElementById('GetSiteIcon');
        const galleryWrap = root.querySelector('[data-icon-gallery-wrap]');
        const gallery = root.querySelector('[data-icon-gallery]');
        const iconOptions = Array.from(root.querySelectorAll('[data-icon-option]'));
        const groupLabels = Array.from(root.querySelectorAll('[data-icon-group]'));
        const searchInput = root.querySelector('[data-icon-search-input]');
        const emptyNote = root.querySelector('[data-icon-empty]');

        // Fold case and diacritics so "offnungszeiten" also finds "Öffnungszeiten".
        const foldSearchText = (value) => (value || '')
            .toLowerCase()
            .replace(/\u00df/g, 'ss')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '');

        const applyFilter = () => {
            const terms = foldSearchText(searchInput?.value || '').split(/\s+/).filter(Boolean);
            const matchedGroups = new Set();
            let visibleCount = 0;

            iconOptions.forEach((option) => {
                const haystack = foldSearchText(option.dataset.iconSearch || '');
                const matches = terms.every((term) => haystack.includes(term));
                option.hidden = !matches;
                if (matches) {
                    visibleCount += 1;
                    matchedGroups.add(option.dataset.iconGroupRef);
                }
            });

            groupLabels.forEach((label) => {
                label.hidden = !matchedGroups.has(label.dataset.iconGroup);
            });

            if (emptyNote) {
                emptyNote.hidden = visibleCount !== 0;
            }
        };

        // Only used on load, so a deep-in-the-list selection is visible without scrolling.
        const scrollActiveIntoView = () => {
            const active = iconOptions.find((option) => option.classList.contains('is-active') && !option.hidden);
            if (!gallery || !active || gallery.clientHeight === 0) {
                return;
            }

            const offset = active.offsetTop - gallery.offsetTop;
            if (offset < gallery.scrollTop || offset + active.offsetHeight > gallery.scrollTop + gallery.clientHeight) {
                gallery.scrollTop = Math.max(0, offset - (gallery.clientHeight - active.offsetHeight) / 2);
            }
        };

        const normalizeIconValue = (value) => (value || '').trim().toLowerCase();
        const legacyIconMap = {
            'fa-newspaper-o': 'fa-newspaper',
            'fa-file-text-o': 'fa-file-lines',
            'fa-lightbulb-o': 'fa-lightbulb',
        };
        const presetValues = new Set(iconOptions.map((option) => normalizeIconValue(option.dataset.iconValue)));

        const setGalleryDisabled = (disabled) => {
            iconOptions.forEach((option) => {
                option.disabled = disabled;
            });
            if (searchInput) {
                searchInput.disabled = disabled;
            }
        };

        const setGalleryVisible = (visible) => {
            if (!galleryWrap) {
                return;
            }
            galleryWrap.hidden = !visible;
        };

        const setActivePreset = (iconValue) => {
            iconOptions.forEach((option) => {
                const optionValue = normalizeIconValue(option.dataset.iconValue);
                const isActive = iconValue !== null && optionValue === iconValue;
                option.classList.toggle('is-active', isActive);
                option.setAttribute('aria-pressed', String(isActive));
            });
        };

        const applyState = () => {
            const websiteMode = !!websiteIconToggle?.checked;
            if (websiteMode && showIconInput?.checked) {
                showIconInput.checked = false;
            }
            const showGalleryIcon = !websiteMode && !!showIconInput?.checked;

            let iconValue = normalizeIconValue(iconInput?.value || '');
            if (legacyIconMap[iconValue]) {
                iconValue = legacyIconMap[iconValue];
                if (iconInput) {
                    iconInput.value = iconValue;
                }
            }

            if (websiteMode) {
                iconValue = '';
                if (iconInput) {
                    iconInput.value = '';
                }
            } else if (showGalleryIcon) {
                if (!presetValues.has(iconValue) || iconValue === '') {
                    iconValue = 'fa-external-link';
                    if (iconInput) {
                        iconInput.value = iconValue;
                    }
                }
            } else if (iconInput) {
                iconInput.value = '';
            }

            setGalleryDisabled(!showGalleryIcon);
            setActivePreset(showGalleryIcon ? iconValue : null);
            setGalleryVisible(showGalleryIcon);
        };

        iconOptions.forEach((option) => {
            option.addEventListener('click', () => {
                if (option.disabled || !iconInput) {
                    return;
                }

                if (websiteIconToggle) {
                    websiteIconToggle.checked = false;
                }
                if (showIconInput) {
                    showIconInput.checked = true;
                }
                iconInput.value = normalizeIconValue(option.dataset.iconValue);
                applyState();
            });
        });

        showIconInput?.addEventListener('change', () => {
            if (showIconInput.checked && websiteIconToggle) {
                websiteIconToggle.checked = false;
            }
            applyState();
        });
        websiteIconToggle?.addEventListener('change', () => {
            if (websiteIconToggle.checked && showIconInput) {
                showIconInput.checked = false;
            }
            applyState();
        });
        searchInput?.addEventListener('input', applyFilter);
        searchInput?.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && searchInput.value !== '') {
                event.preventDefault();
                searchInput.value = '';
                applyFilter();
            }
        });

        applyFilter();
        applyState();
        scrollActiveIntoView();
    };

    initCustomLinkIconEditor();
})();
</script>
