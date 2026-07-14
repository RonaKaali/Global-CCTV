<?php

namespace App\Http\Controllers;

use App\Models\LandingPageSetting;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Support\SettingsObject;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $allSettings = array_merge(Setting::allSettings(), LandingPageSetting::allSettings());
        $settings = new SettingsObject($allSettings);
        $teamMembers = TeamMember::active()->ordered()->get();
        return view('pages.about', compact('settings', 'teamMembers'));
    }
}
