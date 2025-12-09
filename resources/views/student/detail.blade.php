@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('student') }}">Siswa</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-9 col-lg-12">
            <!-- Profile Card -->
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <div class="text-end mb-3">
                        <button class="btn btn-danger" data-toggle="delete"
                            data-url="{{ route('student.delete', $student->hashid) }}"
                            data-callback="{{ route('student') }}">
                            <i class="fa fa-trash-alt"></i> Hapus
                        </button>
                        <button class="btn btn-primary" data-toggle="ajax"
                            data-target="{{ route('student.edit', $student->hashid) }}">
                            <i class="fa fa-edit"></i> Edit
                        </button>
                    </div>
                    <div class="row">
                        <div class="col-sm order-2 order-sm-1">
                            <div class="d-flex align-items-start mt-3 mt-sm-0">
                                <div class="flex-shrink-0">
                                    <div class="avatar-xl me-3">
                                        <img src="{{ asset('storages/assets/images/students/'.$student->picture) }}" alt=""
                                            class="img-fluid rounded-circle d-block">
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <div>
                                        <h5 class="font-size-16 mb-1">{{ $student->name }}</h5>
                                        <p class="text-muted font-size-13">{{ $student->identity_number }}</p>
                                        <div
                                            class="d-flex flex-wrap align-items-start gap-2 gap-lg-3 text-muted font-size-13">
                                            <div><i
                                                    class="mdi mdi-card-account-phone me-1 align-middle"></i>{{ $student->phone_number }}
                                            </div>
                                            <div><i class="mdi mdi-email me-1 align-middle"></i>{{ $student->email }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Student Information Card -->
            <div class="card shadow-sm mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Informasi Siswa</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th>Nomor Identitas</th>
                                    <td>{{ $student->identity_number }}</td>
                                </tr>
                                <tr>
                                    <th>Nama</th>
                                    <td>{{ $student->name }}</td>
                                </tr>
                                <tr>
                                    <th>Jurusan</th>
                                    <td>{{ $student->major->name }}</td>
                                </tr>
                                <tr>
                                    <th>Kelas</th>
                                    <td>
                                        @php
                                            $activeClass = $student->studentClass->first();
                                        @endphp
                                        @if($activeClass && $activeClass->classGroup)
                                            {{ $activeClass->classGroup->degree->degree }}-{{ $activeClass->classGroup->name }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Jenis Kelamin</th>
                                    <td>{{ $student->gender == 'male' ? 'Laki-laki' : ($student->gender == 'female' ? 'Perempuan' : 'Lainnya') }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <th style="width: 40%">Email</th>
                                    <td>{{ $student->email }}</td>
                                </tr>
                                <tr>
                                    <th>Nomor Telp/Hp</th>
                                    <td>{{ $student->phone_number }}</td>
                                </tr>
                                <tr>
                                    <th>Nomor Telp/Hp Ortu</th>
                                    <td>{{ $student->parent_phone_number }}</td>
                                </tr>
                                <tr>
                                    <th style="vertical-align: top">Alamat</th>
                                    <td>{{ $student->address }}</td>
                                </tr>
                                <tr>
                                    <th>Tempat, Tanggal Lahir</th>
                                    <td>{{ $student->birthplace }}, {{ date('d M Y', strtotime($student->birthdate)) }}</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        @if ($student->status == 1)
                                            <span class="badge badge-soft-success">Aktif</span>
                                        @else
                                            <span class="badge badge-soft-danger">Tidak Aktif</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Activity Information -->
            @if($lastLogin || $lastActivity)
                <div class="card shadow-sm mb-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Aktivitas</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @if($lastLogin)
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm me-3">
                                            <span class="avatar-title rounded-circle bg-soft-primary text-primary font-size-20">
                                                <i class="mdi mdi-login"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="text-muted mb-1">Terakhir Login</p>
                                            <h6 class="mb-0">{{ \Carbon\Carbon::parse($lastLogin)->format('d M Y H:i') }}</h6>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if($lastActivity)
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm me-3">
                                            <span class="avatar-title rounded-circle bg-soft-success text-success font-size-20">
                                                <i class="mdi mdi-clock-outline"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="text-muted mb-1">Aktivitas Terakhir</p>
                                            <h6 class="mb-0">{{ \Carbon\Carbon::parse($lastActivity)->diffForHumans() }}</h6>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- Learning Progress -->
            <div class="card shadow-sm mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Progres Belajar</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <h6 class="mb-2"><i class="mdi mdi-calendar-check text-success me-1"></i> Kehadiran</h6>
                            <div class="progress mb-2" style="height: 25px;">
                                <div class="progress-bar bg-success" role="progressbar"
                                    style="width: {{ $attendanceRate }}%;" aria-valuenow="{{ $attendanceRate }}"
                                    aria-valuemin="0" aria-valuemax="100">
                                    {{ number_format($attendanceRate, 1) }}%
                                </div>
                            </div>
                            <small class="text-muted">Tingkat kehadiran siswa</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="mb-2"><i class="mdi mdi-video text-primary me-1"></i> Progres Video</h6>
                            <div class="progress mb-2" style="height: 25px;">
                                <div class="progress-bar bg-primary" role="progressbar"
                                    style="width: {{ $videoProgress }}%;" aria-valuenow="{{ $videoProgress }}"
                                    aria-valuemin="0" aria-valuemax="100">
                                    {{ number_format($videoProgress, 1) }}%
                                </div>
                            </div>
                            <small class="text-muted">{{ $completedVideos }} dari {{ $totalVideos }} video selesai</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Class List -->
            <div class="card shadow-sm mb-3">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex">
                            <div class="flex-grow-1">
                                <h5 class="card-title mb-0">Daftar Kelas</h5>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div>
                            <div class="row">
                                @if ($courses->count() > 0)
                                    @foreach ($courses as $item)
                                        <div class="col-xl-3">
                                            <div class="card p-1 mb-xl-0">
                                                <img src="{{ asset('storages/course-thumbnails/'.$item->thumbnail) }}" alt=""
                                                    class="card-img-top img-fluid">
                                                <div class="p-3">
                                                    <div class="d-flex align-items-start">
                                                        <div class="grow overflow-hidden">
                                                            <h5 class="font-size-15 text-truncate"><a href="#" class="text-dark">
                                                                    {{ $item->classGroup->major->short_name.' '.$item->classGroup->degree->degree.' '.$item->classGroup->name.'_'.$item->subject->name }}</a>
                                                            </h5>
                                                            <p class="font-size-13 text-muted mb-0">
                                                                Mata Pelajaran {{ $item->subject->name }}
                                                            </p>
                                                            <p class="font-size-13 text-muted mb-0">
                                                                Kelas {{ $item->classGroup->degree->degree.' '.$item->classGroup->name }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="p-3 pt-0">
                                                    <ul class="list-inline">
                                                        <li class="list-inline-item me-3">
                                                            <a href="{{ route('teacher.show', hashId($item->teacher->id)) }}" data-toggle="ajax">
                                                                {{ $item->teacher->name }}
                                                            </a>
                                                        </li>

                                                        <li class="list-inline-item me-3">
                                                            <a href="javascript: void(0);" class="text-muted">
                                                                <i class="bx bx-package align-middle text-muted me-1"></i>
                                                                {{ isset($item->basicCompetence) ? $item->basicCompetence->count() : '0' }}
                                                                Komptensi
                                                            </a>
                                                        </li>
                                                        <li class="list-inline-item me-3">
                                                            <a href="javascript: void(0);" class="text-muted">
                                                                <i class="bx bx-video-plus align-middle text-muted me-1"></i>
                                                                {{ $item->number_of_meetings }} Pertemuan
                                                            </a>
                                                        </li>
                                                    </ul>
                                                    <div>
                                                        @can('read-student-dashboard-class-detail')
                                                            <button class="btn btn-primary waves-effect wafes-primary mx-1 w-100"
                                                                type="button" data-toggle="ajax"
                                                                data-target="{{ route('students.class-detail', hashId($item->id)) }}"><i
                                                                    class="bx bx-book-open"></i> Detail
                                                                Kelas</button>
                                                        @endcan
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <img src="{{ asset('assets/images/illustration/no-data.svg') }}" class="mx-auto d-block"
                                        style="max-width: 400px" alt="">
                                    <h5 class="text-center">Tidak Ada Kelas</h5>
                                @endif
                                <!-- end col -->
                                <!-- end col -->
                            </div>
                            <!-- end row -->
                        </div>
                    </div>
                    <!-- end card body -->
                </div>
            </div>
        </div>


        <!-- Sidebar -->
        <div class="col-xl-3 col-lg-12">
            <!-- Statistics -->
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="card-title mb-3">Statistik</h6>
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body p-3">
                                    <div class="avatar-sm mx-auto mb-2">
                                        <span class="avatar-title rounded-circle bg-soft-primary text-primary font-size-20">
                                            <i class="mdi mdi-book-open-page-variant"></i>
                                        </span>
                                    </div>
                                    <h5 class="mb-1">{{ $courseCount }}</h5>
                                    <p class="text-muted mb-0 small">Mata Pelajaran</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body p-3">
                                    <div class="avatar-sm mx-auto mb-2">
                                        <span class="avatar-title rounded-circle bg-soft-success text-success font-size-20">
                                            <i class="mdi mdi-certificate"></i>
                                        </span>
                                    </div>
                                    <h5 class="mb-1">{{ $totalCertificates }}</h5>
                                    <p class="text-muted mb-0 small">Sertifikat</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body p-3">
                                    <div class="avatar-sm mx-auto mb-2">
                                        <span class="avatar-title rounded-circle bg-soft-warning text-warning font-size-20">
                                            <i class="mdi mdi-file-document-edit"></i>
                                        </span>
                                    </div>
                                    <h5 class="mb-1">{{ $totalAssignment }}</h5>
                                    <p class="text-muted mb-0 small">Total Tugas</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body p-3">
                                    <div class="avatar-sm mx-auto mb-2">
                                        <span class="avatar-title rounded-circle bg-soft-info text-info font-size-20">
                                            <i class="mdi mdi-comment-question"></i>
                                        </span>
                                    </div>
                                    <h5 class="mb-1">{{ $totalQuiz }}</h5>
                                    <p class="text-muted mb-0 small">Total Quiz</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Assignments -->
            <div class="card shadow-sm mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Daftar Tugas <span
                            class="badge bg-success ms-1">{{ $totalAssignment }}</span></h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        <div class="list-group-item">
                            <div class="row align-items-center">
                                <div class="col">
                                    <a href="{{ route('admin.student.knowledge-assignment', $student->hashid) }}" data-toggle="ajax">
                                        <strong class="mb-2">
                                            Tugas Pengetahuan
                                            <span class="badge bg-danger ms-1">{{ $knowledgeAssignmentCount }}</span>
                                        </strong>
                                        <p class="text-muted mb-0 small">Lihat semua tugas</p>
                                    </a>
                                </div>
                                <div class="col-auto">
                                    <a href="{{ route('admin.student.knowledge-assignment', $student->hashid) }}" class="setting-next-link"
                                        data-toggle="ajax">
                                        <i class="dripicons-chevron-right setting-next-arrow text-secondary"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="list-group-item">
                            <div class="row align-items-center">
                                <div class="col">
                                    <a href="{{ route('admin.student.skill-assignment', $student->hashid) }}" data-toggle="ajax">
                                        <strong class="mb-2">
                                            Tugas Keterampilan 
                                            <span class="badge bg-danger ms-1">{{ $skillAssignmentCount }}</span>
                                        </strong>
                                        <p class="text-muted mb-0 small">Lihat semua tugas</p>
                                    </a>
                                </div>
                                <div class="col-auto">
                                    <a href="{{ route('admin.student.skill-assignment', $student->hashid) }}" class="setting-next-link"
                                        data-toggle="ajax">
                                        <i class="dripicons-chevron-right setting-next-arrow text-secondary"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quizzes -->
            <div class="card shadow-sm mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Daftar Quiz <span class="badge bg-info ms-1">{{ $totalQuiz ?? 0 }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @forelse ($recentQuizzes as $quiz)
                            <div class="list-group-item">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <strong class="mb-2">{{ $quiz->title }}</strong>
                                        <p class="text-muted mb-0 mt-2 small">
                                            <i class='bx bx-book'></i> {{ $quiz->course->subject->name ?? 'Mata Pelajaran' }}
                                        </p>
                                        <p class="text-muted mb-0 small">
                                            <i class='bx bx-time-five'></i>
                                            {{ \Carbon\Carbon::parse($quiz->created_at)->format('d M Y H:i') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-3">
                                <i class='bx bx-question-mark text-muted' style="font-size: 48px;"></i>
                                <h6 class="text-muted mt-2">Tidak Ada Quiz</h6>
                            </div>
                        @endforelse

                        @if(isset($recentQuizzes) && count($recentQuizzes) > 0)
                            <div class="list-group-item text-center">
                                <a href="{{ route('admin.student.quiz', $student->hashid) }}" class="btn btn-outline-primary waves-effect" data-toggle="ajax">
                                    <i class='bx bx-list-ul me-1'></i>
                                    Lihat Semua Quiz
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Library -->
            <div class="card shadow-sm mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">E-Library <span class="badge bg-info ms-1">{{ $totalBooks ?? 0 }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        <div class="list-group-item">
                            <div class="row align-items-center">
                                <div class="col">
                                    <strong class="mb-2">Katalog Buku <span
                                            class="badge bg-primary ms-1">{{ $availableBooks ?? 0 }}</span></strong>
                                    <p class="text-muted mb-0 small">Buku yang tersedia</p>
                                </div>
                            </div>
                        </div>
                        <div class="list-group-item">
                            <div class="row align-items-center">
                                <div class="col">
                                    <strong class="mb-2">Peminjaman <span
                                            class="badge bg-warning ms-1">{{ $myLoans ?? 0 }}</span></strong>
                                    <p class="text-muted mb-0 small">Daftar peminjaman buku</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('student.partials.modal-rfid')
@endsection