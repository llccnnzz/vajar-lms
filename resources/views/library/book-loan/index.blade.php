@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('librarian.dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('title')
    Peminjaman Buku
@endsection

@section('content')
    <!-- Quick Info Cards -->
    <div class="row mb-1">
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <div class="d-flex align-items-center justify-content-center mb-2">
                        <i class="mdi mdi-book-open-variant text-primary" style="font-size: 2rem;"></i>
                    </div>
                    <h4 class="card-title text-primary mb-1" id="totalBorrowed">{{ $stats['total_borrowed'] ?? 0 }}</h4>
                    <p class="card-text text-muted mb-0">Buku Belum Kembali</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <div class="d-flex align-items-center justify-content-center mb-2">
                        <i class="mdi mdi-alert-circle text-danger" style="font-size: 2rem;"></i>
                    </div>
                    <h4 class="card-title text-danger mb-1" id="totalOverdue">{{ $stats['total_overdue'] ?? 0 }}</h4>
                    <p class="card-text text-muted mb-0">Buku Terlambat</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <div class="d-flex align-items-center justify-content-center mb-2">
                        <i class="mdi mdi-credit-card text-warning" style="font-size: 2rem;"></i>
                    </div>
                    <h4 class="card-title text-warning mb-1" id="totalUnpaidFine">Rp {{ number_format($stats['total_unpaid_fine'] ?? 0, 0, ',', '.') }}</h4>
                    <p class="card-text text-muted mb-0">Denda Belum Bayar</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <div class="d-flex align-items-center justify-content-center mb-2">
                        <i class="mdi mdi-check-circle text-success" style="font-size: 2rem;"></i>
                    </div>
                    <h4 class="card-title text-success mb-1" id="totalPaidFine">Rp {{ number_format($stats['total_paid_fine'] ?? 0, 0, ',', '.') }}</h4>
                    <p class="card-text text-muted mb-0">Denda Sudah Bayar</p>
                </div>
            </div>
        </div>
    </div>
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="status_filter">Status</label>
                        <select name="status_filter" id="status_filter" class="form-control js-choices filter-form">
                            <option value="all">Semua Status</option>
                            <option value="pending">Menunggu Persetujuan</option>
                            <option value="borrowed">Dipinjam</option>
                            <option value="overdue">Terlambat</option>
                            <option value="returned">Dikembalikan</option>
                            <option value="rejected">Ditolak</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="borrower_filter">Peminjam</label>
                        <select name="borrower_filter" id="borrower_filter" class="form-control js-choices filter-form">
                            <option value="all">Semua Peminjam</option>
                            <optgroup label="Siswa">
                                @foreach($students as $student)
                                    <option value="student_{{ $student->id }}">{{ $student->user->name }} | {{ $student->identity_number }}</option>
                                @endforeach
                            </optgroup>
                            <optgroup label="Guru">
                                @foreach($teachers as $teacher)
                                    <option value="teacher_{{ $teacher->id }}">{{ $teacher->user->name }} | {{ $teacher->identity_number ?? '-' }}</option>
                                @endforeach
                            </optgroup>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="date_range_filter">Tanggal Peminjaman</label>
                        <input type="text" name="date_range_filter" id="date_range_filter" class="form-control flatpickr"
                               placeholder="Pilih rentang tanggal" autocomplete="off">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col">
                    <h4 class="card-title">Data Peminjaman Buku</h4>
                </div>
            </div>
        </div>
        <div class="card-body">
                        <div class="table-responsive">
                            <table id="dataTable" class="table align-middle datatable dt-responsive table-check nowrap"
                                style="border-collapse: collapse; border-spacing: 0 8px; width: 100%;"
                                data-url="{{ route('book-loans.get-data') }}"
                                width="100%">
                                <thead class="table-light">
                                    <th>No</th>
                                    <th>Buku</th>
                                    <th>Peminjam</th>
                                    <th>NISN/NIP</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Status</th>
                                    <th>Denda</th>
                                    <th>Actions</th>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Export Section -->
    <div class="card shadow-sm mb-3">
        <div class="card-body text-end">
            <a href="{{ route('book-loans.export-excel') }}" target="_blank" class="btn btn-success" id="exportExcelBtn">
                <i class="mdi mdi-file-excel"></i> Export Excel
            </a>
        </div>
    </div>
@endsection

