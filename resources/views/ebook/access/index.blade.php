@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('ebooks.index') }}" data-toggle="ajax">E-Book</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('title')
    Manajemen Akses E-Book
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">Manajemen Akses E-Book</h4>
                            <div>
                                <select id="statusFilter" class="form-select form-select-sm">
                                    <option value="all">Semua Status</option>
                                    <option value="pending" selected>Menunggu</option>
                                    <option value="approved">Disetujui</option>
                                    <option value="rejected">Ditolak</option>
                                    <option value="expired">Expired</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="accessTable" class="table align-middle datatable dt-responsive table-check nowrap"
                                style="border-collapse: collapse; border-spacing: 0 8px; width: 100%;"
                                data-url="{{ route('ebook.access.data') }}"
                                width="100%">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Pengguna</th>
                                        <th>E-Book</th>
                                        <th>Tgl Akses</th>
                                        <th>Tgl Berakhir</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tolak Akses E-Book</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="rejectForm">
                        @csrf
                        <input type="hidden" id="rejectAccessId" name="access_id">
                        <div class="mb-3">
                            <label for="rejectReason" class="form-label">Alasan Penolakan</label>
                            <textarea class="form-control" id="rejectReason" name="reason" rows="3" 
                                placeholder="Masukkan alasan penolakan (opsional)"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger waves-effect waves-light" id="confirmReject">
                        <i class="mdi mdi-close me-1"></i> Tolak
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
