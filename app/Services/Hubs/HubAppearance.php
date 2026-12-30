<?php

namespace App\Services\Hubs;

/**
 * Everything a public hub needs to know about its colours, built by HubAppearanceService.
 */
final class HubAppearance
{
    /**
     * @param array{background: string, label: string, line: string, width: string, radius: string} $button
     * @param array{type: string, color: string, stops: array<int, string>, image_url: ?string, overlay: ?string} $background
     * @param array<int, string> $tones
     */
    public function __construct(
        public readonly string $theme,
        public readonly string $text,
        public readonly bool $lightText,
        public readonly string $paper,
        public readonly string $tint,
        public readonly string $ground,
        public readonly float $mutedShare,
        public readonly bool $busy,
        public readonly array $button,
        public readonly array $background,
        public readonly string $globalButtonCss,
        public readonly bool $allowsButtonCss,
        public readonly array $tones,
    ) {
    }

    /**
     * The values hub.css works with, as custom properties.
     */
    public function variables(): string
    {
        $variables = [
            '--hub-text' => $this->text,
            '--hub-paper' => $this->paper,
            '--hub-tint' => $this->tint,
            '--hub-ground' => $this->ground,
            '--hub-muted-share' => (int) round($this->mutedShare * 100) . '%',
            '--hub-button-bg' => $this->button['background'],
            '--hub-button-text' => $this->button['label'],
            '--hub-button-line' => $this->button['line'],
            '--hub-button-width' => $this->button['width'],
            '--hub-button-radius' => $this->button['radius'],
            '--textColor' => $this->text,
            '--accentColor' => $this->text,
        ];

        return implode(' ', array_map(
            static fn (string $name, string $value): string => "{$name}: {$value};",
            array_keys($variables),
            $variables
        ));
    }

    /**
     * Stored button CSS for the style attribute. The corners go through a variable, so that hub.css can
     * keep a round button calm on several lines. On a busy pattern a see-through button gets the ground colour.
     */
    public function buttonStyle(string $css): string
    {
        $css = preg_replace('/(^|;)\s*border-radius\s*:\s*(\d+px)\s*(?=;|$)/i', '$1 --hub-button-radius: $2', trim($css)) ?? $css;
        if ($this->busy) {
            $css = preg_replace('/(^|;)\s*background-color\s*:\s*transparent\b/i', '$1 background-color: var(--hub-ground)', $css) ?? $css;
        }

        return trim($css);
    }
}
