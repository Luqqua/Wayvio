<?php

namespace App\Http\Controllers;

use App\Services\Blog\BlogPostRepository;
use Illuminate\View\View;

class BlogController extends Controller
{
    private const RELATED_POST_LIMIT = 3;

    public function __construct(private readonly BlogPostRepository $posts)
    {
    }

    public function index(): View
    {
        return $this->renderIndex('de');
    }

    public function indexEn(): View
    {
        return $this->renderIndex('en');
    }

    public function show(string $slug): View
    {
        return $this->renderPost('de', $slug);
    }

    public function showEn(string $slug): View
    {
        return $this->renderPost('en', $slug);
    }

    private function renderIndex(string $locale): View
    {
        $isEn = $locale === 'en';
        $posts = array_map(
            fn (array $post): array => $post + [
                'reading_minutes' => $this->posts->readingMinutes($this->posts->renderContent($post)),
            ],
            $this->posts->forLocale($locale)
        );

        return view('blog.index', [
            'locale' => $locale,
            'posts' => $posts,
            'alternates' => $this->posts->indexAlternates(),
            'meta' => [
                'title' => 'Blog — ' . config('app.name'),
                'description' => $isEn
                    ? 'Practical guides and insights on websites, link-in-bio pages, SEO and white-label setups for agencies.'
                    : 'Praxiswissen und Hintergründe zu Websites, Link-in-Bio-Seiten, SEO und White-Label-Setups für Agenturen.',
                'canonical_path' => $this->posts->indexPath($locale),
                'type' => 'website',
                'image' => null,
                'robots' => $posts === [] ? 'noindex,follow' : 'index,follow',
            ],
        ]);
    }

    private function renderPost(string $locale, string $slug): View
    {
        $post = $this->posts->findBySlug($locale, $slug);
        if ($post === null) {
            abort(404);
        }

        $contentHtml = $this->posts->renderContent($post);
        $content = $this->posts->splitIntro($contentHtml);
        $relatedPosts = array_slice(
            array_values(array_filter(
                $this->posts->forLocale($locale),
                static fn (array $candidate): bool => $candidate['key'] !== $post['key']
            )),
            0,
            self::RELATED_POST_LIMIT
        );

        return view('blog.post', [
            'locale' => $locale,
            'post' => $post,
            'introHtml' => $content['intro'],
            'bodyHtml' => $content['body'],
            'readingMinutes' => $this->posts->readingMinutes($contentHtml),
            'lastModified' => $this->posts->lastModified($post),
            'relatedPosts' => $relatedPosts,
            'alternates' => $post['alternates'],
            'meta' => [
                'title' => $post['title'] . ' | ' . config('app.name'),
                'description' => $post['description'],
                'canonical_path' => $post['path'],
                'type' => 'article',
                'image' => $post['image'] !== null ? wayvioCanonicalUrl($post['image']) : null,
                'robots' => 'index,follow',
            ],
        ]);
    }
}
