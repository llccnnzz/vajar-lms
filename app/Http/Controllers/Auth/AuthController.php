<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Position;
use App\Models\StudentClass;
use App\Models\Teacher;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function index()
    {
        // Try to find teacher with position "Kepala Sekolah", fallback to any teacher
        $principal = null;
        
        // First try to find by position name
        $kepalaSekolahPosition = Position::where('name', 'like', '%Kepala Sekolah%')->first();
        
        if ($kepalaSekolahPosition) {
            $principal = Teacher::where('position_id', $kepalaSekolahPosition->id)
                ->where('status', true)
                ->with('position')
                ->first();
        }
        
        // Fallback to any active teacher if no principal found
        if (!$principal) {
            $principal = Teacher::where('status', true)->with('position')->first();
        }
        
        $data = [
            'title' => 'Login',
            'principal' => $principal,
        ];

        return view('auth.index', $data);
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $key = $this->throttleKey($request);

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            return response()->json([
                'message' => 'Too many login attempts. Please try again later or reset your password.',
                'redirect' => route('auth.forgot-password'),
                'lockout' => true,
                'retry_after' => $seconds
            ], 429);
        }

        try {
            $checkUsername = User::where('username', $request->username);

            // check username
            if ($checkUsername->count() > 0) {
                if ($checkUsername->first()->is_active == true) {
                    // check authentication
                    if (Auth::attempt(['username' => $request->username, 'password' => $request->password])) {
                        $user = Auth::user();

                        if ($user->roles[0]->name == 'Siswa') {
                            // Get active study year
                            $studentClass = StudentClass::where('study_year_id', getStudyYear()->id)->where('student_id', $user->userable->id)->first();
                            if (! $studentClass) {
                                Auth::logout();
                                return response()->json([
                                    'message' => 'Anda belum memiliki kelas, harap hubungi admin'
                                ], 500);
                            }
                        }

                        $user->last_login = date('Y-m-d H:i:s');
                        $user->is_online = true;
                        $user->save();

                        // Clear the rate limiter on successful login
                        RateLimiter::clear($key);

                        return response()->json([
                            'message' => 'Success! Login success'
                        ]);
                    } else {
                        // Increment failed attempts
                        RateLimiter::hit($key, 900); // 900 seconds = 15 minutes decay
                        $attemptsLeft = 5 - RateLimiter::attempts($key);

                        if ($attemptsLeft <= 0) {
                            return response()->json([
                                'message' => 'Too many login attempts. Please reset your password.',
                                'redirect' => route('auth.forgot-password'),
                                'lockout' => true
                            ], 429);
                        }

                        return response()->json([
                            'message' => 'invalid authentication',
                            'errors' => [
                                'password' => ['Wrong password']
                            ]
                        ], 422);
                    }
                } else {
                    return response()->json([
                        'message' => 'Opps! Akun anda telah dinon-aktifkan',
                    ], 500);
                }
            } else {
                // Increment failed attempts for invalid username too
                RateLimiter::hit($key, 900);
                $attemptsLeft = 5 - RateLimiter::attempts($key);

                if ($attemptsLeft <= 0) {
                    return response()->json([
                        'message' => 'Too many login attempts. Please reset your password.',
                        'redirect' => route('auth.forgot-password'),
                        'lockout' => true
                    ], 429);
                }

                return response()->json([
                    'message' => 'Invalid authentication',
                    'errors' => [
                        'username' => ['Username has not registered']
                    ]
                ], 422);
            }
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getTrace()
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        if (Auth::user()) {
            Auth::user()->is_online = false;
            Auth::user()->save();
        }
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('auth');
    }

    protected function throttleKey(Request $request)
    {
        return Str::lower($request->input('username')).'|'.$request->ip();
    }

}
