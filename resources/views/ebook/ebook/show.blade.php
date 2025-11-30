@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('ebook.dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('ebooks.index') }}" data-toggle="ajax">E-Book</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('title')
    Detail E-Book
@endsection

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Detail E-Book</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                @if($ebook->cover_image)
                                    <img src="{{ asset('storage/' . $ebook->cover_image) }}" alt="Cover E-Book" class="img-fluid rounded shadow">
                                @else
                                    <div class="bg-gradient-primary d-flex flex-column align-items-center justify-content-center rounded shadow-lg" style="height: 400px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                        <i class="mdi mdi-book-open-page-variant text-white" style="font-size: 5rem;"></i>
                                        <div class="text-white mt-3 text-center px-3">
                                            <h5 class="fw-bold">{{ $ebook->title }}</h5>
                                            <p class="small mb-0">{{ $ebook->author ?? 'Unknown Author' }}</p>
                                            <span class="badge bg-light text-dark mt-2">{{ strtoupper($ebook->file_format) }}</span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-8">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="150">Judul E-Book</th>
                                        <td>{{ $ebook->title }}</td>
                                    </tr>
                                    <tr>
                                        <th>Penulis</th>
                                        <td>{{ $ebook->author }}</td>
                                    </tr>
                                    <tr>
                                        <th>Kategori</th>
                                        <td>{{ $ebook->ebookCategory->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>ISBN</th>
                                        <td>{{ $ebook->isbn ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Penerbit</th>
                                        <td>{{ $ebook->publisher ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tahun Terbit</th>
                                        <td>{{ $ebook->publication_year ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Format File</th>
                                        <td>{{ strtoupper($ebook->file_format ?? '-') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Ukuran File</th>
                                        <td>{{ $ebook->file_size ?? '-' }} MB</td>
                                    </tr>
                                    <tr>
                                        <th>Total Halaman</th>
                                        <td>{{ $ebook->total_pages ?? 'N/A' }}</td>
                                    </tr>
                                </table>

                                @if($ebook->description)
                                    <div class="mt-3">
                                        <h5>Deskripsi</h5>
                                        <p>{{ $ebook->description }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('ebooks.index') }}" class="btn btn-secondary" data-toggle="ajax">
                                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                                    </a>
                                    @can('update-ebooks')
                                        <a href="{{ route('ebooks.edit', $ebook->hashid) }}" class="btn btn-warning" data-toggle="ajax">
                                            <i class="mdi mdi-pencil me-1"></i> Edit
                                        </a>
                                    @endcan
                                </div>
                            </div>
                        </div>

                        @if($ebook->file_path)
                        <!-- E-Book Viewer Section -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header" style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                                        <h5 class="mb-0 text-dark"><i class="mdi mdi-file-pdf-box text-danger"></i> Preview E-Book</h5>
                                    </div>
                                    <div class="card-body p-0" style="background: #525659;">
                                        @if(strtolower($ebook->file_format) === 'pdf')
                                            <!-- Simple PDF Viewer using iframe -->
                                            <iframe 
                                                src="{{ route('ebooks.view', $ebook->hashid) }}" 
                                                style="width: 100%; height: 700px; border: none;"
                                                title="PDF Viewer">
                                            </iframe>
                                        @elseif(strtolower($ebook->file_format) === 'epub')
                                            <div id="epub-viewer" style="height: 700px; overflow: auto;"></div>
                                            <div class="p-3 bg-light border-top">
                                                <div class="d-flex justify-content-center align-items-center gap-2">
                                                    <button id="epub-prev" class="btn btn-sm btn-primary">
                                                        <i class="mdi mdi-chevron-left"></i> Previous
                                                    </button>
                                                    <span class="mx-3">EPUB Viewer</span>
                                                    <button id="epub-next" class="btn btn-sm btn-primary">
                                                        Next <i class="mdi mdi-chevron-right"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        @else
                                            <div class="p-5 text-center">
                                                <i class="mdi mdi-file-document" style="font-size: 4rem; color: #6c757d;"></i>
                                                <p class="mt-3">Format {{ strtoupper($ebook->file_format) }} tidak dapat di-preview.</p>
                                                <a href="{{ route('ebooks.download', $ebook->hashid) }}" class="btn btn-primary">
                                                    <i class="mdi mdi-download"></i> Download File
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('_js')
@if($ebook->file_path && strtolower($ebook->file_format) === 'epub')
<script src="https://cdn.jsdelivr.net/npm/epubjs@0.3.93/dist/epub.min.js"></script>
<script>
    const epubUrl = '{{ route('ebooks.view', $ebook->hashid) }}';
    const book = ePub(epubUrl);
    const rendition = book.renderTo("epub-viewer", {
        width: "100%",
        height: 700
    });

    rendition.display();

    document.getElementById('epub-prev').addEventListener('click', function() {
        rendition.prev();
    });

    document.getElementById('epub-next').addEventListener('click', function() {
        rendition.next();
    });
</script>
@endif
@endsection
