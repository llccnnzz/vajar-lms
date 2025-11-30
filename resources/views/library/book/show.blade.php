@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('librarian.dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('books.index') }}" data-toggle="ajax">Buku</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('title')
    Detail Buku
@endsection

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Detail Buku</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="Cover Buku" class="img-fluid rounded">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center rounded" style="height: 300px;">
                                        <i class="mdi mdi-book" style="font-size: 4rem; color: #6c757d;"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-8">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="150">Judul Buku</th>
                                        <td>{{ $book->title }}</td>
                                    </tr>
                                    <tr>
                                        <th>Penulis</th>
                                        <td>{{ $book->author }}</td>
                                    </tr>
                                    <tr>
                                        <th>Kategori</th>
                                        <td>{{ $book->bookCategory->name }}</td>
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
                                    <tr>
                                        <th>Stok</th>
                                        <td>{{ $book->stock_quantity }} buku</td>
                                    </tr>
                                    <tr>
                                        <th>Tersedia</th>
                                        <td>{{ $book->available_quantity }} buku</td>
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
                                </table>

                                @if($book->description)
                                    <div class="mt-3">
                                        <h5>Deskripsi</h5>
                                        <p>{{ $book->description }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('books.index') }}" class="btn btn-secondary" data-toggle="ajax">
                                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                                    </a>
                                    @can('update-books')
                                        <a href="{{ route('books.edit', $book->hashid) }}" class="btn btn-warning" data-toggle="ajax">
                                            <i class="mdi mdi-pencil me-1"></i> Edit
                                        </a>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
