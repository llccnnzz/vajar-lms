@extends('layouts.ajax')
@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('classroom.home', ['course' => hashId(getClassroomInfo()->id)]) }}"
                data-toggle="ajax">{{ getClassroomInfo()->classGroup->degree->degree .' ' .getClassroomInfo()->classGroup->name .'_' .getClassroomInfo()->subject->name }}</a>
        </li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('content')
    <div class="card shadow-sm mb-3">
        <div class="card-header">
            <!-- Nav tabs -->
            <ul class="nav nav-pills nav-justified" role="tablist">
                <li class="nav-item waves-effect waves-light">
                    <a class="nav-link active" data-bs-toggle="tab" href="#class-attendance-recap" role="tab" aria-selected="true">
                        <span class="d-block d-sm-none"><i class="fa fa-print"></i></span>
                        <span class="d-none d-sm-block">Rekap Absensi Kelas</span> 
                    </a>
                </li>
                <li class="nav-item waves-effect waves-light">
                    <a class="nav-link" data-bs-toggle="tab" href="#class-attendance" role="tab" aria-selected="false">
                        <span class="d-block d-sm-none"><i class="fa fa-file-alt"></i></span>
                        <span class="d-none d-sm-block">Absensi Kelas</span> 
                    </a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <!-- Tab panes -->
            <div class="tab-content p-3 text-muted">
                <div class="tab-pane active" id="class-attendance-recap" role="tabpanel">
                    <div class="mb-4">
                        <div class="text-end">
                            <a href="" id="printExcel" target="_blank" class="btn btn-light btn-export-excel waves-effect mr-2 waves-light"><i
                                    class="fa fa-file-excel"></i>
                                Cetak
                                Excel</a>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="">Tahun Ajaran</label>
                                <select name="year" class="form-control js-choices" id="year">
                                    <option value="">Pilih Tahun Ajaran</option>
                                    @foreach ($studyYears as $item)
                                        <option value="{{ $item->hashid }}">{{ $item->year . '/' . ($item->year + 1) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="">Bulan</label>
                                <select name="month" class="form-control" id="month">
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
                                <label for="">Cari Nama/NISN Siswa</label>
                                <input type="text" class="form-control" id="filter" name="filter" autocomplete="off" placeholder="Cari Nama/NISN Siswa">
                            </div>
                        </div>
                    </div>
                    <div class="no-data">
                        <img src="{{ asset('assets/images/illustration/empty.svg') }}" class="mx-auto d-block"
                            style="max-width: 400px" alt="">
                        <h4 class="text-center">Opps! Tidak ada data untuk ditampilkan</h4>
                    </div>
                    <div class="d-none" id="viewData"></div>
                </div>
                <div class="tab-pane" id="class-attendance" role="tabpanel">
                    <p class="mb-0">
                        Food truck fixie locavore, accusamus mcsweeney's marfa nulla
                        single-origin coffee squid. Exercitation +1 labore velit, blog
                        sartorial PBR leggings next level wes anderson artisan four loko
                        farm-to-table craft beer twee. Qui photo booth letterpress,
                        commodo enim craft beer mlkshk aliquip jean shorts ullamco ad
                        vinyl cillum PBR. Homo nostrud organic, assumenda labore
                        aesthetic magna 8-bit.
                    </p>
                </div>
            </div>
        </div><!-- end card-body -->
    </div>
@endsection
