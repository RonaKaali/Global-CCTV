<?php

namespace App\Http\Controllers;

use App\Models\LandingPageSetting;
use App\Models\Portfolio;
use App\Models\Setting;
use App\Support\SettingsObject;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::where('is_active', true)
            ->orderBy('order')
            ->paginate(9);

        $allSettings = array_merge(Setting::allSettings(), LandingPageSetting::allSettings());
        $settings = new SettingsObject($allSettings);

        return view('pages.portfolio.index', compact('portfolios', 'settings'));
    }

    public function show($slug)
    {
        $portfolio = Portfolio::where('slug', $slug)->firstOrFail();

        // Get related portfolios (same category or recent)
        $relatedPortfolios = Portfolio::where('slug', '!=', $slug)
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        $allSettings = array_merge(Setting::allSettings(), LandingPageSetting::allSettings());
        $settings = new SettingsObject($allSettings);

        return view('pages.portfolio.show', compact('portfolio', 'relatedPortfolios', 'settings'));
    }
}
