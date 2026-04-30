<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PagesController extends BaseAdminController
{
    public function index(): View
    {
        $pages = $this->loadContent()['pages'];
        return view('admin.pages.index', compact('pages'));
    }

    public function create(): View
    {
        $pages = $this->loadContent()['pages'];
        return view('admin.pages.create', compact('pages'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'path'  => 'required|string|starts_with:/',
            'title' => 'required|string',
        ]);

        $content  = $this->loadContent();
        $path     = $request->input('path');
        $navLabel = $request->input('navLabel', '');

        $content['pages'][] = [
            'path'        => $path,
            'navLabel'    => $navLabel,
            'title'       => $request->input('title'),
            'description' => $request->input('description', ''),
            'sections'    => [],
        ];

        // Auto-add a nav link if the page has a nav label and no link exists yet
        if ($navLabel !== '') {
            $existingHrefs = array_column($content['navigation']['links'] ?? [], 'href');
            if (!in_array($path, $existingHrefs, true)) {
                $content['navigation']['links'][] = [
                    'href'  => $path,
                    'label' => $navLabel,
                ];
            }
        }

        $this->saveContent($content);
        $index = count($content['pages']) - 1;
        return redirect()->route('admin.pages.edit', $index)->with('success', 'Page created.');
    }

    public function edit(int $index): View
    {
        $content = $this->loadContent();
        $page    = $content['pages'][$index] ?? abort(404);
        return view('admin.pages.edit', compact('page', 'index'));
    }

    public function update(int $index, Request $request): RedirectResponse
    {
        $content = $this->loadContent();
        if (!isset($content['pages'][$index])) abort(404);

        $oldPath     = $content['pages'][$index]['path'];
        $newPath     = $request->input('path', $oldPath);
        $newNavLabel = $request->input('navLabel', $content['pages'][$index]['navLabel'] ?? '');

        $content['pages'][$index] = array_merge($content['pages'][$index], [
            'path'        => $newPath,
            'navLabel'    => $newNavLabel,
            'title'       => $request->input('title',       $content['pages'][$index]['title']       ?? ''),
            'description' => $request->input('description', $content['pages'][$index]['description'] ?? ''),
        ]);

        // Sync nav links: update href/label if path changed, or add if missing
        $links = $content['navigation']['links'] ?? [];
        $found = false;
        foreach ($links as &$link) {
            if ($link['href'] === $oldPath) {
                if ($newNavLabel === '') {
                    // Nav label cleared — remove the link
                    $link = null;
                } else {
                    $link['href']  = $newPath;
                    $link['label'] = $newNavLabel;
                }
                $found = true;
                break;
            }
        }
        unset($link);
        $links = array_values(array_filter($links));

        // Add new link if a label exists and no link was found
        if (!$found && $newNavLabel !== '') {
            $existingHrefs = array_column($links, 'href');
            if (!in_array($newPath, $existingHrefs, true)) {
                $links[] = ['href' => $newPath, 'label' => $newNavLabel];
            }
        }
        $content['navigation']['links'] = $links;

        $this->saveContent($content);
        return back()->with('success', 'Page updated.');
    }

    public function destroy(int $index): RedirectResponse
    {
        $content = $this->loadContent();
        if (!isset($content['pages'][$index])) abort(404);

        $deletedPath = $content['pages'][$index]['path'];
        array_splice($content['pages'], $index, 1);

        // Remove any nav link pointing to the deleted page
        $content['navigation']['links'] = array_values(array_filter(
            $content['navigation']['links'] ?? [],
            fn($l) => ($l['href'] ?? '') !== $deletedPath
        ));

        $this->saveContent($content);
        return redirect()->route('admin.pages.index')->with('success', 'Page deleted.');
    }
}
