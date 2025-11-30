@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('teachers.dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('teacher.library.index') }}" data-toggle="ajax">Katalog Buku</a></li>
        <li class="breadcrumb-item active">{{ $book->title }}</li>
    </ol>
@endsection

@section('title')
    Detail Buku
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h5 class="card-title mb-0">{{ $book->title }}</h5>
                    </div>
                    <div class="flex-shrink-0">
                        <a href="{{ route('teacher.library.index') }}" class="btn btn-secondary" data-toggle="ajax">
                            <i class="bx bx-arrow-back me-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        @if($book->cover_image)
                            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="img-fluid rounded shadow-sm">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center rounded shadow-sm" style="height: 400px;">
                                <i class="mdi mdi-book" style="font-size: 4rem; color: #6c757d;"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="120">Judul Buku</th>
                                        <td>{{ $book->title }}</td>
                                    </tr>
                                    <tr>
                                        <th>Penulis</th>
                                        <td>{{ $book->author }}</td>
                                    </tr>
                                    <tr>
                                        <th>Kategori</th>
                                        <td>
                                            <span class="badge bg-primary">{{ $book->bookCategory->name }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>ISBN</th>
                                        <td>{{ $book->isbn ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Penerbit</th>
                                        <td>{{ $book->publisher ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tahun Terbit</th>
                                        <td>{{ $book->publication_year ?? '-' }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="120">Stok Total</th>
                                        <td>{{ $book->stock_quantity }} buku</td>
                                    </tr>
                                    <tr>
                                        <th>Tersedia</th>
                                        <td>
                                            <span class="badge bg-success">{{ $book->available_quantity }} buku</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>
                                            @if($book->isAvailable())
                                                <span class="badge bg-success">Tersedia</span>
                                            @else
                                                <span class="badge bg-danger">Tidak Tersedia</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @if($existingLoan)
                                        <tr>
                                            <th>Status Pinjam</th>
                                            <td>
                                                @if($existingLoan->status === 'pending')
                                                    <span class="badge bg-warning">Menunggu Persetujuan</span>
                                                @elseif($existingLoan->status === 'borrowed')
                                                    <span class="badge bg-info">Sedang Dipinjam</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>

                        @if($book->description)
                            <div class="mt-4">
                                <h6>Deskripsi Buku</h6>
                                <p class="text-muted">{{ $book->description }}</p>
                            </div>
                        @endif

                        <div class="mt-4">
                            @if($existingLoan)
                                @if($existingLoan->status === 'pending')
                                    <div class="alert alert-warning">
                                        <i class="bx bx-time"></i> Peminjaman Anda sedang menunggu persetujuan
                                    </div>
                                    <button class="btn btn-warning" disabled>
                                        <i class="bx bx-time"></i> Menunggu Persetujuan
                                    </button>
                                @elseif($existingLoan->status === 'borrowed')
                                    <div class="alert alert-info">
                                        <i class="bx bx-book"></i> Anda sedang meminjam buku ini
                                    </div>
                                    <button class="btn btn-info" disabled>
                                        <i class="bx bx-book"></i> Sedang Dipinjam
                                    </button>
                                @endif
                            @elseif($book->isAvailable())
                                <button class="btn btn-primary borrow-btn"
                                        data-book-id="{{ $book->hashid }}"
                                        data-book-title="{{ $book->title }}">
                                    <i class="bx bx-book-add"></i> Pinjam Buku
                                </button>
                            @else
                                <button class="btn btn-secondary" disabled>
                                    <i class="bx bx-x"></i> Buku Tidak Tersedia
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
