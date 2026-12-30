<?php use App\Models\UserData; ?>
@php
    $hubAppearance = $hubAppearance ?? hubAppearance($userinfo->id ?? null, ($GLOBALS['themeName'] ?? null) ?: ($userinfo->theme ?? null));
    $opensNewTab = UserData::getData($userinfo->id ?? null, 'links-new-tab') != false;
    $iconPath = static fn (string $name): string => 'assets/wayvio/icons/' . $name . '.svg';
    $visibleBlocks = collect($links)->reject(static fn ($link): bool => (string) ($link->type ?? '') === 'imprint' || ($link->name ?? '') === 'icon');
    $initial = 1;
@endphp

@include('wayvio.modules.block-libraries', ['links' => $links])

@if($visibleBlocks->isNotEmpty())
<main class="hub-blocks">
@foreach($visibleBlocks as $link)
    @if(isset($link->custom_html) && $link->custom_html)
        @php setBlockAssetContext($link->type); @endphp
        @include('blocks::' . $link->type . '.display', ['link' => $link, 'initial' => $initial++])
        @continue
    @endif
    @php
        $linkName = (string) $link->name;
        $rawCustomIcon = strtolower(trim((string) ($link->custom_icon ?? '')));
        $rawCustomIcon = [
            'fa-newspaper-o' => 'fa-newspaper',
            'fa-file-text-o' => 'fa-file-lines',
            'fa-lightbulb-o' => 'fa-lightbulb',
        ][$rawCustomIcon] ?? $rawCustomIcon;
        $isWebsite = $linkName === 'custom_website';
        $isPlainLink = $isWebsite || $linkName === 'custom';
        $isContact = in_array($linkName, ['vcard', 'phone', 'default email'], true);
        $brandName = strtolower(trim(str_replace('default ', '', $linkName)));
        $brand = $isPlainLink || $isContact ? null : (config('hub-brands')[$brandName] ?? null);

        $customIconClass = null;
        $favicon = null;
        $iconSvg = null;
        $iconUrl = null;
        if ($isPlainLink) {
            $hasIconClass = preg_match('/^(fa|bi)-[a-z0-9-]+$/', $rawCustomIcon, $iconSet) === 1
                && !($isWebsite && $rawCustomIcon === 'fa-external-link');
            if ($rawCustomIcon === 'ls-hidden-icon') {
                $customIconClass = null;
            } elseif ($hasIconClass) {
                $customIconClass = $iconSet[1] . ' ' . $rawCustomIcon;
            } elseif ($isWebsite) {
                $favicon = app(\App\Services\Links\WebsiteIconService::class)->url((int) $link->id);
            } else {
                $customIconClass = 'fa fa-external-link';
            }
        } else {
            $iconSvg = empty($brand['image']) ? recolorIconSvg(public_path($iconPath($brandName))) : null;
            $iconUrl = $iconSvg === null && file_exists(public_path($iconPath($brandName))) ? asset($iconPath($brandName)) : null;
            $customIconClass = $iconSvg === null && $iconUrl === null ? 'bi bi-globe2' : null;
        }

        $buttonStyle = '';
        if ($brand !== null) {
            $buttonStyle = "--hub-button-bg: {$brand['background']}; --hub-button-text: {$brand['label']}; --hub-button-line: " . ($brand['line'] ?? $brand['background']) . ';'
                . (isset($brand['line']) ? ' --hub-button-width: 1px;' : '');
        } elseif ($hubAppearance->allowsButtonCss && ($isPlainLink || ($isContact && !empty($link->use_button_style)))) {
            $storedCss = $hubAppearance->globalButtonCss;
            if ($storedCss === '') {
                $storedCss = trim((string) ($link->custom_css ?? ''));
                $storedCss = strtolower($storedCss) === 'null' ? '' : $storedCss;
                $storedCss = enforceCustomButtonTextColor(applyAccentColorToCustomButtonCss($storedCss, $userinfo->id ?? null, $hubAppearance->theme));
            }
            $buttonStyle = $hubAppearance->buttonStyle($storedCss);
        }

        $hasIcon = $customIconClass || $favicon || $iconSvg || $iconUrl;
        $isAdultLink = !empty($link->is_adult);
    @endphp
    <a id="{{ $link->id }}" class="hub-button button-click{{ $hasIcon || $isAdultLink ? ' has-sides' : '' }}" @if($buttonStyle !== '')style="{{ $buttonStyle }}"@endif rel="noopener noreferrer nofollow ugc noindex" href="{{ $linkName === 'vcard' ? route('vcard') . '/' . $link->id : $link->link }}" @if($opensNewTab && !in_array($linkName, ['vcard', 'phone'], true))target="_blank"@endif>
        @if($customIconClass)
        <i class="hub-icon {{ $customIconClass }}" aria-hidden="true"></i>
        @elseif($favicon)
        <img alt="" class="hub-icon" src="{{ $favicon }}" onerror="this.replaceWith(Object.assign(document.createElement('i'), {className: 'hub-icon bi bi-globe2'}))">
        @elseif($iconSvg)
        <span class="hub-icon" aria-hidden="true">{!! $iconSvg !!}</span>
        @elseif($iconUrl)
        <img alt="" class="hub-icon" src="{{ $iconUrl }}">
        @endif
        <span class="hub-button-label">{{ $link->title }}</span>
        @if($isAdultLink)
        <span class="hub-age" aria-label="{{ __('messages.link.adults_only') }}">18+</span>
        @endif
    </a>
@endforeach
</main>
@endif

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function handleClickOrTouch(event) {
                var buttonEl = event.target.closest('.button-click');
                if (buttonEl) {
                    var id = buttonEl.id;
                    if (!sessionStorage.getItem('clicked-' + id)) {
                        var url = '{{ route("clickNumber") }}/' + id;
                        fetch(url, {
                            method: 'GET',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                        });
                        sessionStorage.setItem('clicked-' + id, 'true');
                    }
                }
            }
    
            document.addEventListener('mousedown', function (event) {
                if (event.button === 0 || event.button === 1) {
                    handleClickOrTouch(event);
                }
            });
    
            document.addEventListener('touchstart', handleClickOrTouch);
        });
    </script>
