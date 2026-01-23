<?php

namespace App\Http\Controllers\Classroom\BroadcastWa;

use App\Http\Controllers\Controller;
use App\Models\BroadcastLog;
use App\Models\Course;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Yajra\DataTables\DataTables;

class BroadcastWaController extends Controller
{
    public function index(Course $course)
    {
        $data = [
            'title' => getMenuLabel('broadcast-wa'),
            'mods' => 'broadcast_wa',
            'logs' => BroadcastLog::orderBy('date', 'DESC')->get(),
            'action' => route('classroom.broadcast_wa.index', $course->hashid),
        ];

        return view($this->defaultLayout('classroom.broadcast-wa.index'), $data);
    }

    public function getData(Course $course, Request $request)
    {
        return DataTables::of($course->broadcastLog())
        ->editColumn('date', function($data) {
            return date('d-m-Y H:i:s', strtotime($data->date));
        })->make();
    }

    public function broadcast(Course $course, Request $request)
    {
        $request->validate([
            'message' => 'required|string|min:1',
        ]);

        $students = $course->classGroup->studentClass()->with(['student'])->get();

        foreach ($students as $student) {
            $this->sendMessage($student->student->phone_number, $request->message);
        }

        BroadcastLog::create([
            'date' => Carbon::now(),
            'course_id' => $course->id,
            'message' => $request->message,
        ]);

        return response()->json([
            'message' => 'Broadcast complete',
        ]);
    }

    private function sendMessage($phoneNumber, $message)
    {
        if (!is_null($phoneNumber)) {
            $numberCheck = Http::withHeaders([
                'Authorization' => getFonnteToken(),
            ])->post('https://api.fonnte.com/validate', [
                'target' => $phoneNumber,
                'countryCode' => '62'
            ])->json();

            if ($numberCheck && $numberCheck['status'] && !empty($numberCheck['registered'])) {
                Http::withHeaders([
                    'Authorization' => getFonnteToken(),
                ])->post('https://api.fonnte.com/send', [
                    'target' => $phoneNumber,
                    'message' => $message,
                    'countryCode' => '62'
                ]);
            }
        }
    }
}
