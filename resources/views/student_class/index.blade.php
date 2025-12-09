@extends('layouts.ajax')
@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('content')
    <input type="hidden" id="current-study-year-hashid" value="{{ $currentStudyYear->hashid ?? '' }}">
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="row align-items-end">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="">Tahun Ajaran</label>
                        <select name="study_year_id" id="study_year_id" class="form-control js-choices filter-form">
                            @foreach ($studyYears as $item)
                                <option value="{{ $item->hashid }}" {{ isset($currentStudyYear) && $currentStudyYear->id == $item->id ? 'selected' : '' }}>
                                    {{ $item->year . '/' . ($item->year + 1) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-8 text-end">
                    @can('read-student-classes')
                        <a href="{{ route('student-classes.export') }}{{ isset($currentStudyYear) ? '?study_year_id=' . $currentStudyYear->hashid : '' }}" id="export-btn" class="btn btn-success waves-effect waves-light"><i class="fa fa-download"></i> Export Excel</a>
                    @endcan
                </div>
            </div>
        </div>
    </div>
    <div class="card shadow-sm mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Kelola Data Siswa Aktif</h5>
        </div>
        <div class="card-body">
            <table id="dataTable" class="table align-middle datatable dt-responsive table-check nowrap"
                style="border-collapse: collapse; border-spacing: 0 8px; width: 100%;"
                data-url="{{ route('student-classes.getData') }}" width="100%">
                <thead class="table-light">
                    <th>No</th>
                    <th>Tingkat</th>
                    <th>Jurusan</th>
                    <th>Kelas</th>
                    <th>Jumlah Siswa</th>
                    <th></th>
                </thead>
            </table>
        </div><!-- end card-body -->
    </div>
    @include('student_class.partials.student_class')
@endsection
