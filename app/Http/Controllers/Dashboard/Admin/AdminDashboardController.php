<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Models\Major;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Dashboard',
            'mods' => 'admin_dashboard',
        ];

        return view($this->defaultLayout('dashboard.index'), $data);
    }
    public function studentByGenderChart()
    {

        $studentByGender = Student::selectRaw("
            COUNT(CASE WHEN gender = 'male' THEN 1 ELSE NULL END) as male,
            COUNT(CASE WHEN gender = 'female' THEN 1 ELSE NULL END) as female,
            COUNT(CASE WHEN gender = 'other' THEN 1 ELSE NULL END) as other
        ")->first();

        return response()->json([
            'status' => 'success',
            'data' => $studentByGender,
        ]);
    }
    public function studentByMajorChart()
    {

        $studentByMajor = DB::table('majors as a')->select('a.name', DB::raw('COUNT(c.id) AS total'))
            ->leftJoin('class_groups as b', 'a.id', '=', 'b.major_id')
            ->leftJoin('student_classes as c', 'b.id', '=', 'c.class_group_id')
            ->groupBy('a.name')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $studentByMajor,
        ]);
    }
}
