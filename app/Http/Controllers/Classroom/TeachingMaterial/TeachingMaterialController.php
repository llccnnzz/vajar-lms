<?php

namespace App\Http\Controllers\Classroom\TeachingMaterial;

use App\Http\Controllers\Controller;
use App\Http\Requests\TeachingMaterialRequest;
use App\Http\Requests\TeachingMaterialUpdateRequest;
use App\Models\BasicCompetence;
use App\Models\CoreCompetence;
use App\Models\Course;
use App\Models\Notification;
use App\Models\Student;
use App\Models\StudentClass;
use App\Models\TeachingMaterial;
use App\Models\User;
use App\Models\VideoCourseDetail;
use App\Models\VideoCourseDiscussion;
use App\Services\CertificateService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\QueryException;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Auth;
use Vinkla\Hashids\Facades\Hashids;

class TeachingMaterialController extends Controller
{

    const FILE_PATH = 'storages/teaching-materials';
    const ATTACHMENT_FILE_TYPE = [
        'file' => ['file', 'image', 'video', 'audio'],
        'link' => ['youtube', 'article'],
        'video_course' => ['video_course']
    ];

    public function index(Course $course)
    {
        $data = [
            'title' => getMenuLabel('materi-bahan-ajar'),
            'mods' => 'teaching_material',
            'action' => route('classroom.teaching-materials.store', $course->id),
            'coreCompetences' => CoreCompetence::all(),
            'basicCompetences' => $course->basicComptence,
        ];

        return view($this->defaultLayout('classroom.teaching_material.index'), $data);
    }

    public function uploadTemp(Request $request, Course $course)
    {
        try {
            if (! $request->hasFile('file')) {
                return response()->json(['message' => 'No file uploaded'], 400);
            }

            $file = $request->file('file');
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();
            $fileName = $originalName.'.'.$extension;
            $filePath = public_path(self::FILE_PATH.'/'.$fileName);

            // Check if file exists, add random suffix if duplicate
            while (file_exists($filePath)) {
                $randomSuffix = '_'.Str::random(6);
                $fileName = $originalName.$randomSuffix.'.'.$extension;
                $filePath = public_path(self::FILE_PATH.'/'.$fileName);
            }

            $file->move(public_path(self::FILE_PATH), $fileName);

            return response()->json([
                'status' => 'success',
                'file_path' => $fileName,
                'message' => 'File berhasil diupload'
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Upload gagal: '.$e->getMessage()], 500);
        }
    }

    public function deleteTemp(Request $request, Course $course)
    {
        try {
            $filePath = $request->file_path;
            $fullPath = public_path(self::FILE_PATH.'/'.$filePath);

            if (file_exists($fullPath)) {
                unlink($fullPath);
                return response()->json([
                    'status' => 'success',
                    'message' => 'File berhasil dihapus'
                ]);
            }

            return response()->json(['message' => 'File tidak ditemukan'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menghapus file'], 500);
        }
    }

    public function store(TeachingMaterialRequest $request)
    {

        $request->merge([
            'is_share' => ($request->has('is_share') && $request->is_share === 'on'),
            'course_id' => getClassroomInfo()->id,
        ]);

        # Upload attachment media (skip for video_course type)
        if ($request->type !== 'video_course') {
            if ($request->hasFile('attachment_item')) {
                $fileName = $this->uploadTeachingMaterial($request);
                $request->merge(['attachment' => $fileName]);
            } elseif (! empty($request->attachment_item)) {
                // File already uploaded, use as is
                $request->merge(['attachment' => $request->attachment_item]);
            } else {
                $request->merge(['attachment' => $request->attachment_item]);
            }
        } else {
            // For video_course type, set attachment to null or empty
            $request->merge(['attachment' => null]);
        }

        $teachingMaterial = TeachingMaterial::create($request->only([
            'type', 'name', 'core_competence_id', 'basic_competence_id', 'description', 'course_id', 'attachment', 'is_share'
        ]));

        if ($request->is_share == true) {
            $studentClass = StudentClass::with('student')->where(['class_group_id' => getClassroomInfo()->class_group_id, 'study_year_id' => getStudyYear()->id])->get();
            foreach ($studentClass as $key => $value) {
                $user = User::where(['userable_type' => Student::class, 'userable_id' => $value->student_id])->first();
                Notification::create([
                    'user_id' => $user->id,
                    'name' => 'Materi / Bahan Ajar',
                    'message' => Auth::user()->userable->name.' telah menambahkan materi / bahan ajar baru pada kelas '.getClassroomInfo()->classGroup->name,
                    'sourceable_type' => TeachingMaterial::class,
                    'sourceable_id' => $teachingMaterial->id,
                    'path' => route('students.class-detail', hashId(getClassroomInfo()->id)),
                    'is_read' => false,
                    'created_at' => Carbon::now()
                ]);
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil menambahkan materi dan bahan ajar',
            'data' => [
                'teaching_material' => $teachingMaterial,
            ]
        ]);
    }

    public function destroy(Course $course, TeachingMaterial $teachingMaterial)
    {
        try {

            if (in_array($teachingMaterial->type, self::ATTACHMENT_FILE_TYPE['file']) && file_exists(public_path(self::FILE_PATH.'/'.$teachingMaterial->attachment))) {
                unlink(public_path(self::FILE_PATH.'/'.$teachingMaterial->attachment));
            }

            $teachingMaterial->delete();
            Notification::where(['sourceable_id' => $teachingMaterial->id, 'sourceable_type' => TeachingMaterial::class])->delete();

            return response()->json([
                'message' => 'Berhasil menghapus materi / bahan ajar'
            ]);
        } catch (QueryException $e) {
            if ($e->getCode() == 2300) {
                return response()->json([
                    'message' => 'Gagal menghapus, data ini masih terhubung dengan data lain'
                ], 500);
            } else {
                return response()->json([
                    'message' => 'Gagal menghapus '.$e->getMessage()
                ], 500);
            }
        }
    }

    public function show(Course $course, TeachingMaterial $teachingMaterial)
    {
        $data = [
            'teaching_material' => $teachingMaterial,
        ];

        // Add file size if attachment exists
        if ($teachingMaterial->attachment && in_array($teachingMaterial->type, self::ATTACHMENT_FILE_TYPE['file'])) {
            $filePath = public_path(self::FILE_PATH.'/'.$teachingMaterial->attachment);
            if (file_exists($filePath)) {
                $data['file_size'] = filesize($filePath);
            }
        }

        return response()->json([
            'data' => $data
        ]);
    }

    public function update(Course $course, TeachingMaterial $teachingMaterial, TeachingMaterialUpdateRequest $request)
    {
        $request->merge([
            'is_share' => ($request->has('is_share') && $request->is_share === 'on'),
        ]);

        // Handle attachment only if type is not video_course
        if ($request->type !== 'video_course') {
            if ($request->hasFile('attachment_item')) {
                if (file_exists(public_path(self::FILE_PATH.'/'.$teachingMaterial->attachment))) {
                    unlink(public_path(self::FILE_PATH.'/'.$teachingMaterial->attachment));
                }
                $name = $this->uploadTeachingMaterial($request);
                $request->merge(['attachment' => $name]);
            } else {
                if ($request->has('attachment_item') && $request->attachment_item) {
                    if (in_array($teachingMaterial->type, self::ATTACHMENT_FILE_TYPE['link'])) {
                        $request->merge(['attachment' => $request->attachment_item]);
                    } else {
                        if (file_exists(public_path(self::FILE_PATH.'/'.$teachingMaterial->attachment))) {
                            unlink(public_path(self::FILE_PATH.'/'.$teachingMaterial->attachment));
                        }
                        $request->merge([
                            'attachment' => $request->attachment_item
                        ]);
                    }
                } else {
                    $request->offsetUnset('attachment');
                }
            }
        } else {
            // For video_course type, keep attachment as null
            $request->merge(['attachment' => null]);
        }

        $teachingMaterial->update($request->only([
            'name', 'type', 'core_competence_id', 'basic_competence_id', 'attachment', 'description', 'is_share'
        ]));

        if ($request->is_share == true) {
            $studentClass = StudentClass::with('student')->where(['class_group_id' => getClassroomInfo()->class_group_id, 'study_year_id' => getStudyYear()->id])->get();
            foreach ($studentClass as $key => $value) {
                $user = User::where(['userable_type' => Student::class, 'userable_id' => $value->student_id])->first();
                Notification::create([
                    'user_id' => $user->id,
                    'name' => 'Materi / Bahan Ajar',
                    'message' => Auth::user()->userable->name.' telah merubah materi / bahan ajar pada kelas '.getClassroomInfo()->classGroup->name,
                    'sourceable_type' => TeachingMaterial::class,
                    'sourceable_id' => $teachingMaterial->id,
                    'path' => route('students.class-detail', hashId(getClassroomInfo()->id)),
                    'is_read' => false,
                    'created_at' => Carbon::now()
                ]);
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mengupdate materi / bahan ajar'
        ]);
    }

    public function getData(Course $course, Request $request)
    {
        return DataTables::of($course->teachingMaterial()->with(['coreCompetence', 'basicCompetence', 'course']))
            ->addColumn('core_competence_name', function ($data) {
                return $data->coreCompetence->name;
            })
            ->addColumn('basic_competence_name', function ($data) {
                return $data->basicCompetence->name;
            })->make();
    }

    private function uploadTeachingMaterial(Request $request)
    {
        $file = $request->file('attachment_item');
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        $fileName = $originalName.'.'.$extension;
        $filePath = public_path(self::FILE_PATH.'/'.$fileName);

        // Check if file exists, add random suffix if duplicate
        while (file_exists($filePath)) {
            $randomSuffix = '_'.Str::random(6);
            $fileName = $originalName.$randomSuffix.'.'.$extension;
            $filePath = public_path(self::FILE_PATH.'/'.$fileName);
        }

        $file->move(public_path(self::FILE_PATH), $fileName);
        return $fileName;
    }

    public function videoCourseDetail(Course $course, TeachingMaterial $teachingMaterial)
    {
        $data = [
            'title' => 'Detail Video Course',
            'mods' => 'video_course_detail',
            'teachingMaterial' => $teachingMaterial,
            'videoCourseDetails' => $teachingMaterial->videoCourseDetails()->orderBy('order_index')->get()
        ];

        return view($this->defaultLayout('classroom.teaching_material.video_course_detail'), $data);
    }

    public function storeVideoCourseDetail(Request $request, Course $course, TeachingMaterial $teachingMaterial)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'embedded_video' => 'required|string',
            'description' => 'nullable|string',
            'order_index' => 'nullable|integer|min:1',
            'minimal_minutes' => 'nullable|integer|min:1|max:999'
        ]);

        if (! $request->order_index) {
            $request->merge(['order_index' => $teachingMaterial->videoCourseDetails()->max('order_index') + 1]);
        }

        $videoCourseDetail = VideoCourseDetail::create([
            'teaching_material_id' => $teachingMaterial->id,
            'title' => $request->title,
            'embedded_video' => $request->embedded_video,
            'description' => $request->description,
            'order_index' => $request->order_index,
            'minimal_minutes' => $request->minimal_minutes
        ]);

        $videoCourseDetails = $teachingMaterial->videoCourseDetails()->where('order_index', '>=', $request->order_index)->where('id', '!=', $videoCourseDetail->id)->get();

        foreach ($videoCourseDetails as $key => $value) {
            $value->update(['order_index' => $value->order_index + 1]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Video course detail berhasil ditambahkan'
        ]);
    }

    public function updateVideoCourseDetail(Request $request, Course $course, TeachingMaterial $teachingMaterial, VideoCourseDetail $videoCourseDetail)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'embedded_video' => 'required|string',
            'description' => 'nullable|string',
            'order_index' => 'nullable|integer|min:1',
            'minimal_minutes' => 'nullable|integer|min:1|max:999'
        ]);

        if (! $request->order_index) {
            $request->merge(['order_index' => $teachingMaterial->videoCourseDetails()->max('order_index') + 1]);
        }

        $videoCourseDetail->update([
            'title' => $request->title,
            'embedded_video' => $request->embedded_video,
            'description' => $request->description,
            'order_index' => $request->order_index,
            'minimal_minutes' => $request->minimal_minutes
        ]);

        $videoCourseDetails = $teachingMaterial->videoCourseDetails()->orderBy('order_index')->get();

        foreach ($videoCourseDetails as $key => $value) {
            $value->update(['order_index' => $key + 1]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Video course detail berhasil diperbarui'
        ]);
    }

    public function destroyVideoCourseDetail(Course $course, TeachingMaterial $teachingMaterial, VideoCourseDetail $videoCourseDetail)
    {
        $videoCourseDetail->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Video course detail berhasil dihapus'
        ]);
    }

    /**
     * Get discussions for a video course detail
     */
    public function getVideoDiscussions(Course $course, TeachingMaterial $teachingMaterial, VideoCourseDetail $videoCourseDetail)
    {
        $discussions = VideoCourseDiscussion::getDiscussionsForVideo($videoCourseDetail->id);

        // Add user_role to each discussion and reply
        $discussions->each(function ($discussion) {
            $discussion->user_role = $discussion->getUserRole();
            if ($discussion->replies) {
                $discussion->replies->each(function ($reply) {
                    $reply->user_role = $reply->getUserRole();
                });
            }
        });

        return response()->json([
            'success' => true,
            'discussions' => $discussions
        ]);
    }

    /**
     * Store a new discussion
     */
    public function storeDiscussion(Request $request, Course $course, TeachingMaterial $teachingMaterial, VideoCourseDetail $videoCourseDetail)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
            'parent_id' => 'nullable|string'
        ]);

        // Convert hashid to regular ID if parent_id is provided
        $parentId = null;
        if ($request->parent_id) {
            $parentDiscussion = VideoCourseDiscussion::where('id', hashId($request->parent_id, 'decode')[0])->first();
            if ($parentDiscussion) {
                $parentId = $parentDiscussion->id;
            }
        }

        $discussion = VideoCourseDiscussion::create([
            'video_course_detail_id' => $videoCourseDetail->id,
            'user_id' => Auth::id(),
            'parent_id' => $parentId,
            'content' => $request->input('content')
        ]);

        $discussion->load(['user.userable', 'replies.user.userable']);

        return response()->json([
            'success' => true,
            'discussion' => $discussion,
            'message' => 'Diskusi berhasil ditambahkan'
        ]);
    }

    /**
     * Update a discussion
     */
    public function updateDiscussion(Request $request, Course $course, TeachingMaterial $teachingMaterial, VideoCourseDetail $videoCourseDetail, VideoCourseDiscussion $discussion)
    {
        // Check if user can edit this discussion
        if (! $discussion->canEdit(Auth::id())) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki izin untuk mengedit diskusi ini'
            ], 403);
        }

        $request->validate([
            'content' => 'required|string|max:1000'
        ]);

        $discussion->update([
            'content' => $request->input('content'),
            'is_edited' => true,
            'edited_at' => now()
        ]);

        $discussion->load(['user.userable', 'replies.user.userable']);

        return response()->json([
            'success' => true,
            'discussion' => $discussion,
            'message' => 'Diskusi berhasil diperbarui'
        ]);
    }

    /**
     * Delete a discussion
     */
    public function deleteDiscussion(Course $course, TeachingMaterial $teachingMaterial, VideoCourseDetail $videoCourseDetail, VideoCourseDiscussion $discussion)
    {
        // Check if user can delete this discussion
        $userRole = Auth::user()->userable ?
            (Auth::user()->userable instanceof \App\Models\Teacher ? 'Guru' : 'Siswa') :
            'User';

        if (! $discussion->canDelete(Auth::id(), $userRole)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki izin untuk menghapus diskusi ini'
            ], 403);
        }

        $discussion->delete();

        return response()->json([
            'success' => true,
            'message' => 'Diskusi berhasil dihapus'
        ]);
    }

    /**
     * Get student progress summary for teaching material
     */
    public function getStudentProgressSummary(Course $course, TeachingMaterial $teachingMaterial)
    {
        // Get all students in this course
        $students = $course->classGroup->studentClass()
            ->with(['student.user'])
            ->where('study_year_id', getStudyYear()->id)
            ->get();

        $videoCourseDetails = $teachingMaterial->videoCourseDetails()->orderBy('order_index')->get();
        $totalVideos = $videoCourseDetails->count();

        $progressData = [];
        $totalStudents = $students->count();
        $completedStudents = 0;
        $inProgressStudents = 0;
        $notStartedStudents = 0;

        foreach ($students as $studentClass) {
            $student = $studentClass->student;
            $studentId = $student->id;

            // Get progress for this student
            $watchedVideos = \App\Models\VideoCourseProgress::where('student_id', $studentId)
                ->where('teaching_material_id', $teachingMaterial->id)
                ->where('is_watched', true)
                ->count();

            $progressPercentage = $totalVideos > 0 ? round(($watchedVideos / $totalVideos) * 100, 2) : 0;

            // Get last activity
            $lastActivity = \App\Models\VideoCourseProgress::where('student_id', $studentId)
                ->where('teaching_material_id', $teachingMaterial->id)
                ->orderBy('updated_at', 'desc')
                ->first();

            // Determine status
            $status = 'not-started';
            if ($progressPercentage == 100) {
                $status = 'completed';
                $completedStudents++;
            } elseif ($progressPercentage > 0) {
                $status = 'in-progress';
                $inProgressStudents++;
            } else {
                $notStartedStudents++;
            }

            $progressData[] = [
                'student_id' => $student->id,
                'student_hashid' => $student->hashid,
                'student_name' => $student->name,
                'watched_videos' => $watchedVideos,
                'total_videos' => $totalVideos,
                'progress_percentage' => $progressPercentage,
                'status' => $status,
                'last_activity' => $lastActivity ? $lastActivity->updated_at : null,
                'last_activity_formatted' => $lastActivity ? $lastActivity->updated_at->format('d/m/Y H:i') : 'Belum ada aktivitas'
            ];
        }

        return response()->json([
            'success' => true,
            'total_students' => $totalStudents,
            'completed_students' => $completedStudents,
            'in_progress_students' => $inProgressStudents,
            'not_started_students' => $notStartedStudents,
            'progress_data' => $progressData
        ]);
    }

    /**
     * Export student progress to Excel
     */
    public function exportStudentProgressExcel(Course $course, TeachingMaterial $teachingMaterial)
    {
        try {
            $export = new \App\Exports\StudentVideoProgressExport($course, $teachingMaterial);

            $fileName = 'Progress_Video_Course_'.$teachingMaterial->name.'_'.now()->format('Y-m-d_H-i-s').'.xlsx';

            return \Maatwebsite\Excel\Facades\Excel::download($export, $fileName);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengexport data: '.$e->getMessage()
            ], 500);
        }
    }

    public function downloadCertificate(Request $request, Course $course, TeachingMaterial $teachingMaterial, Student $student, CertificateService $certificateService)
    {
        $certificate = $certificateService->generateCertificate($student, $teachingMaterial);

        return response($certificate)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="certificate.pdf"');
    }
}
