<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Setting;
use Symfony\Component\HttpFoundation\Response;

class MaintenanceMode
{
    /*public function handle(Request $request, Closure $next): Response
    {
        $maintenanceStatus = Setting::first()->maintenancestatus ?? 'Disabled';

        $exceptRoutes = ['login', 'logout', 'password/*'];

        // Skip maintenance for these routes
        foreach ($exceptRoutes as $route) {
            if ($request->is($route)) {
                return $next($request);
            }
        }

        if ($maintenanceStatus === 'Enabled') {

            // If user is logged in and NOT admin
            if (Auth::check() && Auth::user()->role !== 'Admin') {
                Auth::logout(); // log out immediately
                $request->session()->invalidate(); // clear session
                $request->session()->regenerateToken();
                return response()->view('maintenance'); 
            }

            // If not logged in, just show maintenance page
            if (!Auth::check()) {
                return response()->view('maintenance'); 
            }
        }

        return $next($request);
    }*/

    public function handle(Request $request, Closure $next): Response
    {
        $maintenanceStatus = Setting::first()->maintenancestatus ?? 'Disabled';

        $exceptRoutes = [
            'login*',
            'logout*',
            'password/*',
            'two-factor-challenge*',
            'user/two-factor*',
            'user/confirmed-two-factor*',
        ];

        /*if ($request->is($exceptRoutes) || $request->routeIs('two-factor.login')) {
            return $next($request);
        }*/
        
        // Skip maintenance for these routes
        foreach ($exceptRoutes as $route) {
            if ($request->is($route)) {
                return $next($request);
            }
        }

        if ($maintenanceStatus === 'Enabled') {

            if (Auth::check() && Auth::user()->role !== 'Admin') {
                return response()->view('maintenance');
            }

            if (!Auth::check()) {
                return response()->view('maintenance');
            }
        }

        return $next($request);
    }
}
