# Quiz Grading System - Implementasi

## Overview
Sistem penilaian quiz terpusat telah diimplementasikan di `StudentQuizController` untuk memberikan penilaian otomatis saat siswa mengerjakan quiz.

## Implementasi yang Telah Dibuat

### 1. QuizGradingService
- **Lokasi**: `app/Services/QuizGradingService.php`
- **Fungsi**: Service utama untuk penilaian quiz dengan aturan:
  - **Multiple Choice**: Benar = full point, Salah = 0
  - **Multiple Select**: Partial credit dengan rumus (jawaban benar / total jawaban benar) × poin
  - **Essay**: Poin manual dari input user

### 2. StudentQuizController Integration
- **Lokasi**: `app/Http/Controllers/Dashboard/Student/StudentQuizController.php`
- **Constructor**: Inject `QuizGradingService` via dependency injection
- **Methods yang diupdate**:
  - `saveAnswer()` - Otomatis grade setelah save jawaban
  - `saveAllAnswers()` - Otomatis grade setelah save semua jawaban
  - `submit()` - Otomatis grade saat submit quiz

### 3. Model Helper Methods
- **QuizAttempt**: `recalculateScore()`, `markAsCompleted()`
- **Quiz**: `recalculateAllScores()`, `getGradingStats()`

### 4. Command Line Interface
- **Lokasi**: `app/Console/Commands/GradeAllQuizzesCommand.php`
- **Command**: `php artisan quiz:grade-all`
- **Options**: `--quiz-id`, `--attempt-id`

## Cara Kerja Sistem

### 1. Saat Siswa Menjawab Soal (saveAnswer)
```php
// StudentQuizController::saveAnswer()
// 1. Simpan jawaban ke database
$answer->update([...]);

// 2. Otomatis recalculate score menggunakan centralized grading
$this->gradingService->gradeQuizAttempt($attempt);
```

### 2. Saat Siswa Save Semua Jawaban (saveAllAnswers)
```php
// StudentQuizController::saveAllAnswers()
// 1. Simpan semua jawaban
foreach ($answers as $key => $value) {
    // ... save logic
}

// 2. Otomatis recalculate semua score
$this->gradingService->gradeQuizAttempt($attempt);
```

### 3. Saat Siswa Submit Quiz (submit)
```php
// StudentQuizController::submit()
// 1. Simpan semua jawaban
foreach ($request->answers as $questionId => $answer) {
    $quizAnswer = $attempt->answers()->create($answerData);
}

// 2. Update status completed
$attempt->update(['status' => 'completed']);

// 3. Calculate final score
$gradedAttempt = $this->gradingService->gradeQuizAttempt($attempt);

// 4. Return score information
return response()->json([
    'score' => $gradedAttempt->score,
    'total_points' => $gradedAttempt->total_points,
    'percentage' => $gradedAttempt->percentage
]);
```

## Database Updates

Sistem akan otomatis mengupdate:

### quiz_attempts table:
- `score`: Total poin yang diperoleh
- `total_points`: Total poin maksimal
- `percentage`: Persentase nilai

### quiz_answers table:
- `points_earned`: Poin yang diperoleh untuk jawaban tersebut
- `is_correct`: Status benar/salah

## Aturan Penilaian

### 1. Multiple Choice & True/False
```php
// Jika jawaban benar = full points
// Jika jawaban salah = 0 points
if ($selectedOption && $selectedOption->is_correct) {
    return $question->points;
}
return 0;
```

### 2. Multiple Select
```php
// Rumus: (jawaban benar yang dipilih / total jawaban benar) × poin soal
$correctSelections = count(array_intersect($selectedIds, $correctOptionIds));
$totalCorrectOptions = count($correctOptionIds);
$ratio = $correctSelections / $totalCorrectOptions;
return round($ratio * $question->points, 2);
```

### 3. Essay
```php
// Poin manual dari input user
return $answer->points_earned ?? 0;
```

## Keuntungan Implementasi

### 1. **Otomatis Grade**
- Setiap kali siswa menjawab soal, score otomatis terupdate
- Tidak perlu manual recalculate

### 2. **Konsistensi**
- Semua penilaian menggunakan aturan yang sama
- Tidak ada perbedaan logika penilaian

### 3. **Real-time Feedback**
- Siswa bisa melihat score saat mengerjakan quiz
- Teacher bisa monitor progress real-time

### 4. **Centralized Logic**
- Semua logika penilaian di satu tempat
- Mudah untuk maintenance dan update

## Penggunaan

### 1. **Otomatis (Recommended)**
Sistem akan otomatis grade saat:
- Siswa menjawab soal (`saveAnswer`)
- Siswa save semua jawaban (`saveAllAnswers`)
- Siswa submit quiz (`submit`)

### 2. **Manual Grade**
```php
// Grade attempt tertentu
$attempt = QuizAttempt::find(123);
$gradedAttempt = $attempt->recalculateScore();

// Grade quiz tertentu
$quiz = Quiz::find(456);
$updatedCount = $quiz->recalculateAllScores();

// Grade semua quiz
$gradingService = new QuizGradingService();
$updatedCount = $gradingService->gradeAllQuizzes();
```

### 3. **Command Line**
```bash
# Grade semua quiz
php artisan quiz:grade-all

# Grade quiz tertentu
php artisan quiz:grade-all --quiz-id=456

# Grade attempt tertentu
php artisan quiz:grade-all --attempt-id=123
```

## Error Handling

- Menggunakan database transaction untuk konsistensi
- Jika terjadi error, semua perubahan di-rollback
- Error handling di level service dan controller

## Performance

- Efficient database queries dengan proper relationships
- Batch processing untuk multiple attempts
- Optimized untuk real-time grading

## Security

- Authorization checks di setiap method
- Input validation untuk essay points
- Secure ID handling dengan Hashids
