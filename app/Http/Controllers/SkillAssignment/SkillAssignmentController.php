<?php

namespace App\Http\Controllers\SkillAssignment;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Notification;
use App\Models\SkillAssessment;
use App\Models\StudentClass;
use App\Models\Teacher;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Vinkla\Hashids\Facades\Hashids;

class SkillAssignmentController extends Controller
{

    public function index()
    {
        $studentId = getInfoLogin()->userable_id;
        $activeStudyYear = getStudyYear();

        // Get class group IDs from student classes for the active study year
        $classGroupIds = StudentClass::where('student_id', $studentId)
            ->where('study_year_id', $activeStudyYear->id)
            ->pluck('class_group_id')
            ->toArray();

        $query = Assignment::with(['skill_assessment' => function ($q) use ($studentId) {
            $q->where('student_id', $studentId);
        }])
        ->where('type', 'skill');

        // Filter by class group, active study year, and open course status
        if (!empty($classGroupIds)) {
            $query->whereHas('course', function ($query) use ($classGroupIds, $activeStudyYear) {
                $query->whereIn('class_group_id', $classGroupIds)
                    ->where('study_year_id', $activeStudyYear->id)
                    ->where('status', 'open');
            });
        } else {
            // If student has no classes, return empty collection
            $query->whereRaw('1 = 0');
        }

        $data = [
            'title' => 'Daftar Tugas Keterampilan',
            'mods' => 'skill_assignment',
            'assignments' => $query->orderBy('start_time', 'desc')->get(),
        ];

        return view($this->defaultLayout('dashboard.student.skill_assignment.index'), $data);
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file_type' => 'required',
            'file' => $request->file_type == 'link' ? 'nullable' : 'required|mimes:pdf,doc,docx,xlx,xlsx,jpg,png,jpeg,ppt',
            'link' => $request->file_type == 'file' ? 'nullable' : 'required'
        ]);

        try {
            $attachment = '';

            $assignment = Assignment::find(Hashids::decode($request->hashid)[0]);
            $checkAssessment = SkillAssessment::where(['assignment_id' => $assignment->id, 'student_id' => getInfoLogin()->userable_id]);

            if ($request->file_type == 'file') {
                if ($request->hasFile('file')) {
                    $file = $request->file('file');
                    $filename = 'file_' . rand(0, 9999999) . '_' . rand(0, 9999999) . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('storages/skill-assessments'), $filename);
                    $attachment = $filename;

                    if ($checkAssessment->count() > 0) {
                        $skillAssessment = $checkAssessment->first();
                        if ($skillAssessment->attachment_type == 'file' && file_exists(public_path('storages/skill-assessments/' . $skillAssessment->attachment))) {
                            File::delete(public_path('storages/skill-assessments/' . $skillAssessment->attachment));
                        }
                    }
                }
            } else {
                $attachment = $request->link;
                if ($checkAssessment->count() > 0) {
                    $skillAssessment = $checkAssessment->first();
                    if ($skillAssessment->attachment_type == 'file' && file_exists(public_path('storages/skill-assessments/' . $skillAssessment->attachment))) {
                        File::delete(public_path('storages/skill-assessments/' . $skillAssessment->attachment));
                    }
                }
            }

            if ($checkAssessment->count() > 0) {
                $checkAssessment->update([
                    'attachment_type' => $request->file_type,
                    'attachment' => $attachment,
                    'grade' => $assignment->course->subject->grade,
                ]);
            } else {
                $course = $assignment->course;
                $user = User::where(['userable_type' => Teacher::class, 'userable_id' => $course->teacher_id])->first();
                // return dd($user->id);
                // return dd($assignment->name);
                $assessmentUpload = SkillAssessment::create([
                    'assignment_id' => $assignment->id,
                    'student_id' => getInfoLogin()->userable_id,
                    'attachment_type' => $request->file_type,
                    'attachment' => $attachment,
                    'grade' => $assignment->course->subject->grade,
                ]);

                Notification::create([
                    'user_id' => $user->id,
                    'name' => 'Siswa Upload Tugas',
                    'message' => 'Siswa upload tugas, ' . $assignment->name . ' pada tanggal ' . Carbon::parse($assessmentUpload->created_at)->locale('id')->isoFormat('LLLL'),
                    'sourceable_type' => SkillAssessment::class,
                    'sourceable_id' => $assessmentUpload->id,
                    'path' => route('classroom.skill-assessments', ['course' => $assignment->course->hashid]),
                    'is_read' => false,
                    'created_at' => Carbon::now()
                ]);
            }

            return response()->json([
                'message' => 'Data telah diupload'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getTrace()
            ], 500);
        }
    }

    public function download($filename)
    {
        $filepath = public_path('storages/assignment_attachment/' . $filename);
        return Response::download($filepath);
    }

    public function downloadTugas($filename)
    {
        $filepath = public_path('storages/skill-assessments/' . $filename);
        return Response::download($filepath);
    }
}
