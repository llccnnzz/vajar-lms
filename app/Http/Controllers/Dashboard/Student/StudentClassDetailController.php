<?php

namespace App\Http\Controllers\Dashboard\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\AttendanceRequest;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\Teacher;
use App\Models\TeachingMaterial;
use App\Models\VideoConference;
use App\Models\VideoCourseDetail;
use App\Models\VideoCourseDiscussion;
use App\Models\VideoCourseProgress;
use App\Services\CertificateService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class StudentClassDetailController extends Controller
{
    public function index(Course $course)
    {
        $context = $this->getActiveStudentContext($course);
        $student = $context['student'];
        $studyYear = $context['studyYear'];

        $videoConferenses = VideoConference::where('course_id', $course->id)->orderBy('meeting_number', 'ASC')->get();

        $todaysAttendance = Attendance::where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->where('study_year_id', $studyYear->id)
            ->where('semester', $studyYear->semester)
            ->whereDate('date', Carbon::today())->first();

        $data = [
            'title' => 'Detail Kelas',
            'mods' => 'student_dashboard_class_detail',
            'course' => $course,
            'videoConferences' => $videoConferenses,
            'coursePresenceMeetingsNumber' => $this->getCourseAttendancesList($course),
            'todayAttendance' => $todaysAttendance,
        ];

        return view($this->defaultLayout('dashboard.student.class_detail.index'), $data);
    }

    public function getDataAssignmentKnowledge(Course $course)
    {
        $this->getActiveStudentContext($course);
        // return dd($course->assignment()->whereType('knowledge')->get());
        return DataTables::of($course->assignment()->whereType('knowledge')->get())
            ->addColumn('hashid', function ($data) {
                return hashId($data->id);
            })
            ->addColumn('status', function ($data) {
                return $data->knowledge_assessment->count() > 0 ? 'Sudah Dikerjakan' : 'Belum Dikerjakan';
            })
            ->addColumn('attachment', function ($data) {
                if ($data->knowledge_assessment->count() > 0) {
                    return 'download';
                } else {
                    if (checkDateDiff($data->end_time)) {
                        return 'upload';
                    } else {
                        if ($data->allow_late_collection) {
                            return 'upload';
                        }
                    }
                }
            })
            ->addColumn('urlDownloadAssignment', function ($data) {
                if ($data->knowledge_assessment->count() > 0) {
                    return $data->knowledge_assessment[0]->attachment ? route('students.knowledge-assignment.download-tugas', $data->knowledge_assessment[0]->attachment) : '';
                } else {
                    return '';
                }
            })
            ->addColumn('urlUpload', function ($data) {
                return route('students.knowledge-assignment.upload');
            })
            ->addColumn('time', function ($data) {
                return Carbon::parse($data->start_time)->locale('id')->isoFormat('LLLL') . ' Sampai ' . Carbon::parse($data->end_time)->locale('id')->isoFormat('LLLL');
            })
            ->addColumn('ext', function ($data) {
                if (count($data->knowledge_assessment) > 0) {
                    $exts = explode('.', $data->knowledge_assessment[0]->attachment);
                    return end($exts);
                } else {
                    return false;
                }
            })
            ->addColumn('editAssignment', function ($data) {
                return checkDateDiff($data->end_time) ? true : false;
            })
            ->make();
    }

    public function presence(Course $course, AttendanceRequest $request)
    {
        $context = $this->getActiveStudentContext($course);
        $student = $context['student'];
        $studyYear = $context['studyYear'];

        Attendance::create([
            'type' => 'course',
            'course_id' => $course->id,
            'student_id' => $student->id,
            'study_year_id' => $studyYear->id,
            'semester' => $studyYear->semester,
            'number_of_meetings' => $request->meeting_number,
            'checkin' => Carbon::now(),
            'date' => Carbon::now(),
            'status' => 'present',
        ]);

        return response()->json([
            'message' => 'Berhasil presensi !',
        ]);
    }

    public function getCourseAttendancesList(Course $course)
    {
        $context = $this->getActiveStudentContext($course);
        $student = $context['student'];
        $studyYear = $context['studyYear'];

        // Get presence by current course, user, and study year (followed by semester)
        // Expecting userable as Student model
        $attendances = $student->attendance()
            ->where('course_id', $course->id)
            ->where('study_year_id', $studyYear->id)
            ->where('semester', $studyYear->semester)
            ->get()
            ->pluck('number_of_meetings');
        $courseTotalLimit = $course->number_of_meetings;

        return array_diff(range(1, $courseTotalLimit), $attendances->toArray());
    }

    public function getDataQuiz(Course $course)
    {
        $context = $this->getActiveStudentContext($course);
        $studentId = $context['student']->id;

        return DataTables::of($course->quizzes()->where('is_active', true)->get())
            ->addColumn('hashid', function ($data) {
                return $data->hashid;
            })
            ->addColumn('quiz_type_label', function ($data) {
                return $data->quiz_type == 'semester' ? 'Ujian Semester' : 'Quiz Reguler';
            })
            ->addColumn('duration', function ($data) {
                return $data->time_limit ? $data->time_limit . ' menit' : 'Tidak dibatasi';
            })
            ->addColumn('time', function ($data) {
                $start = $data->start_date ? Carbon::parse($data->start_date)->locale('id')->isoFormat('D MMM Y HH:mm') : '-';
                $end = $data->end_date ? Carbon::parse($data->end_date)->locale('id')->isoFormat('D MMM Y HH:mm') : '-';
                return $start . ' s/d ' . $end;
            })
            ->addColumn('status', function ($data) use ($studentId) {
                $attempt = $data->attempts()->where('student_id', $studentId)->first();
                if ($attempt) {
                    if ($attempt->completed_at) {
                        return '<span class="badge bg-success">Selesai</span>';
                    }
                    return '<span class="badge bg-warning">Sedang Dikerjakan</span>';
                }

                // Check if quiz is available
                $now = Carbon::now();
                $startDate = $data->start_date ? Carbon::parse($data->start_date) : null;
                $endDate = $data->end_date ? Carbon::parse($data->end_date) : null;

                if ($startDate && $now->lt($startDate)) {
                    return '<span class="badge bg-secondary">Belum Dibuka</span>';
                }
                if ($endDate && $now->gt($endDate)) {
                    return '<span class="badge bg-danger">Sudah Ditutup</span>';
                }

                return '<span class="badge bg-primary">Tersedia</span>';
            })
            ->addColumn('action', function ($data) use ($studentId) {
                $attempt = $data->attempts()->where('student_id', $studentId)->first();
                $now = Carbon::now();
                $startDate = $data->start_date ? Carbon::parse($data->start_date) : null;
                $endDate = $data->end_date ? Carbon::parse($data->end_date) : null;

                // Check if quiz is available
                $isAvailable = true;
                if ($startDate && $now->lt($startDate)) {
                    $isAvailable = false;
                }
                if ($endDate && $now->gt($endDate)) {
                    $isAvailable = false;
                }

                if ($attempt && $attempt->submitted_at) {
                    if ($data->show_result) {
                        return '<a href="' . route('student.quiz.result', ['attempt' => $attempt->hashid]) . '" class="btn btn-sm btn-info" data-toggle="ajax"><i class="bx bx-chart"></i> Lihat Hasil</a>';
                    }
                    return '<span class="badge bg-success"><i class="bx bx-check"></i> Selesai</span>';
                }

                if (!$isAvailable) {
                    return '-';
                }

                $attemptCount = $data->attempts()->where('student_id', $studentId)->count();
                if ($attemptCount >= $data->max_attempts) {
                    return '<span class="text-muted">Batas percobaan tercapai</span>';
                }

                return '<a href="' . route('student.quiz.show', ['quiz' => $data->hashid]) . '" class="btn btn-sm btn-primary" data-toggle="ajax"><i class="bx bx-show"></i> Lihat Quiz</a>';
            })
            ->rawColumns(['status', 'action'])
            ->make();
    }



    public function getDataAssignmentSkill(Course $course)
    {
        $this->getActiveStudentContext($course);
        return DataTables::of($course->assignment()->whereType('skill')->get())
            ->addColumn('hashid', function ($data) {
                return hashId($data->id);
            })
            ->addColumn('status', function ($data) {
                return $data->skill_assessment->count() > 0 ? 'Sudah Dikerjakan' : 'Belum Dikerjakan';
            })
            ->addColumn('attachment', function ($data) {
                if ($data->skill_assessment->count() > 0) {
                    return 'download';
                } else {
                    if (checkDateDiff($data->end_time)) {
                        return 'upload';
                    } else {
                        if ($data->allow_late_collection) {
                            return 'upload';
                        }
                    }
                }
            })
            ->addColumn('urlDownloadAssignment', function ($data) {
                if ($data->skill_assessment->count() > 0) {
                    return $data->skill_assessment[0]->attachment ? route('students.skill-assignment.download-tugas', $data->skill_assessment[0]->attachment) : '';
                } else {
                    return '';
                }
            })
            ->addColumn('urlUpload', function ($data) {
                return route('students.skill-assignment.upload');
            })
            ->addColumn('time', function ($data) {
                return Carbon::parse($data->start_time)->locale('id')->isoFormat('LLLL') . ' Sampai ' . Carbon::parse($data->end_time)->locale('id')->isoFormat('LLLL');
            })
            ->addColumn('ext', function ($data) {
                if (count($data->skill_assessment) > 0) {
                    $exts = explode('.', $data->skill_assessment[0]->attachment);
                    return end($exts);
                } else {
                    return false;
                }
            })
            ->addColumn('editAssignment', function ($data) {
                return checkDateDiff($data->end_time) ? true : false;
            })
            ->make();
    }

    public function videoCourseDetail(Course $course, TeachingMaterial $teachingMaterial)
    {
        $context = $this->getActiveStudentContext($course);
        $videoCourseDetails = $teachingMaterial->videoCourseDetails()->orderBy('order_index')->get();
        $studentId = $context['student']->id;

        // Get progress for each video (is_watched)
        $videoProgress = [];
        foreach ($videoCourseDetails as $video) {
            $progress = VideoCourseProgress::where('student_id', $studentId)
                ->where('video_course_detail_id', $video->id)
                ->first();

            $videoProgress[$video->id] = $progress;
        }

        // Get overall progress (percentage based on watched videos count)
        $overallProgress = VideoCourseProgress::getOverallProgress($studentId, $teachingMaterial->id);

        $data = [
            'title' => $teachingMaterial->name,
            'mods' => 'student_video_course_detail',
            'course' => $course,
            'teachingMaterial' => $teachingMaterial,
            'videoCourseDetails' => $videoCourseDetails,
            'videoProgress' => $videoProgress,
            'overallProgress' => $overallProgress,
        ];

        return view($this->defaultLayout('dashboard.student.class_detail.video_course_detail'), $data);
    }

    /**
     * Track video progress (mark as watched on click)
     */
    public function trackVideoProgress(Request $request, Course $course, TeachingMaterial $teachingMaterial, VideoCourseDetail $videoCourseDetail)
    {
        $context = $this->getActiveStudentContext($course);
        $studentId = $context['student']->id;
        $timeWatchedSeconds = $request->input('time_watched_seconds', 0);

        // Get minimal minutes from video detail, default to 3 minutes if not set
        $minimalMinutes = $videoCourseDetail->minimal_minutes ?? 3;
        $minimalSeconds = $minimalMinutes * 60;
        $canMarkAsWatched = $timeWatchedSeconds >= $minimalSeconds;

        // Get or create progress record
        $progress = VideoCourseProgress::where('student_id', $studentId)
            ->where('video_course_detail_id', $videoCourseDetail->id)
            ->first();

        // Mark as watched if requirement met and not already watched
        if ($canMarkAsWatched && (!$progress || !$progress->is_watched)) {
            $progress = VideoCourseProgress::markAsWatched(
                $studentId,
                $videoCourseDetail->id,
                $teachingMaterial->id,
            );
        }

        // Get overall progress
        $overallProgress = VideoCourseProgress::getOverallProgress($studentId, $teachingMaterial->id);

        return response()->json([
            'success' => true,
            'is_watched' => $progress ? $progress->is_watched : false,
            'overall_progress' => $overallProgress,
            'can_unlock_next' => $timeWatchedSeconds >= $minimalSeconds,
            'minimal_seconds' => $minimalSeconds
        ]);
    }

    /**
     * Get video progress
     */
    public function getVideoProgress(Course $course, TeachingMaterial $teachingMaterial, VideoCourseDetail $videoCourseDetail)
    {
        $context = $this->getActiveStudentContext($course);
        $studentId = $context['student']->id;

        $progress = VideoCourseProgress::where('student_id', $studentId)
            ->where('video_course_detail_id', $videoCourseDetail->id)
            ->first();

        $overallProgress = VideoCourseProgress::getOverallProgress($studentId, $teachingMaterial->id);

        return response()->json([
            'success' => true,
            'progress' => $progress,
            'overall_progress' => $overallProgress
        ]);
    }

    /**
     * Get detailed progress for all videos in teaching material
     */
    public function getDetailedProgress(Course $course, TeachingMaterial $teachingMaterial)
    {
        $context = $this->getActiveStudentContext($course);
        $studentId = $context['student']->id;
        $videoCourseDetails = $teachingMaterial->videoCourseDetails()->orderBy('order_index')->get();

        $progressData = [];
        $totalVideos = $videoCourseDetails->count();
        $watchedVideos = 0;

        foreach ($videoCourseDetails as $video) {
            $progress = VideoCourseProgress::where('student_id', $studentId)
                ->where('video_course_detail_id', $video->id)
                ->first();

            $isWatched = $progress ? $progress->is_watched : false;
            if ($isWatched) {
                $watchedVideos++;
            }

            $progressData[] = [
                'video_id' => $video->id,
                'video_hashid' => $video->hashid,
                'title' => $video->title,
                'is_watched' => $isWatched,
                'watched_at' => $progress ? $progress->watched_at : null,
                'created_at' => $progress ? $progress->created_at : null,
                'updated_at' => $progress ? $progress->updated_at : null
            ];
        }

        $overallProgress = $totalVideos > 0 ? round(($watchedVideos / $totalVideos) * 100, 2) : 0;

        return response()->json([
            'success' => true,
            'total_videos' => $totalVideos,
            'watched_videos' => $watchedVideos,
            'unwatched_videos' => $totalVideos - $watchedVideos,
            'overall_progress' => $overallProgress,
            'progress_data' => $progressData
        ]);
    }

    /**
     * Get discussions for a video
     */
    public function getVideoDiscussions(Course $course, TeachingMaterial $teachingMaterial, VideoCourseDetail $videoCourseDetail)
    {
        $this->getActiveStudentContext($course);
        $discussions = VideoCourseDiscussion::getDiscussionsForVideo($videoCourseDetail->id);

        // Add user_role to each discussion and its replies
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
        $this->getActiveStudentContext($course);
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
        
        // Add user_role attribute
        $discussion->user_role = $discussion->getUserRole();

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
        $this->getActiveStudentContext($course);
        // Check if user can edit this discussion
        if (!$discussion->canEdit(Auth::id())) {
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
        
        $discussion->user_role = $discussion->getUserRole();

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
        $this->getActiveStudentContext($course);
        // Check if user can delete this discussion
        $userRole = Auth::user()->userable ?
            (Auth::user()->userable instanceof Teacher ? 'Guru' : 'Siswa') :
            'User';

        if (!$discussion->canDelete(Auth::id(), $userRole)) {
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
     * Check certificate eligibility
     */
    public function checkCertificateEligibility(Course $course, TeachingMaterial $teachingMaterial)
    {
        $context = $this->getActiveStudentContext($course);
        $student = $context['student'];
        $certificateService = new CertificateService();

        $isEligible = $certificateService->checkIfEligible($student, $teachingMaterial);

        return response()->json([
            'success' => true,
            'is_eligible' => $isEligible
        ]);
    }

    /**
     * Download certificate
     */
    public function downloadCertificate(Course $course, TeachingMaterial $teachingMaterial)
    {
        // $this->authorize('read-course');

        $context = $this->getActiveStudentContext($course);
        $student = $context['student'];
        $certificateService = new CertificateService();

        // Check if student is eligible
        if (!$certificateService->checkIfEligible($student, $teachingMaterial)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum menyelesaikan semua video course'
            ], 403);
        }

        // Generate certificate
        $certificateImage = $certificateService->generateCertificate($student, $teachingMaterial);

        // Return as download
        $filename = 'Certificate_' . $student->name . '_' . $teachingMaterial->name . '.pdf';

        return response($certificateImage)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    private function getActiveStudentContext(Course $course): array
    {
        $studyYear = getStudyYear();
        $user = Auth::user();
        $student = $user ? $user->userable : null;

        if (! $student || ! $studyYear) {
            abort(403, 'Tahun ajaran aktif tidak ditemukan');
        }

        $studentClass = $student->classForStudyYear($studyYear->id);

        if (! $studentClass || $course->study_year_id !== $studyYear->id || $course->semester !== $studyYear->semester || $course->class_group_id !== $studentClass->class_group_id) {
            abort(403, 'Anda tidak terdaftar pada kelas ini di tahun ajaran aktif');
        }

        return [
            'student' => $student,
            'studyYear' => $studyYear,
            'studentClass' => $studentClass,
        ];
    }
}
