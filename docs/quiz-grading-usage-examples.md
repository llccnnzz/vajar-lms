# Quiz Grading System - Contoh Penggunaan

## 1. Penggunaan Dasar

### Menilai Satu Attempt Quiz
```php
use App\Models\QuizAttempt;
use App\Services\QuizGradingService;

// Cara 1: Menggunakan Service langsung
$gradingService = new QuizGradingService();
$attempt = QuizAttempt::find(123);
$gradedAttempt = $gradingService->gradeQuizAttempt($attempt);

// Cara 2: Menggunakan method di model
$attempt = QuizAttempt::find(123);
$gradedAttempt = $attempt->recalculateScore();

echo "Nilai: {$gradedAttempt->score}/{$gradedAttempt->total_points}";
echo "Persentase: {$gradedAttempt->percentage}%";
```

### Menandai Attempt sebagai Selesai dan Menilai
```php
$attempt = QuizAttempt::find(123);

// Mark as completed dan otomatis calculate score
$gradedAttempt = $attempt->markAsCompleted();

echo "Quiz selesai dengan nilai: {$gradedAttempt->percentage}%";
```

## 2. Menilai Quiz Tertentu

### Menggunakan Service
```php
use App\Models\Quiz;
use App\Services\QuizGradingService;

$quiz = Quiz::find(456);
$gradingService = new QuizGradingService();
$updatedCount = $gradingService->gradeQuiz($quiz);

echo "Updated {$updatedCount} attempts for quiz: {$quiz->title}";
```

### Menggunakan Method di Model
```php
$quiz = Quiz::find(456);
$updatedCount = $quiz->recalculateAllScores();

echo "Updated {$updatedCount} attempts";
```

## 3. Menilai Semua Quiz

```php
use App\Services\QuizGradingService;

$gradingService = new QuizGradingService();
$updatedCount = $gradingService->gradeAllQuizzes();

echo "Updated {$updatedCount} quiz attempts across all quizzes";
```

## 4. Memberikan Poin Essay

```php
use App\Models\QuizAnswer;
use App\Services\QuizGradingService;

$answer = QuizAnswer::find(789);
$gradingService = new QuizGradingService();

// Berikan 8.5 poin dari 10 poin maksimal
$updatedAnswer = $gradingService->assignEssayPoints($answer, 8.5);

echo "Essay points assigned: {$updatedAnswer->points_earned}";
echo "New attempt score: {$updatedAnswer->attempt->score}";
```

## 5. Mendapatkan Statistik Quiz

```php
$quiz = Quiz::find(456);

// Menggunakan method di model
$stats = $quiz->getGradingStats();

echo "Total attempts: {$stats['total_attempts']}";
echo "Average score: {$stats['average_score']}";
echo "Average percentage: {$stats['average_percentage']}%";
echo "Highest score: {$stats['highest_score']}";
echo "Lowest score: {$stats['lowest_score']}";
```

## 6. Integrasi dengan StudentQuizController

### Otomatis Grade saat Save Answer
```php
// Di StudentQuizController::saveAnswer()
// Setelah menyimpan jawaban, otomatis recalculate score
$this->gradingService->gradeQuizAttempt($attempt);
```

### Otomatis Grade saat Save All Answers
```php
// Di StudentQuizController::saveAllAnswers()
// Setelah menyimpan semua jawaban, otomatis recalculate score
$this->gradingService->gradeQuizAttempt($attempt);
```

### Otomatis Grade saat Submit Quiz
```php
// Di StudentQuizController::submit()
// Setelah submit quiz, otomatis calculate final score
$gradedAttempt = $this->gradingService->gradeQuizAttempt($attempt);

return response()->json([
    'message' => 'Quiz berhasil disubmit',
    'score' => $gradedAttempt->score,
    'total_points' => $gradedAttempt->total_points,
    'percentage' => $gradedAttempt->percentage
]);
```

## 7. Menggunakan Command Line

### Grade All Quizzes
```bash
php artisan quiz:grade-all
```

### Grade Specific Quiz
```bash
php artisan quiz:grade-all --quiz-id=456
```

### Grade Specific Attempt
```bash
php artisan quiz:grade-all --attempt-id=123
```

## 8. Integration dengan Controller Existing

### Di StudentQuizController
```php
// Di method submitQuiz
public function submitQuiz(Request $request, $quizId)
{
    // ... existing code ...
    
    // Setelah submit, grade the attempt
    $attempt = QuizAttempt::find($attemptId);
    $gradedAttempt = $attempt->markAsCompleted();
    
    return response()->json([
        'success' => true,
        'score' => $gradedAttempt->score,
        'total_points' => $gradedAttempt->total_points,
        'percentage' => $gradedAttempt->percentage
    ]);
}
```

### Di Teacher Dashboard
```php
// Untuk recalculate semua quiz di course tertentu
public function recalculateCourseQuizzes($courseId)
{
    $course = Course::find($courseId);
    $totalUpdated = 0;
    
    foreach ($course->quizzes as $quiz) {
        $updatedCount = $quiz->recalculateAllScores();
        $totalUpdated += $updatedCount;
    }
    
    return response()->json([
        'message' => "Updated {$totalUpdated} quiz attempts"
    ]);
}
```

## 9. Background Job Integration

```php
// Job untuk grade quiz secara background
use App\Services\QuizGradingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GradeQuizJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $quizId;

    public function __construct($quizId)
    {
        $this->quizId = $quizId;
    }

    public function handle()
    {
        $quiz = Quiz::find($this->quizId);
        $gradingService = new QuizGradingService();
        $gradingService->gradeQuiz($quiz);
    }
}

// Dispatch job
GradeQuizJob::dispatch($quizId);
```

## 10. Error Handling

```php
try {
    $gradingService = new QuizGradingService();
    $attempt = QuizAttempt::find($attemptId);
    $gradedAttempt = $gradingService->gradeQuizAttempt($attempt);
    
    return response()->json([
        'success' => true,
        'data' => $gradedAttempt
    ]);
} catch (\Exception $e) {
    \Log::error('Quiz grading failed: ' . $e->getMessage());
    
    return response()->json([
        'success' => false,
        'message' => 'Grading failed. Please try again.'
    ], 500);
}
```
