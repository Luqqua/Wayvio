<?php

function findFile($name)
{
    $directory = base_path("/assets/wayvio/images/");
    $files = scandir($directory);
    $pathinfo = "error.error";
    $pattern = '/^' . preg_quote($name, '/') . '(_\w+)?\.\w+$/i';
    foreach ($files as $file) {
        if (preg_match($pattern, $file)) {
            $pathinfo = $file;
            break;
        }
    }
    return $pathinfo;
}

function uploadMediaStorageService(): \App\Services\Uploads\MediaStorageService
{
    return app(\App\Services\Uploads\MediaStorageService::class);
}

function userAvatarMediaPath($userId): ?string
{
    $resolvedUserId = (int) $userId;
    if ($resolvedUserId <= 0) {
        return null;
    }

    return uploadMediaStorageService()->avatarPathForUser($resolvedUserId);
}

function userAvatarExists($userId): bool
{
    return userAvatarMediaPath($userId) !== null;
}

function userAvatarUrl($userId): ?string
{
    $path = userAvatarMediaPath($userId);

    return $path ? uploadMediaStorageService()->url($path) : null;
}

function userBackgroundMediaPath($userId): ?string
{
    $resolvedUserId = (int) $userId;
    if ($resolvedUserId <= 0) {
        return null;
    }

    return uploadMediaStorageService()->backgroundPathForUser($resolvedUserId);
}

function userBackgroundExists($userId): bool
{
    return userBackgroundMediaPath($userId) !== null;
}

function userBackgroundUrl($userId): ?string
{
    $path = userBackgroundMediaPath($userId);

    return $path ? uploadMediaStorageService()->url($path) : null;
}

function userFaviconMediaPath($userId): ?string
{
    $resolvedUserId = (int) $userId;
    if ($resolvedUserId <= 0) {
        return null;
    }

    return uploadMediaStorageService()->faviconPathForUser($resolvedUserId);
}

function userFaviconExists($userId): bool
{
    return userFaviconMediaPath($userId) !== null;
}

function userFaviconUrl($userId): ?string
{
    $path = userFaviconMediaPath($userId);

    return $path ? uploadMediaStorageService()->url($path) : null;
}

function mediaPathExists($pathOrKey): bool
{
    return uploadMediaStorageService()->exists(is_string($pathOrKey) ? $pathOrKey : null);
}

function mediaPathUrl($pathOrKey): ?string
{
    if (!is_string($pathOrKey)) {
        return null;
    }

    return uploadMediaStorageService()->url($pathOrKey);
}

function findAvatar($name)
{
    $path = userAvatarMediaPath($name);

    return $path ?? 'error.error';
}

function findBackground($name)
{
    $path = userBackgroundMediaPath($name);

    return $path ?? 'error.error';
}

function analyzeImageBrightness($file) {
    try {
    if (!is_string($file) || trim($file) === '') {
      return 'dark';
    }

    $candidatePath = ltrim(trim($file), '/');
    if (!str_contains($candidatePath, '/')) {
      $candidatePath = 'assets/img/background-img/' . $candidatePath;
    }
    if (preg_match('/^https?:\/\//i', $candidatePath) === 1) {
      return 'dark';
    }
    $file = base_path($candidatePath);
  
    // Get image information using getimagesize
    $imageInfo = getimagesize($file);
    if (!$imageInfo) {
      return 'dark';
    }
  
    // Get the image type
    $type = $imageInfo[2];
  
    // Load the image based on its type
    switch ($type) {
      case IMAGETYPE_JPEG:
      case IMAGETYPE_JPEG2000:
        $img = imagecreatefromjpeg($file);
        break;
      case IMAGETYPE_PNG:
        $img = imagecreatefrompng($file);
        break;
      default:
        return 'dark';
    }
  
    // Get image dimensions
    $width = imagesx($img);
    $height = imagesy($img);
  
    // Calculate the average brightness of the image
    $total_brightness = 0;
    for ($x=0; $x<$width; $x++) {
      for ($y=0; $y<$height; $y++) {
        $rgb = imagecolorat($img, $x, $y);
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;
        $brightness = (int)(($r + $g + $b) / 3);
        $total_brightness += $brightness;
      }
    }
    $avg_brightness = $total_brightness / ($width * $height);
  
    // Determine if the image is more dark or light
    if ($avg_brightness < 128) {
      return 'dark';
    } else {
      return 'light';
    }
      } catch (\Throwable $th) {
          return null;
      }
  }

if (!function_exists('hexToHsl')) {
    function hexToHsl(string $hex): array {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        $r = hexdec(substr($hex, 0, 2)) / 255;
        $g = hexdec(substr($hex, 2, 2)) / 255;
        $b = hexdec(substr($hex, 4, 2)) / 255;
        $max = max($r, $g, $b);
        $min = min($r, $g, $b);
        $l = ($max + $min) / 2;
        if ($max === $min) {
            $h = $s = 0.0;
        } else {
            $d = $max - $min;
            $s = $l > 0.5 ? $d / (2 - $max - $min) : $d / ($max + $min);
            switch ($max) {
                case $r: $h = (($g - $b) / $d + ($g < $b ? 6 : 0)) / 6; break;
                case $g: $h = (($b - $r) / $d + 2) / 6; break;
                default:  $h = (($r - $g) / $d + 4) / 6; break;
            }
        }
        return ['h' => $h * 360, 's' => $s * 100, 'l' => $l * 100];
    }
}

if (!function_exists('hslToHex')) {
    function hslToHex(float $h, float $s, float $l): string {
        $h /= 360; $s /= 100; $l /= 100;
        if ($s == 0.0) {
            $v = (int) round($l * 255);
            $c = str_pad(dechex($v), 2, '0', STR_PAD_LEFT);
            return '#' . $c . $c . $c;
        }
        $q = $l < 0.5 ? $l * (1 + $s) : $l + $s - $l * $s;
        $p = 2 * $l - $q;
        $hueToRgb = function (float $p, float $q, float $t): float {
            if ($t < 0) $t += 1;
            if ($t > 1) $t -= 1;
            if ($t < 1/6) return $p + ($q - $p) * 6 * $t;
            if ($t < 1/2) return $q;
            if ($t < 2/3) return $p + ($q - $p) * (2/3 - $t) * 6;
            return $p;
        };
        $r = (int) round($hueToRgb($p, $q, $h + 1/3) * 255);
        $g = (int) round($hueToRgb($p, $q, $h) * 255);
        $b = (int) round($hueToRgb($p, $q, $h - 1/3) * 255);
        return '#' . str_pad(dechex($r), 2, '0', STR_PAD_LEFT)
                   . str_pad(dechex($g), 2, '0', STR_PAD_LEFT)
                   . str_pad(dechex($b), 2, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('darkenHex')) {
    function darkenHex(string $hex, int $amount): string {
        $hsl = hexToHsl($hex);
        return hslToHex($hsl['h'], $hsl['s'], max(0.0, $hsl['l'] - $amount));
    }
}

if (!function_exists('autoAccentColor')) {
    function autoAccentColor(string $baseHex): string {
        $hsl = hexToHsl($baseHex);
        $newH = fmod($hsl['h'] + 30, 360);
        $newS = min(100.0, $hsl['s'] + 5);
        $newL = min(82.0, $hsl['l'] + 20);
        return hslToHex($newH, $newS, $newL);
    }
}

function hexToRgba(string $hex, float $opacity = 1.0) {
    $hex = ltrim($hex, '#');

    if (strlen($hex) === 3) {
        $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }

    if (strlen($hex) !== 6) {
        return 'rgba(0, 0, 0, ' . max(0, min($opacity, 1)) . ')';
    }

    $int = hexdec($hex);
    $r = ($int >> 16) & 255;
    $g = ($int >> 8) & 255;
    $b = $int & 255;

    $alpha = max(0, min($opacity, 1));

    return "rgba($r, $g, $b, $alpha)";
}

if (!function_exists('normalizeHexColor')) {
    function normalizeHexColor($value, string $fallback = '#FFFFFF'): string
    {
        $fallbackColor = '#FFFFFF';
        if (is_string($fallback) && preg_match('/^#?([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', trim($fallback), $fallbackMatch) === 1) {
            $fallbackHex = strtoupper($fallbackMatch[1]);
            if (strlen($fallbackHex) === 3) {
                $fallbackHex = $fallbackHex[0] . $fallbackHex[0] . $fallbackHex[1] . $fallbackHex[1] . $fallbackHex[2] . $fallbackHex[2];
            }
            $fallbackColor = '#' . $fallbackHex;
        }

        if (!is_string($value) || trim($value) === '') {
            return $fallbackColor;
        }

        if (preg_match('/^#?([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', trim($value), $matches) !== 1) {
            return $fallbackColor;
        }

        $hex = strtoupper($matches[1]);
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }

        return '#' . $hex;
    }
}

if (!function_exists('recolorIconSvg')) {
    /**
     * An icon in the label colour of its button, ready to be inlined.
     * Icons with several colours return null and stay an image.
     */
    function recolorIconSvg(string $absolutePath): ?string
    {
        static $cache = [];

        if (array_key_exists($absolutePath, $cache)) {
            return $cache[$absolutePath];
        }

        $svg = file_exists($absolutePath) ? file_get_contents($absolutePath) : false;
        if (!is_string($svg) || preg_match('/<image|gradient|<svg.*<svg/is', $svg) === 1) {
            return $cache[$absolutePath] = null;
        }

        $svg = preg_replace('/<\?xml.*?\?>|<!--.*?-->|<title>.*?<\/title>|<title\/>|<script[^>]*\/>/s', '', $svg);
        $color = '#[0-9a-f]{3,8}\b|\bwhite\b|\bblack\b|rgba?\([^)]*\)';
        preg_match_all('/(?:fill|stroke)\s*[=:]\s*["\']?(' . $color . ')/i', $svg, $matches);
        $colors = array_unique(array_map(
            static fn (string $match): string => in_array(strtolower($match), ['#fff', '#ffffff', '#fefefe', 'white'], true) ? 'white' : strtolower($match),
            $matches[1]
        ));
        if (count($colors) > 1) {
            return $cache[$absolutePath] = null;
        }

        $svg = $colors === []
            ? preg_replace('/<svg\b/', '<svg fill="currentColor"', $svg, 1)
            : preg_replace('/((?:fill|stroke)\s*[=:]\s*["\']?)(?:' . $color . ')/i', '$1currentColor', $svg);

        // Ids and class names of an inlined icon apply to the whole page
        $scope = preg_replace('/[^a-z0-9]+/i', '-', pathinfo($absolutePath, PATHINFO_FILENAME));
        $svg = preg_replace('/(\sid="|\bclass="|url\(#|href="#)(?=[\w-])/', '$1' . $scope . '-', $svg);
        $svg = preg_replace_callback(
            '/<style[^>]*>.*?<\/style>/s',
            static fn (array $style): string => preg_replace('/\.([a-z][\w-]*)(?=\s*\{)/i', '.' . $scope . '-$1', $style[0]),
            $svg
        );

        if (preg_match('/^[^>]*<svg[^>]*\bviewBox=/s', $svg) !== 1
            && preg_match('/<svg[^>]*\bwidth="([\d.]+)(?:px)?"[^>]*\bheight="([\d.]+)(?:px)?"/', $svg, $size) === 1) {
            $svg = preg_replace('/<svg\b/', "<svg viewBox=\"0 0 {$size[1]} {$size[2]}\"", $svg, 1);
        }

        return $cache[$absolutePath] = trim($svg);
    }
}

if (!function_exists('isHexColorDark')) {
    function isHexColorDark(string $hexColor): bool
    {
        $normalized = normalizeHexColor($hexColor, '#FFFFFF');
        $int = hexdec(ltrim($normalized, '#'));
        $r = ($int >> 16) & 255;
        $g = ($int >> 8) & 255;
        $b = $int & 255;

        $luminance = (0.2126 * $r + 0.7152 * $g + 0.0722 * $b) / 255;

        return $luminance < 0.5;
    }
}

if (!function_exists('resolvePageFeatureOwnerUser')) {
    function resolvePageFeatureOwnerUser($userId): ?\App\Models\User
    {
        static $cache = [];

        $cacheKey = is_scalar($userId) ? (string) $userId : 'null';
        if (array_key_exists($cacheKey, $cache)) {
            return $cache[$cacheKey];
        }

        $resolvedUserId = (int) $userId;
        if ($resolvedUserId <= 0) {
            return $cache[$cacheKey] = null;
        }

        $pageUser = \App\Models\User::query()->select('id', 'role')->find($resolvedUserId);
        if (!$pageUser) {
            return $cache[$cacheKey] = null;
        }

        $featureOwner = $pageUser;
        if ($pageUser->isAgencyHubAccount() && \Illuminate\Support\Facades\Schema::hasTable('agency_hubs')) {
            $agencyUserId = (int) \App\Models\AgencyHub::query()
                ->where('managed_user_id', $resolvedUserId)
                ->where('status', 'active')
                ->value('agency_user_id');

            if ($agencyUserId > 0 && $agencyUserId !== $resolvedUserId) {
                $agencyUser = \App\Models\User::query()->select('id', 'role')->find($agencyUserId);
                if ($agencyUser) {
                    $featureOwner = $agencyUser;
                }
            }
        }

        return $cache[$cacheKey] = $featureOwner;
    }
}

if (!function_exists('pageOwnerHasTierFeature')) {
    function pageOwnerHasTierFeature($userId, string $featureKey): bool
    {
        static $cache = [];

        $cacheKey = (is_scalar($userId) ? (string) $userId : 'null') . '|' . trim($featureKey);
        if (array_key_exists($cacheKey, $cache)) {
            return $cache[$cacheKey];
        }

        $featureOwner = resolvePageFeatureOwnerUser($userId);
        if (!$featureOwner) {
            return $cache[$cacheKey] = false;
        }

        if (in_array((string) ($featureOwner->role ?? ''), ['vip', 'admin'], true)) {
            return $cache[$cacheKey] = true;
        }

        if (
            !class_exists(\Modules\Tiers\Services\SubscriptionManager::class)
            || !class_exists(\Modules\Tiers\Services\TierResolver::class)
        ) {
            return $cache[$cacheKey] = false;
        }

        if (
            !\Illuminate\Support\Facades\Schema::hasTable('tiers')
            || !\Illuminate\Support\Facades\Schema::hasTable('user_subscriptions')
        ) {
            return $cache[$cacheKey] = false;
        }

        $subscriptionManager = app(\Modules\Tiers\Services\SubscriptionManager::class);
        $tierResolver = app(\Modules\Tiers\Services\TierResolver::class);
        $tier = $subscriptionManager->getUserTier($featureOwner);

        return $cache[$cacheKey] = $tierResolver->featureEnabled($tier, $featureKey);
    }
}

if (!function_exists('resolveTemplateDesignSettings')) {
    function resolveTemplateDesignSettings($userId, ?string $themeName = null): array
    {
        static $cache = [];

        $resolvedTheme = is_string($themeName) && trim($themeName) !== ''
            ? trim($themeName)
            : null;

        if ($resolvedTheme === null && (int) $userId > 0) {
            $resolvedTheme = (string) (\App\Models\User::query()->where('id', (int) $userId)->value('theme') ?? 'default');
        }

        $resolvedTheme = $resolvedTheme ?: 'default';
        $cacheKey = ((int) $userId) . '|' . strtolower($resolvedTheme);
        if (isset($cache[$cacheKey])) {
            return $cache[$cacheKey];
        }

        $template = templateCatalog()->templateByTheme($resolvedTheme, true);
        $defaults = is_array($template) ? (array) ($template['design_defaults'] ?? []) : [];
        $fallbackColor = normalizeHexColor($defaults['text_accent_color'] ?? null, '#FFFFFF');

        $settings = [
            'text_accent_color' => $fallbackColor,
            'accent_color' => normalizeHexColor($defaults['text_accent_color'] ?? null, $fallbackColor),
            'button_style' => in_array(($defaults['button_style'] ?? 'outline'), ['solid', 'outline'], true) ? $defaults['button_style'] : 'outline',
            'button_text_color' => normalizeHexColor($defaults['button_text_color'] ?? null, $fallbackColor),
            'button_background_color' => ($defaults['button_background_color'] ?? 'transparent') === 'transparent'
                ? 'transparent'
                : normalizeHexColor($defaults['button_background_color'] ?? null, '#FFFFFF'),
            'button_border_color' => normalizeHexColor($defaults['button_border_color'] ?? null, $fallbackColor),
        ];

        $canUseTextAccent = pageOwnerHasTierFeature($userId, 'design.custom_colors')
            || pageOwnerHasTierFeature($userId, 'design.link_styling');
        if ($canUseTextAccent) {
            $rawMode = \App\Models\UserData::getData($userId, 'text_color_mode');
            $mode = is_string($rawMode) ? strtolower(trim($rawMode)) : '';
            $rawCustomColor = \App\Models\UserData::getData($userId, 'text_color_custom');
            $customColor = normalizeHexColor($rawCustomColor, $settings['text_accent_color']);

            if ($mode === 'black') {
                $userColor = '#000000';
            } elseif ($mode === 'white') {
                $userColor = '#FFFFFF';
            } elseif ($mode === 'custom') {
                $userColor = $customColor;
            } else {
                $userColor = null;
            }

            if ($userColor !== null) {
                $settings['text_accent_color'] = $userColor;
                $settings['accent_color'] = $userColor;
                $settings['button_text_color'] = $userColor;
                $settings['button_border_color'] = $userColor;
            }
        }

        return $cache[$cacheKey] = $settings;
    }
}

if (!function_exists('resolveUserTextColorSettings')) {
    function resolveUserTextColorSettings($userId, ?string $themeName = null): array
    {
        static $cache = [];

        $cacheKey = (is_scalar($userId) ? (string) $userId : 'null') . '|' . strtolower((string) ($themeName ?? ''));
        if (isset($cache[$cacheKey])) {
            return $cache[$cacheKey];
        }

        $designSettings = resolveTemplateDesignSettings($userId, $themeName);
        $templateTextColor = normalizeHexColor($designSettings['text_accent_color'] ?? null, '#FFFFFF');
        $canUseTextAccent = pageOwnerHasTierFeature($userId, 'design.custom_colors')
            || pageOwnerHasTierFeature($userId, 'design.link_styling');
        if (!$canUseTextAccent) {
            return $cache[$cacheKey] = [
                'mode' => 'template',
                'color' => $templateTextColor,
                'custom_color' => $templateTextColor,
                'is_dark' => isHexColorDark($templateTextColor),
            ];
        }

        $rawMode = \App\Models\UserData::getData($userId, 'text_color_mode');
        $mode = is_string($rawMode) ? strtolower(trim($rawMode)) : '';
        if (!in_array($mode, ['white', 'black', 'custom'], true)) {
            $mode = 'template';
        }

        $rawCustomColor = \App\Models\UserData::getData($userId, 'text_color_custom');
        $customColor = normalizeHexColor($rawCustomColor, $templateTextColor);

        if ($mode === 'black') {
            $resolvedColor = '#000000';
        } elseif ($mode === 'custom') {
            $resolvedColor = $customColor;
        } elseif ($mode === 'white') {
            $resolvedColor = '#FFFFFF';
        } else {
            $resolvedColor = $templateTextColor;
        }

        return $cache[$cacheKey] = [
            'mode' => $mode,
            'color' => $resolvedColor,
            'custom_color' => $customColor,
            'is_dark' => isHexColorDark($resolvedColor),
        ];
    }
}

if (!function_exists('wayvioDefaultCustomButtonCss')) {
    function wayvioDefaultCustomButtonCss(): string
    {
        return '--ls-gradient-enabled: 0; color: #000000; background-color: transparent; background-image: none; border-style: solid; border-width: 2px; border-color: #000000; border-radius: 8px; font-family: inherit;';
    }
}

if (!function_exists('wayvioPreviousDefaultCustomButtonCss')) {
    /**
     * The factory style stored for accounts created before the outline default. It still has to
     * count as untouched, otherwise those accounts would suddenly inline it on other templates.
     */
    function wayvioPreviousDefaultCustomButtonCss(): string
    {
        return '--ls-gradient-enabled: 0; color: #000000; background-color: #079AA2; background-image: none; border-style: none; border-width: 0; border-color: #000000; border-radius: 8px; font-family: inherit;';
    }
}

if (!function_exists('normalizeButtonCssForComparison')) {
    function normalizeButtonCssForComparison($css): string
    {
        if (!is_string($css)) {
            return '';
        }

        $css = strtolower(trim($css));
        $css = preg_replace('/\s+/', ' ', $css) ?? $css;
        $css = preg_replace('/\s*([:;])\s*/', '$1', $css) ?? $css;

        return rtrim($css, ';') . ';';
    }
}

if (!function_exists('isWayvioDefaultCustomButtonCss')) {
    function isWayvioDefaultCustomButtonCss($css): bool
    {
        $normalizedCss = normalizeButtonCssForComparison($css);

        return $normalizedCss === normalizeButtonCssForComparison(wayvioDefaultCustomButtonCss())
            || $normalizedCss === normalizeButtonCssForComparison(wayvioPreviousDefaultCustomButtonCss());
    }
}

if (!function_exists('enforceCustomButtonTextColor')) {
    /**
     * Re-appends the colour from the button editor as an important declaration, so that no
     * stylesheet outranks it. Only the colour is escalated; background, border and radius keep
     * the precedence they already have. CSS that declares no colour of its own is returned
     * untouched, so the template keeps deciding wherever the user never picked one.
     */
    function enforceCustomButtonTextColor($css): string
    {
        if (!is_string($css)) {
            return '';
        }

        $css = trim($css);
        if ($css === '') {
            return '';
        }

        if (preg_match('/(?:^|;)\s*color\s*:[^;]*!important/i', $css) === 1) {
            return $css;
        }

        if (preg_match('/(?:^|;)\s*color\s*:\s*(#[0-9a-fA-F]{3,6})\s*(?:;|$)/i', $css, $match) !== 1) {
            return $css;
        }

        return rtrim($css, ';') . '; color: ' . $match[1] . ' !important;';
    }
}

if (!function_exists('userOverridesButtonTextColor')) {
    function userOverridesButtonTextColor($userId): bool
    {
        return (string) \App\Models\UserData::getData($userId, 'button_text_color_override') === '1';
    }
}

if (!function_exists('applyAccentColorToCustomButtonCss')) {
    /**
     * Unless the user explicitly chose a deviating colour in the button editor, the button text
     * and border follow the text/accent colour from the design page. The colour stored in the
     * button editor CSS is kept as-is, so switching the override back on restores it.
     */
    function applyAccentColorToCustomButtonCss($css, $userId, ?string $themeName = null): string
    {
        if (!is_string($css) || trim($css) === '') {
            return is_string($css) ? trim($css) : '';
        }

        $css = trim($css);
        $themeName = is_string($themeName) && trim($themeName) !== '' ? trim($themeName) : null;
        if ($themeName === null && (int) $userId > 0) {
            $themeName = (string) (\App\Models\User::query()->where('id', (int) $userId)->value('theme') ?? 'default');
        }
        $themeName = $themeName ?: 'default';

        if (userOverridesButtonTextColor($userId) || !templateCapability($themeName, 'text_accent', $themeName === 'default')) {
            return $css;
        }

        $accentColor = resolveTemplateDesignSettings($userId, $themeName)['button_text_color'] ?? null;
        if (!is_string($accentColor) || $accentColor === '') {
            return $css;
        }

        return preg_replace(
            '/(^|;)(\s*(?:border-)?color\s*:\s*)#[0-9a-fA-F]{3,6}(?=\s*(?:;|$))/i',
            '${1}${2}' . $accentColor,
            $css
        ) ?? $css;
    }
}

if (!function_exists('applyWayvioDefaultDesignSettings')) {
    function applyWayvioDefaultDesignSettings(?int $userId): void
    {
        $resolvedUserId = (int) $userId;
        if ($resolvedUserId <= 0) {
            return;
        }

        \App\Models\UserData::saveData($resolvedUserId, 'text_color_mode', 'black');
        \App\Models\UserData::saveData($resolvedUserId, 'text_color_custom', '#000000');
        \App\Models\UserData::saveData($resolvedUserId, 'global_custom_button_css', wayvioDefaultCustomButtonCss());
    }
}

if (!function_exists('contentBlockStyleAliases')) {
    function contentBlockStyleAliases(): array
    {
        return [
            'clean' => 'clean',
            'glass' => 'glass',
            'bold' => 'bold',
            // Legacy aliases kept for backward compatibility.
            'soft' => 'glass',
            'accent' => 'glass',
            'ghost' => 'clean',
            'minimal' => 'clean',
        ];
    }
}

if (!function_exists('contentBlockStyleAllowedValues')) {
    function contentBlockStyleAllowedValues(): array
    {
        return ['clean', 'glass', 'bold'];
    }
}

if (!function_exists('contentBlockStyleValidInputs')) {
    function contentBlockStyleValidInputs(): array
    {
        return array_keys(contentBlockStyleAliases());
    }
}

if (!function_exists('contentBlockStyleInRule')) {
    function contentBlockStyleInRule(): string
    {
        return 'in:' . implode(',', contentBlockStyleValidInputs());
    }
}

if (!function_exists('normalizeContentBlockStyle')) {
    function normalizeContentBlockStyle($value, string $default = 'glass'): string
    {
        $allowed = contentBlockStyleAllowedValues();
        if (!in_array($default, $allowed, true)) {
            $default = 'glass';
        }

        $raw = strtolower(trim((string) $value));
        if ($raw === '') {
            return $default;
        }

        $aliases = contentBlockStyleAliases();
        $normalized = $aliases[$raw] ?? null;
        if ($normalized === null) {
            return $default;
        }

        return in_array($normalized, $allowed, true) ? $normalized : $default;
    }
}

if (!function_exists('templateCatalog')) {
    function templateCatalog(): \App\Services\Templates\TemplateCatalogService
    {
        return app(\App\Services\Templates\TemplateCatalogService::class);
    }
}

if (!function_exists('versionedThemeUrl')) {
    /**
     * Theme files are served as immutable for one year, so the URL has to change whenever the file does.
     */
    function versionedThemeUrl(string $path): string
    {
        $path = ltrim(str_replace('\\', '/', $path), '/');
        $file = base_path('themes/' . $path);

        return url('/themes/' . $path) . (is_file($file) ? '?v=' . filemtime($file) : '');
    }
}

if (!function_exists('hubAppearance')) {
    function hubAppearance($userId, ?string $themeName): \App\Services\Hubs\HubAppearance
    {
        return app(\App\Services\Hubs\HubAppearanceService::class)->forHub((int) $userId, $themeName);
    }
}

if (!function_exists('resolveTemplateCapabilities')) {
    function resolveTemplateCapabilities(?string $themeName): array
    {
        return templateCatalog()->capabilitiesForTheme($themeName);
    }
}

if (!function_exists('templateCapability')) {
    function templateCapability(?string $themeName, string $capability, bool $default = false): bool
    {
        return templateCatalog()->capabilityForTheme($themeName, $capability, $default);
    }
}

if (!function_exists('resolveTemplateForTheme')) {
    function resolveTemplateForTheme(?string $themeName): ?array
    {
        return templateCatalog()->templateByTheme($themeName);
    }
}

if (!function_exists('resolveTemplateVariantForUser')) {
    function resolveTemplateVariantForUser($userId, ?string $themeName): ?array
    {
        $template = resolveTemplateForTheme($themeName);
        if (!$template) {
            return null;
        }

        $rawVariantId = \App\Models\UserData::getData($userId, 'theme_variant_id');
        $variantId = is_string($rawVariantId) ? $rawVariantId : null;

        return templateCatalog()->variantForTemplateId((string) ($template['id'] ?? ''), $variantId);
    }
}

function external_file_get_contents($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:80.0) Gecko/20100101 Firefox/80.0');
    $data = curl_exec($ch);
    curl_close($ch);
    return $data;
}

function footer($key)
{
    $upperStr = strtoupper($key);
    if (env('TITLE_FOOTER_'.$upperStr) == "") {
        $title = __('messages.footer.'.$key);
    } else {
        $title = env('TITLE_FOOTER_'.$upperStr);
    }
    return $title;
}

function strip_tags_except_allowed_protocols($str) {
    preg_match_all('/<a[^>]+>(.*?)<\/a>/i', $str, $matches, PREG_SET_ORDER);

    foreach ($matches as $val) {
        if (!preg_match('/href=["\'](http:|https:|mailto:|tel:)[^"\']*["\']/', $val[0])) {
            $str = str_replace($val[0], $val[1], $str);
        }
    }

    return $str;
}

if(!function_exists('setBlockAssetContext')) {
  function setBlockAssetContext($type = null) {
      static $currentType = null;
      if ($type !== null) {
          $currentType = $type;
      }
      return $currentType;
  }
}

// Get custom block assets
if(!function_exists('block_asset')) {
  function block_asset($file) {
      $type = setBlockAssetContext(); // Retrieve the current type context
      return url("block-asset/$type?asset=$file");
  }
}

if(!function_exists('get_block_file_contents')) {
  function get_block_file_contents($file) {
      $type = setBlockAssetContext(); // Retrieve the current type context
      return file_get_contents(base_path("blocks/$type/$file"));
  }
}

function block_text_translation_check($text) {
  if (empty($text)) {
    return false;
  }
  $translate = __("messages.$text");
  return $translate === "messages.$text" ? true : false;
}

function block_text($text) {
  $translate = __("messages.$text");
  return $translate === "messages.$text" ? $text : $translate;
}

function bt($text) {
  return block_text($text);
}

if (!function_exists('reservedSlugs')) {
  /**
   * First path segments and hostnames Wayvio uses itself. Entries must be lowercase;
   * isReservedSlug() compares case-insensitively.
   *
   * @return list<string>
   */
  function reservedSlugs(): array {
    return [
      'dashboard','admin','account','api','studio','panel','login','register','password','stripe','going',
      'info','pages','theme','vcard','u','report','demo-page','block-asset','social-auth','export','import',
      'checkout','billing','pricing','blocked','forgot-password','reset-password','verify-email','email',
      'two-factor-challenge','two-factor','logout','blog',
      'help','subscriptions','export-all','export-links','agency','forms','ref','p','themes','internal',
      'livewire','env-editor','rappasoft','accept-legal','accept-terms','confirm-password','validate-handle',
      'uplink','deletelink','clearicon','edit-icons','home',
      'create-admin','db','mysql','mysql-test','options','editconfiginstaller','_ignition','_boost',
      'assets','css','js','backups','storage','img','images','fonts',
      'imprint','impressum','privacy','datenschutz','datenschutzerklaerung',
      'robots.txt','sitemap.xml','favicon.ico','manifest.json','site.webmanifest','index.php','mix-manifest.json',
      'www','captcha','customers','cname','app','deleted','mail','status','docs',
      'hilfe','hilfecenter','helpcenter','help-center','support','kontakt','contact','agb','avv','wayvio'
    ];
  }
}

if (!function_exists('isReservedSlug')) {
  function isReservedSlug(mixed $slug): bool {
    return is_string($slug) && in_array(strtolower(trim($slug)), reservedSlugs(), true);
  }
}

if (!function_exists('publicSlugPattern')) {
  /**
   * Every character registration and hub creation already allow (letters, digits, ".", "_", "-").
   * Quotes, brackets, slashes, whitespace and control characters are rejected.
   */
  function publicSlugPattern(): string {
    return '/^[\p{L}0-9._-]+$/u';
  }
}

if (!function_exists('pageNameMessages')) {
  /**
   * What is wrong with the name of a page, for the registration and the settings.
   *
   * @return array<string, string>
   */
  function pageNameMessages(bool $allowsDots): array {
    return [
      'littlelink_name.required' => __('messages.page_name.required'),
      'littlelink_name.max' => __('messages.page_name.too_long'),
      'littlelink_name.unique' => __('messages.page_name.taken'),
      'littlelink_name.isunique' => __('messages.page_name.taken'),
      'littlelink_name.regex' => __($allowsDots ? 'messages.page_name.characters_with_dot' : 'messages.page_name.characters'),
      'littlelink_name.notreserved' => __('messages.page_name.reserved'),
    ];
  }
}

if (!function_exists('displayDate')) {
  /**
   * A date as text in the language of the page: 24.06.2027 or Jun 24, 2027.
   * Everything is stored in UTC, customers see German time.
   */
  function displayDate(?\DateTimeInterface $date, ?string $locale = null): string
  {
    if ($date === null) {
      return '';
    }

    return inDisplayTimezone($date)->format(($locale ?? app()->getLocale()) === 'de' ? 'd.m.Y' : 'M j, Y');
  }
}

if (!function_exists('displayDateTime')) {
  /**
   * The same with the time: 24.06.2027 14:00 Uhr or Jun 24, 2027 14:00 CEST.
   */
  function displayDateTime(\DateTimeInterface $date, ?string $locale = null): string
  {
    $locale ??= app()->getLocale();

    return displayDate($date, $locale) . inDisplayTimezone($date)->format($locale === 'de' ? ' H:i \U\h\r' : ' H:i T');
  }
}

if (!function_exists('inDisplayTimezone')) {
  function inDisplayTimezone(\DateTimeInterface $date): \Carbon\CarbonImmutable
  {
    return \Carbon\CarbonImmutable::instance($date)->setTimezone(config('forms.dashboard_timezone') ?: 'Europe/Berlin');
  }
}

if (!function_exists('displayPrice')) {
  /**
   * An amount as text in the language of the page: 3,99 € or €3.99.
   */
  function displayPrice(int $cents, string $currency = 'EUR', ?string $locale = null): string
  {
    $currency = strtoupper($currency);
    $sign = $currency === 'EUR' ? '€' : $currency;
    $minus = $cents < 0 ? '-' : '';
    $amount = abs($cents) / 100;

    return ($locale ?? app()->getLocale()) === 'de'
      ? $minus . number_format($amount, 2, ',', '.') . "\u{00A0}" . $sign
      : $minus . $sign . ($sign === '€' ? '' : "\u{00A0}") . number_format($amount, 2);
  }
}

if (!function_exists('wayvioAppUrl')) {
  function wayvioAppUrl(string $path = ''): string
  {
    $base = trim((string) config('app.url'));
    if ($base === '') {
      $base = (string) url('/');
    }

    if (!preg_match('#^https?://#i', $base)) {
      $base = 'https://' . ltrim($base, '/');
    }

    return rtrim($base, '/') . '/' . ltrim($path, '/');
  }
}

if (!function_exists('wayvioCanonicalUrl')) {
  /**
   * Public SEO URL on the production domain, independent of APP_URL,
   * so sitemap, canonical and hreflang always point to the same host.
   */
  function wayvioCanonicalUrl(string $path = '/'): string
  {
    $path = '/' . ltrim($path, '/');

    return 'https://wayvio.de' . ($path === '/' ? '' : $path);
  }
}

if (!function_exists('wayvioHomeUrl')) {
  /**
   * Landing page URL that keeps the visitor's language. Public pages run without
   * cookies, so the language has to travel in the link.
   */
  function wayvioHomeUrl(?string $locale = null): string
  {
    $language = str_starts_with(strtolower((string) ($locale ?? app()->getLocale())), 'en') ? 'en' : 'de';

    return \Illuminate\Support\Facades\Route::has('home')
      ? route('home', ['lang' => $language])
      : url('/') . '?lang=' . $language;
  }
}

if (!function_exists('wayvioReportUrl')) {
  function wayvioReportUrl(?int $userId = null): string
  {
    $url = wayvioAppUrl('/report');

    if ($userId !== null && $userId > 0) {
      $url .= '?' . http_build_query(['id' => $userId]);
    }

    return $url;
  }
}

if (!function_exists('legalDocumentLocale')) {
  function legalDocumentLocale(?string $preferredLocale = null): string
  {
    $candidate = strtolower(trim((string) $preferredLocale));
    if ($candidate === '') {
      $candidate = strtolower((string) app()->getLocale());
    }

    $candidate = str_replace('_', '-', $candidate);
    return str_starts_with($candidate, 'en') ? 'en' : 'de';
  }
}

if (!function_exists('legalDocumentLinks')) {
  /**
   * @return array{locale:string,agb:string,avv:string,privacy:string,imprint:string}
   */
  function legalDocumentLinks(?string $preferredLocale = null): array
  {
    $legalLocale = legalDocumentLocale($preferredLocale);
    $linkFor = static function (string $routeName) use ($legalLocale): string {
      if (!\Illuminate\Support\Facades\Route::has($routeName)) {
        return '';
      }

      return route($routeName, ['legal_lang' => $legalLocale]);
    };

    return [
      'locale' => $legalLocale,
      'agb' => $linkFor('pagesAgb'),
      'avv' => $linkFor('pagesAvv'),
      'privacy' => $linkFor('pagesPrivacy'),
      'imprint' => $linkFor('pagesImprint'),
    ];
  }
}

if (!function_exists('uploadLimitMb')) {
  /**
   * Size limit of an upload field in MB, as text for the page: "5" or "0,5".
   */
  function uploadLimitMb(string $type): string
  {
    $size = (string) round((int) config('media.upload_limits.'.$type.'.max_kb') / 1024, 1);

    return app()->getLocale() === 'de' ? str_replace('.', ',', $size) : $size;
  }
}

if (!function_exists('uploadLimitAttributes')) {
  /**
   * Lets the browser refuse a file that the server would refuse as well (assets/js/dashboard-shell.js).
   */
  function uploadLimitAttributes(string $type, string $label): \Illuminate\Support\HtmlString
  {
    return new \Illuminate\Support\HtmlString(sprintf(
      'data-wv-max-kb="%d" data-wv-too-large="%s"',
      (int) config('media.upload_limits.'.$type.'.max_kb'),
      e(__('messages.upload.validation.max', ['label' => $label, 'size' => uploadLimitMb($type)]))
    ));
  }
}

if (!function_exists('wayvioPrivacyUrl')) {
  /**
   * The privacy policy of Wayvio, always on the Wayvio address: custom domains do not have that page.
   */
  function wayvioPrivacyUrl(?string $preferredLocale = null): string
  {
    return wayvioAppUrl(route('pagesPrivacy', ['legal_lang' => legalDocumentLocale($preferredLocale)], false));
  }
}

if (!function_exists('hubPrivacyUrl')) {
  /**
   * Where a hub sends its visitors for the privacy policy: to its own one if there is one, otherwise to the one of Wayvio.
   */
  function hubPrivacyUrl(\App\Models\User $hub, ?string $preferredLocale = null): string
  {
    if (!is_array(\App\Models\UserData::getData((int) $hub->id, 'legal_privacy_layer_model'))) {
      return wayvioPrivacyUrl($preferredLocale);
    }

    $domainResolver = app(\App\Services\Domains\DomainUrlResolver::class);

    return rtrim($domainResolver->profileUrlForEditor($domainResolver->ownerForPageUser($hub), $hub), '/') . '/privacy';
  }
}

if (!function_exists('currentTenantContext')) {
  function currentTenantContext(): ?\App\Support\Tenancy\TenantContext
  {
    if (app()->bound(\App\Support\Tenancy\TenantContext::class)) {
      $resolved = app(\App\Support\Tenancy\TenantContext::class);
      if ($resolved instanceof \App\Support\Tenancy\TenantContext) {
        return $resolved;
      }
    }

    $candidate = request()?->attributes?->get('tenant_context');
    return $candidate instanceof \App\Support\Tenancy\TenantContext ? $candidate : null;
  }
}

if (!function_exists('currentTenantOwnerId')) {
  function currentTenantOwnerId(): ?int
  {
    $context = currentTenantContext();
    if (!$context) {
      return null;
    }

    $tenantOwnerId = $context->tenantOwnerUserId();
    return $tenantOwnerId > 0 ? $tenantOwnerId : null;
  }
}

if (!function_exists('hubRoute')) {
  /**
   * Route of an action on the hub that is open in the editor. An agency can have several hubs open in several
   * tabs, so the address names the hub the page shows. AgencyHubContext reads it back from page_id.
   *
   * @param mixed $parameters
   */
  function hubRoute(string $name, mixed $parameters = []): string
  {
    $context = currentTenantContext();
    $hub = $context?->isAgencyAccount() ? ['page_id' => $context->activeResourceUserId()] : [];

    return route($name, array_merge(\Illuminate\Support\Arr::wrap($parameters), $hub));
  }
}
