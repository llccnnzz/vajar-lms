# Quiz Statistic Card Update

## Overview
Fitur untuk mengupdate statistic card secara real-time saat teacher memberikan nilai pada quiz attempt.

## Implementasi yang Telah Dibuat

### 1. **Controller Update** (`app/Http/Controllers/Classroom/Quiz/QuizController.php`)

#### **Constructor dengan QuizGradingService**
```php
protected $gradingService;

public function __construct(QuizGradingService $gradingService)
{
    $this->gradingService = $gradingService;
}
```

#### **Method `gradeAnswer()` yang Diperbaiki**
```php
public function gradeAnswer(Request $request, Course $course, Quiz $quiz, QuizAttempt $attempt)
{
    $this->authorize('update-quiz');

    $request->validate([
        'answer_id' => 'required',
        'points_earned' => 'required|numeric|min:0',
    ]);

    $answer = $attempt->answers()->findOrFail(Hashids::decode($request->answer_id)[0]);

    // Update points earned for essay questions
    $answer->update([
        'points_earned' => $request->points_earned,
        'is_correct' => $request->points_earned > 0,
    ]);

    // Use centralized grading service to recalculate all scores
    $gradedAttempt = $this->gradingService->gradeQuizAttempt($attempt);

    return response()->json([
        'message' => 'Nilai berhasil diperbarui',
        'new_score' => $gradedAttempt->score,
        'new_total_points' => $gradedAttempt->total_points,
        'new_percentage' => $gradedAttempt->percentage,
    ]);
}
```

### 2. **JavaScript Update** (`public/mods/mod_quiz_attempt_detail.js`)

#### **Statistic Card Update Logic**
```javascript
// Update statistic card - Skor
$('.card.bg-light .text-primary').text(response.new_score);

// Update statistic card - Total Poin
if (response.new_total_points) {
    $('.card.bg-light .text-info').text(response.new_total_points);
}

// Update statistic card - Persentase
const percentageElement = $('.card.bg-light .text-success, .card.bg-light .text-danger');
percentageElement.text(response.new_percentage + '%');
percentageElement.removeClass('text-success text-danger')
               .addClass(response.new_percentage >= 70 ? 'text-success' : 'text-danger');
```

## Cara Kerja Sistem

### 1. **Teacher Memberikan Nilai**
- Teacher mengisi input nilai untuk jawaban essay
- Klik tombol "Simpan Nilai"
- AJAX request ke endpoint `/teacher/classroom/{courseId}/quizzes/{quizId}/attempt/{attemptId}/grade`

### 2. **Controller Processing**
- Validasi input (answer_id, points_earned)
- Update points_earned di database
- Gunakan QuizGradingService untuk recalculate semua score
- Return data terbaru (score, total_points, percentage)

### 3. **JavaScript Update**
- Terima response dari controller
- Update statistic card secara real-time:
  - **Skor**: Update nilai yang diperoleh
  - **Total Poin**: Update total poin maksimal
  - **Persentase**: Update persentase dengan warna yang sesuai

## HTML Structure yang Diupdate

### Statistic Card HTML
```html
<div class="col-md-6">
    <div class="card bg-light">
        <div class="card-body">
            <h6 class="card-title">Statistik Quiz</h6>
            <div class="row">
                <div class="col-4 text-center">
                    <h4 class="text-primary mb-0">{{ $attempt->score ?? 0 }}</h4>
                    <small class="text-muted">Skor</small>
                </div>
                <div class="col-4 text-center">
                    <h4 class="text-info mb-0">{{ $attempt->total_points ?? 0 }}</h4>
                    <small class="text-muted">Total Poin</small>
                </div>
                <div class="col-4 text-center">
                    <h4 class="text-{{ $attempt->percentage >= $quiz->passing_score ? 'success' : 'danger' }} mb-0">
                        {{ $attempt->percentage ?? 0 }}%
                    </h4>
                    <small class="text-muted">Persentase</small>
                </div>
            </div>
        </div>
    </div>
</div>
```

### JavaScript Selectors
- **Skor**: `.card.bg-light .text-primary`
- **Total Poin**: `.card.bg-light .text-info`
- **Persentase**: `.card.bg-light .text-success, .card.bg-light .text-danger`

## Response Format

### Success Response
```json
{
    "message": "Nilai berhasil diperbarui",
    "new_score": 85.5,
    "new_total_points": 100.0,
    "new_percentage": 85.5
}
```

### Error Response
```json
{
    "message": "Error message",
    "errors": {
        "field": ["Validation error"]
    }
}
```

## Keuntungan Implementasi

### 1. **Real-time Update**
- Statistic card terupdate langsung tanpa refresh halaman
- User experience yang lebih baik

### 2. **Centralized Grading**
- Menggunakan QuizGradingService yang konsisten
- Semua perhitungan menggunakan aturan yang sama

### 3. **Visual Feedback**
- Persentase berubah warna sesuai dengan passing score
- Score dan total points terupdate secara real-time

### 4. **Error Handling**
- Toast notification untuk success/error
- Proper error messages untuk user

## Testing

### 1. **Test Case: Essay Question Grading**
1. Buka quiz attempt detail
2. Isi nilai untuk jawaban essay
3. Klik "Simpan Nilai"
4. Verify statistic card terupdate

### 2. **Test Case: Multiple Essay Questions**
1. Berikan nilai untuk beberapa jawaban essay
2. Verify total score terupdate dengan benar
3. Verify persentase terhitung dengan benar

### 3. **Test Case: Error Handling**
1. Coba submit nilai negatif
2. Coba submit tanpa nilai
3. Verify error message muncul

## Performance Considerations

- **Efficient DOM Updates**: Hanya update element yang diperlukan
- **Minimal AJAX Calls**: Satu request per grading action
- **Cached Data**: Menggunakan fresh data dari database
- **Error Recovery**: Proper error handling dan user feedback

## Security

- **Authorization**: Hanya teacher yang bisa grade
- **Validation**: Server-side validation untuk semua input
- **CSRF Protection**: Token protection untuk semua requests
- **Input Sanitization**: Proper validation untuk points_earned

## Future Enhancements

1. **Bulk Grading**: Grade multiple answers sekaligus
2. **Auto-save**: Auto-save nilai saat teacher mengetik
3. **History Tracking**: Track perubahan nilai
4. **Notifications**: Notify student saat nilai diupdate
5. **Export Grades**: Export hasil grading ke Excel
