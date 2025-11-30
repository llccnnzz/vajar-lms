@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('ebook.dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('title')
    E-Book
@endsection

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col">
                                <h4 class="card-title">Data E-Book</h4>
                            </div>
                            @can('create-ebooks')
                                <div class="col-auto">
                                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importEbooksModal">
                                        <i class="mdi mdi-upload me-1"></i> Import
                                    </button>
                                    <a href="{{ route('ebooks.create') }}" class="btn btn-primary" data-toggle="ajax">
                                        <i class="mdi mdi-plus me-1"></i> Tambah E-Book
                                    </a>
                                </div>
                            @endcan
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="dataTable" class="table align-middle datatable dt-responsive table-check nowrap"
                                style="border-collapse: collapse; border-spacing: 0 8px; width: 100%;"
                                data-url="{{ route('ebooks.get-data') }}"
                                width="100%">
                                <thead class="table-light">
                                    <th>No</th>
                                    <th>Cover</th>
                                    <th>Judul</th>
                                    <th>Penulis</th>
                                    <th>Kategori</th>
                                    <th>ISBN</th>
                                    <th>Format</th>
                                    <th>Ukuran</th>
                                    <th>Actions</th>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @can('create-ebooks')
    <div class="modal fade" id="importEbooksModal" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="{{ route('ebooks.import') }}" method="post" data-request="ajax" enctype="multipart/form-data"
                      data-success-callback="{{ route('ebooks.index') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-upload"></i> Import Data E-Book</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <a href="{{ route('ebooks.download-template') }}" target="_blank" class="btn btn-rounded shadow btn-outline-success btn-sm"><i class="fa fa-download"></i> Download Template</a>
                        </div>
                        <div class="mb-3">
                            <label for="importEbooksFile" class="form-label">File <span class="text-danger">*</span></label>
                            <input type="file" name="file" id="importEbooksFile" class="form-control" />
                            <p class="text-muted small mt-1">Keterangan : Upload file dengan format (.xls, .xlsx, .csv).</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-danger" type="button" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary waves-effect waves-light"><i class="fa fa-paper-plane"></i> Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endcan
@endsection

