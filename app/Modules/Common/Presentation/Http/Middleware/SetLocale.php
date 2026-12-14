<?php

namespace App\Modules\Common\Presentation\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $locales = config('app.locales', []);
        $defaultLocale = config('app.locale', 'vi');

        if (! is_string($defaultLocale) || ! array_key_exists($defaultLocale, $locales)) {
            $defaultLocale = 'vi';
        }

        $locale = $request->session()->get('locale', $defaultLocale);

        if (! is_string($locale) || ! array_key_exists($locale, $locales)) {
            $locale = $defaultLocale;
        }

        App::setLocale($locale);

        return $next($request);
    }
}
