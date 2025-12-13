<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectOnUnauthorized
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
        $response = $next($request);

        // If user changed and hits a route they’re not allowed to access
        if ($response->getStatusCode() === 403) {
            $user = auth()->user();
            $roleName = optional($user?->roles()->first())->name;

            if ($roleName === 'Guru') {
                return redirect()->route('teachers.dashboard');
            }

            if ($roleName === 'Siswa') {
                return redirect()->route('students.dashboard');
            }

            if ($roleName === 'Admin' || $roleName === 'Administrator' || $roleName === 'Developer') {
                return redirect()->route('admin.dashboard');
            }

            // Fallback: role missing/unknown → show 403 Forbidden page instead of redirecting
            // This prevents the infinite loop: 403 -> login -> dashboard -> 403
            return $response;
        }

        return $response;
    }
}
