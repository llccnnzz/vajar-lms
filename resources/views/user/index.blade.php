@extends('layouts.ajax')

@section('breadcrumb')
<ol class="breadcrumb">
    <li class="breadcrumb-item">E - Learning</li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" data-toggle="ajax">Dashboard</a></li>
    <li class="breadcrumb-item active">Users</li>
</ol>
@endsection

@section('content')

<div class="mb-3 text-end">
    <button class="btn btn-primary"><i class="fa fa-plus"></i> Tambah User</button>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <table id="dataTable" class="table table-bordered table-striped" data-url="{{ route('users.getData') }}" width="100%">
            <thead>
                <th>No.</th>
                <th>Name</th>
                <th>Email</th>
                <th></th>
            </thead>
        </table>
    </div>
</div>

@endsection