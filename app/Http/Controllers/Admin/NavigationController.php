<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NavigationController extends BaseAdminController
{
    public function edit(): View
    {
        $content    = $this->loadContent();
        $navigation = $content['navigation'];
        $pages      = collect($content['pages'] ?? [])
            ->sortBy('path')
            ->values()
            ->all();
        return view('admin.navigation', compact('navigation', 'pages'));
    }

    public function update(Request $request): RedirectResponse
    {
        $content    = $this->loadContent();
        $data       = $request->input('navigation', []);

        $previousLinks = array_values($content['navigation']['links'] ?? []);

        $newLinks = array_values(array_filter(
            $data['links'] ?? [],
            fn($l) => !empty($l['href']) || !empty($l['label'])
        ));

        $content['navigation'] = [
            'brandName'  => $data['brandName']  ?? '',
            'donateLink' => [
                'href'  => $data['donateLink']['href']  ?? '',
                'label' => $data['donateLink']['label'] ?? '',
            ],
            'links' => $newLinks,
        ];

        $labelsByPath = [];
        foreach ($newLinks as $link) {
            $href = $this->normalizePath((string) ($link['href'] ?? ''));
            $label = trim((string) ($link['label'] ?? ''));
            if ($this->isInternalPagePath($href) && $label !== '') {
                $labelsByPath[$href] = $label;
            }
        }

        $previousInternal = [];
        foreach ($previousLinks as $link) {
            $href = $this->normalizePath((string) ($link['href'] ?? ''));
            if ($this->isInternalPagePath($href)) {
                $previousInternal[$href] = true;
            }
        }

        $currentInternal = [];
        foreach ($newLinks as $link) {
            $href = $this->normalizePath((string) ($link['href'] ?? ''));
            if ($this->isInternalPagePath($href)) {
                $currentInternal[$href] = true;
            }
        }

        $removedInternalHrefs = array_keys(array_diff_key($previousInternal, $currentInternal));

        // Auto-create a page for any new nav link that points to an internal path
        // and doesn't have a matching page yet.
        $existingPaths = array_column($content['pages'] ?? [], 'path');
        foreach ($newLinks as $link) {
            $href = $this->normalizePath((string) ($link['href'] ?? ''));
            if (!$this->isInternalPagePath($href)) continue;
            if (in_array($href, $existingPaths, true)) continue;

            $content['pages'][] = [
                'path'        => $href,
                'navLabel'    => $link['label'] ?? '',
                'title'       => $link['label'] ?? '',
                'description' => '',
                'sections'    => [],
            ];
            $existingPaths[] = $href;
        }

        if (isset($content['pages']) && is_array($content['pages'])) {
            foreach ($content['pages'] as &$page) {
                $path = $this->normalizePath((string) ($page['path'] ?? ''));
                if ($path !== '' && array_key_exists($path, $labelsByPath)) {
                    $page['navLabel'] = $labelsByPath[$path];
                }

                if (in_array($path, $removedInternalHrefs, true)) {
                    $page['navLabel'] = '';
                }
            }
            unset($page);
        }

        $this->saveContent($content);

        $removedCount = count($removedInternalHrefs);
        $message = $removedCount > 0
            ? "Navigation saved. {$removedCount} link" . ($removedCount === 1 ? '' : 's') . ' removed.'
            : 'Navigation saved.';

        return back()->with('success', $message);
    }

}
