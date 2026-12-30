<?php

namespace App\Services\Blog;

use Carbon\CarbonImmutable;

/**
 * Reads blog posts from config/blog.php and resolves them per language.
 *
 * @phpstan-type BlogPost array{
 *     key: string,
 *     locale: string,
 *     slug: string,
 *     title: string,
 *     description: string,
 *     path: string,
 *     view: string,
 *     image: ?string,
 *     image_width: ?int,
 *     image_height: ?int,
 *     published_at: CarbonImmutable,
 *     updated_at: ?CarbonImmutable,
 *     alternates: array<string, string>
 * }
 */
class BlogPostRepository
{
    public const LOCALES = ['de', 'en'];

    private const WORDS_PER_MINUTE = 200;

    /**
     * @return list<BlogPost>
     */
    public function forLocale(string $locale): array
    {
        $posts = [];
        foreach ($this->configuredPosts() as $config) {
            if (!isset($config[$locale]) || !is_array($config[$locale])) {
                continue;
            }

            $posts[] = $this->normalize($config, $locale);
        }

        usort($posts, static fn (array $a, array $b): int => $b['published_at'] <=> $a['published_at']);

        return $posts;
    }

    /**
     * @return BlogPost|null
     */
    public function findBySlug(string $locale, string $slug): ?array
    {
        foreach ($this->forLocale($locale) as $post) {
            if ($post['slug'] === $slug) {
                return $post;
            }
        }

        return null;
    }

    public function indexPath(string $locale): string
    {
        return $locale === 'en' ? '/blog/en' : '/blog';
    }

    /**
     * @return array<string, string>
     */
    public function indexAlternates(): array
    {
        $alternates = [];
        foreach (self::LOCALES as $locale) {
            $alternates[$locale] = $this->indexPath($locale);
        }

        return $alternates;
    }

    /**
     * @param BlogPost $post
     */
    public function renderContent(array $post): string
    {
        return view($post['view'])->render();
    }

    /**
     * Splits the article body at its first <h2>: everything above it is the intro shown under the title.
     *
     * @return array{intro: string, body: string}
     */
    public function splitIntro(string $html): array
    {
        $firstHeading = stripos($html, '<h2');
        if ($firstHeading === false || trim(substr($html, 0, $firstHeading)) === '') {
            return ['intro' => '', 'body' => $html];
        }

        return [
            'intro' => trim(substr($html, 0, $firstHeading)),
            'body' => substr($html, $firstHeading),
        ];
    }

    public function readingMinutes(string $html): int
    {
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $words = preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return max(1, (int) ceil(count($words) / self::WORDS_PER_MINUTE));
    }

    /**
     * @param BlogPost $post
     */
    public function lastModified(array $post): CarbonImmutable
    {
        return $post['updated_at'] ?? $post['published_at'];
    }

    /**
     * Index pages are only listed once a language has at least one post.
     *
     * @return list<array{path: string, lastmod: string}>
     */
    public function sitemapEntries(): array
    {
        $entries = [];
        foreach (self::LOCALES as $locale) {
            $posts = $this->forLocale($locale);
            if ($posts === []) {
                continue;
            }

            $latest = max(array_map(fn (array $post): CarbonImmutable => $this->lastModified($post), $posts));
            $entries[] = ['path' => $this->indexPath($locale), 'lastmod' => $latest->toDateString()];

            foreach ($posts as $post) {
                $entries[] = ['path' => $post['path'], 'lastmod' => $this->lastModified($post)->toDateString()];
            }
        }

        return $entries;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function configuredPosts(): array
    {
        $posts = config('blog.posts', []);

        return is_array($posts) ? array_values($posts) : [];
    }

    /**
     * @param array<string, mixed> $config
     * @return BlogPost
     */
    private function normalize(array $config, string $locale): array
    {
        $key = (string) $config['key'];
        $translation = $config[$locale];

        $alternates = [];
        foreach (self::LOCALES as $alternateLocale) {
            $alternateSlug = $config[$alternateLocale]['slug'] ?? null;
            if (is_string($alternateSlug) && $alternateSlug !== '') {
                $alternates[$alternateLocale] = $this->indexPath($alternateLocale) . '/' . $alternateSlug;
            }
        }

        $image = $this->resolveImage($translation['image'] ?? null);
        $updatedAt = $config['updated_at'] ?? null;

        return [
            'key' => $key,
            'locale' => $locale,
            'slug' => (string) $translation['slug'],
            'title' => (string) $translation['title'],
            'description' => (string) $translation['description'],
            'path' => $alternates[$locale],
            'view' => 'blog.posts.' . $locale . '.' . $key,
            'image' => $image['path'] ?? null,
            'image_width' => $image['width'] ?? null,
            'image_height' => $image['height'] ?? null,
            'published_at' => CarbonImmutable::parse((string) $config['published_at']),
            'updated_at' => is_string($updatedAt) && $updatedAt !== '' ? CarbonImmutable::parse($updatedAt) : null,
            'alternates' => $alternates,
        ];
    }

    /**
     * Missing files resolve to null so a typo never renders a broken image.
     *
     * @return array{path: string, width: ?int, height: ?int}|null
     */
    private function resolveImage(mixed $filename): ?array
    {
        $filename = trim((string) $filename);
        if ($filename === '') {
            return null;
        }

        $path = trim((string) config('blog.image_directory'), '/') . '/' . $filename;
        if (!is_file(base_path($path))) {
            return null;
        }

        $size = getimagesize(base_path($path));

        return [
            'path' => $path,
            'width' => $size === false ? null : $size[0],
            'height' => $size === false ? null : $size[1],
        ];
    }
}
