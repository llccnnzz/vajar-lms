@extends('layouts.ajax')
@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('settings.error-logs') }}" data-toggle="ajax">Error Logs</a></li>
        <li class="breadcrumb-item active">{{ $filename }}</li>
    </ol>
@endsection

@section('content')
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-0">
                        <i class="dripicons-document text-primary me-2"></i>
                        {{ $filename }}
                    </h4>
                    <small class="text-muted">
                        {{ $totalEntries }} entri | {{ $fileSize }}
                    </small>
                </div>
                <div class="btn-group">
                    <a href="{{ route('settings.error-logs') }}" data-toggle="ajax" class="btn btn-secondary btn-sm">
                        <i class="dripicons-arrow-thin-left me-1"></i> Kembali
                    </a>
                    <a href="{{ route('settings.error-logs.download', ['file' => $filename]) }}" class="btn btn-success btn-sm">
                        <i class="dripicons-download me-1"></i> Download
                    </a>
                    <button type="button" class="btn btn-warning btn-sm" onclick="clearCurrentLog()">
                        <i class="dripicons-document-delete me-1"></i> Kosongkan
                    </button>
                </div>
            </div>
            <div class="card-body">
                @if(count($entries) > 0)
                    <!-- Filter Buttons -->
                    <div class="mb-3">
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-secondary active" onclick="filterLogs('all')">
                                Semua ({{ $totalEntries }})
                            </button>
                            <button type="button" class="btn btn-outline-danger" onclick="filterLogs('danger')">
                                <i class="dripicons-warning"></i> Error
                            </button>
                            <button type="button" class="btn btn-outline-warning" onclick="filterLogs('warning')">
                                <i class="dripicons-warning"></i> Warning
                            </button>
                            <button type="button" class="btn btn-outline-info" onclick="filterLogs('info')">
                                <i class="dripicons-information"></i> Info
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="filterLogs('secondary')">
                                Debug
                            </button>
                        </div>
                        <div class="float-end">
                            <input type="text" id="searchLog" class="form-control form-control-sm" 
                                   placeholder="Cari error..." style="width: 250px;">
                        </div>
                    </div>

                    <!-- Log Entries -->
                    <div class="accordion" id="logAccordion">
                        @foreach($entries as $entry)
                            <div class="accordion-item log-entry" data-level="{{ $entry['level_class'] }}">
                                <h2 class="accordion-header" id="heading{{ $entry['id'] }}">
                                    <button class="accordion-button collapsed py-2" type="button" 
                                            data-bs-toggle="collapse" 
                                            data-bs-target="#collapse{{ $entry['id'] }}" 
                                            aria-expanded="false" 
                                            aria-controls="collapse{{ $entry['id'] }}">
                                        <span class="badge bg-{{ $entry['level_class'] }} me-2">{{ $entry['level'] }}</span>
                                        <small class="text-muted me-3">{{ $entry['datetime'] }}</small>
                                        <span class="text-truncate log-preview" style="max-width: 600px;">
                                            {{ Str::limit(preg_replace('/\s+/', ' ', $entry['message']), 100) }}
                                        </span>
                                    </button>
                                </h2>
                                <div id="collapse{{ $entry['id'] }}" 
                                     class="accordion-collapse collapse" 
                                     aria-labelledby="heading{{ $entry['id'] }}" 
                                     data-bs-parent="#logAccordion">
                                    <div class="accordion-body bg-light">
                                        <div class="mb-2">
                                            <span class="badge bg-{{ $entry['level_class'] }}">{{ $entry['level'] }}</span>
                                            <span class="badge bg-secondary">{{ $entry['environment'] }}</span>
                                            <span class="text-muted">{{ $entry['datetime'] }}</span>
                                            <button class="btn btn-sm btn-outline-primary float-end" 
                                                    onclick="copyToClipboard({{ $entry['id'] }})">
                                                <i class="dripicons-copy"></i> Copy
                                            </button>
                                        </div>
                                        <pre class="bg-dark text-light p-3 rounded" 
                                             style="max-height: 400px; overflow-y: auto; white-space: pre-wrap; word-wrap: break-word; font-size: 12px;"
                                             id="log-content-{{ $entry['id'] }}">{{ $entry['message'] }}</pre>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="dripicons-checkmark display-1 text-success"></i>
                        <h4 class="mt-3">File log kosong</h4>
                        <p class="text-muted">Tidak ada error yang tercatat dalam file ini.</p>
                        <a href="{{ route('settings.error-logs') }}" data-toggle="ajax" class="btn btn-primary">
                            <i class="dripicons-arrow-thin-left me-1"></i> Kembali
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function filterLogs(level) {
    // Update active button
    $('.btn-group .btn').removeClass('active');
    $(`.btn-group .btn-outline-${level === 'all' ? 'secondary' : level}`).first().addClass('active');
    
    if (level === 'all') {
        $('.log-entry').show();
    } else {
        $('.log-entry').hide();
        $(`.log-entry[data-level="${level}"]`).show();
    }
}

function copyToClipboard(id) {
    const text = document.getElementById('log-content-' + id).innerText;
    navigator.clipboard.writeText(text).then(function() {
        Swal.fire({
            icon: 'success',
            title: 'Tersalin!',
            text: 'Log berhasil disalin ke clipboard',
            timer: 1500,
            showConfirmButton: false
        });
    });
}

function clearCurrentLog() {
    Swal.fire({
        title: 'Kosongkan Log?',
        text: 'Isi file "{{ $filename }}" akan dihapus. Aksi ini tidak dapat dibatalkan!',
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
                    file: '{{ $filename }}'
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

// Search functionality
$('#searchLog').on('keyup', function() {
    const searchText = $(this).val().toLowerCase();
    
    if (searchText === '') {
        $('.log-entry').show();
    } else {
        $('.log-entry').each(function() {
            const logText = $(this).find('.log-preview').text().toLowerCase() + 
                           $(this).find('.accordion-body pre').text().toLowerCase();
            $(this).toggle(logText.includes(searchText));
        });
    }
});
</script>

<style>
.accordion-button:not(.collapsed) {
    background-color: #f8f9fa;
}
.accordion-button:focus {
    box-shadow: none;
}
.log-preview {
    font-family: monospace;
    font-size: 12px;
}
</style>
@endpush
