@extends('layouts.ajax')
@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('content')
    <div class="row">
        <div class="col">
            @if (!is_null($waDevice) && isset($waDevice['status']) && $waDevice['status'] == true)
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <p>Nomor Perangkat : {{ $waDevice['device'] ?? '-' }}</p>
                                <p>Nama : {{ $waDevice['name'] ?? '-' }}</p>
                                <p>Paket : {{ $waDevice['package'] ?? '-' }}</p>
                                <p>Kuota : {{ $waDevice['quota'] ?? '-' }}</p>
                                <p>Total Pesan : {{ $waDevice['messages'] ?? '-' }}</p>
                                <p>Expired : {{ $waDevice['expired'] ?? '-' }}</p>
                                <p>Status : @if(isset($waDevice['device_status']) && $waDevice['device_status'] == 'connect')<i class='bx bx-check-double text-success'></i> Terhubung @else <i class='bx bx-x text-danger'></i> Terputus @endif</p>
                                <a href="https://md.fonnte.com/device" target="_blank" class="btn btn-primary">Kelola Perangkat</a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center">
                    <img src="{{ asset('assets/images/cell_phone.svg') }}" alt="" style="max-width: 300px; width: 100%;">
                    <h5 class="mt-4">Koneksi WA Gateway Terputus, silahkan sambungkan ulang</h5>
                    <p>Pastikan token Fonnte sudah terisi dengan benar di <strong>Pengaturan</strong> atau file .env !</p>
                    <a href="" class="btn btn-outline-primary mt-3">Reload</a>
                    <a href="https://md.fonnte.com/device" class="btn btn-primary mt-3" target="_blank">Sambungkan Perangkat</a>
                </div>
            @endif
        </div>
    </div>
@endsection
