<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SiteContentRepository;

abstract class BaseAdminController extends Controller
{
    protected function loadContent(): array
    {
        return app(SiteContentRepository::class)->load();
    }

    protected function saveContent(array $content): void
    {
        app(SiteContentRepository::class)->save($content);
    }

    protected function isInternalPagePath(string $href): bool
    {
        return str_starts_with($href, '/')
            && !str_starts_with($href, '//')
            && !str_contains($href, '#')
            && !str_contains($href, ' ');
    }

    protected function normalizePath(string $path): string
    {
        $path = trim($path);
        if ($path === '' || !str_starts_with($path, '/')) {
            return $path;
        }

        return $path === '/' ? '/' : rtrim($path, '/');
    }
}
