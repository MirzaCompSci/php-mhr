<?php

namespace App\Http\Controllers\Admin;

use Illuminate\View\View;

class DashboardController extends BaseAdminController
{
    public function index(): View
    {
        $content = $this->loadContent();
        $stats = [
            'pages'    => count($content['pages'] ?? []),
            'sections' => array_sum(array_map(fn($p) => count($p['sections'] ?? []), $content['pages'] ?? [])),
            'navLinks' => count($content['navigation']['links'] ?? []),
            'projects' => count($content['projectsSection']['projects'] ?? []),
        ];
        return view('admin.dashboard', compact('stats', 'content'));
    }
}
