<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Student;
use App\Models\StudyYear;
use App\Models\Assignment;
use App\Models\KnowledgeAssessment;
use App\Models\SkillAssessment;
use App\Models\QuizAssessment;
use App\Models\SemesterAssessment;
use App\Models\Attendance;

class SemesterAssessmentCalculationService
{
    /**
     * Calculate final semester assessment score from 5 sources with weighted average
     *
     * @param Course $course
     * @param Student $student
     * @param StudyYear $studyYear
     * @param int $semester
     * @return array
     */
    public function calculateFinalScore(Course $course, Student $student, StudyYear $studyYear, int $semester): array
    {
        // Calculate each component score
        $knowledgeScore = $this->calculateKnowledgeScore($course, $student);
        $skillScore = $this->calculateSkillScore($course, $student);
        $quizScore = $this->calculateQuizScore($course, $student, $studyYear, $semester);
        $attendanceScore = $this->calculateAttendanceScore($course, $student, $studyYear, $semester);
        $semesterScore = $this->calculateSemesterScore($course, $student, $studyYear, $semester);

        // Get weights from course
        $knowledgeWeight = $course->core_competence_knowledge_weight ?? 0;
        $skillWeight = $course->core_competence_skill_weight ?? 0;
        $quizWeight = $course->quiz_weight ?? 0;
        $attendanceWeight = $course->presence_weight ?? 0;
        $semesterWeight = $course->semester_assessment_weight ?? 0;

        // Calculate total weight
        $totalWeight = $knowledgeWeight + $skillWeight + $quizWeight + $attendanceWeight + $semesterWeight;

        // Calculate final score using weighted average
        $finalScore = 0;
        if ($totalWeight > 0) {
            $finalScore = (
                ($knowledgeScore * $knowledgeWeight) +
                ($skillScore * $skillWeight) +
                ($quizScore * $quizWeight) +
                ($attendanceScore * $attendanceWeight) +
                ($semesterScore * $semesterWeight)
            ) / $totalWeight;
        }

        return [
            'knowledge_score' => round($knowledgeScore, 2),
            'skill_score' => round($skillScore, 2),
            'quiz_score' => round($quizScore, 2),
            'attendance_score' => round($attendanceScore, 2),
            'semester_score' => round($semesterScore, 2),
            'final_score' => round($finalScore, 2),
            'breakdown' => [
                'knowledge_weight' => $knowledgeWeight,
                'skill_weight' => $skillWeight,
                'quiz_weight' => $quizWeight,
                'attendance_weight' => $attendanceWeight,
                'semester_weight' => $semesterWeight,
                'total_weight' => $totalWeight,
            ]
        ];
    }

    /**
     * Calculate knowledge assessment score (average of all knowledge assignments)
     *
     * @param Course $course
     * @param Student $student
     * @return float
     */
    protected function calculateKnowledgeScore(Course $course, Student $student): float
    {
        // Get all knowledge assignments for this course
        $assignments = Assignment::where('course_id', $course->id)
            ->where('type', 'knowledge')
            ->get();

        if ($assignments->isEmpty()) {
            return 0;
        }

        // Get all knowledge assessments for these assignments and this student
        $scores = KnowledgeAssessment::whereIn('assignment_id', $assignments->pluck('id'))
            ->where('student_id', $student->id)
            ->whereNotNull('score')
            ->pluck('score')
            ->filter()
            ->values();

        if ($scores->isEmpty()) {
            return 0;
        }

        return $scores->average();
    }

    /**
     * Calculate skill assessment score (average of all skill assignments)
     *
     * @param Course $course
     * @param Student $student
     * @return float
     */
    protected function calculateSkillScore(Course $course, Student $student): float
    {
        // Get all skill assignments for this course
        $assignments = Assignment::where('course_id', $course->id)
            ->where('type', 'skill')
            ->get();

        if ($assignments->isEmpty()) {
            return 0;
        }

        // Get all skill assessments for these assignments and this student
        $scores = SkillAssessment::whereIn('assignment_id', $assignments->pluck('id'))
            ->where('student_id', $student->id)
            ->whereNotNull('score')
            ->pluck('score')
            ->filter()
            ->values();

        if ($scores->isEmpty()) {
            return 0;
        }

        return $scores->average();
    }

    /**
     * Calculate quiz assessment score
     *
     * @param Course $course
     * @param Student $student
     * @param StudyYear $studyYear
     * @param int $semester
     * @return float
     */
    protected function calculateQuizScore(Course $course, Student $student, StudyYear $studyYear, int $semester): float
    {
        $quizAssessment = QuizAssessment::where('course_id', $course->id)
            ->where('student_id', $student->id)
            ->where('study_year_id', $studyYear->id)
            ->where('semester', $semester)
            ->first();

        return $quizAssessment ? (float) $quizAssessment->score : 0;
    }

    /**
     * Calculate attendance score as percentage
     *
     * @param Course $course
     * @param Student $student
     * @param StudyYear $studyYear
     * @param int $semester
     * @return float
     */
    protected function calculateAttendanceScore(Course $course, Student $student, StudyYear $studyYear, int $semester): float
    {
        if ($course->number_of_meetings <= 0) {
            return 0;
        }

        // Count attendances with status='present' and type='course'
        $presentCount = Attendance::where('course_id', $course->id)
            ->where('student_id', $student->id)
            ->where('study_year_id', $studyYear->id)
            ->where('semester', $semester)
            ->where('type', 'course')
            ->where('status', 'present')
            ->count();

        // Calculate percentage
        return ($presentCount / $course->number_of_meetings) * 100;
    }

    /**
     * Calculate semester assessment score (manual entry)
     *
     * @param Course $course
     * @param Student $student
     * @param StudyYear $studyYear
     * @param int $semester
     * @return float
     */
    protected function calculateSemesterScore(Course $course, Student $student, StudyYear $studyYear, int $semester): float
    {
        $semesterAssessment = SemesterAssessment::where('course_id', $course->id)
            ->where('student_id', $student->id)
            ->where('study_year_id', $studyYear->id)
            ->where('semester', $semester)
            ->first();

        return $semesterAssessment ? (float) $semesterAssessment->score : 0;
    }
}

