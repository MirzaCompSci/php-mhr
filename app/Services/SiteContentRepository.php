<?php

namespace App\Services;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\DB;

/**
 * DB-backed content repository for all site reads/writes.
 *
 * Security: every query goes through Eloquent's PDO-parameterised query builder.
 * No raw SQL/string interpolation is used and writes are wrapped in transactions.
 */
class SiteContentRepository
{
    // -------------------------------------------------------------------------
    // Read
    // -------------------------------------------------------------------------

    /**
     * Load the full site content array from the database.
     */
    public function load(): array
    {
        $navigation = $this->setting('navigation', [
            'brandName'  => '',
            'links'      => [],
            'donateLink' => ['href' => '', 'label' => ''],
        ]);

        $footer = $this->setting('footer', [
            'quickLinksTitle' => '',
            'quickLinks'      => [],
            'sections'        => [],
            'copyright'       => '',
        ]);

        // Eager-load sections ordered by sort_order — single query via JOIN
        $pages = Page::orderBy('sort_order')
            ->with(['sections' => fn ($q) => $q->orderBy('sort_order')])
            ->get();

        $pagesArray = $pages->map(function (Page $page): array {
            return [
                'path'        => $page->path,
                'navLabel'    => $page->nav_label,
                'title'       => $page->title,
                'description' => $page->description,
                'sections'    => $page->sections->map(function (PageSection $s): array {
                    // Merge type + id back in so the array shape matches legacy format
                    return array_merge(
                        ['type' => $s->type, 'id' => $s->section_key],
                        $s->data ?? []
                    );
                })->all(),
            ];
        })->all();

        // Reconstruct legacy root keys (hero / about / etc.) from home page
        // sections so that nothing in the views or controllers breaks.
        $content = [
            'navigation'      => $navigation,
            'footer'          => $footer,
            'pages'           => $pagesArray,
            'hero'            => [],
            'about'           => [],
            'projectsSection' => [],
            'contact'         => [],
        ];

        foreach ($pagesArray as $page) {
            if ($page['path'] === '/') {
                foreach ($page['sections'] as $s) {
                    match ($s['type'] ?? '') {
                        'homeHero'         => $content['hero']            = $s,
                        'aboutBlock'       => $content['about']           = $s,
                        'projectsCarousel' => $content['projectsSection'] = $s,
                        'contactSection'   => $content['contact']         = $s,
                        default            => null,
                    };
                }
                break;
            }
        }

        return $content;
    }

    // -------------------------------------------------------------------------
    // Write
    // -------------------------------------------------------------------------

    /**
     * Persist the full site content array to the database.
     * Wrapped in a transaction — either everything saves or nothing does.
     */
    public function save(array $content): void
    {
        $content = $this->synchronizeLinkedContent($content);

        DB::transaction(function () use ($content): void {
            // --- Site-wide settings (navigation, footer) ---------------------
            foreach (['navigation', 'footer'] as $key) {
                SiteSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $content[$key] ?? []]
                );
            }

            // --- Pages -------------------------------------------------------
            $incomingPaths = array_column($content['pages'] ?? [], 'path');

            // Remove pages that are no longer present
            if (!empty($incomingPaths)) {
                Page::whereNotIn('path', $incomingPaths)->delete();
            } else {
                Page::query()->delete();
            }

            foreach ($content['pages'] ?? [] as $sortOrder => $pageData) {
                $page = Page::updateOrCreate(
                    ['path' => $pageData['path']],
                    [
                        'nav_label'  => $pageData['navLabel']    ?? '',
                        'title'      => $pageData['title']       ?? '',
                        'description'=> $pageData['description'] ?? '',
                        'sort_order' => $sortOrder,
                    ]
                );

                // Delete and re-insert sections for this page.
                // Simpler and safer than diffing; inside a transaction so it's atomic.
                $page->sections()->delete();

                foreach ($pageData['sections'] ?? [] as $sectionOrder => $sectionData) {
                    $type       = $sectionData['type'] ?? '';
                    $sectionKey = $sectionData['id']   ?? '';

                    // All other fields go into the JSON data column
                    $data = array_diff_key($sectionData, array_flip(['type', 'id']));

                    $page->sections()->create([
                        'type'        => $type,
                        'section_key' => $sectionKey,
                        'sort_order'  => $sectionOrder,
                        'data'        => $data,
                    ]);
                }
            }
        });
    }

    // -------------------------------------------------------------------------
    // Helper
    // -------------------------------------------------------------------------

    /**
     * Keep Pages, Navigation, and Footer internal links in sync.
     *
     * Rules:
        * - Internal links saved in navigation auto-create missing pages.
        * - Page navLabel is the canonical internal-link label for navigation.
        * - Navigation links mirror pages with nav labels, while preserving external links.
        * - Footer quick links stay editor-managed (independent from navigation canonicalization).
     */
    private function synchronizeLinkedContent(array $content): array
    {
        $content['navigation'] = is_array($content['navigation'] ?? null) ? $content['navigation'] : [];
        $content['footer'] = is_array($content['footer'] ?? null) ? $content['footer'] : [];
        $content['pages'] = is_array($content['pages'] ?? null) ? array_values($content['pages']) : [];

        $pagePathIndex = [];

        foreach ($content['pages'] as $i => &$page) {
            $page['path'] = $this->normalizePath((string) ($page['path'] ?? ''));
            if ($page['path'] === '') {
                continue;
            }

            $page['navLabel'] = trim((string) ($page['navLabel'] ?? ''));
            $page['title'] = (string) ($page['title'] ?? '');
            $page['description'] = (string) ($page['description'] ?? '');
            $page['sections'] = is_array($page['sections'] ?? null) ? $page['sections'] : [];
            $pagePathIndex[$page['path']] = $i;
        }
        unset($page);

        $navLinks = is_array($content['navigation']['links'] ?? null)
            ? array_values($content['navigation']['links'])
            : [];
        $quickLinks = is_array($content['footer']['quickLinks'] ?? null)
            ? array_values($content['footer']['quickLinks'])
            : [];

        $navLinks = array_map(function (array $link): array {
            return [
                'href' => $this->normalizePath((string) ($link['href'] ?? '')),
                'label' => trim((string) ($link['label'] ?? '')),
            ];
        }, $navLinks);

        $quickLinks = array_map(function (array $link): array {
            return [
                'href' => $this->normalizePath((string) ($link['href'] ?? '')),
                'label' => trim((string) ($link['label'] ?? '')),
            ];
        }, $quickLinks);

        $internalLinks = $navLinks;

        foreach ($internalLinks as $link) {
            $rawHref = (string) ($link['href'] ?? '');
            $href = $this->normalizePath($rawHref);
            if (!$this->isInternalPagePath($href)) {
                continue;
            }

            $label = trim((string) ($link['label'] ?? ''));

            if (!array_key_exists($href, $pagePathIndex)) {
                $content['pages'][] = [
                    'path' => $href,
                    'navLabel' => $label,
                    'title' => $label !== '' ? $label : $this->titleFromPath($href),
                    'description' => '',
                    'sections' => [],
                ];
                $pagePathIndex[$href] = array_key_last($content['pages']);
            }
        }

        $canonicalInternalLinks = [];
        foreach ($content['pages'] as $page) {
            $path = $this->normalizePath((string) ($page['path'] ?? ''));
            $label = trim((string) ($page['navLabel'] ?? ''));

            if (!$this->isInternalPagePath($path) || $label === '') {
                continue;
            }

            $canonicalInternalLinks[] = [
                'href' => $path,
                'label' => $label,
            ];
        }

        $externalNavLinks = array_values(array_filter($navLinks, function ($link): bool {
            return !$this->isInternalPagePath((string) ($link['href'] ?? ''));
        }));

        $content['navigation']['links'] = array_values(array_merge($canonicalInternalLinks, $externalNavLinks));
        $content['footer']['quickLinks'] = array_values($quickLinks);

        return $content;
    }

    private function isInternalPagePath(string $href): bool
    {
        return str_starts_with($href, '/')
            && !str_starts_with($href, '//')
            && !str_contains($href, '#')
            && !str_contains($href, ' ');
    }

    private function normalizePath(string $path): string
    {
        $path = trim($path);
        if ($path === '' || !str_starts_with($path, '/')) {
            return $path;
        }

        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        return $path === '' ? '/' : $path;
    }

    private function titleFromPath(string $path): string
    {
        if ($path === '/') {
            return 'Home';
        }

        $parts = explode('/', trim($path, '/'));
        $slug = end($parts) ?: 'Page';
        $slug = preg_replace('/[-_]+/', ' ', $slug) ?? 'Page';

        return ucwords($slug);
    }

    /** @param mixed $default */
    private function setting(string $key, array $default): array
    {
        $record = SiteSetting::find($key);

        return ($record !== null && is_array($record->value))
            ? $record->value
            : $default;
    }
}
