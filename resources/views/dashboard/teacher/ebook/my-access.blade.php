@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('teachers.dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('title')
    Akses E-Book Saya
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">Akses E-Book Saya</h4>
                            <a href="{{ route('teacher.ebook.catalog') }}" class="btn btn-primary btn-sm waves-effect" data-toggle="ajax">
                                <i class="mdi mdi-plus"></i> Cari E-Book
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($accesses->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Cover</th>
                                            <th>E-Book</th>
                                            <th>Kategori</th>
                                            <th>Tgl Akses</th>
                                            <th>Berakhir</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($accesses as $access)
                                            @if($access->ebook)
                                            <tr>
                                                <td>
                                                    @if($access->ebook->cover_image)
                                                        <img src="{{ asset('storage/' . $access->ebook->cover_image) }}" class="rounded" style="width: 50px; height: 70px; object-fit: cover;">
                                                    @else
                                                        <div class="bg-gradient-primary d-flex align-items-center justify-content-center rounded" style="width: 50px; height: 70px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                                            <i class="mdi mdi-book text-white"></i>
                                                        </div>
                                                    @endif
                                                </td>
                                                <td>
                                                    <strong>{{ $access->ebook->title }}</strong><br>
                                                    <small class="text-muted">{{ $access->ebook->author ?? '-' }}</small>
                                                </td>
                                                <td><span class="badge bg-primary">{{ $access->ebook->ebookCategory->name ?? '-' }}</span></td>
                                                <td>{{ $access->access_date->format('d/m/Y') }}</td>
                                                <td>{{ $access->expiry_date->format('d/m/Y') }}</td>
                                                <td>{!! $access->getStatusBadge() !!}</td>
                                                <td>
                                                    @if($access->canAccess())
                                                        <a href="{{ route('teacher.ebook.read', $access->hashid) }}" class="btn btn-sm btn-success waves-effect" data-toggle="ajax" title="Baca E-Book">
                                                            <i class="mdi mdi-book-open-page-variant"></i> Baca
                                                        </a>
                                                    @elseif($access->status === 'pending')
                                                        <span class="text-muted"><i class="mdi mdi-clock-outline"></i> Menunggu</span>
                                                    @elseif($access->status === 'rejected')
                                                        <a href="{{ route('teacher.ebook.show-from-access', $access->hashid) }}" class="btn btn-sm btn-info waves-effect" data-toggle="ajax" title="Lihat Detail">
                                                            <i class="mdi mdi-eye"></i> Detail
                                                        </a>
                                                    @elseif($access->status === 'expired')
                                                        <a href="{{ route('teacher.ebook.show', $access->ebook->hashid) }}" class="btn btn-sm btn-warning waves-effect" data-toggle="ajax" title="Ajukan Ulang">
                                                            <i class="mdi mdi-refresh"></i> Ajukan Ulang
                                                        </a>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @else
                                            <tr>
                                                <td colspan="7" class="text-center text-muted">
                                                    <i class="mdi mdi-alert-circle-outline"></i> E-book tidak tersedia (telah dihapus)
                                                </td>
                                            </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="mdi mdi-book-open-variant" style="font-size: 4rem; color: #ddd;"></i>
                                <p class="text-muted mt-3">Anda belum memiliki akses e-book</p>
                                <a href="{{ route('teacher.ebook.catalog') }}" class="btn btn-primary waves-effect" data-toggle="ajax">
                                    <i class="mdi mdi-magnify"></i> Cari E-Book
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
