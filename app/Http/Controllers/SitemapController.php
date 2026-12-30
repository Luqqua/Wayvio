<?php

namespace App\Http\Controllers;

use App\Services\Blog\BlogPostRepository;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function robots(Request $request): Response
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
        ];

        if ($this->isWayvioHost($request)) {
            $lines[] = '';
            $lines[] = 'Sitemap: https://wayvio.de/sitemap.xml';
        }

        return response(implode("\n", $lines) . "\n", 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    /**
     * Static sitemap for Wayvio-owned public pages only.
     */
    public function wayvio(Request $request, BlogPostRepository $blogPosts): Response
    {
        if (!$this->isWayvioHost($request)) {
            abort(404);
        }

        $paths = [
            '/',
            '/help',
            '/help/faq',
            '/help/quick-start/user',
            '/help/quick-start/agency',
            '/help/embed-blocks',
            '/help/domains',
            '/help/block-editor',
            '/help/rechtssicherheit-dsgvo',
            '/help/seo-meta',
            '/help/account-abrechnung',
            '/help/analytics',
            '/help/seitenaufbau',
            '/help/header-modi',
            '/help/white-label',
            '/help/en',
            '/help/en/faq',
            '/help/en/quick-start/user',
            '/help/en/quick-start/agency',
            '/help/en/embed-blocks',
            '/help/en/domains',
            '/help/en/block-editor',
            '/help/en/legal-gdpr',
            '/help/en/seo-meta',
            '/help/en/account-billing',
            '/help/en/analytics',
            '/help/en/page-structure',
            '/help/en/header-modes',
            '/help/en/white-label',
            '/pages/agb',
            '/pages/avv',
            '/pages/privacy',
            '/pages/widerruf',
            '/pages/impressum',
        ];

        $entries = array_merge(
            array_map(static fn (string $path): array => ['path' => $path, 'lastmod' => null], $paths),
            $blogPosts->sitemapEntries()
        );

        $xml = view('sitemap', [
            'urls' => array_map(
                static fn (array $entry): array => [
                    'loc' => wayvioCanonicalUrl($entry['path']),
                    'lastmod' => $entry['lastmod'],
                ],
                $entries
            ),
        ])->render();

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    private function isWayvioHost(Request $request): bool
    {
        $host = strtolower($request->getHost());
        $appHost = strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST));

        return in_array($host, array_filter([
            'wayvio.de',
            'www.wayvio.de',
            $appHost,
        ]), true);
    }
}
