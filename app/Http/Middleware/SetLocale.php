<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Use the language chosen by the visitor, or the browser language on the first visit.
     * The admin is always in French.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $supported = config('app.supported_locales');

        if ($request->is('admin', 'admin/*')) {
            app()->setLocale('fr');

            return $next($request);
        }

        $locale = $request->session()->get('locale')
            ?? $request->getPreferredLanguage($supported)
            ?? $supported[0];

        if (! in_array($locale, $supported, true)) {
            $locale = $supported[0];
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
