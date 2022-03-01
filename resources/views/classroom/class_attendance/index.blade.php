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
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                {{-- <label for="month">Bulan</label> --}}
                                <select name="month" id="month" class="form-control">
                                    <option value="01" {{ date('m') == '01' ? 'selected' : '' }}>Januari</option>
                                    <option value="02" {{ date('m') == '02' ? 'selected' : '' }}>Februari</option>
                                    <option value="03" {{ date('m') == '03' ? 'selected' : '' }}>Maret</option>
                                    <option value="04" {{ date('m') == '04' ? 'selected' : '' }}>April</option>
                                    <option value="05" {{ date('m') == '05' ? 'selected' : '' }}>Mei</option>
                                    <option value="06" {{ date('m') == '06' ? 'selected' : '' }}>Juni</option>
                                    <option value="07" {{ date('m') == '07' ? 'selected' : '' }}>Juli</option>
                                    <option value="08" {{ date('m') == '08' ? 'selected' : '' }}>Agustus</option>
                                    <option value="09" {{ date('m') == '09' ? 'selected' : '' }}>September</option>
                                    <option value="10" {{ date('m') == '10' ? 'selected' : '' }}>Oktober</option>
                                    <option value="11" {{ date('m') == '11' ? 'selected' : '' }}>November</option>
                                    <option value="12" {{ date('m') == '12' ? 'selected' : '' }}>Desember</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                {{-- <label for="year">Tahun</label> --}}
                                <select name="year" id="year" class="form-control js-choices">
                                    @foreach ($studyYears as $studyYear)
                                        <option value="{{ $studyYear->year }}" {{ $studyYear->status == 1 ? 'selected' : '' }}>{{ $studyYear->year }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                {{-- <label for="search">Cari Nama/NISN Siswa</label> --}}
                                <input type="text" name="search" id="search" class="form-control" placeholder="Cari Nama/NISN Siswa" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                {{-- <label for="">aa</label> --}}
                                <button type="button" id="print" class="form-control btn btn-primary waves-effect wafes-primary"><i class="fa fa-search"></i> Tampilkan</button>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-2">
                            <div class="form-group">
                                <button type="button" id="print-excel" class="form-control btn btn-success waves-effect wafes-primary"><i class="fa fa-file-excel"></i> Cetak</button>
                            </div>
                        </div>
                    </div>
                    @php
                        use Carbon\Carbon;
                        use App\Models\Attendace;
                        $date = '';
                    @endphp
                    <div class="row mt-5">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table table-bordered text-center">
                                    <thead class="bg-primary text-white">
                                        <tr>
                                            <th class="fs-6">No</th>
                                            <th class="fs-6">Nama</th>
                                            @for ($i = 1; $i <= $daysInMonth; $i++)
                                                @php
                                                    $date = '2022' . '-' . '02' . '-' . $i . ' 23:59:59';
                                                    $dateFormat = Carbon::parse($date)->locale('id')->isoFormat('LL');
                                                @endphp
                                                <th style="min-width: 150px" class="fs-6">{{ $dateFormat }}</th>
                                            @endfor
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($students as $student)
                                        @php
                                            $attendances = Attendace::whereCourseIdAndStudentIdAndStudyYearIdAndSemester(getClassroomInfo()->id, $student->id, getStudyYear()->id, getStudyYear()->semester);
                                            $studentAttendances = $attendances->get();
                                        @endphp
                                        <tr>
                                            <th class="fs-6">{{ $loop->iteration }}</th>
                                            <th style="min-width: 150px" class="fs-6">{{ $student->name }}</th>
                                            @for ($i = 1; $i <= $daysInMonth; $i++)
                                                {{-- @php
                                                    $date = '2022' . '-' . '02' . '-' . $i . ' 23:59:59';
                                                    $dateFormat = Carbon::parse($date)->locale('id')->isoFormat('LL');
                                                @endphp --}}
                                                @if (isset($attendances) && $attendances->count() > 0)
                                                    {{-- @foreach ($attendances->get() as $attendance) --}}
                                                        @php
                                                            if (isset($studentAttendances) && isset($studentAttendances[$i - 1])) {
                                                                $date = '2022' . '-' . '02' . '-' . $i . ' 23:59:59';
                                                                $dateFormat = Carbon::parse($date)->locale('id')->isoFormat('LL');
                                                                $dateFormatStudent = Carbon::parse($studentAttendances[$i - 1]->date . ' 23:59:59')->locale('id')->isoFormat('LL');
                                                                // dd($studentAttendances[$i - 1]);
                                                            }
                                                        @endphp
                                                        @if (isset($studentAttendances) && isset($studentAttendances[$i - 1]))
                                                            @if (isset($dateFormatStudent) && $dateFormat == $dateFormatStudent)
                                                                @if ($studentAttendances[$i - 1]->status == 'present')
                                                                    <th style="min-width: 100px" class="fs-6">H</th>
                                                                @elseif($studentAttendances[$i - 1]->status == 'permission')
                                                                    <th style="min-width: 100px" class="fs-6">I</th>
                                                                @elseif($studentAttendances[$i - 1]->status == 'sick')
                                                                    <th style="min-width: 100px" class="fs-6">S</th>
                                                                @elseif($studentAttendances[$i - 1]->status == 'absent')
                                                                    <th style="min-width: 100px" class="fs-6">A</th>
                                                                @elseif($studentAttendances[$i - 1]->status == 'late')
                                                                    <th style="min-width: 100px" class="fs-6">T</th>
                                                                @elseif($studentAttendances[$i - 1]->status == 'forget')
                                                                    <th style="min-width: 100px" class="fs-6">LA</th>
                                                                @elseif($studentAttendances[$i - 1]->status == 'holiday')
                                                                    <th style="min-width: 100px" class="fs-6">L</th>
                                                                @else
                                                                    <th style="min-width: 100px" class="fs-6">-</th>
                                                                @endif
                                                            @else
                                                                <th style="min-width: 100px" class="fs-6">-</th>
                                                            @endif
                                                        @else
                                                            <th style="min-width: 100px" class="fs-6">-</th>
                                                        @endif
                                                        {{-- @if ($dateFormatStudent == $dateFormat) --}}
                                                        {{-- @else --}}
                                                        {{-- @endif --}}
                                                    {{-- @endforeach --}}
                                                @else
                                                    <th style="min-width: 100px" class="fs-6">-</th>
                                                @endif
                                            @endfor
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="mt-1">
                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                    <td width="1px"><span class="text-danger">*</span>Keterangan</td>
                                    <td width="1px">:</td>
                                    <td>H / Hadir, I / Izin, S / Sakit, A / Alpha, T / Terlambat, LA / Lupa Absen, L / Libur</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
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
