<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CardGridSectionsController extends BaseAdminController
{
    private const SECTIONS = [
        'media' => [
            'label'       => 'Media Cards',
            'pagePath'    => '/programs/media',
            'sectionId'   => 'media-projects',
            'description' => 'Manage the card grid shown on the Media page.',
        ],
        'get-involved' => [
            'label'       => 'Get Involved Cards',
            'pagePath'    => '/programs/get-involved',
            'sectionId'   => 'ways-to-help',
            'description' => 'Manage the card grid shown on the Get Involved page.',
        ],
    ];

    public function edit(string $key): View
    {
        $config = $this->sectionConfig($key);
        $content = $this->loadContent();
        [$pageIndex, $sectionIndex] = $this->findSection($content, $config['pagePath'], $config['sectionId']);

        return view('admin.card-grid-section', [
            'sectionKey' => $key,
            'config'     => $config,
            'section'    => $content['pages'][$pageIndex]['sections'][$sectionIndex],
            'pagePaths'  => array_column($content['pages'] ?? [], 'path'),
        ]);
    }

    public function update(string $key, Request $request): RedirectResponse
    {
        $config = $this->sectionConfig($key);
        $content = $this->loadContent();
        [$pageIndex, $sectionIndex] = $this->findSection($content, $config['pagePath'], $config['sectionId']);

        $section = $content['pages'][$pageIndex]['sections'][$sectionIndex];
        $grid = $request->input('grid', []);

        $section['eyebrow'] = trim((string) ($grid['eyebrow'] ?? $section['eyebrow'] ?? ''));
        $section['title'] = trim((string) ($grid['title'] ?? $section['title'] ?? ''));
        $section['description'] = trim((string) ($grid['description'] ?? $section['description'] ?? ''));
        $section['items'] = array_values(array_filter(
            $grid['items'] ?? [],
            fn ($item) => !empty(trim((string) ($item['title'] ?? '')))
        ));

        $content['pages'][$pageIndex]['sections'][$sectionIndex] = $section;
        $this->saveContent($content);

        return redirect()->route('admin.card-sections.edit', $key)->with('success', $config['label'] . ' updated.');
    }

    private function sectionConfig(string $key): array
    {
        return self::SECTIONS[$key] ?? abort(404);
    }

    private function findSection(array $content, string $pagePath, string $sectionId): array
    {
        foreach ($content['pages'] ?? [] as $pageIndex => $page) {
            if (($page['path'] ?? null) !== $pagePath) {
                continue;
            }

            foreach ($page['sections'] ?? [] as $sectionIndex => $section) {
                if (($section['type'] ?? null) === 'cardGrid' && ($section['id'] ?? null) === $sectionId) {
                    return [$pageIndex, $sectionIndex];
                }
            }
        }

        abort(404, 'Card grid section not found.');
    }
}