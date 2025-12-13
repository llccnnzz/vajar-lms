<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaintenanceModeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $maintenanceMode = getSetting('maintenance_mode');
        if($maintenanceMode == 'Y'){
            $user = Auth::user();
            if($user && $user->hasRole('Developer')) {
                return $next($request);
            } else {
                return redirect()->route('maintenance');
            }
        } else {
            return $next($request);
        }
    }
}
