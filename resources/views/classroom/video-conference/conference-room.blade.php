@extends('layouts.ajax')
@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('classroom.home', ['course' => hashId(getClassroomInfo()->id)]) }}"
                data-toggle="ajax">{{ getClassroomInfo()->classGroup->degree->degree .' ' .getClassroomInfo()->classGroup->name .'_' .getClassroomInfo()->subject->name }}</a>
        </li>
        <li class="breadcrumb-item"><a href="{{ route('classroom.video-conference.index', ['course' => hashId(getClassroomInfo()->id)]) }}"
            data-toggle="ajax">Video Conference</a>
    </li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('content')
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <a data-toggle="ajax" href="{{ route('classroom.video-conference.index', ['course' => hashId(getClassroomInfo()->id)]) }}" class="btn btn-danger">
                    <i class='bx bx-arrow-back' ></i>
                    Kembali
                </a>
                <h4 class="mb-0 mt-2" style="vertical-align: middle;" >
                    <b>{{ $videoConference->name }}</b>
                </h4>
                <button class="btn btn-primary">
                    <i class='bx bx-check-circle' ></i>
                    Selesai
                </button>
            </div>
        </div><!-- end card-body -->
    </div>
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div id="meet" style="height: 75vh;"></div>
        </div>
    </div>
    <input type="hidden" id="room-name" value="{{ $videoConference->name . ' - ' . getClassroomInfo()->classGroup->degree->degree .' ' .getClassroomInfo()->classGroup->name .' ' .getClassroomInfo()->subject->name }}">
    <input type="hidden" id="email" value="{{ auth()->user()->email }}">
    <input type="hidden" id="name" value="{{ auth()->user()->name }}">
@endsection

