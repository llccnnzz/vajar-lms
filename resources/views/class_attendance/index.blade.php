@extends('layouts.ajax')
@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"
                data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('content')
    <div class="mb-4">
        <div class="d-flex justify-content-between">
            <div class="text-start">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-light waves-effect mr-2 waves-light" data-toggle="ajax"><i class="fa fa-arrow-left"></i> Kembali</a>
            </div>
            <div class="text-end">
                <button type="button" class="btn btn-light btn-export-excel waves-effect mr-2 waves-light" id="btnExportExcel">
                    <i class="fa fa-file-excel"></i> Cetak Excel
                </button>
                <button type="button" class="btn btn-light btn-export-pdf waves-effect waves-light" id="btnExportPdf">
                    <i class="fa fa-file-pdf"></i> Cetak PDF
                </button>
            </div>
        </div>
    </div>
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="">Tahun Ajaran</label>
                        <select name="year" class="form-control js-choices" id="year">
                            <option value="">Pilih Tahun Ajaran</option>
                            @foreach ($studyYear as $item)
                                <option value="{{ $item->hashid }}">{{ $item->year . '/' . ($item->year + 1) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="">Semester</label>
                        <select name="semester" class="form-control js-choices" id="semester">
                            <option value="">Pilih Semester</option>
                            <option value="1">Ganjil</option>
                            <option value="2">Genap</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="">Kelas</label>
                        <select name="class_group" class="form-control js-choices" id="class_group">
                            <option value="">Pilih Kelas</option>
                            @foreach ($classGroup as $item)
                                <option value="{{ $item->hashid }}">
                                    {{ '(' . $item->degree->degree . ')  ' . $item->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="">Pelajaran</label>
                        <select name="course" class="form-control js-choices" id="course">
                            <option value="">Pilih Pelajaran</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="no-data">
                <img src="{{ asset('assets/images/illustration/empty.svg') }}" class="mx-auto d-block"
                    style="max-width: 400px" alt="">
                <h4 class="text-center">Opps! Tidak ada data untuk ditampilkan</h4>
            </div>
            <div class="d-none" id="viewData"></div>
        </div><!-- end card-body -->
    </div>

    <!-- Export Modal -->
    <div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exportModalLabel">
                        <i class="mdi mdi-file me-2" id="modal-icon"></i><span id="modal-title-text">Pilih Kelas dan Pelajaran untuk Export</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <i class="mdi mdi-information me-2"></i>
                        <span id="modal-info-text">Pilih satu atau lebih kelas dan pelajaran untuk export.</span>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                    <input type="hidden" name="year" id="modal-year">
                    <input type="hidden" name="semester" id="modal-semester">

                    <div class="row">
                        <!-- Classes Selection -->
                        <div class="col-md-6">
                            <h6 class="mb-3">Kelas</h6>
                            <div class="form-check mb-2 border-bottom pb-2">
                                <input class="form-check-input" type="checkbox" id="selectAllClasses">
                                <label class="form-check-label fw-bold" for="selectAllClasses">
                                    Pilih Semua Kelas
                                </label>
                            </div>
                            <div id="classListContainer" style="max-height: 300px; overflow-y: auto;">
                                <div id="classList">
                                    @foreach ($classGroup as $item)
                                        <div class="form-check mb-2">
                                            <input class="form-check-input class-checkbox" type="checkbox" name="classes[]" value="{{ $item->hashid }}" id="modal-class-{{ $item->id }}">
                                            <label class="form-check-label" for="modal-class-{{ $item->id }}">
                                                {{ '(' . $item->degree->degree . ')  ' . $item->name }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Courses Selection -->
                        <div class="col-md-6">
                            <h6 class="mb-3">Pelajaran</h6>
                            <div class="form-check mb-2 border-bottom pb-2">
                                <input class="form-check-input" type="checkbox" id="selectAllCourses">
                                <label class="form-check-label fw-bold" for="selectAllCourses">
                                    Pilih Semua Pelajaran
                                </label>
                            </div>
                            <div id="courseListContainer" style="max-height: 300px; overflow-y: auto;">
                                <div id="courseList">
                                    <p class="text-muted">Pilih kelas terlebih dahulu</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">
                        <i class="mdi mdi-close me-1"></i>Batal
                    </button>
                    <button type="button" class="btn btn-primary waves-effect waves-light" id="btnConfirmExport">
                        <i class="mdi mdi-file me-1" id="btn-icon"></i><span id="btn-text">Export</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
