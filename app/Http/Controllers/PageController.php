<?php

namespace App\Http\Controllers;

use App\Services\SiteContentRepository;
use Illuminate\Http\Request;

class PageController extends Controller
{
    private array $siteContent;

    public function __construct(SiteContentRepository $repository)
    {
        $this->siteContent = $repository->load();
    }

    public function show(Request $request, string $path = '')
    {
        $requestedPath = trim($request->path(), '/');
        $fullPath = $requestedPath === '' ? '/' : '/' . $requestedPath;

        if ($fullPath === '') {
            $fullPath = '/';
        }

        $pages    = $this->siteContent['pages'] ?? [];
        $page     = null;
        foreach ($pages as $p) {
            if ($p['path'] === $fullPath) {
                $page = $p;
                break;
            }
        }

        if ($page === null) {
            $page = [
                'title'       => 'Page Not Found',
                'description' => 'The requested page does not exist.',
                'sections'    => [],
                'path'        => $fullPath,
            ];
        }

        return view('site', [
            'siteContent' => $this->siteContent,
            'page'        => $page,
        ]);
    }
}
