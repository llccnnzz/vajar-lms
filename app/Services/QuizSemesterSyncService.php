<?php

namespace App\Services;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\SemesterAssessment;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class QuizSemesterSyncService
{
    /**
     * Sync semester quiz scores to semester assessment automatically
     * This is called after a quiz attempt is completed and graded
     *
     * @param QuizAttempt $attempt
     * @return void
     */
    public function syncQuizToSemesterAssessment(QuizAttempt $attempt)
    {
        $quiz = $attempt->quiz;
        
        // Only sync if quiz is semester type
        if ($quiz->quiz_type !== 'semester') {
            return;
        }

        // Only sync completed attempts
        if ($attempt->status !== 'completed') {
            return;
        }

        try {
            $this->updateSemesterAssessment($quiz, $attempt->student);
        } catch (\Exception $e) {
            Log::error('Failed to sync quiz to semester assessment', [
                'quiz_id' => $quiz->id,
                'attempt_id' => $attempt->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Sync all completed attempts for a specific semester quiz
     * Useful when quiz is marked as semester type after attempts are already completed
     *
     * @param Quiz $quiz
     * @return int Number of students synced
     */
    public function syncQuizForAllStudents(Quiz $quiz)
    {
        // Only sync if quiz is semester type
        if ($quiz->quiz_type !== 'semester') {
            return 0;
        }

        $syncedCount = 0;

        // Get all students who have completed this quiz
        $completedAttempts = $quiz->attempts()
            ->where('status', 'completed')
            ->with('student')
            ->get();

        // Group by student (in case multiple attempts exist)
        $studentIds = $completedAttempts->pluck('student_id')->unique();

        foreach ($studentIds as $studentId) {
            $student = Student::find($studentId);
            if ($student) {
                try {
                    $this->updateSemesterAssessment($quiz, $student);
                    $syncedCount++;
                } catch (\Exception $e) {
                    Log::error('Failed to sync quiz for student', [
                        'quiz_id' => $quiz->id,
                        'student_id' => $studentId,
                        'error' => $e->getMessage()
                    ]);
                }
            }
        }

        return $syncedCount;
    }

    /**
     * Calculate and update semester assessment for a student based on semester quiz
     * Calculates the average score from all semester-type quizzes for this course
     *
     * @param Quiz $quiz
     * @param Student $student
     * @return void
     */
    protected function updateSemesterAssessment(Quiz $quiz, Student $student)
    {
        // Determine semester from quiz dates or current study year
        $studyYear = getStudyYear();
        $semester = $studyYear->semester;

        // Get all semester-type quizzes for this course
        $semesterQuizzes = Quiz::where('course_id', $quiz->course_id)
            ->where('quiz_type', 'semester')
            ->get();

        $totalScore = 0;
        $quizCount = 0;

        // Calculate average from all semester quizzes
        foreach ($semesterQuizzes as $semesterQuiz) {
            // Get the best attempt for this student (highest score)
            $bestAttempt = $semesterQuiz->attempts()
                ->where('student_id', $student->id)
                ->where('status', 'completed')
                ->orderBy('percentage', 'desc')
                ->first();

            if ($bestAttempt && $bestAttempt->percentage !== null) {
                $totalScore += $bestAttempt->percentage;
                $quizCount++;
            }
        }

        // Only update if student has completed at least one semester quiz
        if ($quizCount === 0) {
            return;
        }

        // Calculate average score
        $averageScore = round($totalScore / $quizCount, 2);

        // Update or create semester assessment
        DB::transaction(function () use ($quiz, $student, $averageScore, $studyYear, $semester, $quizCount) {
            SemesterAssessment::updateOrCreate(
                [
                    'course_id' => $quiz->course_id,
                    'student_id' => $student->id,
                    'study_year_id' => $studyYear->id,
                    'semester' => $semester,
                ],
                [
                    'score' => $averageScore,
                ]
            );
        });

        Log::info('Quiz scores averaged and synced to semester assessment', [
            'course_id' => $quiz->course_id,
            'student_id' => $student->id,
            'quiz_count' => $quizCount,
            'average_score' => $averageScore,
        ]);
    }

    /**
     * Get sync status for a quiz
     * Returns information about which students have been synced
     *
     * @param Quiz $quiz
     * @return array
     */
    public function getSyncStatus(Quiz $quiz)
    {
        if ($quiz->quiz_type !== 'semester') {
            return [
                'is_syncable' => false,
                'message' => 'Quiz is not semester type',
            ];
        }

        $completedAttempts = $quiz->attempts()
            ->where('status', 'completed')
            ->with('student')
            ->get();

        $totalStudents = $completedAttempts->pluck('student_id')->unique()->count();
        
        $studyYear = getStudyYear();
        $semester = $studyYear->semester;

        $syncedCount = SemesterAssessment::where('course_id', $quiz->course_id)
            ->where('study_year_id', $studyYear->id)
            ->where('semester', $semester)
            ->whereIn('student_id', $completedAttempts->pluck('student_id'))
            ->count();

        return [
            'is_syncable' => true,
            'quiz_type' => $quiz->quiz_type,
            'total_students' => $totalStudents,
            'synced_count' => $syncedCount,
            'pending_sync' => $totalStudents - $syncedCount,
        ];
    }
}
