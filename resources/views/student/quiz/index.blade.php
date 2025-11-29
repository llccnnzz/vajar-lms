@extends('layouts.ajax')

@section('breadcrumb')
<ol class="breadcrumb">
    <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
    <li class="breadcrumb-item"><a href="{{ route('student') }}" data-toggle="ajax">Data Siswa</a></li>
    <li class="breadcrumb-item"><a href="{{ route('student.detail', $student->hashid) }}" data-toggle="ajax">Detail Siswa</a></li>
    <li class="breadcrumb-item active">Quiz</li>
</ol>
@endsection

@section('content')
    <button class="btn btn-light waves-effect waves-light mx-1 mb-3" data-toggle="ajax"
    data-target="{{ route('student.detail', $student->hashid) }}"><i class="fa fa-arrow-left"></i> Kembali</button>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Daftar Quiz</h4>
                </div>
                <div class="card-body">
                    @if($quizzes->count() > 0)
                        <div class="row">
                            @foreach($quizzes as $quiz)
                                <div class="col-md-6 col-lg-4 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header bg-{{ $quiz->is_active ? 'primary' : 'secondary' }} text-white">
                                            <h5 class="card-title mb-0 text-white">{{ $quiz->title }}</h5>
                                        </div>
                                        <div class="card-body">
                                            @if($quiz->description)
                                                <p class="card-text"><pre>{{ Str::limit($quiz->description, 100) }}</pre></p>
                                            @endif

                                            <div class="mb-2">
                                                <small class="text-muted">
                                                    <i class="bx bx-book"></i>
                                                    {{ $quiz->course->subject->name }} - {{ $quiz->course->classGroup->degree->degree }} {{ $quiz->course->classGroup->name }}
                                                </small>
                                            </div>

                                            <div class="mb-2">
                                                <small class="text-muted">
                                                    <i class="bx bx-time"></i>
                                                    {{ $quiz->time_limit ? $quiz->time_limit . ' menit' : 'Tidak ada batas waktu' }}
                                                </small>
                                            </div>

                                            <div class="mb-2">
                                                <small class="text-muted">
                                                    <i class="bx bx-refresh"></i>
                                                    Maksimal {{ $quiz->max_attempts }} percobaan
                                                </small>
                                            </div>

                                            <div class="mb-2">
                                                <small class="text-muted">
                                                    <i class="bx bx-target-lock"></i>
                                                    Nilai kelulusan: {{ $quiz->passing_score }}%
                                                </small>
                                            </div>

                                            @if($quiz->start_date || $quiz->end_date)
                                                <div class="mb-2">
                                                    <small class="text-muted">
                                                        <i class="bx bx-calendar"></i>
                                                        @if($quiz->start_date && $quiz->end_date)
                                                            {{ $quiz->start_date->format('d/m/Y') }} - {{ $quiz->end_date->format('d/m/Y') }}
                                                        @elseif($quiz->start_date)
                                                            Mulai: {{ $quiz->start_date->format('d/m/Y H:i') }}
                                                        @elseif($quiz->end_date)
                                                            Selesai: {{ $quiz->end_date->format('d/m/Y H:i') }}
                                                        @endif
                                                    </small>
                                                </div>
                                            @endif

                                            <div class="mb-2">
                                                <small class="text-muted">
                                                    <i class="bx bx-help-circle"></i>
                                                    {{ $quiz->questions->count() }} pertanyaan
                                                </small>
                                            </div>
                                        </div>
                                        <div class="card-footer">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="badge bg-{{ $quiz->is_active ? 'success' : 'danger' }}">
                                                    {{ $quiz->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                                </span>
                                                <a href="{{ route('admin.student.quiz.show', [$student->hashid, $quiz->hashid]) }}" class="btn btn-primary btn-sm" data-toggle="ajax">
                                                    <i class="bx bx-show"></i> Lihat Detail
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bx bx-question-mark display-1 text-muted"></i>
                            <h4 class="mt-3 text-muted">Tidak Ada Quiz Tersedia</h4>
                            <p class="text-muted">Belum ada quiz yang dapat diakses saat ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
