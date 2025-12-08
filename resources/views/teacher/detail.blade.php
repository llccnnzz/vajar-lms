@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">E - Learning</li>
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('teacher') }}" data-toggle="ajax">Guru</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-9 col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm order-2 order-sm-1">
                            <div class="d-flex align-items-start mt-3 mt-sm-0">
                                <div class="flex-shrink-0">
                                    <div class="avatar-xl me-3">
                                        <img src="{{ asset('storages/assets/images/teachers/'.$teacher->picture) }}" alt=""
                                            class="img-fluid rounded-circle d-block">
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <div>
                                        <h5 class="font-size-16 mb-1">{{ $teacher->name }}</h5>
                                        <p class="text-muted font-size-13">{{ $teacher->identity_number }}</p>

                                        <div
                                            class="d-flex flex-wrap align-items-start gap-2 gap-lg-3 text-muted font-size-13">
                                            <div><i
                                                    class="mdi mdi-phone me-1 text-success align-middle"></i>{{ $teacher->phone_number }}
                                            </div>
                                            <div><i
                                                    class="mdi mdi-mail me-1 text-success align-middle"></i>{{ $teacher->email }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-auto order-1 order-sm-2">
                            <div class="d-flex align-items-start justify-content-end gap-2">
                                <div>
                                    <button type="button" data-toggle="ajax"
                                        data-target="{{ route('teacher.edit', ['teacher' => hashId($teacher->id)]) }}"
                                        class="btn btn-soft-light"><i class="mdi mdi-account-edit-outline me-1"></i>
                                        Edit Profile</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <ul class="nav nav-tabs-custom card-header-tabs border-top mt-4" id="pills-tab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link px-3" data-bs-toggle="tab" href="#statistics" role="tab">Statistik</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link px-3" data-bs-toggle="tab" href="#classes" role="tab">Daftar Kelas</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link px-3 active" data-bs-toggle="tab" href="#overview" role="tab">Riwayat
                                Mengajar</a>
                        </li>
                    </ul>
                </div>
                <!-- end card body -->
            </div>
            <!-- end card -->

            <div class="tab-content">
                <div class="tab-pane active" id="overview" role="tabpanel">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Riwayat Mengajar</h5>
                        </div>
                        <div class="card-body">
                            <div>
                                <div class="pb-3">
                                    <div class="row">
                                        <div class="col-xl-12">
                                            <table id="dataTable"
                                                class="table align-middle datatable dt-responsive table-check nowrap"
                                                style="border-collapse: collapse; border-spacing: 0 8px; width: 100%;"
                                                data-url="{{ route('teacher.getHistoryData', ['teacher' => hashId($teacher->id)]) }}"
                                                width="100%">
                                                <thead class="table-light">
                                                    <th>No</th>
                                                    <th>Nama Course</th>
                                                    <th>Kelas</th>
                                                    <th>Tahun Ajaran</th>
                                                    <th>Status</th>
                                                </thead>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end card body -->
                    </div>
                    <!-- end card -->
                </div>
                <!-- end tab pane -->

                <div class="tab-pane" id="classes" role="tabpanel">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Daftar Kelas (Tahun Ajaran Aktif)</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @if ($courses->count() > 0)
                                    @foreach ($courses as $item)
                                        <div class="col-xl-4 col-md-6">
                                            <div class="card p-1 mb-3">
                                                <img src="{{ asset('storages/course-thumbnails/' . $item->thumbnail) }}" alt=""
                                                    class="card-img-top img-fluid">
                                                <div class="p-3">
                                                    <div class="d-flex align-items-start">
                                                        <div class="flex-grow-1 overflow-hidden">
                                                            <h5 class="font-size-15 text-truncate">
                                                                <a href="{{ route('course.detail', ['course' => hashId($item->id)]) }}" 
                                                                   data-toggle="ajax" class="text-dark">
                                                                    {{ $item->classGroup->major->short_name .' ' .$item->classGroup->degree->degree .' ' .$item->classGroup->name .'_' .$item->subject->name }}
                                                                </a>
                                                            </h5>
                                                            <p class="font-size-13 text-muted mb-0">
                                                                Mata Pelajaran {{ $item->subject->name }}
                                                                Kelas {{ $item->classGroup->degree->degree . ' ' . $item->classGroup->name }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="p-3 pt-0">
                                                    <ul class="list-inline mb-2">
                                                        <li class="list-inline-item me-3">
                                                            <span class="text-muted">
                                                                <i class="bx bx-group align-middle text-muted me-1"></i>
                                                                {{ isset($item->classGroup->studentClass)? $item->classGroup->studentClass->where('study_year_id', getStudyYear()->id)->count(): '0' }}
                                                                Siswa
                                                            </span>
                                                        </li>
                                                        <li class="list-inline-item me-3">
                                                            <span class="text-muted">
                                                                <i class="bx bx-package align-middle text-muted me-1"></i>
                                                                {{ isset($item->basicComptence) ? $item->basicComptence->count() : '0' }}
                                                                KD
                                                            </span>
                                                        </li>
                                                        <li class="list-inline-item">
                                                            <span class="text-muted">
                                                                <i class="bx bx-award align-middle text-muted me-1"></i>
                                                                {{ $item->subject->grade }} KKM
                                                            </span>
                                                        </li>
                                                    </ul>
                                                    <p class="text-muted mb-3">
                                                        {{ substr($item->description, 0, 80) }}
                                                        {{ strlen($item->description) > 80 ? '...' : '' }}
                                                    </p>
                                                    <div>
                                                        @if ($item->status == 'open')
                                                            <span class="badge bg-success"><i class="mdi mdi-lock-open me-1"></i>Kelas Dibuka</span>
                                                        @elseif ($item->status == 'close')
                                                            <span class="badge bg-secondary"><i class="mdi mdi-lock me-1"></i>Kelas Ditutup</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="col-12">
                                        <div class="text-center py-5">
                                            <img src="{{ asset('assets/images/illustration/no-data.svg') }}" 
                                                class="mx-auto d-block" style="max-width: 300px" alt="">
                                            <h5 class="text-muted mt-3">Tidak ada kelas di tahun ajaran aktif</h5>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end tab pane -->

                <div class="tab-pane" id="statistics" role="tabpanel">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Statistik Tahun Ajaran Aktif</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card border shadow-none">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm flex-shrink-0">
                                                    <span
                                                        class="avatar-title bg-soft-primary text-primary rounded-circle fs-3">
                                                        <i class="mdi mdi-book-education"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <p class="text-muted mb-1">Mata Pelajaran</p>
                                                    <h4 class="mb-0">{{ $courseCount }}</h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="card border shadow-none" style="cursor: pointer;" 
                                         onclick="document.querySelector('a[href=\'#classes\']').click()">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm flex-shrink-0">
                                                    <span
                                                        class="avatar-title bg-soft-success text-success rounded-circle fs-3">
                                                        <i class="mdi mdi-google-classroom"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <p class="text-muted mb-1">Kelas</p>
                                                    <h4 class="mb-0">{{ $classCount }}</h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="card border shadow-none">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm flex-shrink-0">
                                                    <span class="avatar-title bg-soft-info text-info rounded-circle fs-3">
                                                        <i class="mdi mdi-account-group"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <p class="text-muted mb-1">Siswa</p>
                                                    <h4 class="mb-0">{{ $studentCount }}</h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="card border shadow-none">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm flex-shrink-0">
                                                    <span
                                                        class="avatar-title bg-soft-warning text-warning rounded-circle fs-3">
                                                        <i class="mdi mdi-school"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <p class="text-muted mb-1">Jurusan</p>
                                                    <h4 class="mb-0">{{ $majorCount }}</h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Statistik Perpustakaan</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="card border shadow-none">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm flex-shrink-0">
                                                    <span
                                                        class="avatar-title bg-soft-primary text-primary rounded-circle fs-3">
                                                        <i class="mdi mdi-book-multiple"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <p class="text-muted mb-1">Total Buku</p>
                                                    <h4 class="mb-0">{{ $totalBooks }}</h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card border shadow-none">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm flex-shrink-0">
                                                    <span
                                                        class="avatar-title bg-soft-success text-success rounded-circle fs-3">
                                                        <i class="mdi mdi-book-check"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <p class="text-muted mb-1">Buku Tersedia</p>
                                                    <h4 class="mb-0">{{ $availableBooks }}</h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card border shadow-none">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm flex-shrink-0">
                                                    <span class="avatar-title bg-soft-info text-info rounded-circle fs-3">
                                                        <i class="mdi mdi-book-open-page-variant"></i>
                                                    </span>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <p class="text-muted mb-1">Peminjaman Aktif</p>
                                                    <h4 class="mb-0">{{ $myLoans }}</h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end tab pane -->
            </div>
            <!-- end tab content -->
        </div>
        <!-- end col -->

        <div class="col-xl-3 col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-3">Informasi Pribadi</h5>
                </div>
                <div class="card-body">
                    <div>
                        <ul class="list-unstyled mb-0">
                            <li>
                                <a href="#" class="py-1 d-block text-muted"><i
                                        class="mdi mdi-gender-male-female text-primary me-1"></i>
                                    {{ $teacher->gender == 'male' ? 'Laki-Laki' : ($teacher->gender == 'female' ? 'Perempuan' : 'Lainnya') }}</a>
                            </li>
                            <li class="mt-1">
                                <a href="#" class="py-1 d-block text-muted"><i
                                        class="mdi mdi-calendar-account-outline text-primary me-1"></i>
                                    {{ $teacher->birthplace.', '.$teacher->birthdate }}</a>
                            </li>
                            <li class="mt-1">
                                <a href="#" class="py-1 d-block text-muted"><i
                                        class="mdi mdi-calendar-arrow-left text-primary me-1"></i>
                                    {{ $teacher->year_of_entry }}</a>
                            </li>
                            <li class="mt-1">
                                <a href="#" class="py-1 d-block text-muted"><i
                                        class="mdi mdi-book-education-outline text-primary me-1"></i>
                                    {{ $teacher->last_education }}</a>
                            </li>
                            <li class="mt-1">
                                <a href="#" class="py-1 d-block text-muted"><i
                                        class="mdi mdi-map-marker text-primary me-1"></i>
                                    {{ $teacher->address }}</a>
                            </li>
                            <li class="mt-1">
                                <a href="#" class="py-1 d-block text-muted"><i
                                        class="mdi mdi-account-check text-primary me-1"></i>
                                    {{ $teacher->status == true ? 'Aktif' : 'Tidak Aktif' }}</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- end card body -->
            </div>
            <!-- end card -->
        </div>
        <!-- end col -->
    </div>
@endsection