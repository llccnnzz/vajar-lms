@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('students.dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('title')
    Katalog E-Book
@endsection

@section('content')
    <div class="container-fluid">
        <!-- Search & Filter -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('student.ebook.catalog') }}" method="GET" class="row g-3">
                            <div class="col-md-6">
                                <input type="text" name="search" class="form-control" placeholder="Cari judul, penulis, atau ISBN..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-4">
                                <select name="category" class="form-select">
                                    <option value="all">Semua Kategori</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100 waves-effect">
                                    <i class="mdi mdi-magnify"></i> Cari
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ebook Grid -->
        <div class="row">
            @forelse($ebooks as $ebook)
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <!-- Cover -->
                            @if($ebook->cover_image)
                                <img src="{{ asset('storage/' . $ebook->cover_image) }}" class="img-fluid rounded mb-3" style="height: 200px; object-fit: cover;">
                            @else
                                <div class="bg-gradient-primary d-flex align-items-center justify-content-center rounded mb-3" style="height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                    <i class="mdi mdi-book-open-page-variant text-white" style="font-size: 3rem;"></i>
                                </div>
                            @endif

                            <!-- Title -->
                            <h5 class="card-title text-truncate" title="{{ $ebook->title }}">{{ $ebook->title }}</h5>
                            
                            <!-- Author -->
                            <p class="text-muted mb-2">
                                <small><i class="mdi mdi-account"></i> {{ $ebook->author ?? '-' }}</small>
                            </p>

                            <!-- Category -->
                            <span class="badge bg-primary mb-3">{{ $ebook->ebookCategory->name }}</span>

                            <!-- Action Button -->
                            @if(in_array($ebook->id, $existingAccess))
                                <a href="{{ route('student.ebook.my-access') }}" class="btn btn-sm btn-success waves-effect w-100" data-toggle="ajax">
                                    <i class="mdi mdi-check-circle"></i> Sudah Diminta
                                </a>
                            @else
                                <a href="{{ route('student.ebook.show', $ebook->hashid) }}" class="btn btn-sm btn-primary waves-effect w-100" data-toggle="ajax">
                                    <i class="mdi mdi-eye"></i> Lihat Detail
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="mdi mdi-information"></i> Tidak ada e-book yang tersedia
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($ebooks->hasPages())
            <div class="row mt-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="mb-2">
                            <p class="text-muted mb-0">
                                Showing {{ $ebooks->firstItem() ?? 0 }} to {{ $ebooks->lastItem() ?? 0 }} of {{ $ebooks->total() }} results
                            </p>
                        </div>
                        <div class="mb-2">
                            {{ $ebooks->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
