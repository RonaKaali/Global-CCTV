<?php

namespace App\Http\ViewComposers;

use App\Models\Setting;
use App\Models\LandingPageSetting;
use App\Support\SettingsObject;
use Illuminate\View\View;

class SettingsComposer
{
    protected $settings = null;

    public function compose(View $view)
    {
        // Load settings lazily agar public_path() sudah ter-set dengan benar
        if ($this->settings === null) {
            $settings = Setting::allSettings();
            $landingPageSettings = LandingPageSetting::allSettings();
            $allSettings = array_merge($settings, $landingPageSettings);
            $this->settings = new SettingsObject($allSettings);
        }
        
        $view->with('settings', $this->settings);
    }
}
