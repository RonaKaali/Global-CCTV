<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use App\Models\Service;
use App\Models\Technology;
use App\Models\Portfolio;
use App\Models\Blog;
use App\Models\TeamMember;
use App\Models\LandingPageSetting;
use App\Models\Setting;
use App\Support\SettingsObject;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = Slider::where('is_active', true)
            ->orderBy('order')
            ->get();

        $services = Service::where('is_active', true)
            ->orderBy('order')
            ->limit(6)
            ->get();

        $technologies = Technology::where('is_active', true)
            ->orderBy('order')
            ->limit(12)
            ->get();

        $portfolios = Portfolio::where('is_active', true)
            ->orderBy('order')
            ->limit(6)
            ->get();

        $blogs = Blog::published()
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get();

        $teamMembers = TeamMember::active()
            ->ordered()
            ->get();

        // Merge Setting and LandingPageSetting
        $allSettings = array_merge(Setting::allSettings(), LandingPageSetting::allSettings());
        $settings = new SettingsObject($allSettings);

        return view('pages.home', compact('sliders', 'services', 'technologies', 'portfolios', 'blogs', 'teamMembers', 'settings'));
    }
}
