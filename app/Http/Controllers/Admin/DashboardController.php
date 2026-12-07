<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Admin dashboard with stats, charts and recent activity.
     */
    public function index(): View
    {
        return view('admin.index', [
            'adminData' => [
                'projects' => Project::query()->latest()->get()->map->toAdminArray(),
                'posts' => Post::query()->latest()->get(['id'])->map(fn ($post) => ['id' => $post->id]),
                'services' => Service::query()->get(['id'])->map(fn ($service) => ['id' => $service->id]),
                'messages' => Message::query()->latest()->get()->map->toAdminArray(),
            ],
        ]);
    }
}
