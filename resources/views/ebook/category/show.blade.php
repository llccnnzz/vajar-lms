@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('librarian.dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('ebook-categories.index') }}" data-toggle="ajax">Kategori Buku</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('title')
    Detail Kategori Buku
@endsection

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Detail Kategori Buku</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="150">Nama Kategori</th>
                                        <td>{{ $ebookCategory->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Jumlah Buku</th>
                                        <td>{{ $ebookCategory->books()->count() }} buku</td>
                                    </tr>
                                    <tr>
                                        <th>Dibuat</th>
                                        <td>{{ $ebookCategory->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Diperbarui</th>
                                        <td>{{ $ebookCategory->updated_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        @if($ebookCategory->description)
                            <div class="row mt-3">
                                <div class="col-12">
                                    <h5>Deskripsi</h5>
                                    <p>{{ $ebookCategory->description }}</p>
                                </div>
                            </div>
                        @endif

                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('ebook-categories.index') }}" class="btn btn-secondary" data-toggle="ajax">
                                        <i class="mdi mdi-arrow-left me-1"></i> Kembali
                                    </a>
                                    @can('update-ebook-categories')
                                        <a href="{{ route('ebook-categories.edit', $ebookCategory->hashid) }}" class="btn btn-warning" data-toggle="ajax">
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
