@extends('layouts.ajax')

@section('breadcrumb')
<ol class="breadcrumb">
    <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
    <li class="breadcrumb-item"><a href="{{ route('students.dashboard') }}" data-toggle="ajax">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('student.quiz.index') }}" data-toggle="ajax">Quiz</a></li>
    <li class="breadcrumb-item active">Detail</li>
</ol>
@endsection

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Detail Quiz</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h5>{{ $quiz->title }}</h5>
                            @if($quiz->description)
                                <p class="text-muted">{{ $quiz->description }}</p>
                            @endif

                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <div class="mb-2">
                                        <strong>Batas Waktu:</strong>
                                        {{ $quiz->time_limit ? $quiz->time_limit . ' menit' : 'Tidak ada batas waktu' }}
                                    </div>
                                    <div class="mb-2">
                                        <strong>Maksimal Percobaan:</strong> {{ $quiz->max_attempts }}
                                    </div>
                                    <div class="mb-2">
                                        <strong>Nilai Kelulusan:</strong> {{ $quiz->passing_score }}%
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-2">
                                        <strong>Status:</strong>
                                        <span class="badge bg-{{ $quiz->is_active ? 'success' : 'danger' }}">
                                            {{ $quiz->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                    </div>
                                    @if($quiz->start_date)
                                        <div class="mb-2">
                                            <strong>Tanggal Mulai:</strong> {{ $quiz->start_date->format('d/m/Y H:i') }}
                                        </div>
                                    @endif
                                    @if($quiz->end_date)
                                        <div class="mb-2">
                                            <strong>Tanggal Selesai:</strong> {{ $quiz->end_date->format('d/m/Y H:i') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="card-title">Informasi Quiz</h6>
                                    <div class="row">
                                        <div class="col-6">
                                            <h4 class="text-primary">{{ $quiz->questions->count() }}</h4>
                                            <small class="text-muted">Pertanyaan</small>
                                        </div>
                                        <div class="col-6">
                                            <h4 class="text-success">{{ $attempts->count() }}</h4>
                                            <small class="text-muted">Percobaan Anda</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz Status -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Status Quiz</h4>
                </div>
                <div class="card-body">
                    @php
                        $canTakeQuiz = $quiz->is_active &&
                                      (is_null($quiz->start_date) || $quiz->start_date <= now()) &&
                                      (is_null($quiz->end_date) || $quiz->end_date >= now()) &&
                                      $attempts->count() < $quiz->max_attempts;
                    @endphp

                    @if($canTakeQuiz)
                        <div class="alert alert-success">
                            <h5 class="alert-heading">
                                <i class="bx bx-check-circle"></i> Quiz Tersedia
                            </h5>
                            <p class="mb-0">Anda dapat mengikuti quiz ini. Sisa percobaan: {{ $quiz->max_attempts - $attempts->count() }}</p>
                        </div>

                        <div class="text-center">
                            <form action="{{ route('student.quiz.start', $quiz) }}" method="POST" data-request="ajax" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bx bx-play"></i> Mulai Quiz
                                </button>
                            </form>
                        </div>
                    @else
                        @if(!$quiz->is_active)
                            <div class="alert alert-warning">
                                <h5 class="alert-heading">
                                    <i class="bx bx-info-circle"></i> Quiz Tidak Aktif
                                </h5>
                                <p class="mb-0">Quiz ini sedang tidak aktif.</p>
                            </div>
                        @elseif($quiz->start_date && $quiz->start_date > now())
                            <div class="alert alert-info">
                                <h5 class="alert-heading">
                                    <i class="bx bx-time"></i> Quiz Belum Dimulai
                                </h5>
                                <p class="mb-0">Quiz akan dimulai pada {{ $quiz->start_date->format('d/m/Y H:i') }}.</p>
                            </div>
                        @elseif($quiz->end_date && $quiz->end_date < now())
                            <div class="alert alert-danger">
                                <h5 class="alert-heading">
                                    <i class="bx bx-x-circle"></i> Quiz Sudah Berakhir
                                </h5>
                                <p class="mb-0">Quiz berakhir pada {{ $quiz->end_date->format('d/m/Y H:i') }}.</p>
                            </div>
                        @elseif($attempts->count() >= $quiz->max_attempts)
                            <div class="alert alert-warning">
                                <h5 class="alert-heading">
                                    <i class="bx bx-refresh"></i> Batas Percobaan Tercapai
                                </h5>
                                <p class="mb-0">Anda telah mencapai batas maksimal percobaan untuk quiz ini.</p>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Previous Attempts -->
    @if($attempts->count() > 0)
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Riwayat Percobaan</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Status</th>
                                    <th>Skor</th>
                                    <th>Persentase</th>
                                    <th>Tanggal Mulai</th>
                                    <th>Tanggal Submit</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($attempts as $index => $attempt)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <span class="badge bg-{{ $attempt->status === 'completed' ? 'success' : ($attempt->status === 'in_progress' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($attempt->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $attempt->score ?? '-' }}</td>
                                    <td>{{ $attempt->percentage ? $attempt->percentage . '%' : '-' }}</td>
                                    <td>{{ $attempt->started_at ? $attempt->started_at->format('d/m/Y H:i') : '-' }}</td>
                                    <td>{{ $attempt->submitted_at ? $attempt->submitted_at->format('d/m/Y H:i') : '-' }}</td>
                                    <td>
                                        @if($attempt->status === 'completed')
                                            <a href="{{ route('student.quiz.result', $attempt) }}" class="btn btn-sm btn-info" data-toggle="ajax">
                                                <i class="bx bx-show"></i> Lihat Hasil
                                            </a>
                                        @elseif($attempt->status === 'in_progress')
                                            <a href="{{ route('student.quiz.take', [$quiz, $attempt]) }}" class="btn btn-sm btn-warning" data-toggle="ajax">
                                                <i class="bx bx-play"></i> Lanjutkan
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
