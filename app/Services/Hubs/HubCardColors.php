<?php

namespace App\Services\Hubs;

/**
 * Card colours of a public hub, worked out from the values it already stores: text colour and background.
 * The numbers match infos/product-ui/design-system/src/hub-farben.js, HubCardColorsTest compares both.
 */
class HubCardColors
{
    public const READABLE = 4.5;

    private const MUTED_SHARE = 0.82;

    /**
     * @param array<int, string> $backgrounds One hex colour for a plain background, more for a gradient, theme or photo.
     * @param string $kind 'flat' lets the background through, 'pattern' covers it, 'photo' always moves away from the text.
     * @return array{paper: string, tint: string, muted: float, light_text: bool, alpha: float, contrast: array{page: float, tint: float, paper: float}}
     */
    public function cards(string $text, array $backgrounds, string $kind = 'flat'): array
    {
        $textRgb = $this->parse($text);
        $stops = array_map(fn (string $hex): array => $this->parse($hex), array_values($backgrounds));
        $usual = $this->build($textRgb, $stops, $kind, self::MUTED_SHARE);

        // A middle text colour has no room for a weaker second tone, there small text takes the full colour.
        return min($usual['contrast']['tint'], $usual['contrast']['paper']) >= self::READABLE
            ? $usual
            : $this->build($textRgb, $stops, $kind, 1.0);
    }

    public function contrastBetween(string $first, string $second): float
    {
        return $this->contrast($this->parse($first), $this->parse($second));
    }

    /**
     * The colour that shows when a colour with the given opacity lies on another one.
     */
    public function blend(string $top, float $alpha, string $below): string
    {
        return $this->hex($this->over($this->parse($top), $alpha, $this->parse($below)));
    }

    /**
     * @param array<int, float> $text
     * @param array<int, array<int, float>> $stops
     * @return array{paper: string, tint: string, muted: float, light_text: bool, alpha: float, contrast: array{page: float, tint: float, paper: float}}
     */
    private function build(array $text, array $stops, string $kind, float $muted): array
    {
        // Small text is the text colour at 82 %, so it decides whether a card is readable.
        $readable = fn (array $card): float => $this->contrast($this->over($text, $muted, $card), $card);

        $samples = [$stops[0]];
        for ($i = 1; $i < count($stops); $i++) {
            foreach ([0.25, 0.5, 0.75] as $share) {
                $samples[] = $this->over($stops[$i], $share, $stops[$i - 1]);
            }
            $samples[] = $stops[$i];
        }

        $average = array_map(
            static fn (int $i): float => array_sum(array_column($stops, $i)) / count($stops),
            [0, 1, 2]
        );
        [$lightness, $chroma, $hue] = $this->toLch($average);

        // Bold: white under dark text, a deep tone of the background under light text
        $white = [1.0, 1.0, 1.0];
        $paperLightness = 0.26;
        if (abs($lightness - 0.26) < 0.1) {
            $paperLightness = $lightness < 0.26 ? $lightness + 0.13 : $lightness - 0.09;
        }
        $paper = $this->fromLch([$paperLightness, min($chroma, 0.05), $hue]);
        if ($readable($paper) < self::READABLE) {
            $paper = $this->fromLch([0.14, min($chroma, 0.03), $hue]);
        }
        if ($readable($paper) < self::READABLE) {
            $paper = [0.0, 0.0, 0.0];
        }
        $lightText = $this->contrast($text, $white) < $this->contrast($text, $paper);
        if (!$lightText) {
            $paper = $white;
        }

        // Soft: one step deeper (dark text) or lighter (light text) in the background's own hue
        $tone = $lightText
            ? $this->fromLch([0.82, min($chroma + 0.02, 0.07), $hue])
            : $this->fromLch([max($lightness - 0.35, 0.2), min($chroma * 1.3 + 0.035, 0.14), $hue]);
        $alpha = $lightText ? 0.13 : 0.17;
        $worst = function () use (&$tone, &$alpha, $samples, $readable): float {
            return min(array_map(fn (array $sample): float => $readable($this->over($tone, $alpha, $sample)), $samples));
        };
        if ($kind === 'photo' || $worst() < self::READABLE) {
            $tone = $paper;
            $alpha = $kind === 'photo' ? 0.45 : 0.3;
            while ($worst() < self::READABLE && $alpha < 1) {
                $alpha = min(1, $alpha + 0.05);
            }
        }

        [$red, $green, $blue] = array_map(fn (float $value): int => $this->channel($value), $tone);

        return [
            'paper' => $this->hex($paper),
            'tint' => $kind === 'pattern'
                ? $this->hex($this->over($tone, $alpha, $stops[0]))
                : sprintf('rgb(%d %d %d / %s)', $red, $green, $blue, number_format($alpha, 2, '.', '')),
            'muted' => $muted,
            'light_text' => $lightText,
            'alpha' => (float) $alpha,
            'contrast' => [
                'page' => min(array_map(fn (array $sample): float => $this->contrast($text, $sample), $samples)),
                'tint' => $worst(),
                'paper' => $readable($paper),
            ],
        ];
    }

    /**
     * @return array<int, float>
     */
    private function parse(string $hex): array
    {
        $hex = ltrim(normalizeHexColor($hex, '#000000'), '#');

        return array_map(static fn (string $pair): float => hexdec($pair) / 255, str_split($hex, 2));
    }

    /**
     * @param array<int, float> $rgb
     */
    private function hex(array $rgb): string
    {
        return '#' . implode('', array_map(
            fn (float $value): string => str_pad(dechex($this->channel($value)), 2, '0', STR_PAD_LEFT),
            $rgb
        ));
    }

    /**
     * round() would lift 127.4999999 to 128, the sample page does not.
     */
    private function channel(float $value): int
    {
        return (int) floor(min(1, max(0, $value)) * 255 + 0.5);
    }

    private function linear(float $value): float
    {
        return $value <= 0.04045 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
    }

    private function gamma(float $value): float
    {
        return $value <= 0.0031308 ? 12.92 * $value : 1.055 * $value ** (1 / 2.4) - 0.055;
    }

    /**
     * @param array<int, float> $rgb
     */
    private function luminance(array $rgb): float
    {
        [$red, $green, $blue] = array_map(fn (float $value): float => $this->linear($value), $rgb);

        return 0.2126 * $red + 0.7152 * $green + 0.0722 * $blue;
    }

    /**
     * @param array<int, float> $first
     * @param array<int, float> $second
     */
    private function contrast(array $first, array $second): float
    {
        $a = $this->luminance($first);
        $b = $this->luminance($second);

        return (max($a, $b) + 0.05) / (min($a, $b) + 0.05);
    }

    /**
     * @param array<int, float> $top
     * @param array<int, float> $below
     * @return array<int, float>
     */
    private function over(array $top, float $alpha, array $below): array
    {
        return array_map(static fn (float $a, float $b): float => $a * $alpha + $b * (1 - $alpha), $top, $below);
    }

    /**
     * @param array<int, float> $rgb
     * @return array{0: float, 1: float, 2: float} OKLCH: lightness, chroma, hue
     */
    private function toLch(array $rgb): array
    {
        [$r, $g, $b] = array_map(fn (float $value): float => $this->linear($value), $rgb);
        $l = (0.4122214708 * $r + 0.5363325363 * $g + 0.0514459929 * $b) ** (1 / 3);
        $m = (0.2119034982 * $r + 0.6806995451 * $g + 0.1073969566 * $b) ** (1 / 3);
        $s = (0.0883024619 * $r + 0.2817188376 * $g + 0.6299787005 * $b) ** (1 / 3);
        $a = 1.9779984951 * $l - 2.428592205 * $m + 0.4505937099 * $s;
        $bb = 0.0259040371 * $l + 0.7827717662 * $m - 0.808675766 * $s;

        return [
            0.2104542553 * $l + 0.793617785 * $m - 0.0040720468 * $s,
            hypot($a, $bb),
            atan2($bb, $a),
        ];
    }

    /**
     * @param array{0: float, 1: float, 2: float} $lch
     * @return array<int, float>
     */
    private function fromLch(array $lch): array
    {
        [$lightness, $chroma, $hue] = $lch;
        $a = $chroma * cos($hue);
        $b = $chroma * sin($hue);
        $l = ($lightness + 0.3963377774 * $a + 0.2158037573 * $b) ** 3;
        $m = ($lightness - 0.1055613458 * $a - 0.0638541728 * $b) ** 3;
        $s = ($lightness - 0.0894841775 * $a - 1.291485548 * $b) ** 3;

        return array_map(fn (float $value): float => $this->gamma(min(1, max(0, $value))), [
            4.0767416621 * $l - 3.3077115913 * $m + 0.2309699292 * $s,
            -1.2684380046 * $l + 2.6097574011 * $m - 0.3413193965 * $s,
            -0.0041960863 * $l - 0.7034186147 * $m + 1.707614701 * $s,
        ]);
    }
}
