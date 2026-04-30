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
        return view('admin.pages.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'path'  => 'required|string|starts_with:/',
            'title' => 'required|string',
        ]);

        $content  = $this->loadContent();
        $content['pages'][] = [
            'path'        => $request->input('path'),
            'navLabel'    => $request->input('navLabel', ''),
            'title'       => $request->input('title'),
            'description' => $request->input('description', ''),
            'sections'    => [],
        ];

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

        $content['pages'][$index] = array_merge($content['pages'][$index], [
            'path'        => $request->input('path',        $content['pages'][$index]['path']),
            'navLabel'    => $request->input('navLabel',    $content['pages'][$index]['navLabel']    ?? ''),
            'title'       => $request->input('title',       $content['pages'][$index]['title']       ?? ''),
            'description' => $request->input('description', $content['pages'][$index]['description'] ?? ''),
        ]);

        $this->saveContent($content);
        return back()->with('success', 'Page updated.');
    }

    public function destroy(int $index): RedirectResponse
    {
        $content = $this->loadContent();
        if (!isset($content['pages'][$index])) abort(404);

        array_splice($content['pages'], $index, 1);
        $this->saveContent($content);
        return redirect()->route('admin.pages.index')->with('success', 'Page deleted.');
    }
}
