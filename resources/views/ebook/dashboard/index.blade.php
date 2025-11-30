@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('title')
    Dashboard E-Book
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <!-- Total E-Books -->
                            <div class="col-md-3">
                                <div class="d-flex flex-wrap gap-2 align-items-center">
                                    <div class="avatar-sm">
                                        <span class="avatar-title bg-soft-primary text-primary rounded-3">
                                            <i class="mdi mdi-book font-size-24"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <p class="text-muted mb-2">Total E-Book</p>
                                        <h5 class="mb-0">{{ $totalEbooks }}</h5>
                                    </div>
                                </div>
                            </div>

                            <!-- Total Categories -->
                            <div class="col-md-3">
                                <div class="d-flex flex-wrap gap-2 align-items-center">
                                    <div class="avatar-sm">
                                        <span class="avatar-title bg-soft-info text-info rounded-3">
                                            <i class="mdi mdi-tag font-size-24"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <p class="text-muted mb-2">Kategori</p>
                                        <h5 class="mb-0">{{ $totalCategories }}</h5>
                                    </div>
                                </div>
                            </div>

                            <!-- Active Access -->
                            <div class="col-md-3">
                                <div class="d-flex flex-wrap gap-2 align-items-center">
                                    <div class="avatar-sm">
                                        <span class="avatar-title bg-soft-success text-success rounded-3">
                                            <i class="mdi mdi-check-circle font-size-24"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <p class="text-muted mb-2">Akses Aktif</p>
                                        <h5 class="mb-0">{{ $activeAccess }}</h5>
                                    </div>
                                </div>
                            </div>

                            <!-- Pending Requests -->
                            <div class="col-md-3">
                                <div class="d-flex flex-wrap gap-2 align-items-center">
                                    <div class="avatar-sm">
                                        <span class="avatar-title bg-soft-warning text-warning rounded-3">
                                            <i class="mdi mdi-clock-outline font-size-24"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <p class="text-muted mb-2">Permintaan Pending</p>
                                        <h5 class="mb-0">{{ $pendingRequests }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="row">
                            <!-- Today Requests -->
                            <div class="col-md-3">
                                <div class="d-flex flex-wrap gap-2 align-items-center">
                                    <div class="avatar-sm">
                                        <span class="avatar-title bg-soft-primary text-primary rounded-3">
                                            <i class="mdi mdi-calendar-today font-size-24"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <p class="text-muted mb-2">Permintaan Hari Ini</p>
                                        <h5 class="mb-0">{{ $todayRequests }}</h5>
                                    </div>
                                </div>
                            </div>

                            <!-- Rejected -->
                            <div class="col-md-3">
                                <div class="d-flex flex-wrap gap-2 align-items-center">
                                    <div class="avatar-sm">
                                        <span class="avatar-title bg-soft-danger text-danger rounded-3">
                                            <i class="mdi mdi-close-circle font-size-24"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <p class="text-muted mb-2">Ditolak</p>
                                        <h5 class="mb-0">{{ $rejectedRequests }}</h5>
                                    </div>
                                </div>
                            </div>

                            <!-- Expired -->
                            <div class="col-md-3">
                                <div class="d-flex flex-wrap gap-2 align-items-center">
                                    <div class="avatar-sm">
                                        <span class="avatar-title bg-soft-secondary text-secondary rounded-3">
                                            <i class="mdi mdi-clock-alert font-size-24"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <p class="text-muted mb-2">Kadaluarsa</p>
                                        <h5 class="mb-0">{{ $expiredAccess }}</h5>
                                    </div>
                                </div>
                            </div>

                            <!-- Total File Size -->
                            <div class="col-md-3">
                                <div class="d-flex flex-wrap gap-2 align-items-center">
                                    <div class="avatar-sm">
                                        <span class="avatar-title bg-soft-info text-info rounded-3">
                                            <i class="mdi mdi-folder font-size-24"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <p class="text-muted mb-2">Total Ukuran File</p>
                                        <h5 class="mb-0">{{ number_format($totalFileSizeMB, 2) }} MB</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Pending Requests -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">Permintaan Pending</h4>
                            <a href="{{ route('ebook.access') }}" data-toggle="ajax" class="btn btn-sm btn-primary waves-effect">
                                Lihat Semua
                            </a>
                        </div>
                    </div>
                    <div class="card-body" style="padding: 0;">
                        @if($pendingAccess->count() > 0)
                            <div style="max-height: 200px; overflow-y: auto; overflow-x: hidden;">
                                <table class="table table-sm table-hover mb-0">
                                    <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                                        <tr>
                                            <th>E-Book</th>
                                            <th>Pemohon</th>
                                            <th>Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($pendingAccess as $access)
                                            @if($access->ebook)
                                            <tr>
                                                <td>{{ $access->ebook->title }}</td>
                                                <td>
                                                    @if($access->student)
                                                        {{ $access->student->user->name }} <span class="badge bg-info">Siswa</span>
                                                    @elseif($access->teacher)
                                                        {{ $access->teacher->user->name }} <span class="badge bg-success">Guru</span>
                                                    @endif
                                                </td>
                                                <td>{{ $access->created_at->format('d M Y H:i') }}</td>
                                            </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-3">
                                <i class="mdi mdi-check-circle-outline text-muted" style="font-size: 48px;"></i>
                                <p class="text-muted mt-2">Tidak ada permintaan pending</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Recent Approved Access -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Akses Disetujui Terakhir</h4>
                    </div>
                    <div class="card-body" style="padding: 0;">
                        @if($recentAccess->count() > 0)
                            <div style="max-height: 200px; overflow-y: auto; overflow-x: hidden;">
                                <table class="table table-sm table-hover mb-0">
                                    <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                                        <tr>
                                            <th>E-Book</th>
                                            <th>Pengguna</th>
                                            <th>Disetujui</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentAccess as $access)
                                            @if($access->ebook)
                                            <tr>
                                                <td>{{ $access->ebook->title }}</td>
                                                <td>
                                                    @if($access->student)
                                                        {{ $access->student->user->name }} <span class="badge bg-info">Siswa</span>
                                                    @elseif($access->teacher)
                                                        {{ $access->teacher->user->name }} <span class="badge bg-success">Guru</span>
                                                    @endif
                                                </td>
                                                <td>{{ $access->approved_at ? $access->approved_at->format('d M Y H:i') : '-' }}</td>
                                            </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-3">
                                <i class="mdi mdi-information-outline text-muted" style="font-size: 48px;"></i>
                                <p class="text-muted mt-2">Belum ada akses yang disetujui</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Popular E-Books -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">E-Book Paling Populer</h4>
                    </div>
                    <div class="card-body">
                        @if($popularEbooks->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-sm table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Judul</th>
                                            <th>Penulis</th>
                                            <th>Kategori</th>
                                            <th>Total Akses</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($popularEbooks as $ebook)
                                            <tr>
                                                <td>{{ $ebook->title }}</td>
                                                <td>{{ $ebook->author }}</td>
                                                <td>{{ $ebook->ebookCategory->name ?? '-' }}</td>
                                                <td>
                                                    <span class="badge bg-primary">{{ $ebook->ebook_accesses_count ?? 0 }} akses</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3 d-flex justify-content-end">
                                {{ $popularEbooks->links() }}
                            </div>
                        @else
                            <div class="text-center py-3">
                                <i class="mdi mdi-book-outline text-muted" style="font-size: 48px;"></i>
                                <p class="text-muted mt-2">Belum ada data</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
