@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('students.dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('student.ebook.catalog') }}" data-toggle="ajax">Katalog E-Book</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('title')
    Detail E-Book
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        @if($ebook->cover_image)
                            <img src="{{ asset('storage/' . $ebook->cover_image) }}" class="img-fluid rounded shadow-sm" style="max-height: 400px;">
                        @else
                            <div class="bg-gradient-primary d-flex align-items-center justify-content-center rounded shadow-sm" style="height: 400px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <i class="mdi mdi-book-open-page-variant text-white" style="font-size: 5rem;"></i>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title">{{ $ebook->title }}</h3>

                        <table class="table table-borderless">
                            <tr>
                                <td width="150"><strong>Penulis</strong></td>
                                <td>{{ $ebook->author ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Penerbit</strong></td>
                                <td>{{ $ebook->publisher ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tahun Terbit</strong></td>
                                <td>{{ $ebook->publication_year ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>ISBN</strong></td>
                                <td>{{ $ebook->isbn ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Kategori</strong></td>
                                <td><span class="badge bg-primary">{{ $ebook->ebookCategory->name }}</span></td>
                            </tr>
                            <tr>
                                <td><strong>Format</strong></td>
                                <td><span class="badge bg-danger">{{ strtoupper($ebook->file_format) }}</span></td>
                            </tr>
                            <tr>
                                <td><strong>Ukuran File</strong></td>
                                <td>{{ $ebook->file_size }} MB</td>
                            </tr>
                            <tr>
                                <td><strong>Total Halaman</strong></td>
                                <td>{{ $ebook->total_pages ?? 'N/A' }}</td>
                            </tr>
                        </table>

                        @if($ebook->description)
                            <div class="mt-3">
                                <strong>Deskripsi:</strong>
                                <p>{{ $ebook->description }}</p>
                            </div>
                        @endif

                        <hr>

                        <!-- Access Status & Actions -->
                        <div class="text-end">
                            @if($existingAccess)
                                @if($existingAccess->status === 'pending')
                                    <div class="alert alert-warning">
                                        <i class="mdi mdi-clock-outline"></i> Permintaan akses Anda sedang menunggu persetujuan admin
                                    </div>
                                    <a href="{{ route('student.ebook.my-access') }}" class="btn btn-info waves-effect" data-toggle="ajax">
                                        <i class="mdi mdi-view-list"></i> Lihat Status
                                    </a>
                                @elseif($existingAccess->status === 'approved' && $existingAccess->canAccess())
                                    <div class="alert alert-success">
                                        <i class="mdi mdi-check-circle"></i> Akses Anda disetujui! Berlaku sampai {{ $existingAccess->expiry_date->format('d/m/Y') }}
                                    </div>
                                    <a href="{{ route('student.ebook.viewer', $existingAccess->hashid) }}" class="btn btn-success waves-effect" target="_blank">
                                        <i class="mdi mdi-book-open-page-variant"></i> Baca E-Book
                                    </a>
                                @elseif($existingAccess->status === 'rejected')
                                    <div class="alert alert-danger">
                                        <i class="mdi mdi-close-circle"></i> Permintaan akses Anda ditolak
                                        @if($existingAccess->rejection_reason)
                                            <br><small>Alasan: {{ $existingAccess->rejection_reason }}</small>
                                        @endif
                                    </div>
                                    <button class="btn btn-primary waves-effect btn-request-access" data-ebook-id="{{ $ebook->hashid }}">
                                        <i class="mdi mdi-send"></i> Ajukan Lagi
                                    </button>
                                @else
                                    <div class="alert alert-secondary">
                                        <i class="mdi mdi-information"></i> Akses Anda telah berakhir
                                    </div>
                                    <button class="btn btn-primary waves-effect btn-request-access" data-ebook-id="{{ $ebook->hashid }}">
                                        <i class="mdi mdi-send"></i> Ajukan Akses Baru
                                    </button>
                                @endif
                            @else
                                <button class="btn btn-primary btn-lg waves-effect btn-request-access" data-ebook-id="{{ $ebook->hashid }}">
                                    <i class="mdi mdi-send"></i> Ajukan Akses E-Book
                                </button>
                            @endif

                            <a href="{{ route('student.ebook.catalog') }}" class="btn btn-secondary waves-effect" data-toggle="ajax">
                                <i class="mdi mdi-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('_js')
<script>
$(document).ready(function() {
    $('.btn-request-access').on('click', function() {
        var ebookId = $(this).data('ebook-id');
        
        Swal.fire({
            title: 'Ajukan Akses E-Book?',
            text: "Permintaan Anda akan diproses oleh admin",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#5b73e8',
            cancelButtonColor: '#74788d',
            confirmButtonText: 'Ya, Ajukan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                requestAccess(ebookId);
            }
        });
    });

    function requestAccess(ebookId) {
        $.ajax({
            url: '/student/ebook/' + ebookId + '/request-access',
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: response.message,
                    timer: 3000
                }).then(function() {
                    location.reload();
                });
            },
            error: function(xhr) {
                var message = xhr.responseJSON && xhr.responseJSON.message 
                    ? xhr.responseJSON.message 
                    : 'Terjadi kesalahan saat mengajukan akses';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: message
                });
            }
        });
    }
});
</script>
@endsection
