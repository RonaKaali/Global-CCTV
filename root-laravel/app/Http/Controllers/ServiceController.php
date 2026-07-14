<?php

namespace App\Http\Controllers;

use App\Models\LandingPageSetting;
use App\Models\Setting;
use App\Models\Service;
use App\Support\SettingsObject;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)
            ->orderBy('order')
            ->paginate(9);

        $allSettings = array_merge(Setting::allSettings(), LandingPageSetting::allSettings());
        $settings = new SettingsObject($allSettings);

        return view('pages.services.index', compact('services', 'settings'));
    }

    public function show($slug)
    {
        $service = Service::where('slug', $slug)->firstOrFail();

        // Get related services
        $relatedServices = Service::where('slug', '!=', $slug)
            ->where('is_active', true)
            ->orderBy('order')
            ->limit(3)
            ->get();

        $allSettings = array_merge(Setting::allSettings(), LandingPageSetting::allSettings());
        $settings = new SettingsObject($allSettings);

        return view('pages.services.show', compact('service', 'relatedServices', 'settings'));
    }
}
