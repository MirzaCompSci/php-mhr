<?php

namespace App\Services;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\DB;

/**
 * Replaces SiteContentParser + SiteContentWriter for all DB-backed reads/writes.
 *
 * Security: every query goes through Eloquent's PDO-parameterised query builder —
 * no raw SQL, no string interpolation, no possibility of SQL injection.
 * All writes are wrapped in a transaction so partial saves are never persisted.
 */
class SiteContentRepository
{
    // -------------------------------------------------------------------------
    // Read
    // -------------------------------------------------------------------------

    /**
     * Load the full site content array from the database.
     * Returns the same shape that SiteContentParser used to return so all
     * controllers and views remain unchanged.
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

    /** @param mixed $default */
    private function setting(string $key, array $default): array
    {
        $record = SiteSetting::find($key);

        return ($record !== null && is_array($record->value))
            ? $record->value
            : $default;
    }
}
