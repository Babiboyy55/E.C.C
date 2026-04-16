<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::query()
            ->where('status', 'published')
            ->orderByDesc('year')
            ->orderByDesc('created_at')
            ->get();

        $services = Service::query()
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        $serviceMap = $services->pluck('title', 'slug')->all();
        $legacyMap = [
            'construction' => 'Thi cong xay dung',
            'materials' => 'Thi nghiem vat lieu chuyen nganh xay dung',
            'supervision' => 'Tu van giam sat',
            'design' => 'Thiet ke va tham tra',
        ];

        $categoryLabels = $serviceMap + $legacyMap;

        return view('projects', [
            'projects' => $projects,
            'categoryLabels' => $serviceMap,
            'categoryLabelsAll' => $categoryLabels,
        ]);
    }

    public function show(string $slug)
    {
        $project = Project::query()
            ->where(function ($query) use ($slug) {
                $query->where('slug', $slug)
                    ->orWhere('id', $slug);
            })
            ->where('status', 'published')
            ->firstOrFail();

        $services = Service::query()
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        $serviceMap = $services->pluck('title', 'slug')->all();
        $legacyMap = [
            'construction' => 'Thi cong xay dung',
            'materials' => 'Thi nghiem vat lieu chuyen nganh xay dung',
            'supervision' => 'Tu van giam sat',
            'design' => 'Thiet ke va tham tra',
        ];

        return view('project', [
            'project' => $project,
            'categoryLabels' => $serviceMap + $legacyMap,
        ]);
    }
}
