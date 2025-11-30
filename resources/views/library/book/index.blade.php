@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('librarian.dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('title')
    Buku
@endsection

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col">
                                <h4 class="card-title">Data Buku</h4>
                            </div>
                            @can('create-books')
                                <div class="col-auto">
                                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importBooksModal">
                                        <i class="mdi mdi-upload me-1"></i> Import
                                    </button>
                                    <a href="{{ route('books.create') }}" class="btn btn-primary" data-toggle="ajax">
                                        <i class="mdi mdi-plus me-1"></i> Tambah Buku
                                    </a>
                                </div>
                            @endcan
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="dataTable" class="table align-middle datatable dt-responsive table-check nowrap"
                                style="border-collapse: collapse; border-spacing: 0 8px; width: 100%;"
                                data-url="{{ route('books.get-data') }}"
                                width="100%">
                                <thead class="table-light">
                                    <th>No</th>
                                    <th>Cover</th>
                                    <th>Judul</th>
                                    <th>Penulis</th>
                                    <th>Kategori</th>
                                    <th>ISBN</th>
                                    <th>Stok</th>
                                    <th>Tersedia</th>
                                    <th>Actions</th>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @can('create-books')
    <div class="modal fade" id="importBooksModal" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="{{ route('books.import') }}" method="post" data-request="ajax" enctype="multipart/form-data"
                      data-success-callback="{{ route('books.index') }}">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-upload"></i> Import Data Buku</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <a href="{{ route('books.download-template') }}" target="_blank" class="btn btn-rounded shadow btn-outline-success btn-sm"><i class="fa fa-download"></i> Download Template</a>
                        </div>
                        <div class="mb-3">
                            <label for="importBooksFile" class="form-label">File <span class="text-danger">*</span></label>
                            <input type="file" name="file" id="importBooksFile" class="form-control" />
                            <p class="text-muted small mt-1">Keterangan : Upload file dengan format (.xls, .xlsx, .csv).</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-danger" type="button" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-paper-plane"></i> Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endcan
@endsection

