<?php

namespace App\Console\Commands;

use App\Services\QuizGradingService;
use Illuminate\Console\Command;

class GradeAllQuizzesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'quiz:grade-all
                            {--quiz-id= : Grade specific quiz only}
                            {--attempt-id= : Grade specific attempt only}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recalculate and update scores for quiz attempts';

    protected $gradingService;

    public function __construct(QuizGradingService $gradingService)
    {
        parent::__construct();
        $this->gradingService = $gradingService;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting quiz grading process...');

        try {
            if ($this->option('attempt-id')) {
                return $this->gradeSpecificAttempt();
            }

            if ($this->option('quiz-id')) {
                return $this->gradeSpecificQuiz();
            }

            return $this->gradeAllQuizzes();
        } catch (\Exception $e) {
            $this->error('Error during grading process: ' . $e->getMessage());
            return 1;
        }
    }

    /**
     * Grade a specific quiz attempt
     *
     * @return int
     */
    private function gradeSpecificAttempt()
    {
        $attemptId = $this->option('attempt-id');

        $attempt = \App\Models\QuizAttempt::find($attemptId);
        if (!$attempt) {
            $this->error("Quiz attempt with ID {$attemptId} not found.");
            return 1;
        }

        $this->info("Grading attempt ID: {$attemptId}");

        $updatedAttempt = $this->gradingService->gradeQuizAttempt($attempt);

        $this->info("Attempt graded successfully:");
        $this->line("  - Score: {$updatedAttempt->score}");
        $this->line("  - Total Points: {$updatedAttempt->total_points}");
        $this->line("  - Percentage: {$updatedAttempt->percentage}%");

        return 0;
    }

    /**
     * Grade a specific quiz
     *
     * @return int
     */
    private function gradeSpecificQuiz()
    {
        $quizId = $this->option('quiz-id');

        $quiz = \App\Models\Quiz::find($quizId);
        if (!$quiz) {
            $this->error("Quiz with ID {$quizId} not found.");
            return 1;
        }

        $this->info("Grading quiz: {$quiz->title} (ID: {$quizId})");

        $updatedCount = $this->gradingService->gradeQuiz($quiz);

        $this->info("Quiz graded successfully. {$updatedCount} attempts updated.");

        return 0;
    }

    /**
     * Grade all quizzes
     *
     * @return int
     */
    private function gradeAllQuizzes()
    {
        $this->info("Grading all quiz attempts...");

        $updatedCount = $this->gradingService->gradeAllQuizzes();

        $this->info("All quizzes graded successfully. {$updatedCount} attempts updated.");

        return 0;
    }
}
