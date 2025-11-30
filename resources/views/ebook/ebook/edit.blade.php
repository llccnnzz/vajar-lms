@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('librarian.dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('ebooks.index') }}" data-toggle="ajax">E-Book</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('title')
    Edit E-Book
@endsection

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Form Edit E-Book</h4>
                    </div>
                    <div class="card-body">
                        <form id="bookForm" method="POST" data-request="ajax"
                              data-success-callback="{{ route('ebooks.index') }}"
                              action="{{ route('ebooks.update', $ebook->hashid) }}" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="ebook_category_id" class="form-label">Kategori E-Book <span class="text-danger">*</span></label>
                                        <select class="form-select @error('ebook_category_id') is-invalid @enderror"
                                                id="ebook_category_id" name="ebook_category_id">
                                            <option value="">Pilih Kategori</option>
                                            @foreach($ebookCategories as $category)
                                                <option value="{{ $category->id }}"
                                                        {{ old('ebook_category_id', $ebook->ebook_category_id) == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('ebook_category_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="isbn" class="form-label">ISBN</label>
                                        <input type="text" class="form-control @error('isbn') is-invalid @enderror"
                                               id="isbn" name="isbn" value="{{ old('isbn', $ebook->isbn) }}">
                                        @error('isbn')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Judul E-Book <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                                               id="title" name="title" value="{{ old('title', $ebook->title) }}">
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="author" class="form-label">Penulis</label>
                                        <input type="text" class="form-control @error('author') is-invalid @enderror"
                                               id="author" name="author" value="{{ old('author', $ebook->author) }}">
                                        @error('author')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="publisher" class="form-label">Penerbit</label>
                                        <input type="text" class="form-control @error('publisher') is-invalid @enderror"
                                               id="publisher" name="publisher" value="{{ old('publisher', $ebook->publisher) }}">
                                        @error('publisher')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="publication_year" class="form-label">Tahun Terbit</label>
                                        <input type="number" class="form-control @error('publication_year') is-invalid @enderror"
                                               id="publication_year" name="publication_year" value="{{ old('publication_year', $ebook->publication_year) }}">
                                        @error('publication_year')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label for="ebook_file" class="form-label">File E-Book (Opsional - kosongkan jika tidak ingin mengganti)</label>
                                        <input type="file" class="form-control @error('ebook_file') is-invalid @enderror"
                                               id="ebook_file" name="ebook_file" accept=".pdf,.epub,.mobi">
                                        @error('ebook_file')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Format: PDF, EPUB, MOBI. Maksimal 50MB.</div>
                                        @if($ebook->file_path)
                                            <div class="mt-2">
                                                <span class="badge bg-info">File saat ini: {{ $ebook->file_path }}</span>
                                                <small class="text-muted">({{ strtoupper($ebook->file_format) }} - {{ $ebook->file_size }}MB)</small>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="total_pages" class="form-label">Total Halaman</label>
                                        <input type="number" class="form-control @error('total_pages') is-invalid @enderror"
                                               id="total_pages" name="total_pages" value="{{ old('total_pages', $ebook->total_pages) }}" min="1" placeholder="Contoh: 150">
                                        @error('total_pages')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">Opsional</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Deskripsi</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror"
                                                  id="description" name="description" rows="4">{{ old('description', $ebook->description) }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 text-end">
                                <button class="btn btn-danger" type="button" data-toggle="ajax"
                                        data-target="{{ route('ebooks.index') }}">Kembali</button>
                                <button class="btn btn-primary" type="submit">
                                    <i class="fa fa-paper-plane"></i> Submit
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
