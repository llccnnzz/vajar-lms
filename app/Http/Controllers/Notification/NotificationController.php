<?php

namespace App\Http\Controllers\Notification;

use App\Http\Controllers\Controller;
use App\Models\User;

class NotificationController extends Controller
{
    public function readAll(User $user)
    {
        $user->notification()->update([
            'is_read' => true
        ]);

        return redirect()->back()->with('success', 'Notifikasi berhasil dibaca');
    }
}
