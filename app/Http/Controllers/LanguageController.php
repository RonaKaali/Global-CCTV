<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function switch($locale)
    {
        if (!in_array($locale, ['id', 'en'])) {
            abort(400);
        }

        session(['locale' => $locale]);
        
        // Set application locale immediately
        app()->setLocale($locale);

        return redirect()->back();
    }
}
