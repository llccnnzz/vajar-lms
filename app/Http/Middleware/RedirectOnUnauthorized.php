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
            // You can add logic based on roles, guards, etc.
            if (auth()->user()->roles[0]->name == 'Guru') {
                return redirect()->route('teachers.dashboard');
            } else if (auth()->user()->roles[0]->name == 'Siswa') {
                return redirect()->route('students.dashboard');
            } else {
                return redirect()->route('admin.dashboard');
            }
        }

        return $response;
    }
}
