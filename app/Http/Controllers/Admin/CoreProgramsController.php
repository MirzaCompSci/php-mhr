<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CoreProgramsController extends BaseAdminController
{
    public function edit(): View
    {
        $content = $this->loadContent();
        [$pageIndex, $sectionIndex] = $this->findCoreProgramsSection($content);
        $section = $content['pages'][$pageIndex]['sections'][$sectionIndex];

        return view('admin.core-programs', [
            'section'   => $section,
            'pagePaths' => array_column($content['pages'] ?? [], 'path'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $content = $this->loadContent();
        [$pageIndex, $sectionIndex] = $this->findCoreProgramsSection($content);

        $section = $content['pages'][$pageIndex]['sections'][$sectionIndex];
        $core = $request->input('core', []);
        $projects = $core['projects'] ?? [];
        $uploads = $request->file('project_images', []);

        foreach ($projects as $index => &$project) {
            if (!empty($uploads[$index])) {
                $project['image'] = $this->storeProgramImage($uploads[$index], $project['title'] ?? 'program-card');
            }
        }
        unset($project);

        $section['title'] = trim((string) ($core['title'] ?? $section['title'] ?? ''));
        $section['description'] = trim((string) ($core['description'] ?? $section['description'] ?? ''));
        $section['projects'] = array_values(array_filter(
            $projects,
            fn ($project) => !empty(trim((string) ($project['title'] ?? '')))
        ));

        $content['pages'][$pageIndex]['sections'][$sectionIndex] = $section;

        $this->saveContent($content);

        return redirect()->route('admin.core-programs.edit')->with('success', 'Core programs updated.');
    }

    private function findCoreProgramsSection(array $content): array
    {
        foreach ($content['pages'] ?? [] as $pageIndex => $page) {
            if (($page['path'] ?? null) !== '/') {
                continue;
            }

            foreach ($page['sections'] ?? [] as $sectionIndex => $section) {
                if (($section['type'] ?? null) === 'projectsCarousel') {
                    return [$pageIndex, $sectionIndex];
                }
            }
        }

        abort(404, 'Core programs section not found.');
    }

    private function storeProgramImage(object $upload, string $title): string
    {
        $directory = public_path('program-assets');

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $extension = $upload->getClientOriginalExtension() ?: 'jpg';
        $filename = Str::slug($title ?: 'program-card') . '-' . Str::lower(Str::random(8)) . '.' . $extension;
        $upload->move($directory, $filename);

        return '/program-assets/' . $filename;
    }
}