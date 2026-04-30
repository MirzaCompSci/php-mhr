<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NavigationController extends BaseAdminController
{
    public function edit(): View
    {
        $navigation = $this->loadContent()['navigation'];
        return view('admin.navigation', compact('navigation'));
    }

    public function update(Request $request): RedirectResponse
    {
        $content    = $this->loadContent();
        $data       = $request->input('navigation', []);

        $content['navigation'] = [
            'brandName'  => $data['brandName']  ?? '',
            'donateLink' => [
                'href'  => $data['donateLink']['href']  ?? '',
                'label' => $data['donateLink']['label'] ?? '',
            ],
            'links' => array_values(array_filter(
                $data['links'] ?? [],
                fn($l) => !empty($l['href']) || !empty($l['label'])
            )),
        ];

        $this->saveContent($content);
        return back()->with('success', 'Navigation saved.');
    }
}
