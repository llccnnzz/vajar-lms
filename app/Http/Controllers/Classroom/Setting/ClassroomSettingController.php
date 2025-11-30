<?php

namespace App\Http\Controllers\Classroom\Setting;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Vinkla\Hashids\Facades\Hashids;

class ClassroomSettingController extends Controller
{
    public function index(Course $course)
    {
        $data = [
            'title' => getMenuLabel('pengaturan-kelas'),
            'mods' => 'classroom_setting',
            'action' => route('classroom.settings.update', Hashids::encode($course->id)),
        ];
        return view($this->defaultLayout('classroom.setting.index'), $data);
    }

    public function update(Request $request, Course $course)
    {
        try {
            $totalWeight = $request->core_competence_knowledge_weight +
                          $request->core_competence_skill_weight +
                          $request->presence_weight +
                          $request->quiz_weight +
                          $request->semester_assessment_weight;

            if ($totalWeight != 100) {
                return response()->json([
                    'message' => 'Jumlah bobot pengetahuan, keterampilan, kehadiran, quiz, dan penilaian semester harus tepat 100%',
                ], 500);
            }

            $request->merge(['status' => isset($request->status) ? 'open' : 'close']);
            $course->update($request->only([
                'number_of_meetings',
                'description',
                'status',
                'core_competence_knowledge_weight',
                'core_competence_skill_weight',
                'presence_weight',
                'quiz_weight',
                'semester_assessment_weight'
            ]));

            return response()->json([
                'status' => true,
                'message' => 'Berhasil mengubah setting kelas',
            ], 200);
        } catch (\Exception $e) {
            return \response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
