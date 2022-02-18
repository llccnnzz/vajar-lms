@extends('layouts.ajax')
@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('students.dashboard') }}" data-toggle="ajax">Dashboard</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('content')
    {{-- <div class="align-content-left mb-4">
        <button class="btn btn-danger waves-effect waves-danger mx-1" type="button" data-toggle="ajax" data-target="{{ route('students.dashboard') }}"><i class="fa fa-arrow-left"></i> Back</button>
    </div> --}}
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
                            <input type="hidden" id="class-hashid" value="{{ $course->hashid }}">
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
                            <div class="d-flex justify-content-between">
                                <h4>Status Kehadiran</h4>
                                <button class="btn btn-primary presence-now-btn" data-bs-toggle="modal" data-bs-target="#meeting-presence-modal"{{ $todayAttendance ? 'disabled' : '' }}>{{ $todayAttendance ? 'Sudah Presensi' : 'Presensi Sekarang' }}</button>
                            </div>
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
                                                                <i class="{{ isset($course->attendace) && $course->attendace()->whereStatusAndNumberOfMeetings('present', $i + 1)->first() != null ? 'fa fa-check-circle text-success' : 'fa fa-times-circle text-danger' }}"></i> 
                                                                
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
                                        <td>{{ isset($course->attendace) ? $course->attendace()->whereStatus('present')->count() : 0 }} Pertemuan</td>
                                    </tr>
                                    <tr>
                                        <td>Total Ketidakhadiran</td>
                                        <td>:</td>
                                        <td>{{ isset($course->attendace) ? $course->number_of_meetings - $course->attendace()->whereStatus('present')->count() : 0 }} Pertemuan</td>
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
                            <div class="row">
                                <h5 class="text-secondary">Materi :</h5>
                                <div class="row">
                                    @forelse ($course->teachingMaterial->where('is_share', true) as $item)
                                        @php
                                            $extension = explode('.', $item->attachment);
                                            // dd($extension);
                                        @endphp
                                        <div class="col-sm">
                                            @if ($item->type == 'file')
                                                <a href="{{ asset('storages/teaching-materials/' . $item->attachment) }}" target="_blank" rel="noopener noreferrer"><i class="{{ end($extension) == 'pdf' ? 'fa fa-file-pdf' : (end($extension) == 'doc' || end($extension) == 'docx' || end($extension) == 'docs' ? 'fa fa-file-word' : (end($extension) == 'csv' ? 'fa fa-file-csv' : (end($extension) == 'xls' || end($extension) == 'xlsx' ? 'fa fa-file-excel' : (end($extension) == 'ppt' || end($extension) == 'pptx' ? 'fa fa-file-powerpoint' : 'fa fa-file-alt')))) }}"></i> {{ $item->name }}</a>
                                                <hr>
                                                <div>
                                                    <h6 class="text-secondary">Deskripsi :</h6>
                                                    <p>{{ $item->description == '' ? '-' : $item->description }}</p>
                                                </div>
                                            @elseif($item->type == 'image')
                                                <a href="{{ asset('storages/teaching-materials/' . $item->attachment) }}" target="_blank" rel="noopener noreferrer"><img src="{{ asset('storages/teaching-materials/' . $item->attachment) }}" alt="Gambar Materi" class="rounded me-2" width="200" data-holder-rounded="true"></a>
                                                <hr>
                                                <div>
                                                    <h6 class="text-secondary">Deskripsi :</h6>
                                                    <p>{{ $item->description == '' ? '-' : $item->description }}</p>
                                                </div>
                                            @elseif($item->type == 'video')
                                                <div class="ratio ratio-4x3">
                                                    <video width="200" height="200" src="{{ asset('storages/teaching-materials/' . $item->attachment) }}" controls>
                                                        Your browser does not support the video.
                                                    </video>
                                                </div>
                                                <hr>
                                                <div>
                                                    <h6 class="text-secondary">Deskripsi :</h6>
                                                    <p>{{ $item->description == '' ? '-' : $item->description }}</p>
                                                </div>
                                            @elseif($item->type == 'audio')
                                                <audio src="{{ asset('storages/teaching-materials/' . $item->attachment) }}" controls>
                                                    Your browser does not support the audio.
                                                </audio>
                                                <hr>
                                                <div>
                                                    <h6 class="text-secondary">Deskripsi :</h6>
                                                    <p>{{ $item->description == '' ? '-' : $item->description }}</p>
                                                </div>
                                            @elseif($item->type == 'youtube')
                                                @php
                                                    if(strpos($item->attachment, 'watch?v=') !== false) {
                                                        $ytId = explode('watch?v=', $item->attachment);
                                                    } else if(strpos($item->attachment, 'youtube.be/') !== false) {
                                                        $ytId = explode('youtube.be/', $item->attachment);
                                                    }
                                                @endphp
                                                @if (isset($ytId))
                                                    <div class="ratio ratio-4x3">
                                                        <iframe src="https://www.youtube.com/embed/{{ end($ytId) }}" title="Youtube Video" allowfullscreen frameborder="0"></iframe>
                                                    </div>
                                                @else
                                                    <a href="{{ $item->attachment }}" target="_blank" rel="noopener noreferrer"><i class="fa fa-file-video"></i> {{ $item->name }}</a>
                                                @endif
                                                <hr>
                                                <div>
                                                    <h6 class="text-secondary">Deskripsi :</h6>
                                                    <p>{{ $item->description == '' ? '-' : $item->description }}</p>
                                                </div>
                                            @else
                                                <a href="{{ $item->attachment }}" target="_blank" rel="noopener noreferrer"><i class="fa fa-external-link-square-alt"></i> {{ $item->name }}</a>
                                                <hr>
                                                <div>
                                                    <h6 class="text-secondary">Deskripsi :</h6>
                                                    <p>{{ $item->description == '' ? '-' : $item->description }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    @empty
                                        <div class="col-sm-6">
                                            <span class="text-muted">Tidak ada materi</span>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="text-secondary">Tugas :</h5>
                                    <h6 class="text-secondary mt-4">Tugas Pengetahuan :</h6>
                                    <div class="mt-3 table-responsive">
                                        <table id="dataTable-assignment-knowledge" class="table align-middle datatable dataTable dt-responsive table-check nowrap" style="border-collapse: collapse; border-spacing: 0 8px; width: 100%;" data-url="{{ route('students.class-detail.getDataAssignmentKnowledge', ['course' => hashId($course->id)]) }}" width="100%">
                                            <thead class="table-light">
                                                <th>No</th>
                                                <th>Tugas</th>
                                                <th>Skema</th>
                                                <th>Waktu</th>
                                                <th>Instruksi</th>
                                                <th>Dikerjakan</th>
                                                <th>Aksi</th>
                                            </thead>
                                        </table>
                                    </div>
                                    <h6 class="text-secondary mt-4">Tugas Keterampilan :</h6>
                                    <div class="mt-3 table-responsive">
                                        <table id="dataTable-assignment-skill" class="table align-middle datatable dataTable dt-responsive table-check nowrap" style="border-collapse: collapse; border-spacing: 0 8px; width: 100%;" data-url="{{ route('students.class-detail.getDataAssignmentSkill', ['course' => hashId($course->id)]) }}" width="100%">
                                            <thead class="table-light">
                                                <th>No</th>
                                                <th>Tugas</th>
                                                <th>Skema</th>
                                                <th>Waktu</th>
                                                <th>Instruksi</th>
                                                <th>Dikerjakan</th>
                                                <th>Aksi</th>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="myModal" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="" method="post" id="form" enctype="multipart/form-data" data-request="ajax" reload-view="true">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-upload"></i> Upload</h5>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="">Type <span class="text-danger">*</span></label><br>
                            <label for="file">
                                <input type="radio" name="file_type" id="file" value="file" checked>
                                File
                            </label>
                            <label for="link" class="mx-3">
                                <input type="radio" name="file_type" id="link" value="link">
                                Link
                            </label>
                        </div>
                        <div class="mb-3 d-none" id="formLink">
                            <label for="">Link <span class="text-danger">*</span></label>
                            <textarea name="link" rows="3" class="form-control"></textarea>
                        </div>
                        <div class="mb-3" id="formFile">
                            <label for="">File <span class="text-danger">*</span></label>
                            <input type="hidden" name="hashid">
                            <input type="file" name="file" class="dropify input-file-now" />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-danger" type="button" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-primary" type="submit"><i class="fa fa-paper-plane"></i> Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @if (!$todayAttendance)
        <div class="modal fade" id="meeting-presence-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <form id="meeting-presence-form" action="{{ route('students.class-detail.presence', ['course' => $course->hashid]) }}" method="POST">
                <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Presensi Sekarang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                    @csrf
                    <div class="form-group">
                        <label for="meeting-number-selector">Pilih Pertemuan</label>
                        <select name="meeting_number" class="form-control" id="meeting-number-selector">
                            <option value="">Pilih Nomor Pertemuan</option>
                            @foreach ($coursePresenceMeetingsNumber as $pn)
                                <option value="{{ $pn }}">{{ $pn }}</option>
                            @endforeach
                        </select>
                    </div>
                    </div>
                    <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary presence-btn">Presensi</button>
                    </div>
                </div>
                </div>
            </form>
        </div>
    @endif
@endsection
