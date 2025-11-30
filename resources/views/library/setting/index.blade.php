@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('librarian.dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('title')
    Pengaturan Library
@endsection

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Pengaturan Library</h4>
                    </div>
                    <div class="card-body">
                        <form id="librarySettingsForm" method="POST" data-request="ajax"
                              data-success-callback="{{ route('library.settings') }}"
                              action="{{ route('library.settings.update') }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="loan_duration_days" class="form-label">Durasi Peminjaman (Hari) <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control @error('loan_duration_days') is-invalid @enderror"
                                               id="loan_duration_days" name="loan_duration_days"
                                               value="{{ old('loan_duration_days', $librarySetting->loan_duration_days) }}">
                                        @error('loan_duration_days')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Berapa hari buku boleh dipinjam (1-30 hari)</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="max_books_per_student" class="form-label">Maksimal Buku per Siswa <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control @error('max_books_per_student') is-invalid @enderror"
                                               id="max_books_per_student" name="max_books_per_student"
                                               value="{{ old('max_books_per_student', $librarySetting->max_books_per_student) }}">
                                        @error('max_books_per_student')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Berapa buku maksimal yang bisa dipinjam siswa (1-10 buku)</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="max_extensions" class="form-label">Maksimal Perpanjangan <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control @error('max_extensions') is-invalid @enderror"
                                               id="max_extensions" name="max_extensions"
                                               value="{{ old('max_extensions', $librarySetting->max_extensions) }}">
                                        @error('max_extensions')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Berapa kali peminjaman bisa diperpanjang (0-5 kali)</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="fine_per_day" class="form-label">Denda per Hari (Rp) <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control @error('fine_per_day') is-invalid @enderror"
                                               id="fine_per_day" name="fine_per_day"
                                               value="{{ old('fine_per_day', $librarySetting->fine_per_day) }}">
                                        @error('fine_per_day')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Denda yang dikenakan per hari keterlambatan (dalam Rupiah)</div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 text-end">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fa fa-paper-plane"></i> Submit
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
