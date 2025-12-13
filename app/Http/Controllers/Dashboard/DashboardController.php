<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function checkRoute()
    {
        $user = Auth::user();
        if ($user && $user->hasRole('Guru')) {
            return redirect()->route('teachers.dashboard');
        }

        if ($user && $user->hasRole('Siswa')) {
            return redirect()->route('students.dashboard');
        }

        return redirect()->route('admin.dashboard');
    }
}
