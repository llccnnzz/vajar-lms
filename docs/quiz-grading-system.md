# Quiz Grading System

## Overview
Sistem penilaian quiz terpusat yang memungkinkan perhitungan ulang nilai quiz secara otomatis berdasarkan aturan penilaian yang telah ditetapkan.

## Aturan Penilaian

### 1. Multiple Choice & True/False
- **Benar**: Mendapat nilai penuh (full points)
- **Salah**: Mendapat 0 poin

### 2. Multiple Select
- **Rumus**: (Jawaban benar yang dipilih / Total jawaban benar) × Poin soal
- **Contoh**: Soal bernilai 10 poin, ada 3 jawaban benar, siswa memilih 2 jawaban benar
- **Nilai**: (2/3) × 10 = 6.67 poin

### 3. Essay
- **Penilaian**: Manual oleh guru
- **Input**: Poin diberikan melalui input manual

## Service: QuizGradingService

### Methods Utama

#### 1. `gradeQuizAttempt(QuizAttempt $attempt)`
Menilai satu attempt quiz tertentu.

```php
$gradingService = new QuizGradingService();
$updatedAttempt = $gradingService->gradeQuizAttempt($attempt);
```

#### 2. `gradeQuiz(Quiz $quiz)`
Menilai semua attempt dari quiz tertentu.

```php
$updatedCount = $gradingService->gradeQuiz($quiz);
```

#### 3. `gradeAllQuizzes()`
Menilai semua quiz attempts dalam sistem.

```php
$updatedCount = $gradingService->gradeAllQuizzes();
```

#### 4. `assignEssayPoints(QuizAnswer $answer, float $points)`
Memberikan poin manual untuk soal essay.

```php
$gradingService->assignEssayPoints($answer, 8.5);
```

#### 5. `getQuizGradingStats(Quiz $quiz)`
Mendapatkan statistik penilaian quiz.

```php
$stats = $gradingService->getQuizGradingStats($quiz);
```

## API Endpoints

### 1. Grade Specific Attempt
```
POST /api/quiz-grading/attempt/{attempt_id}
```

### 2. Grade Specific Quiz
```
POST /api/quiz-grading/quiz/{quiz_id}
```

### 3. Grade All Quizzes
```
POST /api/quiz-grading/all
```

### 4. Assign Essay Points
```
POST /api/quiz-grading/essay-points
Content-Type: application/json

{
    "answer_id": 123,
    "points": 8.5
}
```

### 5. Get Quiz Statistics
```
GET /api/quiz-grading/stats/{quiz_id}
```

## Command Line Interface

### Grade All Quizzes
```bash
php artisan quiz:grade-all
```

### Grade Specific Quiz
```bash
php artisan quiz:grade-all --quiz-id=123
```

### Grade Specific Attempt
```bash
php artisan quiz:grade-all --attempt-id=456
```

## Database Updates

Sistem akan mengupdate field berikut di tabel `quiz_attempts`:
- `score`: Total poin yang diperoleh
- `total_points`: Total poin maksimal
- `percentage`: Persentase nilai

Sistem juga akan mengupdate field berikut di tabel `quiz_answers`:
- `points_earned`: Poin yang diperoleh untuk jawaban tersebut
- `is_correct`: Status benar/salah

## Contoh Penggunaan

### 1. Menilai Quiz Setelah Siswa Selesai
```php
use App\Services\QuizGradingService;

$gradingService = new QuizGradingService();
$attempt = QuizAttempt::find($attemptId);

// Set status completed
$attempt->update(['status' => 'completed']);

// Grade the attempt
$gradedAttempt = $gradingService->gradeQuizAttempt($attempt);

echo "Score: {$gradedAttempt->score}/{$gradedAttempt->total_points}";
echo "Percentage: {$gradedAttempt->percentage}%";
```

### 2. Recalculate Semua Quiz
```php
use App\Services\QuizGradingService;

$gradingService = new QuizGradingService();
$updatedCount = $gradingService->gradeAllQuizzes();

echo "Updated {$updatedCount} quiz attempts";
```

### 3. Memberikan Poin Essay
```php
use App\Services\QuizGradingService;

$gradingService = new QuizGradingService();
$answer = QuizAnswer::find($answerId);

// Berikan 8.5 poin dari 10 poin maksimal
$gradingService->assignEssayPoints($answer, 8.5);
```

## Error Handling

Service menggunakan database transaction untuk memastikan konsistensi data. Jika terjadi error, semua perubahan akan di-rollback.

## Performance Considerations

- Gunakan `gradeQuiz()` untuk quiz tertentu daripada `gradeAllQuizzes()` jika memungkinkan
- Untuk quiz dengan banyak attempt, pertimbangkan untuk menjalankan di background job
- Gunakan command line untuk batch processing

## Security

- Hanya Administrator dan Guru yang dapat mengakses API endpoints
- Validasi input untuk essay points (tidak boleh melebihi poin maksimal soal)
- Sanitasi input untuk mencegah SQL injection
