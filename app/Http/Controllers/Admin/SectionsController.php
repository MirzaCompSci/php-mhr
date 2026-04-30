<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SectionsController extends BaseAdminController
{
    private const SECTION_TYPES = [
        'heroBanner', 'richText', 'cardGrid', 'ctaBand', 'faqList',
        'homeHero', 'aboutBlock', 'projectsCarousel', 'contactSection',
    ];

    public function create(int $pageIndex): View
    {
        $content = $this->loadContent();
        $page    = $content['pages'][$pageIndex] ?? abort(404);
        $types   = self::SECTION_TYPES;
        return view('admin.sections.edit', [
            'section'     => ['type' => 'heroBanner', 'id' => '', 'title' => ''],
            'pageIndex'   => $pageIndex,
            'sectionIndex'=> null,
            'page'        => $page,
            'types'       => $types,
            'isNew'       => true,
        ]);
    }

    public function store(int $pageIndex, Request $request): RedirectResponse
    {
        $content = $this->loadContent();
        if (!isset($content['pages'][$pageIndex])) abort(404);

        $section = $this->buildSectionFromRequest($request);
        $content['pages'][$pageIndex]['sections'][] = $section;

        $this->saveContent($content);
        return redirect()->route('admin.pages.edit', $pageIndex)->with('success', 'Section added.');
    }

    public function edit(int $pageIndex, int $sectionIndex): View
    {
        $content = $this->loadContent();
        $page    = $content['pages'][$pageIndex]            ?? abort(404);
        $section = $page['sections'][$sectionIndex]         ?? abort(404);
        $types   = self::SECTION_TYPES;

        return view('admin.sections.edit', [
            'section'      => $section,
            'pageIndex'    => $pageIndex,
            'sectionIndex' => $sectionIndex,
            'page'         => $page,
            'types'        => $types,
            'isNew'        => false,
        ]);
    }

    public function update(int $pageIndex, int $sectionIndex, Request $request): RedirectResponse
    {
        $content = $this->loadContent();
        if (!isset($content['pages'][$pageIndex]['sections'][$sectionIndex])) abort(404);

        $content['pages'][$pageIndex]['sections'][$sectionIndex] = $this->buildSectionFromRequest($request);

        $this->saveContent($content);
        return redirect()->route('admin.pages.edit', $pageIndex)->with('success', 'Section updated.');
    }

    public function destroy(int $pageIndex, int $sectionIndex): RedirectResponse
    {
        $content = $this->loadContent();
        if (!isset($content['pages'][$pageIndex]['sections'][$sectionIndex])) abort(404);

        array_splice($content['pages'][$pageIndex]['sections'], $sectionIndex, 1);
        $this->saveContent($content);
        return redirect()->route('admin.pages.edit', $pageIndex)->with('success', 'Section deleted.');
    }

    public function moveUp(int $pageIndex, int $sectionIndex): RedirectResponse
    {
        if ($sectionIndex === 0) return back();
        $content = $this->loadContent();
        $sections = &$content['pages'][$pageIndex]['sections'];
        [$sections[$sectionIndex - 1], $sections[$sectionIndex]] = [$sections[$sectionIndex], $sections[$sectionIndex - 1]];
        $this->saveContent($content);
        return redirect()->route('admin.pages.edit', $pageIndex)->with('success', 'Section moved up.');
    }

    public function moveDown(int $pageIndex, int $sectionIndex): RedirectResponse
    {
        $content  = $this->loadContent();
        $sections = &$content['pages'][$pageIndex]['sections'];
        if ($sectionIndex >= count($sections) - 1) return back();
        [$sections[$sectionIndex], $sections[$sectionIndex + 1]] = [$sections[$sectionIndex + 1], $sections[$sectionIndex]];
        $this->saveContent($content);
        return redirect()->route('admin.pages.edit', $pageIndex)->with('success', 'Section moved down.');
    }

    // -------------------------------------------------------------------------
    // Build section array from request
    // -------------------------------------------------------------------------

    private function buildSectionFromRequest(Request $request): array
    {
        $s = $request->input('section', []);
        $type = $s['type'] ?? 'heroBanner';

        $section = [
            'type'        => $type,
            'id'          => $s['id']          ?? '',
            'eyebrow'     => $s['eyebrow']     ?? '',
            'headline'    => $s['headline']    ?? '',
            'subheadline' => $s['subheadline'] ?? '',
            'title'       => $s['title']       ?? '',
            'subtitle'    => $s['subtitle']    ?? '',
            'description' => $s['description'] ?? '',
            'image'       => $s['image']       ?? '',
            'theme'       => $s['theme']       ?? '',
            'alignment'   => $s['alignment']   ?? '',
            'buttonLabel' => $s['buttonLabel'] ?? '',
            'buttonHref'  => $s['buttonHref']  ?? '',
        ];

        // Type-specific nested arrays
        $section['paragraphs'] = array_values(array_filter(
            $s['paragraphs'] ?? [], fn($p) => trim($p) !== ''
        ));

        $section['backgroundImages'] = array_values(array_filter(
            $s['backgroundImages'] ?? [], fn($k) => trim($k) !== ''
        ));

        $section['impactPanels'] = array_values(array_filter(
            $s['impactPanels'] ?? [],
            fn($p) => !empty($p['title']) || !empty($p['description'])
        ));

        $section['supportItems'] = array_values(array_filter(
            $s['supportItems'] ?? [],
            fn($i) => !empty($i['title'])
        ));

        $section['projects'] = array_values(array_filter(
            $s['projects'] ?? [],
            fn($p) => !empty($p['title'])
        ));

        $section['items'] = array_values(array_filter(
            $s['items'] ?? [],
            fn($i) => !empty($i['title'])
        ));

        $section['questions'] = array_values(array_filter(
            $s['questions'] ?? [],
            fn($q) => !empty($q['question'])
        ));

        $section['details'] = array_values(array_filter(
            $s['details'] ?? [],
            fn($d) => !empty($d['label'])
        ));
        // Clean lines within details
        foreach ($section['details'] as &$detail) {
            $detail['lines'] = array_values(array_filter(
                $detail['lines'] ?? [],
                fn($l) => trim($l) !== ''
            ));
        }
        unset($detail);

        $section['form'] = [
            'namePlaceholder'    => $s['form']['namePlaceholder']    ?? '',
            'emailPlaceholder'   => $s['form']['emailPlaceholder']   ?? '',
            'messagePlaceholder' => $s['form']['messagePlaceholder'] ?? '',
            'submitLabel'        => $s['form']['submitLabel']        ?? '',
        ];

        return $section;
    }
}
