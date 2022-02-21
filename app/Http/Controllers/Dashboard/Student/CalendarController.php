<?php

namespace App\Http\Controllers\Dashboard\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Assignment;

class CalendarController extends Controller
{
    
    public function index()
    {
        $data = [
            'title' => 'Kalender Tugas',
            'mods' => 'calendar'
        ];

        return view($this->defaultLayout('dashboard.student.calendar.index'), $data);
    }

    public function getEvents()
    {
        $assignment = Assignment::select(['name as title', 'start_time as start', 'end_time as end'])->get();
        $response = [];

        foreach($assignment as $item){
            $row = [];
            $row['title'] = $item->title;
            $row['start'] = date('Y-m-d', strtotime($item->start));
            $row['end'] = date('Y-m-d', strtotime($item->end));
            $response[] = $row;
        }

        return response()->json([
            'message' => 'Success',
            'events' => $response
        ]);
    }

}
