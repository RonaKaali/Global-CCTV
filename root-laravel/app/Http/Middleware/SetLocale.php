<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Priority: 1. Session locale, 2. Database setting, 3. Default (id)
        $locale = session('locale') ?? Setting::get('language', 'id');

        // Set locale
        app()->setLocale($locale);

        return $next($request);
    }
}
