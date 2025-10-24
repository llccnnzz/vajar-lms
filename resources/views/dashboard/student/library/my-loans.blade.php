@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('students.dashboard') }}" data-toggle="ajax">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('student.library.index') }}" data-toggle="ajax">Katalog Buku</a></li>
        <li class="breadcrumb-item active">Peminjaman Saya</li>
    </ol>
@endsection

@section('title')
    Peminjaman Saya
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <h5 class="card-title mb-0">Peminjaman Saya</h5>
                    </div>
                    <div class="flex-shrink-0">
                        <a href="{{ route('student.library.index') }}" class="btn btn-primary" data-toggle="ajax">
                            <i class="bx bx-book me-1"></i> Katalog Buku
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if($loans->count() > 0)
                    <div class="list-group">
                        @foreach($loans as $loan)
                            <div class="list-group-item">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        @if($loan->book->cover_image)
                                            <img src="{{ asset('storage/' . $loan->book->cover_image) }}" alt="{{ $loan->book->title }}" class="img-fluid rounded" style="height: 80px; object-fit: cover;">
                                        @else
                                            <div class="bg-light d-flex align-items-center justify-content-center rounded" style="height: 80px;">
                                                <i class="mdi mdi-book" style="font-size: 2rem; color: #6c757d;"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-6">
                                        <strong class="mb-2">{{ $loan->book->title }}</strong>
                                        <p class="text-muted mb-0">
                                            <i class='bx bx-user'></i> {{ $loan->book->author }}
                                        </p>
                                        <p class="text-muted mb-0">
                                            <i class='bx bx-category'></i> {{ $loan->book->bookCategory->name }}
                                        </p>
                                        <p class="text-muted mb-0">
                                            <i class='bx bx-calendar'></i>
                                            Pinjam: {{ $loan->loan_date->format('d M Y') }}
                                        </p>
                                        <p class="text-muted mb-0">
                                            <i class='bx bx-time'></i>
                                            Jatuh tempo: {{ $loan->due_date->format('d M Y') }}
                                        </p>
                                        @if($loan->extension_count > 0)
                                            <p class="text-muted mb-0">
                                                <i class='bx bx-refresh'></i>
                                                Diperpanjang: {{ $loan->extension_count }}x
                                            </p>
                                        @endif
                                    </div>
                                    <div class="col-md-2">
                                        @if($loan->status === 'borrowed')
                                            @if($loan->isOverdue())
                                                <span class="badge bg-danger">Terlambat</span>
                                            @else
                                                <span class="badge bg-success">Dipinjam</span>
                                            @endif
                                        @elseif($loan->status === 'returned')
                                            <span class="badge bg-success">Dikembalikan</span>
                                        @elseif($loan->status === 'pending')
                                            <span class="badge bg-info">Menunggu Persetujuan</span>
                                        @elseif($loan->status === 'approved')
                                            <span class="badge bg-success">Disetujui</span>
                                        @elseif($loan->status === 'rejected')
                                            <span class="badge bg-danger">Ditolak</span>
                                            <span class="text-muted d-block mt-1">Keterangan: {{ $loan->rejection_reason }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($loan->status) }}</span>
                                        @endif
                                    </div>
                                    <div class="col-md-2">
                                        @if($loan->status === 'borrowed')
                                            <div class="d-flex flex-column gap-2">
                                                @if($loan->canExtend())
                                                    <button class="btn btn-sm btn-outline-warning extend-btn"
                                                            data-loan-id="{{ $loan->hashid }}">
                                                        <i class="bx bx-refresh"></i> Perpanjang
                                                    </button>
                                                @else
                                                    <small class="text-muted">
                                                        @if($loan->extension_count >= 1)
                                                            Sudah diperpanjang
                                                        @elseif($loan->isOverdue())
                                                            Tidak dapat diperpanjang
                                                        @endif
                                                    </small>
                                                @endif
                                                <button class="btn btn-sm btn-outline-success return-btn"
                                                        data-loan-id="{{ $loan->hashid }}"
                                                        data-book-title="{{ $loan->book->title }}">
                                                    <i class="bx bx-check"></i> Kembalikan
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class='bx bx-book text-muted' style="font-size: 64px;"></i>
                        <h5 class="text-muted mt-3">Belum Ada Peminjaman</h5>
                        <p class="text-muted">Mulai pinjam buku dari katalog untuk melihatnya di sini</p>
                        <a href="{{ route('student.library.index') }}" class="btn btn-primary" data-toggle="ajax">
                            <i class="bx bx-book me-1"></i> Lihat Katalog
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
