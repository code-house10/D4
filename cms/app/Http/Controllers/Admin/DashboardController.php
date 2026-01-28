<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Media;
use App\Models\Post;
use App\Models\Service;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $stats = [
            'services' => Service::count(),
            'areas' => Area::count(),
            'posts' => Post::count(),
            'media' => Media::count(),
            'published_services' => Service::published()->count(),
            'published_areas' => Area::published()->count(),
            'published_posts' => Post::published()->count(),
        ];

        $recentPosts = Post::latest()
            ->take(5)
            ->get();

        $recentServices = Service::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentPosts', 'recentServices'));
    }
}
