<?php

namespace App\Http\Middleware;

use App\Models\Student;
use App\Models\Teacher;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserActive
{
    /**
     * Handle an incoming request.
     * Check if the authenticated user (teacher/student) is still active.
     * If deactivated by admin, log them out immediately.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user) {
            // Check if user itself is inactive
            if (!$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Akun Anda telah dinonaktifkan. Silakan hubungi administrator.'
                    ], 401);
                }

                return redirect()->route('auth')->with('error', 'Akun Anda telah dinonaktifkan. Silakan hubungi administrator.');
            }

            // Check if related teacher/student is inactive
            if ($user->userable_type && $user->userable_id) {
                $isActive = true;

                if ($user->userable_type === Teacher::class) {
                    $teacher = Teacher::find($user->userable_id);
                    $isActive = $teacher ? $teacher->status : false;
                } elseif ($user->userable_type === Student::class) {
                    $student = Student::find($user->userable_id);
                    $isActive = $student ? $student->status : false;
                }

                if (!$isActive) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    if ($request->expectsJson()) {
                        return response()->json([
                            'message' => 'Akun Anda telah dinonaktifkan. Silakan hubungi administrator.'
                        ], 401);
                    }

                    return redirect()->route('auth')->with('error', 'Akun Anda telah dinonaktifkan. Silakan hubungi administrator.');
                }
            }
        }

        return $next($request);
    }
}
