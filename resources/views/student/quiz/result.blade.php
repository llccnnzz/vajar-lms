@extends('layouts.ajax')

@section('breadcrumb')
<ol class="breadcrumb">
    <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
    <li class="breadcrumb-item"><a href="{{ route('student') }}" data-toggle="ajax">Data Siswa</a></li>
    <li class="breadcrumb-item"><a href="{{ route('student.detail', $student->hashid) }}" data-toggle="ajax">Detail</a></li>
    <li class="breadcrumb-item"><a href="{{ route('student.quizzes', $student->hashid) }}" data-toggle="ajax">Quiz</a></li>
    <li class="breadcrumb-item"><a href="{{ route('student.quizzes', $student->hashid) }}" data-toggle="ajax">Detail</a></li>
    <li class="breadcrumb-item active">Hasil</li>
</ol>
@endsection

@section('content')

    @if($attempt->quiz->show_result)
        <!-- Quiz Result Summary -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">{{ $attempt->quiz->title }}</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h5>Hasil Quiz Anda</h5>
                                <p class="text-muted">Quiz selesai pada {{ $attempt->submitted_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div class="col-md-4 text-end">
                                <div class="d-flex justify-content-end gap-3">
                                    <div class="text-center">
                                        <h3 class="text-{{ $attempt->percentage >= $attempt->quiz->passing_score ? 'success' : 'danger' }} mb-0">
                                            {{ $attempt->percentage }}%
                                        </h3>
                                        <small class="text-muted">Persentase</small>
                                    </div>
                                    <div class="text-center">
                                        <h3 class="text-primary mb-0">{{ $attempt->score }}</h3>
                                        <small class="text-muted">Skor</small>
                                    </div>
                                    <div class="text-center">
                                        <h3 class="text-info mb-0">{{ $attempt->total_points }}</h3>
                                        <small class="text-muted">Total Poin</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title">Informasi Quiz</h6>
                                        <div class="mb-2">
                                            <strong>Nilai Kelulusan:</strong> {{ $attempt->quiz->passing_score }}%
                                        </div>
                                        <div class="mb-2">
                                            <strong>Status:</strong>
                                            <span class="badge bg-{{ $attempt->percentage >= $attempt->quiz->passing_score ? 'success' : 'danger' }}">
                                                {{ $attempt->percentage >= $attempt->quiz->passing_score ? 'LULUS' : 'TIDAK LULUS' }}
                                            </span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Waktu Mulai:</strong> {{ $attempt->started_at->format('d/m/Y H:i') }}
                                        </div>
                                        <div class="mb-0">
                                            <strong>Waktu Selesai:</strong> {{ $attempt->submitted_at->format('d/m/Y H:i') }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title">Statistik Jawaban</h6>
                                        <div class="mb-2">
                                            <strong>Total Pertanyaan:</strong> {{ $attempt->quiz->questions->count() }}
                                        </div>
                                        @php
                                            $correctCount = $attempt->answers->where('is_correct', true)->count();
                                            $incorrectCount = $attempt->answers->where('is_correct', false)->count();
                                            $ungradedEssayCount = $attempt->answers->filter(function($ans) {
                                                return $ans->question->question_type === 'essay' && $ans->is_correct === null;
                                            })->count();
                                        @endphp
                                        <div class="mb-2">
                                            <strong>Jawaban Benar:</strong> {{ $correctCount }}
                                        </div>
                                        <div class="mb-2">
                                            <strong>Jawaban Salah:</strong> {{ $incorrectCount }}
                                        </div>
                                        @if($ungradedEssayCount > 0)
                                        <div class="mb-2">
                                            <strong>Belum Dinilai (Essay):</strong> {{ $ungradedEssayCount }}
                                        </div>
                                        @endif
                                        <div class="mb-0">
                                            <strong>Belum Dijawab:</strong> {{ $attempt->quiz->questions->count() - $attempt->answers->count() }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Results -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Detail Jawaban</h4>
                    </div>
                    <div class="card-body">
                        <div class="accordion" id="resultsAccordion">
                            @foreach($attempt->quiz->questions as $index => $question)
                                @php
                                    $userAnswer = $attempt->answers->where('question_id', $question->id)->first();
                                @endphp
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading{{ $question->id }}">
                                        <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}"
                                                type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapse{{ $question->id }}"
                                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                                aria-controls="collapse{{ $question->id }}">
                                            <div class="d-flex justify-content-between align-items-center w-100 me-3">
                                                <span>
                                                    <strong>Pertanyaan {{ $index + 1 }}:</strong>
                                                    {{ Str::limit($question->question_text, 100) }}
                                                </span>
                                                <div class="d-flex gap-2">
                                                    @if($question->question_type === 'essay')
                                                        @if($userAnswer && $userAnswer->is_correct === null)
                                                            <span class="badge bg-warning">Belum Dinilai</span>
                                                        @elseif($userAnswer && $userAnswer->is_correct)
                                                            <span class="badge bg-success">Benar</span>
                                                        @else
                                                            <span class="badge bg-danger">Salah</span>
                                                        @endif
                                                    @else
                                                        <span class="badge bg-{{ $userAnswer && $userAnswer->is_correct ? 'success' : 'danger' }}">
                                                            {{ $userAnswer && $userAnswer->is_correct ? 'Benar' : 'Salah' }}
                                                        </span>
                                                    @endif
                                                    <span class="badge bg-secondary">{{ $question->points }} poin</span>
                                                    @if($userAnswer)
                                                        <span class="badge bg-info">{{ $userAnswer->points_earned }} poin</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </button>
                                    </h2>
                                    <div id="collapse{{ $question->id }}"
                                         class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                                         aria-labelledby="heading{{ $question->id }}"
                                         data-bs-parent="#resultsAccordion">
                                        <div class="accordion-body">
                                            @if($question->question_image)
                                                <div class="mb-3">
                                                    <img src="{{ asset('storages/quiz-questions/' . $question->question_image) }}"
                                                         alt="Question Image" class="img-fluid" style="max-height: 300px;">
                                                </div>
                                            @endif

                                            <div class="mb-3">
                                                <strong>Pertanyaan:</strong>
                                                <p>{{ $question->question_text }}</p>
                                            </div>

                                            @if($question->question_type !== 'essay')
                                                <div class="mb-3">
                                                    <strong>Opsi Jawaban:</strong>
                                                    <div class="list-group">
                                                        @foreach($question->options as $option)
                                                            @php
                                                                $isSelectedByUser = false;
                                                                if ($userAnswer) {
                                                                    if ($question->question_type === 'multiple_select') {
                                                                        $selectedOptionIds = is_string($userAnswer->selected_option_ids)
                                                                            ? json_decode($userAnswer->selected_option_ids, true) ?? []
                                                                            : $userAnswer->selected_option_ids ?? [];
                                                                        $isSelectedByUser = in_array($option->id, $selectedOptionIds);
                                                                    } else {
                                                                        $isSelectedByUser = $userAnswer->selected_option_id == $option->id;
                                                                    }
                                                                }
                                                            @endphp
                                                            <div class="list-group-item d-flex justify-content-between align-items-center
                                                                {{ $isSelectedByUser ? 'bg-light' : '' }}
                                                                {{ $option->is_correct ? 'border-success' : '' }}">
                                                                <div class="d-flex align-items-center">
                                                                    @if($option->option_image)
                                                                        <img src="{{ asset('storages/quiz-options/' . $option->option_image) }}"
                                                                             alt="Option Image" class="me-2" style="max-height: 50px;">
                                                                    @endif
                                                                    <span>{{ $option->option_text }}</span>
                                                                </div>
                                                                <div class="d-flex gap-2">
                                                                    @if($isSelectedByUser)
                                                                        <span class="badge bg-primary">Jawaban Anda</span>
                                                                    @endif
                                                                    @if($option->is_correct)
                                                                        <span class="badge bg-success">Jawaban Benar</span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @else
                                                <div class="mb-3">
                                                    <strong>Jawaban Anda:</strong>
                                                    <div class="card">
                                                        <div class="card-body">
                                                            @if($userAnswer && $userAnswer->answer_text)
                                                                <p>{{ $userAnswer->answer_text }}</p>
                                                            @else
                                                                <p class="text-muted">Tidak ada jawaban</p>
                                                            @endif

                                                            @if($userAnswer && $userAnswer->answer_image)
                                                                <img src="{{ asset('storages/quiz-answers/' . $userAnswer->answer_image) }}"
                                                                     alt="Answer Image" class="img-fluid" style="max-height: 200px;">
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                @if($userAnswer && $userAnswer->points_earned > 0)
                                                    <div class="alert alert-info">
                                                        <i class="bx bx-info-circle"></i>
                                                        <strong>Poin yang diperoleh:</strong> {{ $userAnswer->points_earned }} dari {{ $question->points }} poin
                                                    </div>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <button type="button" class="btn btn-outline-primary" data-toggle="ajax" data-target="{{ route('student.quiz.show', $attempt->quiz) }}">
                                    <i class="bx bx-arrow-back"></i> Kembali ke Quiz
                                </button>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-primary" data-toggle="ajax" data-target="{{ route('student.quiz.index') }}">
                                    <i class="bx bx-list-ul"></i> Daftar Quiz
                                </button>
                                @if($attempt->quiz->attempts->where('student_id', $attempt->student_id)->count() < $attempt->quiz->max_attempts)
                                    <form action="{{ route('student.quiz.start', $attempt->quiz) }}" method="POST" data-request="ajax" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success">
                                            <i class="bx bx-refresh"></i> Coba Lagi
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Quiz Result Hidden -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">{{ $attempt->quiz->title }}</h4>
                    </div>
                    <div class="card-body text-center">
                        <div class="alert alert-info">
                            <i class="bx bx-info-circle me-2"></i>
                            <strong>Quiz telah disubmit!</strong><br>
                            Terimakasih telah mengikuti quiz ini.
                        </div>
                        <p class="text-muted">Quiz selesai pada {{ $attempt->submitted_at->format('d/m/Y H:i') }}</p>
                        <button type="button" class="btn btn-primary" data-toggle="ajax" data-target="{{ route('student.quiz.index') }}">
                            <i class="bx bx-list-ul"></i> Kembali ke Daftar Quiz
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
