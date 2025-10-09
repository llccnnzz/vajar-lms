@extends('layouts.e-presence')

@section('body')
    <div class="card bg-primary m-0 border-0 d-flex align-items-center justify-content-center" style="border-radius: 0; height: 33vh;">
        <div class="card-body text-center">
            <img src="{{ asset('assets/images/' . getSetting('logo')) }}" alt=""
                style="width: 100%; max-width: 100px;">
            <h1 class="text-white mt-4">Selamat Datang di {{ getSetting('web_author') }}</h1>
            <p class="text-white mt-4">
            <h5 class="text-white">
                <span class="date">{{ date('d-m-Y') }}</span> || <span class="time"></span>
            </h5>
            </p>
        </div>
    </div>
    <div class="presence-success d-none text-center d-flex align-items-center justify-content-center" style="height: 67vh;">
        <div class="content">
            <img src="{{ asset('assets/images/check.png') }}" alt="" style="max-width: 120px;">
            <h2 class="mt-4">Kehadiran Dikonfirmasi</h2>
            <p class="success-message"></p>
        </div>
    </div>
    <div class="presence-error d-none text-center d-flex align-items-center justify-content-center" style="height: 67vh;">
        <div class="content">
            <img src="{{ asset('assets/images/error.png') }}" alt="" style="max-width: 100px;" class="mt-5">
            <h2 class="mt-4">Absensi Gagal</h2>
            <p class="error-reason">Siswa tidak ditemukan, silahkan hubungi admin</p>
        </div>
    </div>
    <div class="container text-center">
        <img src="{{ asset('assets/images/membership-card.png') }}" alt=""
            style="width: 100%; max-width: 150px; margin-top: 100px;" class="mb-3">
        <h3>Presensi RFID</h3>
        <p>Silahkan tempelkan kartu pelajar anda pada mesin scanner RFID untuk melakukan presensi</p>
    </div>
@endsection

@push('js')
    <script src="{{ asset('assets/js/pages/e-presence-rfid.js') }}"></script>
@endpush

