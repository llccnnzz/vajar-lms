<?php

namespace App\Http\Controllers\LessonPlan;

use App\Http\Controllers\Controller;
use App\Models\BasicCompetence;
use App\Models\CoreCompetence;
use App\Models\Course;
use App\Models\LessonPlan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class LessonPlanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Course $course)
    {
        $data = [
            'title' => 'RPP',
            'mods' => 'lesson_plan',
            'action' => route('classroom.lesson-plan.store', $course->id),
            'coreCompetences' => CoreCompetence::all(),
            'basicCompetences' => BasicCompetence::all()
        ];

        return view($this->defaultLayout('classroom.lesson-plan.index'), $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Course $course)
    {

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(LessonPlan $lessonPlan)
    {
        try {
            $lessonPlan->delete();
            return response()->json([
                'message' => 'Berhasil menghapus RPP'
            ]);
        } catch (QueryException $e) {
            if ($e->getCode() == 2300) {
                return response()->json([
                    'message' => 'Gagal menghapus, data ini masih terhubung dengan data lain'
                ], 500);
            } else {
                return response()->json([
                    'message' => 'Gagal menghapus ' . $e->getMessage()
                ], 500);
            }
        }
    }
}
