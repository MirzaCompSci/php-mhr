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

        // Auto-create a page for any new nav link that points to an internal path
        // and doesn't have a matching page yet.
        $existingPaths = array_column($content['pages'] ?? [], 'path');
        foreach ($newLinks as $link) {
            $href = $link['href'] ?? '';
            // Only internal page paths (start with /, not anchors like /#section)
            if (!preg_match('#^/[^#]#', $href)) continue;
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

        $this->saveContent($content);
        return back()->with('success', 'Navigation saved.');
    }
}
