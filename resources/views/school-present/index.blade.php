@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('content')

<div class="mb-4">
    <div class="text-end">
        <button type="button" class="btn btn-light btn-export-excel waves-effect mr-2 waves-light" id="btnExportExcel">
            <i class="fa fa-file-excel"></i> Cetak Excel
        </button>
        <button type="button" class="btn btn-light btn-export-pdf waves-effect waves-light" id="btnExportPdf">
            <i class="fa fa-file-pdf"></i> Cetak PDF
        </button>
    </div>
</div>
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-4">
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
            <div class="col-md-4">
                <div class="form-group">
                    <label for="">Bulan</label>
                    <select name="month" class="form-control js-choices" id="month">
                        <option value="">Pilih Bulan</option>
                        <option value="1">Januari</option>
                        <option value="2">Februari</option>
                        <option value="3">Maret</option>
                        <option value="4">April</option>
                        <option value="5">Mei</option>
                        <option value="6">Juni</option>
                        <option value="7">Juli</option>
                        <option value="8">Agustus</option>
                        <option value="9">September</option>
                        <option value="10">Oktober</option>
                        <option value="11">November</option>
                        <option value="12">Desember</option>
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="">Kelas</label>
                    <select name="course" class="form-control js-choices" id="class_group">
                        <option value="">Pilih Kelas</option>
                        @foreach ($classGroup as $item)
                            <option value="{{ $item->hashid }}">
                                {{ '(' . $item->degree->degree . ')  ' . $item->name }}
                            </option>
                        @endforeach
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
            <form action="" method="GET" id="formExport" target="_blank">
                <div class="modal-header">
                    <h5 class="modal-title" id="exportModalLabel">
                        <i class="mdi mdi-file me-2" id="modal-icon"></i><span id="modal-title-text">Pilih Bulan dan Kelas untuk Export</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <i class="mdi mdi-information me-2"></i>
                        <span id="modal-info-text">Pilih satu atau lebih bulan dan kelas untuk export.</span>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                    <input type="hidden" name="year" id="modal-year">

                    <div class="row">
                        <!-- Months Selection -->
                        <div class="col-md-6">
                            <h6 class="mb-3">Bulan</h6>
                            <div class="form-check mb-2 border-bottom pb-2">
                                <input class="form-check-input" type="checkbox" id="selectAllMonths">
                                <label class="form-check-label fw-bold" for="selectAllMonths">
                                    Pilih Semua Bulan
                                </label>
                            </div>
                            <div id="monthListContainer" style="max-height: 300px; overflow-y: auto;">
                                <div id="monthList">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input month-checkbox" type="checkbox" name="months[]" value="1" id="month-1">
                                        <label class="form-check-label" for="month-1">Januari</label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input month-checkbox" type="checkbox" name="months[]" value="2" id="month-2">
                                        <label class="form-check-label" for="month-2">Februari</label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input month-checkbox" type="checkbox" name="months[]" value="3" id="month-3">
                                        <label class="form-check-label" for="month-3">Maret</label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input month-checkbox" type="checkbox" name="months[]" value="4" id="month-4">
                                        <label class="form-check-label" for="month-4">April</label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input month-checkbox" type="checkbox" name="months[]" value="5" id="month-5">
                                        <label class="form-check-label" for="month-5">Mei</label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input month-checkbox" type="checkbox" name="months[]" value="6" id="month-6">
                                        <label class="form-check-label" for="month-6">Juni</label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input month-checkbox" type="checkbox" name="months[]" value="7" id="month-7">
                                        <label class="form-check-label" for="month-7">Juli</label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input month-checkbox" type="checkbox" name="months[]" value="8" id="month-8">
                                        <label class="form-check-label" for="month-8">Agustus</label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input month-checkbox" type="checkbox" name="months[]" value="9" id="month-9">
                                        <label class="form-check-label" for="month-9">September</label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input month-checkbox" type="checkbox" name="months[]" value="10" id="month-10">
                                        <label class="form-check-label" for="month-10">Oktober</label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input month-checkbox" type="checkbox" name="months[]" value="11" id="month-11">
                                        <label class="form-check-label" for="month-11">November</label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input month-checkbox" type="checkbox" name="months[]" value="12" id="month-12">
                                        <label class="form-check-label" for="month-12">Desember</label>
                                    </div>
                                </div>
                            </div>
                        </div>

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
                                            <input class="form-check-input class-checkbox" type="checkbox" name="classes[]" value="{{ $item->hashid }}" id="class-{{ $item->id }}">
                                            <label class="form-check-label" for="class-{{ $item->id }}">
                                                {{ '(' . $item->degree->degree . ')  ' . $item->name }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">
                        <i class="mdi mdi-close me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-primary waves-effect waves-light" id="btnConfirmExport">
                        <i class="mdi mdi-file me-1" id="btn-icon"></i><span id="btn-text">Export</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection