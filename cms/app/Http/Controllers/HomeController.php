<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Post;
use App\Models\Service;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::published()->orderBy('sort_order')->take(6)->get();
        $posts = Post::published()->latest()->take(3)->get();
        $areas = Area::published()->orderBy('name')->get();

        return view('welcome', compact('services', 'posts', 'areas'));
    }
}
