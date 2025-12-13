@extends('layouts.ajax')

@section('breadcrumb')
<ol class="breadcrumb">
    <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
    <li class="breadcrumb-item"><a href="{{ route('classroom.home', $course) }}" data-toggle="ajax">{{ $course->classGroup->degree->degree .' ' .$course->classGroup->name .'_' .$course->subject->name }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('classroom.quiz.index', $course) }}" data-toggle="ajax">{{ getMenuLabel('quiz') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('classroom.quiz.show', [$course, $quiz]) }}" data-toggle="ajax">Detail</a></li>
    <li class="breadcrumb-item active">Percobaan Siswa</li>
</ol>
@endsection

@section('content')
<style>
.grade-input {
    max-width: 100px;
}

.answer-card {
    border-left: 4px solid #dee2e6;
    transition: all 0.3s ease;
}

.answer-card.correct {
    border-left-color: #28a745;
    background-color: #f8fff9;
}

.answer-card.incorrect {
    border-left-color: #dc3545;
    background-color: #fff8f8;
}

.answer-card.pending {
    border-left-color: #ffc107;
    background-color: #fffdf5;
}

.grade-btn {
    transition: all 0.2s ease;
}

.grade-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
</style>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Detail Percobaan Quiz</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('classroom.quiz.show', [$course, $quiz]) }}"
                           class="btn btn-secondary waves-effect" data-toggle="ajax">
                            <i class="bx bx-arrow-back"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <!-- Student Info -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">Informasi Siswa</h6>
                                <div class="mb-2">
                                    <strong>Nama:</strong> {{ $attempt->student->name }}
                                </div>
                                <div class="mb-2">
                                    <strong>NIS:</strong> {{ $attempt->student->identity_number }}
                                </div>
                                <div class="mb-0">
                                    <strong>Status:</strong>
                                    <span class="badge bg-{{ $attempt->status === 'completed' ? 'success' : 'warning' }}">
                                        {{ $attempt->status === 'completed' ? 'Selesai' : 'Sedang Berlangsung' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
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
                </div>

                <!-- Quiz Questions and Answers -->
                <div class="row">
                    <div class="col-12">
                        <h5 class="mb-3">Jawaban Quiz</h5>
                        <div class="accordion" id="answersAccordion">
                            @foreach($attempt->answers as $index => $answer)
                                @php
                                    $question = $answer->question;
                                    $isCorrect = $answer->is_correct;
                                    $pointsEarned = $answer->points_earned;
                                    $maxPoints = $question->points;
                                @endphp
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading{{ $answer->hashid }}">
                                        <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}"
                                                type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapse{{ $answer->hashid }}"
                                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                                aria-controls="collapse{{ $answer->hashid }}">
                                            <div class="d-flex justify-content-between align-items-center w-100 me-3">
                                                <div>
                                                    <strong>Pertanyaan {{ $index + 1 }}:</strong>
                                                    {{ Str::limit($question->question_text, 80) }}
                                                </div>
                                                <div class="d-flex gap-2">
                                                    @if($question->question_type === 'essay')
                                                        @if($isCorrect === null)
                                                            <span class="badge bg-warning">Belum Dinilai</span>
                                                        @elseif($isCorrect)
                                                            <span class="badge bg-success">Benar</span>
                                                        @else
                                                            <span class="badge bg-danger">Salah</span>
                                                        @endif
                                                    @else
                                                        <span class="badge bg-{{ $isCorrect ? 'success' : 'danger' }}">
                                                            {{ $isCorrect ? 'Benar' : 'Salah' }}
                                                        </span>
                                                    @endif
                                                    <span class="badge bg-secondary">{{ $maxPoints }} poin</span>
                                                    <span class="badge bg-info">{{ $pointsEarned }} poin</span>
                                                </div>
                                            </div>
                                        </button>
                                    </h2>
                                    <div id="collapse{{ $answer->hashid }}"
                                         class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                                         aria-labelledby="heading{{ $answer->hashid }}"
                                         data-bs-parent="#answersAccordion">
                                        <div class="accordion-body">
                                            <div class="answer-card {{ $isCorrect ? 'correct' : ($pointsEarned > 0 ? 'pending' : 'incorrect') }} p-3 rounded mb-3">
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <h6 class="text-primary mb-2">Pertanyaan:</h6>
                                                        <p class="mb-3">{{ $question->question_text }}</p>

                                                        @if($question->question_type !== 'essay')
                                                            <h6 class="text-success mb-2">Opsi Jawaban:</h6>
                                                            <div class="list-group">
                                                                @foreach($question->options as $option)
                                                                    @php
                                                                        $isSelectedByStudent = false;
                                                                        if ($question->question_type === 'multiple_select') {
                                                                            // Handle both array and JSON string for selected_option_ids
                                                                            $selectedIds = $answer->selected_option_ids ?? [];
                                                                            if (is_string($selectedIds)) {
                                                                                $selectedIds = json_decode($selectedIds, true) ?? [];
                                                                            }
                                                                            if (!is_array($selectedIds)) {
                                                                                $selectedIds = [];
                                                                            }
                                                                            $isSelectedByStudent = in_array($option->id, $selectedIds);
                                                                        } else {
                                                                            $isSelectedByStudent = $answer->selected_option_id == $option->id;
                                                                        }
                                                                    @endphp
                                                                    <div class="list-group-item d-flex justify-content-between align-items-center
                                                                        {{ $isSelectedByStudent ? 'bg-light' : '' }}
                                                                        {{ $option->is_correct ? 'border-success' : '' }}">
                                                                        <div class="d-flex align-items-center">
                                                                            @if($option->option_image)
                                                                                <img src="{{ asset('storages/quiz-options/' . $option->option_image) }}"
                                                                                     alt="Option Image" class="me-2" style="max-height: 40px;">
                                                                            @endif
                                                                            <span>{{ $option->option_text }}</span>
                                                                        </div>
                                                                        <div class="d-flex gap-2">
                                                                            @if($isSelectedByStudent)
                                                                                <span class="badge bg-primary">Jawaban Siswa</span>
                                                                            @endif
                                                                            @if($option->is_correct)
                                                                                <span class="badge bg-success">Jawaban Benar</span>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        @else
                                                            <h6 class="text-warning mb-2">Jawaban Esai:</h6>
                                                            <div class="card">
                                                                <div class="card-body">
                                                                    @if($answer->answer_text)
                                                                        <p>{{ $answer->answer_text }}</p>
                                                                    @else
                                                                        <p class="text-muted">Tidak ada jawaban</p>
                                                                    @endif

                                                                    @if($answer->answer_image)
                                                                        <img src="{{ asset('storages/quiz-answers/' . $answer->answer_image) }}"
                                                                             alt="Answer Image" class="img-fluid" style="max-height: 200px;">
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="card">
                                                            <div class="card-header">
                                                                <h6 class="mb-0">Penilaian</h6>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Nilai ({{ $maxPoints }} poin maksimal)</label>
                                                                    <div class="input-group">
                                                                        <input type="number"
                                                                               class="form-control grade-input"
                                                                               id="points_{{ $answer->hashid }}"
                                                                               value="{{ $pointsEarned }}"
                                                                               min="0"
                                                                               max="{{ $maxPoints }}"
                                                                               step="0.01">
                                                                        <span class="input-group-text">/ {{ $maxPoints }}</span>
                                                                    </div>
                                                                </div>
                                                                <button type="button"
                                                                        class="btn btn-primary grade-btn w-100"
                                                                        data-answer-id="{{ $answer->hashid }}"
                                                                        data-attempt-id="{{ $attempt->hashid }}"
                                                                        data-quiz-id="{{ $quiz->hashid }}"
                                                                        data-course-id="{{ $course->hashid }}">
                                                                    <i class="bx bx-check"></i> Simpan Nilai
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

