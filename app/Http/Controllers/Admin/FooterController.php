<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FooterController extends BaseAdminController
{
    public function edit(): View
    {
        $content = $this->loadContent();
        $footer    = $content['footer'];
        $pagePaths = array_column($content['pages'] ?? [], 'path');
        return view('admin.footer', compact('footer', 'pagePaths'));
    }

    public function update(Request $request): RedirectResponse
    {
        $content = $this->loadContent();
        $data    = $request->input('footer', []);

        $previousQuickLinks = array_values($content['footer']['quickLinks'] ?? []);

        $quickLinks = array_values(array_filter(
            $data['quickLinks'] ?? [],
            fn($l) => !empty($l['href']) || !empty($l['label'])
        ));

        $sections = [];
        foreach ($data['sections'] ?? [] as $section) {
            if (empty($section['title'])) continue;
            $links = array_values(array_filter(
                $section['links'] ?? [],
                fn($l) => !empty($l['href']) || !empty($l['label'])
            ));
            $sections[] = ['title' => $section['title'], 'links' => $links];
        }

        $content['footer'] = [
            'quickLinksTitle' => $data['quickLinksTitle'] ?? '',
            'quickLinks'      => $quickLinks,
            'sections'        => $sections,
            'copyright'       => $data['copyright'] ?? '',
        ];

        // Deleting an internal footer quick link should also remove it from navbar.
        $previousInternal = [];
        foreach ($previousQuickLinks as $link) {
            $href = $this->normalizePath((string) ($link['href'] ?? ''));
            if ($this->isInternalPagePath($href)) {
                $previousInternal[$href] = true;
            }
        }

        $currentInternal = [];
        foreach ($quickLinks as $link) {
            $href = $this->normalizePath((string) ($link['href'] ?? ''));
            if ($this->isInternalPagePath($href)) {
                $currentInternal[$href] = true;
            }
        }

        $removedInternalHrefs = array_keys(array_diff_key($previousInternal, $currentInternal));

        if (!empty($removedInternalHrefs)) {
            $content['navigation']['links'] = array_values(array_filter(
                $content['navigation']['links'] ?? [],
                function ($link) use ($removedInternalHrefs): bool {
                    $href = $this->normalizePath((string) ($link['href'] ?? ''));
                    return !in_array($href, $removedInternalHrefs, true);
                }
            ));

            if (isset($content['pages']) && is_array($content['pages'])) {
                foreach ($content['pages'] as &$page) {
                    $path = $this->normalizePath((string) ($page['path'] ?? ''));
                    if (in_array($path, $removedInternalHrefs, true)) {
                        $page['navLabel'] = '';
                    }
                }
                unset($page);
            }
        }

        $this->saveContent($content);
        return back()->with('success', 'Footer saved.');
    }

}
