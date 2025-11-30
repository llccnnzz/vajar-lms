@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('students.dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('content')
    <a class="btn btn-primary mb-3" data-toggle="ajax" href="{{ route('students.dashboard') }}">Kembali</a>
    <div class="row">
        <div class="card d-inline-block">
            <div class="card-body">
                <div id="qr-scanner"></div>
            </div>
        </div>
    </div>
@endsection
