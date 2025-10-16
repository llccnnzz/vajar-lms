@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('students.dashboard') }}" data-toggle="ajax">Dashboard</a></li>
        <li class="breadcrumb-item active">Katalog Buku</li>
    </ol>
@endsection

@section('title')
    Katalog Buku
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h5 class="card-title mb-0">Katalog Buku</h5>
                    </div>
                    <div class="flex-shrink-0">
                        <a href="{{ route('student.library.my-loans') }}" class="btn btn-primary" data-toggle="ajax">
                            <i class="bx bx-book-open me-1"></i> Peminjaman Saya
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <!-- Filter by Category -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <select class="form-select" id="categoryFilter">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Books Grid -->
                <div class="row" id="booksGrid">
                    @if($books->count() > 0)
                        @foreach($books as $book)
                            <div class="col-xl-3 col-lg-4 col-md-6 book-item mb-3" data-category="{{ $book->book_category_id }}">
                                <div class="card p-1 mb-xl-0">
                                    <img src="{{ $book->cover_image ? asset('storage/' . $book->cover_image) : asset('assets/images/placeholder-book.jpg') }}"
                                        alt="{{ $book->title }}" class="card-img-top img-fluid" style="height: 200px; object-fit: cover;">
                                    <div class="p-3">
                                        <div class="d-flex align-items-start">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <h5 class="font-size-15 text-truncate">
                                                    <a href="#" class="text-dark">{{ $book->title }}</a>
                                                </h5>
                                                <p class="font-size-13 text-muted mb-0">
                                                    <i class='bx bx-user'></i> {{ $book->author }}
                                                </p>
                                                <p class="font-size-13 text-muted mb-0">
                                                    <i class='bx bx-category'></i> {{ $book->bookCategory->name }}
                                                </p>
                                                @if($book->publisher)
                                                    <p class="font-size-13 text-muted mb-0">
                                                        <i class='bx bx-building'></i> {{ $book->publisher }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="p-3 pt-0">
                                        <ul class="list-inline">
                                            <li class="list-inline-item me-3">
                                                <span class="text-muted">
                                                    <i class="bx bx-package align-middle text-muted me-1"></i>
                                                    {{ $book->available_quantity }} Tersedia
                                                </span>
                                            </li>
                                        </ul>
                                        <div>
                                            @if($book->isAvailable())
                                                <button class="btn btn-primary waves-effect w-100 borrow-btn"
                                                        data-book-id="{{ $book->hashid }}"
                                                        data-book-title="{{ $book->title }}">
                                                    <i class="bx bx-book-add"></i> Pinjam Buku
                                                </button>
                                            @else
                                                <button class="btn btn-secondary w-100" disabled>
                                                    <i class="bx bx-x"></i> Tidak Tersedia
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="col-12">
                            <img src="{{ asset('assets/images/illustration/no-data.svg') }}"
                                class="mx-auto d-block" style="max-width: 400px" alt="">
                            <h5 class="text-center">Tidak Ada Buku Tersedia</h5>
                        </div>
                    @endif
                </div>

                <!-- Pagination -->
                @if($books->hasPages())
                    <div class="d-flex justify-content-center mt-3">
                        {{ $books->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
