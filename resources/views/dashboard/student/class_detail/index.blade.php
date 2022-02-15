@extends('layouts.ajax')
@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('students.dashboard') }}" data-toggle="ajax">Dashboard</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('content')
    <div class="align-content-left mb-4">
        <button class="btn btn-danger waves-effect waves-danger mx-1" type="button" data-toggle="ajax" data-target="{{ route('students.dashboard') }}"><i class="fa fa-arrow-left"></i> Back</button>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="row">
                <div class="col-md-6">
                    <div class="card card-primary mb-2">
                        <div class="card-header">
                            <h4>Mata Pelajaran</h4>
                        </div>
                        <div class="card-body">
                            {{-- <img src="{{ asset('assets/images/users/' . getInfoLogin()->picture) }}" width="130" alt=""
                                class="img-fluid rounded-circle mx-auto d-block">
                            <div class="author-box-details mt-2">
                                <div class="author-box-name mb-3">
                                    <h5 class="text-center">{{ getInfoLogin()->userable->name }}</h6>
                                </div>
                                <div class="mb-2 mt-2 row">
                                    <button data-toggle="ajax" data-target="{{ route('students.profile.update') }}"
                                        class="btn btn-block btn-outline-primary mt-2"><i class="fa fa-user"></i> Ganti
                                        Profil</button>
                                    <button data-toggle="ajax"
                                        data-target="{{ route('students.update-password', Hashids::encode(getInfoLogin()->id)) }}"
                                        class="btn btn-block btn-outline-warning mt-2"><i class="fa fa-lock"></i> Ganti
                                        Password</button>
                                </div>
                            </div> --}}
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 me-3">
                                    <img class="rounded avatar-md" src="{{ asset('assets/images/courses/' . $course->thumbnail) }}" alt="Course Thumbnail">
                                </div>
                                <div class="flex-grow-1">
                                    <h5>{{ $course->subject->name }}</h5>
                                    <p class="mb-0">{{ $course->description }}</p>
                                    <p class="mb-0"><span class="badge bg-danger">{{ $course->semester == 1 ? 'Semester Ganjil' : 'Semester Genap' }}</span> <span class="badge bg-success">{{ 'KKM : ' . $course->subject->grade }}</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h4>Guru</h4>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 me-3">
                                    <img class="rounded avatar-md" src="{{ asset('assets/images/teachers/' . $course->teacher->picture) }}" alt="Teacher Picture">
                                </div>
                                <div class="flex-grow-1">
                                    <h5>{{ $course->teacher->name }}</h5>
                                    {{-- <p class="mb-0">{{ $course->classgroup->degree->degree . ($course->classGroup->major->name) . $course->classGroup->name }}</p> --}}
                                    <p class="mb-0"><span class="badge bg-success">Kelas : {{ $course->classgroup->degree->number . ' (' . $course->classGroup->major->name . ') ' . $course->classGroup->name }}</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary mb-2">
                        <div class="card-header">
                            <h4>Status Kehadiran</h4>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tbody>
                                    {{-- {{ dd($course->attendace()->whereStatus('absent')->get()) }} --}}
                                    <tr>
                                        <td>Hari</td>
                                        <td>:</td>
                                        <td>
                                            <div class="container">
                                                <div class="row">
                                                    @for ($i = 0; $i < $course->number_of_meetings; $i++)
                                                        <div class="col-md-1 border text-center border-dark">
                                                            <span>
                                                                <i class="{{ isset($course->attendace) && $course->attendace()->whereStatusAndNumberOfMeetings('absent', $i + 1)->first() != null ? 'fa fa-check-circle text-success' : 'fa fa-times-circle text-danger' }}"></i> 
                                                                
                                                            {{ $i + 1 }}</span>
                                                        </div>
                                                    @endfor
                                                </div>
                                            </div>
                                            {{-- <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        @for ($i = 1; $i <= $course->number_of_meetings; $i++)
                                                            <td width="25">{{ $i }}</td>
                                                        @endfor
                                                        <td>2</td>
                                                    </tr>
                                                </tbody>
                                            </table> --}}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="130px">Total Pertemuan</td>
                                        <td width="20px">:</td>
                                        <td>{{ $course->number_of_meetings }} Pertemuan</td>
                                    </tr>
                                    <tr>
                                        <td>Total Kehadiran</td>
                                        <td>:</td>
                                        <td>{{ isset($course->attendace) ? $course->attendace()->whereStatus('absent')->count() : 0 }} Pertemuan</td>
                                    </tr>
                                    <tr>
                                        <td>Total Ketidakhadiran</td>
                                        <td>:</td>
                                        <td>{{ isset($course->attendace) ? $course->number_of_meetings - $course->attendace()->whereStatus('absent')->count() : 0 }} Pertemuan</td>
                                    </tr>
                                    <tr>
                                        <td>Keterangan</td>
                                        <td>:</td>
                                        <td>
                                            <span><i class="fa fa-check-circle text-success"></i> Hadir <i class="fa fa-times-circle text-danger"></i> Tidak Hadir / Belum Absen</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary mb-2">
                        <div class="card-header">
                            <h4>Materi dan Tugas</h4>
                        </div>
                        <div class="card-body">
                            <h6 class="text-secondary">Materi:</h6>
                            @forelse ($course->teachingMaterial->where('is_share', true) as $item)
                                @if ($item->type == 'file')
                                    
                                @endif
                            @empty
                                <span class="text-muted">Tidak ada materi</span>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
