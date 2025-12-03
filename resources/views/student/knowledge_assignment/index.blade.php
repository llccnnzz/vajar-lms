@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('student') }}">Data Siswa</a></li>
        <li class="breadcrumb-item"><a href="{{ route('student.detail', $student->hashid) }}">Detail Siswa</a></li>
        <li class="breadcrumb-item active">Tugas Pengetahuan</li>
    </ol>
@endsection

@section('content')
    <button class="btn btn-light waves-effect waves-light mx-1 mb-3" data-toggle="ajax"
    data-target="{{ route('student.detail', $student->hashid) }}"><i class="fa fa-arrow-left"></i> Kembali</button>
    <div class="row">
        @if ($assignments->count() > 0)
            @foreach ($assignments as $item)
                <div class="col-md-4 col-sm-6 col-xs-12 col-12">
                    <div class="card shadow-sm mb-3">
                        <div class="card-body">
                            <span>{{ $item->course->description }}</span>
                            <h5 class="my-2">{{ $item->name }} </h5>
                            @if ($item->knowledge_assessment->count() > 0)
                                @if ($item->knowledge_assessment[0]->score != null)
                                    <span class="badge badge-soft-success p-2">
                                        <strong>Nilai : {{ $item->knowledge_assessment[0]->score }}</strong>
                                    </span>
                                @else
                                    <span class="badge badge-soft-warning p-2">Belum dinilai</span>
                                @endif
                            @else
                                <span class="badge badge-soft-danger p-2">Belum dikerjakan</span>
                            @endif
                            <hr>
                            <div class="table-responsive">
                                <table class="table" cellpadding="10">
                                    <tr>
                                        <th>Materi</th>
                                        <td width="1%">:</td>
                                        <td>
                                            @foreach ($item->assignmentAttachment as $attachment)
                                                @if ($attachment->attachment_type == 'link')
                                                    <a href="{{ $attachment->attachment }}" target="_blank"
                                                        style="margin-right: 10px;white-space: nowrap">
                                                        <i class="fas fa-external-link-alt text-secondary"></i>
                                                        LINK REFERENSI
                                                    </a>
                                                @else
                                                    @php
                                                        $exts = explode('.', $attachment->attachment);
                                                        $ext = end($exts);
                                                    @endphp
                                                    @if ($ext == 'pdf')
                                                        <a href="{{ route('admin.student.knowledge-assignment.download', ['student' => $student->hashid, 'filename' => $attachment->attachment]) }}"
                                                            target="_blank" style="margin-right: 10px;white-space: nowrap">
                                                            <i class="fas fa-file-pdf text-danger"></i>
                                                            {{ str_replace('.pdf', '', $attachment->attachment) }}
                                                        </a>
                                                    @elseif($ext == 'ppt')
                                                        <a href="{{ route('admin.student.knowledge-assignment.download', ['student' => $student, 'filename' => $attachment->attachment]) }}"
                                                            target="_blank" style="margin-right: 10px;white-space: nowrap">
                                                            <i class="fas fa-file-powerpoint text-danger"></i>
                                                            {{ str_replace('.ppt', '', $attachment->attachment) }}
                                                        </a>
                                                    @elseif($ext == 'docx' || $ext == 'doc')
                                                        <a href="{{ route('admin.student.knowledge-assignment.download', ['student' => $student, 'filename' => $attachment->attachment]) }}"
                                                            target="_blank" style="margin-right: 10px;white-space: nowrap">
                                                            <i class="fas fa-file-word text-primary"></i>
                                                            @if ($ext == 'docx')
                                                                {{ str_replace('.docx', '', $attachment->attachment) }}
                                                            @else
                                                                {{ str_replace('.doc', '', $attachment->attachment) }}
                                                            @endif
                                                        </a>
                                                    @elseif($ext == 'xls' || $ext == 'xlsx')
                                                        <a href="{{ route('admin.student.knowledge-assignment.download', ['student' => $student, 'filename' => $attachment->attachment]) }}"
                                                            target="_blank" style="margin-right: 10px;white-space: nowrap">
                                                            <i class="fas fa-file-excel text-success"></i>
                                                            @if ($ext == 'xls')
                                                                {{ str_replace('.xls', '', $attachment->attachment) }}
                                                            @else
                                                                {{ str_replace('.xlsx', '', $attachment->attachment) }}
                                                            @endif
                                                        </a>
                                                    @elseif($ext == 'jpg' || $ext == 'png' || $ext == 'jpeg')
                                                        <a href="{{ route('admin.student.knowledge-assignment.download', ['student' => $student, 'filename' => $attachment->attachment]) }}"
                                                            target="_blank" style="margin-right: 10px;white-space: nowrap">
                                                            <i class="fas fa-file-image text-secondary"></i>
                                                            @if ($ext == 'jpg')
                                                                {{ str_replace('.jpg', '', $attachment->attachment) }}
                                                            @elseif($ext == 'jpeg')
                                                                {{ str_replace('.jpeg', '', $attachment->attachment) }}
                                                            @else
                                                                {{ str_replace('.png', '', $attachment->attachment) }}
                                                            @endif
                                                        </a>
                                                    @else
                                                        <a href="{{ route('admin.student.knowledge-assignment.download', ['student' => $student, 'filename' => $attachment->attachment]) }}"
                                                            target="_blank" style="margin-right: 10px;white-space: nowrap">
                                                            <i class="fas fa-file-alt text-secondary"></i>
                                                            {{ $attachment->attachment }}
                                                        </a>
                                                    @endif
                                                @endif
                                            @endforeach
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Tugas</th>
                                        <td>:</td>
                                        <td>{{ $item->name }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="3">
                                            <table cellpadding="5">
                                                <tr>
                                                    <td>Status</td>
                                                    <td width="1%">:</td>
                                                    <td>
                                                        @if ($item->knowledge_assessment->count() > 0)
                                                            <span class="badge badge-soft-success p-2">Telah
                                                                mengumpulkan</span>
                                                        @else
                                                            <span class="badge badge-soft-danger p-2">Belum
                                                                mengumpulkan</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Keterangan</td>
                                                    <td width="1%">:</td>
                                                    <td>{{ $item->description }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Tenggat Waktu</td>
                                                    <td width="1%">:</td>
                                                    <td>{{ diffHumanReadable($item->end_time) }}</td>
                                                </tr>
                                                @if ($item->is_uploaded)
                                                    <tr>
                                                        <td>File Lampiran</td>
                                                        <td width="1%">:</td>
                                                        <td>
                                                            @if ($item->knowledge_assessment->count() > 0)
                                                                @if($item->knowledge_assessment[0]->attachment_type == 'link')
                                                                    <a href="{{ $item->knowledge_assessment[0]->attachment }}" target="_blank" rel="noopener noreferrer">
                                                                        <i class="fa fa-external-link-alt"></i>
                                                                        Lihat Tugas
                                                                    </a>
                                                                @else
                                                                    @if($item->knowledge_assessment[0]->attachment)
                                                                        <a href="{{ route('admin.student.knowledge-assignment.download-tugas', ['student' => $student->hashid, 'filename' => $item->knowledge_assessment[0]->attachment]) }}"
                                                                            target="_blank"
                                                                            style="margin-right: 10px;white-space: nowrap">
                                                                            @php $exts = explode('.', $item->knowledge_assessment[0]->attachment);$ext = end($exts); @endphp
                                                                            @if($ext == 'pdf')
                                                                                <i class="fas fa-file-pdf text-danger"></i>
                                                                                FILE TUGAS
                                                                            @elseif($ext == 'ppt')
                                                                                <i class="fas fa-file-ppt text-danger"></i>
                                                                                FILE TUGAS
                                                                            @elseif($ext == 'doc' || $ext == 'docx')
                                                                                <i class="fas fa-file-word text-primary"></i>
                                                                                FILE TUGAS
                                                                            @elseif($ext == 'xls' || $ext == 'xlsx')
                                                                                <i class="fas fa-file-excel text-success"></i>
                                                                                FILE TUGAS
                                                                            @elseif($ext == 'jpg' || $ext == 'jpeg' || $ext == 'png')
                                                                                <i class="fas fa-file-image text-secondary"></i>
                                                                                FILE TUGAS
                                                                            @else
                                                                                <i class="fas fa-file-alt text-secondaru"></i>
                                                                                FILE TUGAS
                                                                            @endif
                                                                        </a>
                                                                    @endif
                                                                @endif
                                                            @else
                                                                <span class="text-muted">Belum mengumpulkan</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endif
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="col-12">
                <div class="text-center my-5">
                    <img src="{{ asset('assets/images/oops-pana.svg') }}" alt="" style="max-width: 350px; width: 100%;">
                    <h2 class="mt-5">Tidak ada tugas pengetahuan</h2>
                    <p class="mt-3">Siswa ini belum memiliki tugas pengetahuan saat ini!</p>
                </div>
            </div>
        @endif
    </div>
@endsection
