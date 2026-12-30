<?php

namespace App\Services\Links;

use App\Models\Link;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * The icon of the linked website on a button. It is fetched when a link is saved, never while a page is shown.
 */
class WebsiteIconService
{
    public const BUTTON_NAME = 'custom_website';

    private const TIMEOUT_SECONDS = 3;

    /**
     * Address of the stored icon, or of the default one.
     */
    public function url(int $linkId): string
    {
        $file = $this->storedFile($linkId);

        return $file !== null ? url('assets/favicon/icons/' . basename($file)) : asset('assets/wayvio/icons/website.svg');
    }

    public function delete(int $linkId): void
    {
        File::delete(glob($this->directory() . "/{$linkId}.*") ?: []);
    }

    /**
     * Call after a link was saved: a new address needs its own icon.
     */
    public function linkSaved(Link $link): void
    {
        $isStored = str_ends_with((string) $this->storedFile((int) $link->id), '.png');
        if (!$isStored || $link->wasRecentlyCreated || $link->wasChanged('link')) {
            $this->refresh($link);
        }
    }

    /**
     * Fetches the icon again. Without an answer the button shows the default icon.
     */
    public function refresh(Link $link): void
    {
        $this->delete((int) $link->id);

        $address = trim((string) $link->link);
        $host = parse_url($address, PHP_URL_HOST) ?: $address;
        if ($host === '') {
            return;
        }

        try {
            $response = Http::timeout(self::TIMEOUT_SECONDS)
                ->connectTimeout(self::TIMEOUT_SECONDS)
                ->get('https://www.google.com/s2/favicons', ['sz' => 256, 'domain' => $host]);

            if ($response->successful() && str_starts_with((string) $response->header('Content-Type'), 'image/')) {
                File::ensureDirectoryExists($this->directory());
                File::put($this->directory() . "/{$link->id}.png", $response->body());
            }
        } catch (Throwable $e) {
            Log::warning('Website icon could not be stored', ['link_id' => $link->id, 'error' => $e->getMessage()]);
        }
    }

    private function storedFile(int $linkId): ?string
    {
        return $linkId > 0 ? (glob($this->directory() . "/{$linkId}.*")[0] ?? null) : null;
    }

    private function directory(): string
    {
        return base_path('assets/favicon/icons');
    }
}
