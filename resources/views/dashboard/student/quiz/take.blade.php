@extends('layouts.ajax')

@section('breadcrumb')
<ol class="breadcrumb">
    <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
    <li class="breadcrumb-item"><a href="{{ route('students.dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('student.quiz.index') }}" data-toggle="ajax">Quiz</a></li>
    <li class="breadcrumb-item active">Mengikuti Quiz</li>
</ol>
@endsection

@section('content')
    <style>
        /* File upload feedback */
        .file-uploaded {
            display: block;
            margin-top: 0.25rem;
        }
    </style>

    <!-- Quiz Header -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0 text-white">{{ $quiz->title }}</h4>
                        @if($quiz->time_limit)
                            <div class="d-flex align-items-center">
                                <i class="bx bx-time me-2"></i>
                                <span id="timer" class="h5 mb-0 text-white"
                                      data-time-limit="{{ $quiz->time_limit * 60 }}"
                                      data-started-at="{{ $attempt->started_at->timestamp }}">00:00:00</span>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            @if($quiz->description)
                                <p class="mb-0">{{ $quiz->description }}</p>
                            @endif
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="d-flex justify-content-end gap-3">
                                <small class="text-muted">
                                    <i class="bx bx-help-circle"></i>
                                    {{ $quiz->questions->count() }} pertanyaan
                                </small>
                                <small class="text-muted">
                                    <i class="bx bx-target-lock"></i>
                                    Kelulusan: {{ $quiz->passing_score }}%
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz Form -->
    <form action="{{ route('student.quiz.submit', [$quiz, $attempt]) }}" method="POST" data-request="ajax" data-success-callback="{{ route('student.quiz.result', $attempt) }}" id="quizForm" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @foreach($quiz->questions as $index => $question)
                            <div class="question-item mb-5" data-question-id="{{ $question->id }}">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5 class="mb-0">
                                        Pertanyaan {{ $index + 1 }}
                                        <span class="badge bg-secondary">{{ $question->points }} poin</span>
                                    </h5>
                                    <span class="badge bg-{{ in_array($question->question_type, ['multiple_choice','multiple_select']) ? 'primary' : ($question->question_type === 'essay' ? 'warning' : 'info') }}">
                                        @if($question->question_type === 'multiple_choice')
                                            Pilihan Ganda
                                        @elseif($question->question_type === 'multiple_select')
                                            Pilihan Ganda Asosisasi
                                        @elseif($question->question_type === 'essay')
                                            Esai
                                        @else
                                            {{ ucfirst(str_replace('_', ' ', $question->question_type)) }}
                                        @endif
                                    </span>
                                </div>

                                @if($question->question_image)
                                    <div class="mb-3">
                                        <img src="{{ asset('storages/quiz-questions/' . $question->question_image) }}"
                                             alt="Question Image" class="img-fluid" style="max-height: 300px;">
                                    </div>
                                @endif

                                <div class="mb-3">
                                    <p class="h6">{{ $question->question_text }}</p>
                                </div>

                                @if($question->question_type === 'multiple_choice')
                                    <div class="options-container">
                                        @foreach($question->options as $optionIndex => $option)
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="radio"
                                                       name="answers[{{ $question->id }}][option_id]"
                                                       id="option_{{ $question->id }}_{{ $option->id }}"
                                                       value="{{ $option->id }}">
                                                <label class="form-check-label d-flex align-items-center"
                                                       for="option_{{ $question->id }}_{{ $option->id }}">
                                                    @if($option->option_image)
                                                        <img src="{{ asset('storages/quiz-options/' . $option->option_image) }}"
                                                             alt="Option Image" class="me-2" style="max-height: 50px;">
                                                    @endif
                                                    <span> {{ chr(65 + $optionIndex) }}. {{ $option->option_text }}</span>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>

                                @elseif($question->question_type === 'multiple_select')
                                    <div class="options-container">
                                        <div class="alert alert-info mb-3">
                                            <i class="bx bx-info-circle"></i>
                                            <small>Pilih semua jawaban yang benar (bisa lebih dari satu)</small>
                                        </div>
                                        @foreach($question->options as $optionIndex => $option)
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox"
                                                       name="answers[{{ $question->id }}][option_ids][]"
                                                       id="option_{{ $question->id }}_{{ $option->id }}"
                                                       value="{{ $option->id }}">
                                                <label class="form-check-label d-flex align-items-center"
                                                       for="option_{{ $question->id }}_{{ $option->id }}">
                                                    @if($option->option_image)
                                                        <img src="{{ asset('storages/quiz-options/' . $option->option_image) }}"
                                                             alt="Option Image" class="me-2" style="max-height: 50px;">
                                                    @endif
                                                    <span> {{ chr(65 + $optionIndex) }}. {{ $option->option_text }}</span>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>

                                @elseif($question->question_type === 'true_false')
                                    <div class="options-container">
                                        @foreach($question->options as $optionIndex => $option)
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="radio"
                                                       name="answers[{{ $question->id }}][option_id]"
                                                       id="option_{{ $question->id }}_{{ $option->id }}"
                                                       value="{{ $option->id }}">
                                                <label class="form-check-label d-flex align-items-center"
                                                       for="option_{{ $question->id }}_{{ $option->id }}">
                                                    @if($option->option_image)
                                                        <img src="{{ asset('storages/quiz-options/' . $option->option_image) }}"
                                                             alt="Option Image" class="me-2" style="max-height: 50px;">
                                                    @endif
                                                    <span> {{ chr(65 + $optionIndex) }}. {{ $option->option_text }}</span>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>

                                @elseif($question->question_type === 'essay')
                                    <div class="mb-3">
                                        <textarea class="form-control" name="answers[{{ $question->id }}][text]"
                                                  rows="4" placeholder="Tulis jawaban Anda di sini..."></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label for="answer_image_{{ $question->id }}" class="form-label">Upload Gambar (Opsional)</label>
                                        <input type="file" class="form-control"
                                               id="answer_image_{{ $question->id }}"
                                               name="answers[{{ $question->id }}][image]"
                                               accept="image/*">
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-secondary" data-toggle="ajax" data-target="{{ route('student.quiz.show', $quiz) }}">
                                    <i class="bx bx-arrow-back"></i> Kembali
                                </button>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success" id="submitQuiz">
                                    <i class="bx bx-check"></i> Submit Quiz
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Submit Confirmation Modal -->
<div class="modal fade" id="submitModal" tabindex="-1" aria-labelledby="submitModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="submitModalLabel">Konfirmasi Submit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin mengirim jawaban quiz ini?</p>
                <div class="alert alert-warning">
                    <i class="bx bx-info-circle"></i>
                    <strong>Perhatian:</strong> Setelah submit, Anda tidak dapat mengubah jawaban lagi.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" id="confirmSubmit">Ya, Submit</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('mods/mod_take_quiz.js') }}"></script>
<script>
// Submit confirmation
document.addEventListener('DOMContentLoaded', function() {
    const submitQuizBtn = document.getElementById('submitQuiz');
    const confirmSubmitBtn = document.getElementById('confirmSubmit');

    if (submitQuizBtn) {
        submitQuizBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const submitModal = new bootstrap.Modal(document.getElementById('submitModal'));
            submitModal.show();
        });
    }

    if (confirmSubmitBtn) {
        confirmSubmitBtn.addEventListener('click', function() {
            if (window.takeQuizModule && window.takeQuizModule.stopAutoSave) {
                window.takeQuizModule.stopAutoSave();
            }
            localStorage.removeItem('quiz_answers_{{ $attempt->id }}');
            document.getElementById('quizForm').submit();
        });
    }
});
</script>
@endpush
