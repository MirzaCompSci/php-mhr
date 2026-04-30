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
}
