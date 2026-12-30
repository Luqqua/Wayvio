<?php

namespace App\Services\Hubs;

use App\Models\UserData;
use App\Services\Templates\TemplateCatalogService;

/**
 * Resolves the look of a public hub from its theme and the stored settings.
 */
class HubAppearanceService
{
    /** Second colour of a gradient that has only one */
    public const GRADIENT_BASE = '#0ea5e9';

    private const DARK_BACKGROUND = '#111827';

    /**
     * From this contrast on, text on a busy theme may sit on the theme's own ground tone.
     */
    private const COMFORTABLE_CONTRAST = 5.5;

    public function __construct(
        private readonly HubCardColors $colors,
        private readonly TemplateCatalogService $catalog,
    ) {
    }

    public function forHub(int $userId, ?string $themeName): HubAppearance
    {
        $theme = is_string($themeName) && trim($themeName) !== '' ? trim($themeName) : 'default';
        $isDefault = strtolower($theme) === 'default';
        $template = $this->catalog->templateByTheme($theme, true) ?? [];
        $variant = $isDefault ? null : $this->variant($userId, $template);
        $isCustomizable = templateCapability($theme, 'text_accent', $isDefault);

        $design = $isCustomizable
            ? resolveTemplateDesignSettings($userId, $theme)
            : ($variant['design_defaults'] ?? $template['design_defaults'] ?? resolveTemplateDesignSettings($userId, $theme));
        $text = normalizeHexColor($design['text_accent_color'] ?? null);

        $background = $isDefault
            ? $this->ownBackground($userId, $text)
            : ['type' => 'theme', 'color' => self::DARK_BACKGROUND, 'stops' => [], 'image_url' => null, 'overlay' => null];
        $tones = $isDefault
            ? $this->backgroundTones($background)
            : (($variant['tones'] ?? []) ?: ($template['tones'] ?? []) ?: [$background['color']]);
        $kind = match (true) {
            $background['type'] === 'image' => 'photo',
            (bool) ($template['pattern'] ?? false) => 'pattern',
            default => 'flat',
        };

        $cards = $this->colors->cards($text, $tones, $kind);
        $busy = (bool) ($template['busy'] ?? false);
        $ground = $cards['contrast']['page'] >= self::COMFORTABLE_CONTRAST ? strtolower($tones[0]) : $cards['tint'];

        $allowsButtonCss = templateCapability($theme, 'custom_buttons', $isDefault)
            && (pageOwnerHasTierFeature($userId, 'design.link_styling') || pageOwnerHasTierFeature($userId, 'design.custom_colors'));
        $globalButtonCss = $allowsButtonCss ? $this->globalButtonCss($userId, $theme) : '';

        return new HubAppearance(
            theme: $theme,
            text: $text,
            lightText: $cards['light_text'],
            paper: $cards['paper'],
            tint: $cards['tint'],
            ground: $ground,
            mutedShare: $cards['muted'],
            busy: $busy,
            button: $this->button($design, $globalButtonCss, $busy ? $ground : ($kind === 'photo' ? $cards['tint'] : 'transparent')),
            background: $background,
            globalButtonCss: $globalButtonCss,
            allowsButtonCss: $allowsButtonCss,
            tones: array_values($tones),
        );
    }

    /**
     * @param array<string, mixed> $template
     * @return array<string, mixed>|null
     */
    private function variant(int $userId, array $template): ?array
    {
        $variantId = UserData::getData($userId, 'theme_variant_id');

        return $this->catalog->variantForTemplateId((string) ($template['id'] ?? ''), is_string($variantId) ? $variantId : null);
    }

    /**
     * The theme's own button. Stored corners also apply to brand buttons and the form.
     *
     * @param array<string, mixed> $design
     * @return array{background: string, label: string, line: string, width: string, radius: string}
     */
    private function button(array $design, string $globalButtonCss, string $clearBackground): array
    {
        $isOutline = ($design['button_background_color'] ?? 'transparent') === 'transparent';
        $radius = preg_match('/(?:^|;)\s*border-radius\s*:\s*(\d{1,3})px/i', $globalButtonCss, $match) === 1
            ? min(50, (int) $match[1])
            : 8;

        return [
            'background' => $isOutline ? $clearBackground : normalizeHexColor($design['button_background_color']),
            'label' => normalizeHexColor($design['button_text_color'] ?? null),
            'line' => normalizeHexColor($design['button_border_color'] ?? null),
            'width' => $isOutline ? '2px' : '0px',
            'radius' => $radius . 'px',
        ];
    }

    /**
     * The style of the button editor, in the text colour of the hub unless the customer chose another one.
     */
    private function globalButtonCss(int $userId, string $theme): string
    {
        $stored = UserData::getData($userId, 'global_custom_button_css');
        $css = is_string($stored) ? trim($stored) : '';
        if (strtolower($css) === 'null') {
            return '';
        }

        // The untouched factory style belongs to Wayvio, other templates bring their own.
        if (!in_array(strtolower($theme), ['default', 'wayvio'], true) && isWayvioDefaultCustomButtonCss($css)) {
            return '';
        }

        return enforceCustomButtonTextColor(applyAccentColorToCustomButtonCss($css, $userId, $theme));
    }

    /**
     * The background a hub without a theme sets itself: plain colour, gradient or picture.
     *
     * @return array{type: string, color: string, stops: array<int, string>, image_url: ?string, overlay: ?string}
     */
    private function ownBackground(int $userId, string $text): array
    {
        $color = $this->stored($userId, 'background_color') ?? self::DARK_BACKGROUND;
        $mediaPath = userBackgroundMediaPath($userId);
        $imageUrl = $mediaPath !== null ? mediaPathUrl($mediaPath) : null;
        $mode = $this->stored($userId, 'background_mode') ?? ($imageUrl !== null ? 'image' : 'color');

        if ($mode === 'image' && $imageUrl !== null && pageOwnerHasTierFeature($userId, 'design.background_image')) {
            $overlay = $this->overlay($userId);

            return ['type' => 'image', 'color' => $color, 'stops' => $overlay['tones'], 'image_url' => $imageUrl, 'overlay' => $overlay['css']];
        }

        if ($mode === 'template' || !pageOwnerHasTierFeature($userId, 'design.custom_colors')) {
            return ['type' => 'solid', 'color' => isHexColorDark($text) ? '#FFFFFF' : self::DARK_BACKGROUND, 'stops' => [], 'image_url' => null, 'overlay' => null];
        }

        $stops = $this->gradientStops($userId, $color);

        return ['type' => $stops === [] ? 'solid' : 'gradient', 'color' => $color, 'stops' => $stops, 'image_url' => null, 'overlay' => null];
    }

    /**
     * @param array{type: string, color: string, stops: array<int, string>} $background
     * @return array<int, string>
     */
    private function backgroundTones(array $background): array
    {
        return $background['stops'] !== [] ? array_slice($background['stops'], 0, 2) : [$background['color']];
    }

    /**
     * The two colours of an enabled gradient. The first one fills most of the screen, a third one was never shown.
     *
     * @return array<int, string>
     */
    private function gradientStops(int $userId, string $color): array
    {
        $gradient = $this->stored($userId, 'background_gradient');
        if (!is_array($gradient) || !($gradient['enabled'] ?? false)) {
            return [];
        }

        $stops = $this->gradientColors($gradient, $color);
        if (count($stops) < 2) {
            return [];
        }

        return [$stops[0] !== $stops[1] ? $stops[0] : autoAccentColor($stops[1]), $stops[1]];
    }

    /**
     * The colours of a stored gradient in the order the hub uses them, for the hub and for the editor.
     * Older hubs may carry a direction, positions and a third colour. None of them was ever shown.
     *
     * @param array<string, mixed> $gradient
     * @return array<int, string>
     */
    public function gradientColors(array $gradient, string $color): array
    {
        $colors = [];
        foreach (is_array($gradient['stops'] ?? null) ? $gradient['stops'] : [] as $stop) {
            if (is_array($stop) && !empty($stop['color'])) {
                $colors[] = (string) $stop['color'];
            }
        }
        if ($colors === []) {
            $legacy = is_array($gradient['colors'] ?? null) ? $gradient['colors'] : [];
            $colors = [(string) ($legacy[0] ?? $color), (string) ($legacy[1] ?? self::GRADIENT_BASE)];
        }

        // The colour picker of the editor reads the long form only
        return array_map(static fn (string $hex): string => strlen($hex) === 4 ? normalizeHexColor($hex, $hex) : $hex, array_slice($colors, 0, 2));
    }

    /**
     * Behind the overlay a picture may be anything from black to white.
     *
     * @return array{css: ?string, tones: array<int, string>}
     */
    private function overlay(int $userId): array
    {
        $overlay = $this->stored($userId, 'background_overlay');
        $overlay = is_array($overlay) ? $overlay : [];
        $color = !empty($overlay['color']) ? (string) $overlay['color'] : '#000000';
        $alpha = max(0, min((float) ($overlay['opacity'] ?? 0), 100)) / 100;

        return [
            'css' => $alpha > 0 ? hexToRgba($color, $alpha) : null,
            'tones' => [$this->colors->blend($color, $alpha, '#ffffff'), $this->colors->blend($color, $alpha, '#000000')],
        ];
    }

    private function stored(int $userId, string $key): mixed
    {
        $value = UserData::getData($userId, $key);

        return $value === 'null' || $value === '' ? null : $value;
    }
}
