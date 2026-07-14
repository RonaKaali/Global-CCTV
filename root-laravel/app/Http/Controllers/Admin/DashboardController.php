<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Models\Service;
use App\Models\Technology;
use App\Models\Portfolio;
use App\Models\Blog;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'sliders' => Slider::count(),
            'services' => Service::count(),
            'technologies' => Technology::count(),
            'portfolios' => Portfolio::count(),
            'blogs' => Blog::count(),
            'messages' => ContactMessage::where('is_read', false)->count(),
        ];
        
        return view('admin.dashboard', compact('stats'));
    }
}
