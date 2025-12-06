@extends('layouts.ajax')
@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('content')
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">
                    <i class="dripicons-warning text-danger me-2"></i>
                    Error Logs
                </h4>
                @if(count($logFiles) > 0)
                    <button type="button" class="btn btn-danger btn-sm" onclick="clearAllLogs()">
                        <i class="dripicons-trash me-1"></i> Hapus Semua Log
                    </button>
                @endif
            </div>
            <div class="card-body">
                @if(count($logFiles) > 0)
                    <div class="alert alert-info">
                        <i class="dripicons-information me-2"></i>
                        <strong>Info:</strong> Ditemukan {{ count($logFiles) }} file log. Klik pada nama file untuk melihat detail error.
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="35%">Nama File</th>
                                    <th width="15%">Ukuran</th>
                                    <th width="25%">Terakhir Dimodifikasi</th>
                                    <th width="20%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($logFiles as $index => $log)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <a href="{{ route('settings.error-logs.show', ['file' => $log['name']]) }}" 
                                               data-toggle="ajax"
                                               class="text-primary fw-bold">
                                                <i class="dripicons-document me-1"></i>
                                                {{ $log['name'] }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $log['size_bytes'] > 10485760 ? 'danger' : ($log['size_bytes'] > 1048576 ? 'warning' : 'success') }}">
                                                {{ $log['size'] }}
                                            </span>
                                        </td>
                                        <td>{{ $log['modified'] }}</td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('settings.error-logs.show', ['file' => $log['name']]) }}" 
                                                   data-toggle="ajax"
                                                   class="btn btn-info btn-sm" 
                                                   title="Lihat">
                                                    <i class="dripicons-preview"></i>
                                                </a>
                                                <a href="{{ route('settings.error-logs.download', ['file' => $log['name']]) }}" 
                                                   class="btn btn-success btn-sm" 
                                                   title="Download">
                                                    <i class="dripicons-download"></i>
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-warning btn-sm" 
                                                        onclick="clearLog('{{ $log['name'] }}')"
                                                        title="Kosongkan">
                                                    <i class="dripicons-document-delete"></i>
                                                </button>
                                                <button type="button" 
                                                        class="btn btn-danger btn-sm" 
                                                        onclick="deleteLog('{{ $log['name'] }}')"
                                                        title="Hapus">
                                                    <i class="dripicons-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="dripicons-checkmark display-1 text-success"></i>
                        <h4 class="mt-3">Tidak ada error log</h4>
                        <p class="text-muted">Sistem berjalan dengan baik tanpa error.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function clearLog(filename) {
    Swal.fire({
        title: 'Kosongkan Log?',
        text: 'Isi file "' + filename + '" akan dihapus. Aksi ini tidak dapat dibatalkan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Kosongkan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ route("settings.error-logs.clear") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    file: filename
                },
                success: function(response) {
                    Swal.fire('Berhasil!', response.message, 'success').then(() => {
                        window.location.reload();
                    });
                },
                error: function(xhr) {
                    Swal.fire('Gagal!', xhr.responseJSON?.error || 'Terjadi kesalahan', 'error');
                }
            });
        }
    });
}

function deleteLog(filename) {
    Swal.fire({
        title: 'Hapus Log?',
        text: 'File "' + filename + '" akan dihapus permanen. Aksi ini tidak dapat dibatalkan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ route("settings.error-logs.delete") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    file: filename
                },
                success: function(response) {
                    Swal.fire('Berhasil!', response.message, 'success').then(() => {
                        window.location.reload();
                    });
                },
                error: function(xhr) {
                    Swal.fire('Gagal!', xhr.responseJSON?.error || 'Terjadi kesalahan', 'error');
                }
            });
        }
    });
}

function clearAllLogs() {
    Swal.fire({
        title: 'Hapus Semua Log?',
        text: 'Semua file log akan dihapus/dikosongkan. Aksi ini tidak dapat dibatalkan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus Semua!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ route("settings.error-logs.clear-all") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    Swal.fire('Berhasil!', response.message, 'success').then(() => {
                        window.location.reload();
                    });
                },
                error: function(xhr) {
                    Swal.fire('Gagal!', xhr.responseJSON?.error || 'Terjadi kesalahan', 'error');
                }
            });
        }
    });
}
</script>
@endpush
