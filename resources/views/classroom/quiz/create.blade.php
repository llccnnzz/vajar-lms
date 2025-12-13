@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('classroom.home', $course) }}" data-toggle="ajax">{{ $course->classGroup->degree->degree .' ' .$course->classGroup->name .'_' .$course->subject->name }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('classroom.quiz.index', $course) }}" data-toggle="ajax">{{ getMenuLabel('quiz') }}</a></li>
        <li class="breadcrumb-item active">Buat Quiz</li>
    </ol>
@endsection

@section('content')
    <div class="col-md-8 col-sm-12 col-xs-12">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <form action="{{ route('classroom.quiz.store', $course) }}" method="POST" data-request="ajax"
                    data-success-callback="{{ route('classroom.quiz.index', $course) }}" id="quizForm" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="title" class="form-label">Judul Quiz <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror"
                                    id="title" name="title" value="{{ old('title') }}">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="quiz_type" class="form-label">Tipe Quiz <span class="text-danger">*</span></label>
                                <select class="form-select @error('quiz_type') is-invalid @enderror" id="quiz_type" name="quiz_type" required>
                                    <option value="regular" {{ old('quiz_type', 'regular') == 'regular' ? 'selected' : '' }}>Quiz Reguler</option>
                                    <option value="semester" {{ old('quiz_type') == 'semester' ? 'selected' : '' }}>Penilaian Semester</option>
                                </select>
                                <small class="form-text text-muted">
                                    <i class="bx bx-info-circle"></i> <strong>Penilaian Semester:</strong> Nilai akan otomatis masuk ke Nilai Semester
                                </small>
                                @error('quiz_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Deskripsi</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                    rows="4">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="time_limit" class="form-label">Batas Waktu (menit)</label>
                                <input type="number" class="form-control @error('time_limit') is-invalid @enderror"
                                    id="time_limit" name="time_limit" value="{{ old('time_limit') }}" min="1">
                                @error('time_limit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- <div class="mb-3">
                                <label for="max_attempts" class="form-label">Maksimal Percobaan <span
                                        class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('max_attempts') is-invalid @enderror"
                                    id="max_attempts" name="max_attempts" value="{{ old('max_attempts', 1) }}"
                                    min="1" required>
                                @error('max_attempts')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div> --}}

                            <div class="mb-3">
                                <label for="passing_score" class="form-label">Nilai Kelulusan (%) <span
                                        class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('passing_score') is-invalid @enderror"
                                    id="passing_score" name="passing_score" value="{{ old('passing_score', 70) }}"
                                    min="0" max="100" step="0.01" required>
                                @error('passing_score')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                        value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">
                                        Aktif
                                    </label>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input type="hidden" name="show_result" value="0">
                                    <input class="form-check-input" type="checkbox" id="show_result" name="show_result"
                                        value="1" {{ old('show_result', true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="show_result">
                                        Tampilkan Hasil Quiz
                                    </label>
                                </div>
                                <small class="form-text text-muted">
                                    Jika dicentang, siswa dapat melihat hasil quiz setelah submit
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_date" class="form-label">Tanggal Mulai</label>
                                <input type="datetime-local" class="form-control @error('start_date') is-invalid @enderror"
                                    id="start_date" name="start_date" value="{{ old('start_date') }}">
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="end_date" class="form-label">Tanggal Selesai</label>
                                <input type="datetime-local" class="form-control @error('end_date') is-invalid @enderror"
                                    id="end_date" name="end_date" value="{{ old('end_date') }}">
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3 text-end">
                        <button class="btn btn-danger" type="button" data-toggle="ajax"
                            data-target="{{ route('classroom.quiz.index', $course) }}">Kembali</button>
                        <button class="btn btn-primary" type="submit"><i class="fa fa-paper-plane"></i> Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Set default start date to now
            const now = new Date();
            now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
            document.getElementById('start_date').value = now.toISOString().slice(0, 16);

            // Set default end date to 7 days from now
            const endDate = new Date();
            endDate.setDate(endDate.getDate() + 7);
            endDate.setMinutes(endDate.getMinutes() - endDate.getTimezoneOffset());
            document.getElementById('end_date').value = endDate.toISOString().slice(0, 16);
        });
    </script>
@endpush
