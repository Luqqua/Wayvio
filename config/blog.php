<?php

/*
|--------------------------------------------------------------------------
| Blog posts
|--------------------------------------------------------------------------
|
| Every post is one entry here plus one content view per language:
| resources/views/blog/posts/{de|en}/{key}.blade.php (article body HTML only).
|
| Cover images live in assets/wayvio/images/blog/ as .webp files and are set
| per language, so a cover with German text is never shown on the English page.
| Leave 'image' out for a language to render that version without a cover.
| The list page sorts by published_at (newest first) automatically.
|
| Example:
|
| [
|     'key' => 'link-in-bio-vs-website',
|     'published_at' => '2026-03-14',
|     'updated_at' => null,
|     'de' => [
|         'slug' => 'link-in-bio-oder-website',
|         'title' => 'Link-in-Bio oder eigene Website?',
|         'description' => 'Teaser für die Übersicht und Meta-Description (ca. 150 Zeichen).',
|         'image' => 'link-in-bio-vs-website.webp',
|     ],
|     'en' => [
|         'slug' => 'link-in-bio-or-website',
|         'title' => 'Link in bio or your own website?',
|         'description' => 'Teaser for the list page and meta description (~150 characters).',
|     ],
| ],
|
*/

return [
    'image_directory' => 'assets/wayvio/images/blog',

    'posts' => [
        [
            'key' => 'website-builder-block-principle',
            'published_at' => '2026-09-15',
            'updated_at' => null,
            'de' => [
                'slug' => 'website-baukasten-block-prinzip',
                'title' => 'Website-Baukasten 2026: Warum das Block-Prinzip einfacher ist als klassische Editoren (Wix, Jimdo & Co.)',
                'description' => 'Wix, Jimdo oder Block-Prinzip? Wie klassische Website-Editoren funktionieren, was Blöcke anders machen und für wen sich welcher Ansatz lohnt.',
                'image' => 'website-builder-block-principle.webp',
            ],
            'en' => [
                'slug' => 'website-builder-block-principle',
                'title' => 'Website builders in 2026: why the block principle is easier than classic editors (Wix, Jimdo & co.)',
                'description' => 'Wix, Jimdo or building with blocks? How classic website editors work, what the block principle does differently and which approach suits whom.',
            ],
        ],
        [
            'key' => 'wonderlink-alternatives',
            'published_at' => '2026-09-15',
            'updated_at' => null,
            'de' => [
                'slug' => 'wonderlink-alternativen',
                'title' => 'Die 7 besten Wonderlink Alternativen 2026 im Vergleich (inkl. kostenlose Optionen)',
                'description' => 'Wonderlink stößt an Grenzen? 7 Alternativen im Vergleich: Preis, Design, eigene Domain, Analytics, Agentur-Eignung und DSGVO.',
                'image' => 'wonderlink-alternatives.webp',
            ],
            'en' => [
                'slug' => 'wonderlink-alternatives',
                'title' => 'The 7 best Wonderlink alternatives in 2026 compared (including free options)',
                'description' => 'Outgrowing Wonderlink? 7 alternatives compared on price, design, custom domains, analytics, agency features and GDPR.',
            ],
        ],
        [
            'key' => 'influencer-agency-branding',
            'published_at' => '2026-09-15',
            'updated_at' => null,
            'de' => [
                'slug' => 'influencer-management-agentur-branding',
                'title' => 'Wie Influencer-Management-Agenturen ihre Creator professioneller positionieren (statt nur Linktree in der Bio)',
                'description' => 'Warum die Bio-Seite gemanagter Creator das Agentur-Branding zeigen sollte und wie Management-Agenturen dadurch sichtbarer und professioneller werden.',
                'image' => 'influencer-agency-branding.webp',
            ],
            'en' => [
                'slug' => 'influencer-management-agency-branding',
                'title' => 'How influencer management agencies position their creators more professionally (instead of just Linktree in the bio)',
                'description' => 'Why managed creators\' bio pages should show the agency\'s branding, and how management agencies gain visibility and credibility from it.',
            ],
        ],
    ],
];
