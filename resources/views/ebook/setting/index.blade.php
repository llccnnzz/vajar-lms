@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('title')
    Pengaturan E-Book
@endsection

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Pengaturan E-Book</h4>
                    </div>
                    <div class="card-body">
                        <form id="ebookSettingsForm" method="POST" data-request="ajax"
                              data-success-callback="{{ route('ebook.settings') }}"
                              action="{{ route('ebook.settings.update') }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="student_access_duration_days" class="form-label">Durasi Akses Siswa (Hari) <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control @error('student_access_duration_days') is-invalid @enderror"
                                               id="student_access_duration_days" name="student_access_duration_days"
                                               value="{{ old('student_access_duration_days', $ebookSetting->student_access_duration_days) }}">
                                        @error('student_access_duration_days')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Berapa hari siswa dapat mengakses e-book (1-90 hari)</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="teacher_access_duration_days" class="form-label">Durasi Akses Guru (Hari) <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control @error('teacher_access_duration_days') is-invalid @enderror"
                                               id="teacher_access_duration_days" name="teacher_access_duration_days"
                                               value="{{ old('teacher_access_duration_days', $ebookSetting->teacher_access_duration_days) }}">
                                        @error('teacher_access_duration_days')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Berapa hari guru dapat mengakses e-book (1-365 hari)</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="max_ebooks_per_student" class="form-label">Maksimal E-Book per Siswa <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control @error('max_ebooks_per_student') is-invalid @enderror"
                                               id="max_ebooks_per_student" name="max_ebooks_per_student"
                                               value="{{ old('max_ebooks_per_student', $ebookSetting->max_ebooks_per_student) }}">
                                        @error('max_ebooks_per_student')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Maksimal e-book yang dapat diakses siswa (1-20)</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="max_ebooks_per_teacher" class="form-label">Maksimal E-Book per Guru <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control @error('max_ebooks_per_teacher') is-invalid @enderror"
                                               id="max_ebooks_per_teacher" name="max_ebooks_per_teacher"
                                               value="{{ old('max_ebooks_per_teacher', $ebookSetting->max_ebooks_per_teacher) }}">
                                        @error('max_ebooks_per_teacher')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Maksimal e-book yang dapat diakses guru (1-50)</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="max_file_size_mb" class="form-label">Maksimal Ukuran File (MB) <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" class="form-control @error('max_file_size_mb') is-invalid @enderror"
                                               id="max_file_size_mb" name="max_file_size_mb"
                                               value="{{ old('max_file_size_mb', $ebookSetting->max_file_size_mb) }}">
                                        @error('max_file_size_mb')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Maksimal ukuran file e-book (1-500 MB)</div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 text-end">
                                <button class="btn btn-primary" type="submit">
                                    <i class="mdi mdi-content-save"></i> Simpan Pengaturan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
