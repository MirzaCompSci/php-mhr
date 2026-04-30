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

        $this->saveContent($content);
        return back()->with('success', 'Footer saved.');
    }
}
