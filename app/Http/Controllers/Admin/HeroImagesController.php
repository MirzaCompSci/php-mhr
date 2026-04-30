<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HeroImagesController extends BaseAdminController
{
    private const HERO_DIR = 'hero-assets';

    // -------------------------------------------------------------------------
    // Show
    // -------------------------------------------------------------------------

    public function edit(): View
    {
        $images = $this->currentImages();
        return view('admin.hero-images', compact('images'));
    }

    // -------------------------------------------------------------------------
    // Upload one or more new images
    // -------------------------------------------------------------------------

    public function upload(Request $request): RedirectResponse
    {
        $request->validate([
            'images'   => 'required|array|min:1|max:10',
            'images.*' => 'required|file|image|mimes:jpeg,jpg,png,webp|max:4096',
        ]);

        $content = $this->loadContent();
        [$pageIndex, $sectionIndex] = $this->findHeroSection($content);
        $existing = $content['pages'][$pageIndex]['sections'][$sectionIndex]['backgroundImages'] ?? [];

        foreach ($request->file('images', []) as $file) {
            $key = $this->storeImage($file);
            // Avoid duplicate keys
            if (!in_array($key, $existing, true)) {
                $existing[] = $key;
            }
        }

        $content['pages'][$pageIndex]['sections'][$sectionIndex]['backgroundImages'] = array_values($existing);
        $this->saveContent($content);

        return back()->with('success', 'Image(s) uploaded.');
    }

    // -------------------------------------------------------------------------
    // Reorder
    // -------------------------------------------------------------------------

    public function reorder(Request $request): RedirectResponse
    {
        $request->validate([
            'order'   => 'required|array',
            'order.*' => 'required|string|max:200',
        ]);

        $content = $this->loadContent();
        [$pageIndex, $sectionIndex] = $this->findHeroSection($content);
        $existing = $content['pages'][$pageIndex]['sections'][$sectionIndex]['backgroundImages'] ?? [];

        // Only allow keys that already exist — no injection of arbitrary paths
        $sanitized = array_values(array_filter(
            $request->input('order', []),
            fn (string $k): bool => in_array($k, $existing, true)
        ));

        $content['pages'][$pageIndex]['sections'][$sectionIndex]['backgroundImages'] = $sanitized;
        $this->saveContent($content);

        return back()->with('success', 'Order saved.');
    }

    // -------------------------------------------------------------------------
    // Delete one image
    // -------------------------------------------------------------------------

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'key' => 'required|string|max:200',
        ]);

        $key = $request->input('key');

        $content = $this->loadContent();
        [$pageIndex, $sectionIndex] = $this->findHeroSection($content);
        $existing = $content['pages'][$pageIndex]['sections'][$sectionIndex]['backgroundImages'] ?? [];

        // Verify this key is actually in the stored list before doing anything
        if (!in_array($key, $existing, true)) {
            return back()->withErrors(['key' => 'Image not found.']);
        }

        // Remove from DB record
        $existing = array_values(array_filter($existing, fn ($k) => $k !== $key));
        $content['pages'][$pageIndex]['sections'][$sectionIndex]['backgroundImages'] = $existing;
        $this->saveContent($content);

        // Delete physical file only if it lives inside our hero-assets folder
        $fullPath = public_path(ltrim($key, '/'));
        $realHeroDir = realpath(public_path(self::HERO_DIR));
        $realFile    = realpath($fullPath);

        if (
            $realFile !== false
            && $realHeroDir !== false
            && str_starts_with($realFile, $realHeroDir . DIRECTORY_SEPARATOR)
            && is_file($realFile)
        ) {
            unlink($realFile);
        }

        return back()->with('success', 'Image removed.');
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    private function currentImages(): array
    {
        $content = $this->loadContent();
        [$pageIndex, $sectionIndex] = $this->findHeroSection($content);
        return $content['pages'][$pageIndex]['sections'][$sectionIndex]['backgroundImages'] ?? [];
    }

    private function findHeroSection(array $content): array
    {
        foreach ($content['pages'] ?? [] as $pi => $page) {
            if ($page['path'] !== '/') continue;
            foreach ($page['sections'] ?? [] as $si => $section) {
                if (($section['type'] ?? '') === 'homeHero') {
                    return [$pi, $si];
                }
            }
        }
        abort(404, 'Home hero section not found.');
    }

    private function storeImage(object $file): string
    {
        $dir = public_path(self::HERO_DIR);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext      = $file->getClientOriginalExtension() ?: 'jpg';
        $filename = 'hero-' . Str::lower(Str::random(10)) . '.' . $ext;
        $file->move($dir, $filename);

        return '/' . self::HERO_DIR . '/' . $filename;
    }
}
