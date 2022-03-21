<?php

namespace App\Http\Controllers\Classroom\KnowledgeAssessment;

use App\Http\Controllers\Controller;
use App\Http\Requests\KnowledgeAssessmentRequest;
use App\Models\Assignment;
use App\Models\BasicCompetence;
use App\Models\Course;
use App\Models\Notification;
use App\Models\Student;
use App\Models\StudentClass;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Vinkla\Hashids\Facades\Hashids;

class KnowledgeAssessmentController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Penilaian Pengetahuan',
            'mods' => 'knowledge_assessment'
        ];

        return view($this->defaultLayout('classroom.knowledge-assessment.index'), $data);
    }

    public function getData(Course $course)
    {
        return DataTables::of(Assignment::with(['assignmentDetail' => function ($q) {
            $q->with(['basicCompetence' => function ($q) {
                $q->with(['coreCompetence']);
            }]);
        }])->with('course')->where('type', 'knowledge')->orderByDesc('id'))->addColumn('time', function ($data) {
            return Carbon::parse($data->start_time)->format('d M Y') . ' Pukul ' . Carbon::parse($data->start_time)->format('H:i') . ' Sampai ' . Carbon::parse($data->end_time)->format('d M Y') . ' Pukul ' . Carbon::parse($data->end_time)->format('H:i');
        })->addColumn('sum_assessment', function ($data) {
            return $data->knowledge_assessment->count();
        })->addColumn('student_count', function ($data) use ($course) {
            return Student::whereHas('studentClass', function ($q) use ($course) {
                $q->where('class_group_id', $course->class_group_id);
            })->count();
        })->make();
    }

    public function modalCreate(Course $course)
    {
        if (\Request::ajax()) {
            $data = [
                'title' => 'Penilaian Pengetahuan',
                'action' => route('classroom.knowledge-assessments.store', ['course' => $course->hashid]),
                'basicCompetence' => BasicCompetence::whereHas('coreCompetence', function ($q) {
                    $q->where('key', 'pengetahuan');
                })->get()
            ];

            return view('classroom.knowledge-assessment.partials.modal', $data);
        } else {
            abort(403);
        }
    }

    public function store(KnowledgeAssessmentRequest $request, Course $course)
    {
        try {
            DB::transaction(function () use ($request, $course) {
                $request->merge([
                    'course_id' => $course->id,
                    'is_uploaded' => $request->has('is_uploaded') ? $request->is_uploaded : 0,
                    'type' => 'knowledge',
                    'number_of_meeting' => 0,
                    'day_assessment' => 0,
                    'allow_late_collection' => $request->has('allow_late_collection') ? $request->allow_late_collection : 0
                ]);

                $assignment = Assignment::create($request->only('course_id', 'name', 'type', 'number_of_meeting', 'scheme', 'day_assessment', 'description', 'start_time', 'end_time', 'is_uploaded', 'allow_late_collection'));

                $studentClass = StudentClass::with('student')->where(['class_group_id' => $course->class_group_id, 'study_year_id' => getStudyYear()->id])->get();

                foreach ($studentClass as $key => $value) {
                    $user = User::where(['userable_type' => Student::class, 'userable_id' => $value->student_id])->first();
                    Notification::create([
                        'user_id' => $user->id,
                        'name' => $request->name,
                        'message' => $assignment->name . ' pada tanggal ' . Carbon::parse($assignment->start_time)->locale('id')->isoFormat('LLLL'),
                        'sourceable_type' => SkillAssessment::class,
                        'sourceable_id' => $assignment->id,
                        'path' => route('students.skill-assignment'),
                        'is_read' => false,
                        'created_at' => Carbon::now()
                    ]);
                }

                if ($request->has('basic_competence')) {
                    $assignmentDetail = new Collection();
                    foreach ($request->basic_competence as $key => $value) {
                        $assignmentDetail->push([
                            'assignment_id' => $assignment->id,
                            'basic_competence_id' => Hashids::decode($request->basic_competence[$key])[0],
                            'created_at' => Carbon::now()
                        ]);
                    }

                    AssignmentDetail::insert($assignmentDetail->toArray());
                }

                if ($request->has('attachment_type')) {
                    $attachmentCollection = new Collection();
                    foreach ($request->attachment_type as $key => $value) {
                        $attachment = '';

                        if ($request->attachment_type[$key] == 1) {
                            $file = $request->file('file')[$key];
                            if (!empty($file->getClientOriginalName())) {
                                $attachment = $file->getClientOriginalName();
                                $file->move(public_path('storages/assignment_attachment'), $attachment);
                            }
                        } else {
                            $attachment = $request->link[$key];
                        }

                        if ($attachment != '') {
                            $attachmentCollection->push([
                                'assignment_id' => $assignment->id,
                                'attachment_type' => ($request->attachment_type[$key] == 1 ? 'file' : 'link'),
                                'attachment' => $attachment,
                                'created_at' => Carbon::now()
                            ]);
                        }
                    }

                    AssignmentAttachment::insert($attachmentCollection->toArray());
                }
            });

            return response()->json([
                'message' => 'Data telah ditambahkan'
            ]);
        } catch (Exception $e) {
            return response()->message([
                'message' => $e->getMessage(),
                'trace' => $e->getTrace()
            ], 500);
        }
    }
}
