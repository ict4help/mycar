<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;
use Auth;

class LanguageMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

    // This is without User default language but the system decides the default global language based on config/app...
    /*public function handle(Request $request, Closure $next): Response
    {
        $language = session( key: 'language');

        app()->setLocale( locale: $language);
        
        return $next($request);
    }*/

    // This is without User default language but we can define here the default as global language
    /*public function handle(Request $request, Closure $next): Response
    {
        if (!Session::has('language')) {
            Session::put('language', 'en'); // set default session language if the user didn't choose one in User Profile
        }

        App::setLocale(Session::get('language'));

        return $next($request);
    }*/

    // We check if the User has a default language and if has then will be used as default language (not global, but only for him )
    /*public function handle(Request $request, Closure $next): Response
    {
        if (!Session::has('language')) {
            if (Auth::check() && Auth::user()->language) {
                // Use the user's preferred language from the DB
                Session::put('language', Auth::user()->language);
            } else {
                // Fallback if not logged in or user has no preference
                Session::put('language', 'en'); // set default session language if the user didn't choose one in User Profile
            }
        }

            App::setLocale(Session::get('language'));

            return $next($request);
    }*/

    public function handle($request, Closure $next)
    {
        $locale = Session::get('language') ?? 'en';
        // Session::put('locale', $locale); // We don't need to call Session::put() again in the middleware unless you're defaulting it.
        App::setLocale($locale);

        return $next($request);
    }
}
