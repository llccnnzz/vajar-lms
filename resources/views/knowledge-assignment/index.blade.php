@extends('layouts.ajax')

@section('breadcrumb')
<ol class="breadcrumb">
    <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
    <li class="breadcrumb-item"><a href="{{ route('students.dashboard') }}" data-toggle="ajax">Dashboard</a></li>
    <li class="breadcrumb-item active">Tugas Pengetahuan</li>
</ol>
@endsection

@section('content')

<div class="row">
    @foreach($assignments as $item)
        <div class="col-md-4 col-sm-6 col-xs-12 col-12">
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    
                    <strong>{{ $item->course->description }}</strong> : 
                    {{ $item->name }} <br>
                    @if($item->knowledge_assessment->count() > 0)
                        @if($item->knowledge_assessment[0]->score != null)
                            <span class="badge badge-soft-success p-2">
                                <strong>Nilai : {{ $item->knowledge_assessment[0]->score }}</strong>
                            </span>
                        @else
                            <span class="badge badge-soft-secondary p-2">Belum dinilai</span>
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
                                    <a href="" style="margin-right: 10px;white-space: nowrap">
                                        <i class="fas fa-file-pdf text-danger"></i>
                                        MATERI PEMROGRAMAN DASAR
                                    </a>
                                    <a href="" style="margin-right: 10px;white-space: nowrap">
                                        <i class="fas fa-file-powerpoint text-danger"></i>
                                        MATERI PEMROGRAMAN DASAR
                                    </a>
                                    <a href="" style="margin-right: 10px;white-space: nowrap">
                                        <i class="fas fa-file-word text-primary"></i>
                                        MATERI PEMROGRAMAN DASAR
                                    </a>
                                    <a href="" style="margin-right: 10px;white-space: nowrap">
                                        <i class="fas fa-file-excel text-success"></i>
                                        MATERI PEMROGRAMAN DASAR
                                    </a>
                                    <a href="" style="margin-right: 10px;white-space: nowrap">
                                        <i class="fas fa-file-image text-secondary"></i>
                                        MATERI PEMROGRAMAN DASAR
                                    </a>
                                    <a href="" style="margin-right: 10px;white-space: nowrap">
                                        <i class="fas fa-external-link-alt text-secondary"></i>
                                        LINK REFERENSI
                                    </a>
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
                                                @if($item->knowledge_assessment->count() > 0)
                                                    <span class="badge badge-soft-success p-2">Telah mengumpulkan</span>
                                                @else 
                                                    <span class="badge badge-soft-danger p-2">Belum mengumpulkan</span>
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
                                        @if($item->is_uploaded)
                                        <tr>
                                            <td>Attachment</td>
                                            <td width="1%">:</td>
                                            <td>
                                                @if($item->knowledge_assessment->count() > 0)
                                                    <a href="" style="margin-right: 10px;white-space: nowrap">
                                                        <i class="fas fa-file-word text-primary"></i>
                                                        MATERI PEMROGRAMAN DASAR
                                                    </a>
                                                @else
                                                    @if(checkDateDiff($item->end_time))
                                                        <button class="btn btn-primary btn-sm showFormUpload" data-id="{{ $item->hashid }}"><i class="fa fa-upload"></i> Upload</button>
                                                    @else
                                                        @if($item->allow_late_collection)
                                                            <button class="btn btn-primary btn-sm showFormUpload" data-id="{{ $item->hashid }}"><i class="fa fa-upload"></i> Upload</button>
                                                        @endif
                                                    @endif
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
</div>

<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('students.knowledge-assignment.upload') }}" method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa fa-upload"></i> Upload</h5>
                </div>
                <div class="modal-body">
                    <div class="form-group">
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
@endsection