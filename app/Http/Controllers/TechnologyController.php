<?php

namespace App\Http\Controllers;

use App\Models\LandingPageSetting;
use App\Models\Setting;
use App\Models\Technology;
use App\Support\SettingsObject;
use Illuminate\Http\Request;

class TechnologyController extends Controller
{
    public function index()
    {
        $technologies = Technology::where('is_active', true)
            ->orderBy('order')
            ->paginate(12);

        $allSettings = array_merge(Setting::allSettings(), LandingPageSetting::allSettings());
        $settings = new SettingsObject($allSettings);

        return view('pages.technologies.index', compact('technologies', 'settings'));
    }
}
