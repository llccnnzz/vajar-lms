@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('librarian.dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('book-loans.index') }}" data-toggle="ajax">Peminjaman Buku</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('title')
    Detail Peminjaman
@endsection

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Detail Peminjaman</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Informasi Buku</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="150">Judul Buku</th>
                                        <td>{{ $bookLoan->book->title }}</td>
                                    </tr>
                                    <tr>
                                        <th>Penulis</th>
                                        <td>{{ $bookLoan->book->author }}</td>
                                    </tr>
                                    <tr>
                                        <th>Kategori</th>
                                        <td>{{ $bookLoan->book->bookCategory->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>ISBN</th>
                                        <td>{{ $bookLoan->book->isbn ?? '-' }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h5>Informasi Peminjaman</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="150">Siswa</th>
                                        <td>{{ $bookLoan->student->user->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Pinjam</th>
                                        <td>{{ $bookLoan->loan_date->format('d/m/Y') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Jatuh Tempo</th>
                                        <td>{{ $bookLoan->due_date->format('d/m/Y') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>
                                            @if($bookLoan->status === 'borrowed')
                                                <span class="badge bg-primary">Dipinjam</span>
                                            @elseif($bookLoan->status === 'returned')
                                                <span class="badge bg-success">Dikembalikan</span>
                                            @elseif($bookLoan->status === 'overdue')
                                                <span class="badge bg-danger">Terlambat</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Perpanjangan</th>
                                        <td>{{ $bookLoan->extension_count }} kali</td>
                                    </tr>
                                    @if($bookLoan->return_date)
                                        <tr>
                                            <th>Tanggal Kembali</th>
                                            <td>{{ $bookLoan->return_date->format('d/m/Y') }}</td>
                                        </tr>
                                    @endif
                                    @if($bookLoan->fine_amount > 0)
                                        <tr>
                                            <th>Denda</th>
                                            <td class="text-danger fw-bold">Rp {{ number_format($bookLoan->fine_amount, 0, ',', '.') }}</td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>

                        @if($bookLoan->notes)
                            <div class="row mt-3">
                                <div class="col-12">
                                    <h5>Catatan</h5>
                                    <p>{{ $bookLoan->notes }}</p>
                                </div>
                            </div>
                        @endif

                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('book-loans.index') }}" class="btn btn-secondary" data-toggle="ajax">
                                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                                    </a>
                                    @if($bookLoan->status === 'borrowed')
                                        @can('return-book-loans')
                                            <a href="{{ route('book-loans.return', $bookLoan->hashid) }}" class="btn btn-success btn-return" data-book-title="{{ $bookLoan->book->title }}">
                                                <i class="mdi mdi-check me-1"></i> Kembalikan
                                            </a>
                                        @endcan
                                        @if($bookLoan->canExtend())
                                            @can('extend-book-loans')
                                                <a href="{{ route('book-loans.extend', $bookLoan->hashid) }}" class="btn btn-warning btn-extend" data-book-title="{{ $bookLoan->book->title }}">
                                                    <i class="mdi mdi-clock-plus me-1"></i> Perpanjang
                                                </a>
                                            @endcan
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Handle return book button
        $(document).on('click', '.btn-return', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            var bookTitle = $(this).data('book-title');

            Swal.fire({
                title: 'Konfirmasi Pengembalian',
                text: "Apakah Anda yakin ingin mengembalikan buku '" + bookTitle + "'?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Kembalikan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire(
                                    'Berhasil!',
                                    response.message,
                                    'success'
                                ).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire(
                                    'Error!',
                                    response.message,
                                    'error'
                                );
                            }
                        },
                        error: function(xhr) {
                            Swal.fire(
                                'Error!',
                                'Terjadi kesalahan saat mengembalikan buku',
                                'error'
                            );
                        }
                    });
                }
            });
        });

        // Handle extend loan button
        $(document).on('click', '.btn-extend', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            var bookTitle = $(this).data('book-title');

            Swal.fire({
                title: 'Konfirmasi Perpanjangan',
                text: "Apakah Anda yakin ingin memperpanjang peminjaman buku '" + bookTitle + "'?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ffc107',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Perpanjang',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire(
                                    'Berhasil!',
                                    response.message,
                                    'success'
                                ).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire(
                                    'Error!',
                                    response.message,
                                    'error'
                                );
                            }
                        },
                        error: function(xhr) {
                            Swal.fire(
                                'Error!',
                                'Terjadi kesalahan saat memperpanjang peminjaman',
                                'error'
                            );
                        }
                    });
                }
            });
        });
    </script>
@endpush
