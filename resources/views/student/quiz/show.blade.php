@extends('layouts.ajax')

@section('breadcrumb')
<ol class="breadcrumb">
    <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
    <li class="breadcrumb-item"><a href="{{ route('student') }}" data-toggle="ajax">Data Siswa</a></li>
    <li class="breadcrumb-item"><a href="{{ route('student.detail', $student->hashid) }}" data-toggle="ajax">Detail</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.student.quiz', $student->hashid) }}" data-toggle="ajax">Quiz</a></li>
    <li class="breadcrumb-item active">Detail</li>
</ol>
@endsection

@section('content')
    <button class="btn btn-light waves-effect waves-light mx-1 mb-3" data-toggle="ajax"
    data-target="{{ route('admin.student.quiz', $student->hashid) }}"><i class="fa fa-arrow-left"></i> Kembali</button>
    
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
                                            <small class="text-muted">Percobaan Siswa</small>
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

    

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Riwayat Percobaan Siswa</h4>
                </div>
                <div class="card-body">
                    @if($attempts->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal Mulai</th>
                                        <th>Tanggal Submit</th>
                                        <th>Skor</th>
                                        <th>Total</th>
                                        <th>Presentase</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($attempts as $i => $attempt)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $attempt->started_at ? $attempt->started_at->format('d/m/Y H:i') : '-' }}</td>
                                        <td>{{ $attempt->submitted_at ? $attempt->submitted_at->format('d/m/Y H:i') : '-' }}</td>
                                        <td>{{ $attempt->score ?? 0 }}</td>
                                        <td>{{ $attempt->total_points ?? 0 }}</td>
                                        <td class="text-{{ $attempt->percentage >= $quiz->passing_score ? 'success' : 'danger' }}">
                                            {{ $attempt->percentage ?? 0 }}%
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center my-5">
                            <h4 class="mt-4">Belum ada percobaan quiz</h4>
                            <p class="text-muted mt-2">Siswa ini belum pernah mengerjakan quiz ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
