@extends('layouts.ajax')

@section('breadcrumb')
<ol class="breadcrumb">
    <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('student') }}" data-toggle="ajax">Siswa</a></li>
    <li class="breadcrumb-item active">Tambah Siswa</li>
</ol>
@endsection

@section('content')
<div class="row">
<div class="col-lg-6 col-md-12 order-1 order-lg-1">
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="alert alert-info alert-border-left alert-dismissible fade show mb-3" role="alert">
                <i class="mdi mdi-alert-circle-outline align-middle me-3"></i><strong>Info</strong>: Siswa
                yang telah dibuat akan otomatis aktif.
            </div>
            <form action="{{ $action }}" method="post" data-request="ajax" enctype="multipart/form-data" data-success-callback="{{ route('student') }}">
                <div class="mb-3">
                    <label for="">Nomor Identitas <span class="text-danger">*</span></label>
                    <input type="text" name="identity_number" class="form-control" placeholder="Nomor Identitas" autocomplete="off" value="{{ isset($values) ? $values->identity_number : '' }}" {{ isset($values) ? 'readonly' : '' }}>
                </div>
                <div class="mb-3">
                    <label for="">Nama Siswa <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="Nama Siswa" autocomplete="off" value="{{ isset($values) ? $values->name : '' }}">
                </div>
                <div class="mb-3">
                    <label for="">Jurusan <span class="text-danger">*</span></label>
                    <select name="major_id" class="form-control js-choices">
                        <option value="">Pilih Jurusan</option>
                        @foreach($majors as $item)
                            <option value="{{ $item->hashid }}" {{ isset($values) && $values->major_id == $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="">Jenis Kelamin <span class="text-danger">*</span></label><br>
                    <label for="lk"><input type="radio" name="gender" id="lk" value="male" {{ isset($values) && $values->gender == 'male' ? 'checked' : '' }}> Laki - laki</label>
                    <label for="pr" class="mx-3"><input type="radio" name="gender" id="pr" value="female" {{ isset($values) && $values->gender == 'female' ? 'checked' : '' }}> Perempuan</label>
                    <label for="oth"><input type="radio" name="gender" id="oth" value="other" {{ isset($values) && $values->gender == 'other' ? 'checked' : '' }}> Lainnya</label>
                </div>
                <div class="row">
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="">Tempat Lahir <span class="text-danger">*</span></label>
                            <input type="text" name="birthplace" class="form-control" placeholder="Tempat Lahir" autocomplete="off" value="{{ isset($values) ? $values->birthplace : '' }}">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" name="birthdate" class="form-control" placeholder="Tanggal Lahir" autocomplete="off" value="{{ isset($values) ? $values->birthdate : '' }}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="Email" autocomplete="off" value="{{ isset($values) ? $values->email : '' }}">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="">Nomor Telp/Hp <span class="text-danger">*</span></label>
                            <input type="text" name="phone_number" id="phone_number" class="form-control" placeholder="Nomor Telp/Hp" autocomplete="off" value="{{ isset($values) ? old('phone_number', $values->phone_number) : old('phone_number') }}">
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="">Telp/Hp Orang Tua <span class="text-danger">*</span></label>
                    <input type="text" name="parent_phone_number" id="parent_phone_number" class="form-control" placeholder="Nomor Telp/Hp Orang Tua" autocomplete="off" value="{{ isset($values) ? old('parent_phone_number', $values->parent_phone_number) : old('parent_phone_number') }}">
                </div>
                <div class="mb-3">
                    <label for="">Alamat</label>
                    <textarea name="address" rows="3" class="form-control">{{ isset($values) ? $values->address : '' }}</textarea>
                </div>
                <div class="mb-3">
                    <label for="">Images</label>
                    <input type="file" name="file" class="form-control" />
                </div>
                <div class="mb-3 text-end">
                    <button class="btn btn-danger" type="button" data-toggle="ajax" data-target="{{ route('student') }}">Kembali</button>
                    <button class="btn btn-primary" type="submit"><i class="fa fa-paper-plane"></i> Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if(isset($values))
<div class="col-lg-6 col-md-12 order-2 order-lg-2">
    <!-- Kartu Siswa -->
    <div class="card shadow-sm mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="mdi mdi-card-account-details me-2"></i>Kartu Siswa</h5>
            @if(!empty($values->uid))
            <button class="btn btn-sm btn-danger" type="button" id="deleteRfidBtn" title="Hapus Kartu Siswa">
                <i class="bx bx-trash"></i>
            </button>
            @endif
        </div>
        <div class="card-body">
            @if(empty($values->uid))
                <!-- Empty State for RFID -->
                <div class="rfid-card-empty" id="rfidEmptyState">
                    <div class="rfid-card-empty-inner">
                        <div class="text-center">
                            <i class="mdi mdi-card-account-details-outline" style="font-size: 64px; color: #ccc;"></i>
                            <h5 class="text-muted">Belum Ada Kartu Siswa</h5>
                            <p class="text-muted small">Siswa ini belum memiliki UID RFID</p>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#rfidModal">
                                <i class="mdi mdi-card-plus"></i> Tambah RFID
                            </button>
                        </div>
                    </div>
                </div>
            @else
                <div class="rfid-card" id="rfidCardDisplay">
                    <div class="rfid-card-inner">
                        <div class="rfid-card-front">
                            <div class="rfid-card-number" id="rfidCardNumber">{{ $values->uid }}</div>
                            <div class="rfid-card-info">
                                <div class="rfid-card-name">{{ $values->name }}</div>
                                <div class="rfid-card-identity">{{ $values->identity_number }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endif
</div>

<!-- RFID Modal -->
@if(isset($values))
    @include('student.partials.modal-rfid')
@endif

@if(isset($values))
@push('styles')
<style>
.rfid-card {
    perspective: 1000px;
    width: 100%;
    max-width: 350px;
    margin: 0 auto;
}

.rfid-card-empty {
    width: 100%;
    max-width: 350px;
    margin: 0 auto;
}

.rfid-card-empty-inner {
    position: relative;
    width: 100%;
    padding-bottom: 62.5%; /* 16:10 aspect ratio - same as filled card */
    border: 3px dashed #ccc;
    border-radius: 15px;
    background: #f8f9fa;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.rfid-card-empty-inner > div {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 100%;
    padding: 0 25px;
}

.rfid-card-empty-inner:hover {
    border-color: #667eea;
    background: #f0f2ff;
}

.rfid-card-inner {
    position: relative;
    width: 100%;
    padding-bottom: 62.5%; /* 16:10 aspect ratio */
    transition: transform 0.6s;
    transform-style: preserve-3d;
}

.rfid-card-front {
    position: absolute;
    width: 100%;
    height: 100%;
    backface-visibility: hidden;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    padding: 25px;
    color: white;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

.rfid-card-logo {
    position: absolute;
    top: 20px;
    right: 25px;
    font-size: 40px;
    opacity: 0.8;
}

.rfid-card-number {
    font-size: 22px;
    font-family: 'Courier New', monospace;
    letter-spacing: 2px;
    margin: 30px 0 20px 0;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.rfid-card-info {
    position: absolute;
    bottom: 25px;
    left: 25px;
    right: 25px;
}

.rfid-card-name {
    font-size: 16px;
    font-weight: 600;
    text-transform: uppercase;
    margin-bottom: 5px;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
}

.rfid-card-identity {
    font-size: 12px;
    opacity: 0.9;
    font-family: 'Courier New', monospace;
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Handle delete RFID button click
    $('#deleteRfidBtn').on('click', function() {
        const $btn = $(this);
        const originalText = $btn.html();
        
        Swal.fire({
            title: 'Hapus Kartu Siswa?',
            text: 'Apakah Anda yakin ingin menghapus Kartu Siswa ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f46a6a',
            cancelButtonColor: '#74788d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("student.update", $values->hashid) }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        uid: null,
                        identity_number: '{{ $values->identity_number }}',
                        name: '{{ $values->name }}',
                        major_id: '{{ hashId($values->major_id) }}',
                        gender: '{{ $values->gender }}',
                        birthplace: '{{ $values->birthplace }}',
                        birthdate: '{{ $values->birthdate }}',
                        email: '{{ $values->email }}',
                        phone_number: '{{ $values->phone_number }}',
                        parent_phone_number: '{{ $values->parent_phone_number }}',
                        address: '{{ $values->address }}'
                    },
                    beforeSend: function() {
                        $btn.prop('disabled', true).html('<i class="bx bx-loader bx-spin"></i>');
                    },
                    success: function(response) {
                        showToast('success', 'RFID berhasil dihapus');
                        location.reload();
                    },
                    error: function(xhr) {
                        const response = xhr.responseJSON;
                        showToast('danger', response?.message || 'Terjadi kesalahan saat menghapus RFID');
                        $btn.prop('disabled', false).html(originalText);
                    }
                });
            }
        });
    });
    
    // When modal is shown, auto-focus input for scanning
    $('#rfidModal').on('shown.bs.modal', function () {
        $('#modalUidInput').val('').focus();
    });
    
    let typingTimer;
    const typingDelay = 500;
    
    $('#modalUidInput').on('input', function() {
        const uid = $(this).val().trim();
        
        if (uid.length > 0) {
            clearTimeout(typingTimer);
            
            typingTimer = setTimeout(function() {
                saveRfidFromModal(uid);
            }, typingDelay);
        }
    });
    
    $('#modalUidInput').on('keypress', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            const uid = $(this).val().trim();
            if (uid.length > 0) {
                clearTimeout(typingTimer);
                saveRfidFromModal(uid);
            }
        }
    });
    
    function saveRfidFromModal(uid) {
        if (!uid) {
            showToast('danger', 'UID RFID wajib diisi');
            return;
        }
        
        // Close modal first
        $('#rfidModal').modal('hide');
        
        // Show loading
        Swal.fire({
            title: 'Menyimpan...',
            html: 'Mohon tunggu',
            allowEscapeKey: false,
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        $.ajax({
            url: '{{ route("student.update-uid", $values->hashid) }}',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('#rfidCsrfToken').val()
            },
            data: {
                uid: uid
            },
            success: function(response) {
                Swal.close();
                showToast('success', response.message || 'RFID berhasil ditambahkan');
                location.reload();
            },
            error: function(xhr) {
                Swal.close();
                const response = xhr.responseJSON;
                const errorMessage = response?.errors['uid'] || 'Terjadi kesalahan';
                showToast('danger', errorMessage);
            }
        });
    }
});
</script>
@endpush
@endif
@endsection
