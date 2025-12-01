@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('ebook.dashboard') }}" data-toggle="ajax">{{ getMenuLabel('dashboard') }}</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('title')
    E-Book
@endsection

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col">
                                <h4 class="card-title">Data E-Book</h4>
                            </div>
                            @can('create-ebooks')
                                <div class="col-auto">
                                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importEbooksModal">
                                        <i class="mdi mdi-upload me-1"></i> Import
                                    </button>
                                    <a href="{{ route('ebooks.create') }}" class="btn btn-primary" data-toggle="ajax">
                                        <i class="mdi mdi-plus me-1"></i> Tambah E-Book
                                    </a>
                                </div>
                            @endcan
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="dataTable" class="table align-middle datatable dt-responsive table-check nowrap"
                                style="border-collapse: collapse; border-spacing: 0 8px; width: 100%;"
                                data-url="{{ route('ebooks.get-data') }}"
                                width="100%">
                                <thead class="table-light">
                                    <th>No</th>
                                    <th>Cover</th>
                                    <th>Judul</th>
                                    <th>Penulis</th>
                                    <th>Kategori</th>
                                    <th>ISBN</th>
                                    <th>Format</th>
                                    <th>Ukuran</th>
                                    <th>Actions</th>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @can('create-ebooks')
    <div class="modal fade" id="importEbooksModal" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="{{ route('ebooks.import') }}" method="post" data-request="ajax" enctype="multipart/form-data"
                      data-success-callback="{{ route('ebooks.index') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-upload"></i> Import Data E-Book</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <a href="{{ route('ebooks.download-template') }}" target="_blank" class="btn btn-rounded shadow btn-outline-success btn-sm"><i class="fa fa-download"></i> Download Template</a>
                        </div>
                        <div class="mb-3">
                            <label for="importEbooksFile" class="form-label">File <span class="text-danger">*</span></label>
                            <input type="file" name="file" id="importEbooksFile" class="form-control" />
                            <p class="text-muted small mt-1">Keterangan : Upload file dengan format (.xls, .xlsx, .csv).</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-danger" type="button" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary waves-effect waves-light"><i class="fa fa-paper-plane"></i> Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endcan

    @can('update-ebooks')
    <div class="modal fade" id="uploadEbookFileModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="uploadEbookFileForm" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="mdi mdi-file-upload"></i> Upload File E-Book</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Judul E-Book</label>
                            <p id="ebookTitle" class="text-muted"></p>
                        </div>
                        <div class="mb-3">
                            <label for="ebookFile" class="form-label">File PDF E-Book <span class="text-danger">*</span></label>
                            <input type="file" name="ebook_file" id="ebookFile" class="form-control" accept=".pdf" required />
                            <p class="text-muted small mt-1">
                                <i class="mdi mdi-information-outline"></i> Format: PDF | Max: <span id="maxFileSize">50</span> MB
                            </p>
                            <div id="uploadProgress" class="progress mt-2" style="display: none;">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%"></div>
                            </div>
                        </div>
                        <div class="alert alert-info mb-0">
                            <i class="mdi mdi-alert-circle-outline me-2"></i>
                            <strong>Catatan:</strong> File PDF yang di-upload akan menggantikan file e-book yang sudah ada sebelumnya.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-danger" type="button" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success waves-effect waves-light">
                            <i class="mdi mdi-upload"></i> Upload File
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endcan
@endsection

@push('scripts')
<script>
console.log('=== EBOOK UPLOAD SCRIPT LOADED ===');

$(document).ready(function() {
    // Wait for DataTable to initialize, then override handlers
    setTimeout(function() {
        console.log('Setting up upload handlers after DataTable load...');
        
        // Use event delegation on document for dynamically loaded buttons
        $(document).off('click', '.btn-upload-file');
        $(document).on('click', '.btn-upload-file', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            console.log('=== UPLOAD BUTTON CLICKED ===');
            console.log('Button element:', this);
            console.log('Button HTML:', this.outerHTML);
            
            // Get ebook ID and title from data attributes
            var ebookId = $(this).attr('data-ebook-id');
            var ebookTitle = $(this).attr('data-ebook-title');
            
            console.log('Ebook ID from data-ebook-id:', ebookId);
            console.log('Ebook Title from data-ebook-title:', ebookTitle);
            
            if (!ebookId || ebookId === 'undefined' || ebookId === '') {
                console.error('ERROR: Ebook ID is missing!');
                Swal.fire('Error!', 'ID E-book tidak ditemukan. Refresh halaman dan coba lagi.', 'error');
                return false;
            }
            
            // Set modal data with FULL correct path
            $('#ebookTitle').text(ebookTitle || 'Unknown');
            var uploadUrl = '{{ url("administrator/ebook/ebooks") }}/' + ebookId + '/upload-file';
            $('#uploadEbookFileForm').attr('action', uploadUrl);
            
            console.log('Upload URL set to:', uploadUrl);
            console.log('Form action attribute:', $('#uploadEbookFileForm').attr('action'));
            
            // Reset form
            $('#ebookFile').val('');
            $('#uploadProgress').hide();
            $('.progress-bar').css('width', '0%');
            
            // Show modal manually
            console.log('Opening modal...');
            $('#uploadEbookFileModal').modal('show');
        });
    }, 1000);
    
    // Override form submit handler with proper CSRF and AJAX
    $('#uploadEbookFileForm').off('submit').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var formData = new FormData(this);
        var url = form.attr('action');
        
        console.log('=== FORM SUBMIT ===');
        console.log('Form submitting to URL:', url);
        console.log('CSRF Token:', $('meta[name="csrf-token"]').attr('content'));
        console.log('FormData contents:');
        for (var pair of formData.entries()) {
            console.log(pair[0] + ': ' + pair[1]);
        }
        
        // Show progress bar
        $('#uploadProgress').show();
        $('.progress-bar').css('width', '0%');
        
        // Disable submit button
        form.find('button[type="submit"]').prop('disabled', true);
        
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'X-Requested-With': 'XMLHttpRequest'
            },
            xhr: function() {
                var xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener("progress", function(evt) {
                    if (evt.lengthComputable) {
                        var percentComplete = (evt.loaded / evt.total) * 100;
                        $('.progress-bar').css('width', percentComplete + '%');
                    }
                }, false);
                return xhr;
            },
            success: function(response) {
                console.log('Upload success:', response);
                console.log('Cover generated:', response.cover_generated);
                console.log('Cover error:', response.cover_error);
                
                if (response.success) {
                    var alertType = response.cover_generated ? 'success' : 'warning';
                    Swal.fire('Berhasil!', response.message, alertType);
                    $('#uploadEbookFileModal').modal('hide');
                    if (typeof table !== 'undefined') {
                        table.ajax.reload();
                    } else {
                        location.reload();
                    }
                } else {
                    Swal.fire('Error!', response.message, 'error');
                }
            },
            error: function(xhr, status, error) {
                console.error('=== UPLOAD ERROR ===');
                console.error('XHR Object:', xhr);
                console.error('Status:', status);
                console.error('Error:', error);
                console.error('Response Status:', xhr.status);
                console.error('Response Text:', xhr.responseText);
                console.error('Response JSON:', xhr.responseJSON);
                
                var message = 'Terjadi kesalahan saat upload file';
                
                if (xhr.status === 404) {
                    message = 'Route tidak ditemukan. URL: ' + url;
                } else if (xhr.status === 405) {
                    message = 'Method tidak diizinkan. Pastikan menggunakan POST.';
                } else if (xhr.status === 422) {
                    message = 'Validasi gagal: ' + (xhr.responseJSON?.message || 'File tidak valid');
                } else if (xhr.status === 500) {
                    message = 'Server error: ' + (xhr.responseJSON?.message || 'Internal server error');
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                } else if (xhr.responseText) {
                    message = 'Error: ' + xhr.responseText.substring(0, 100);
                }
                
                Swal.fire('Error!', message, 'error');
            },
            complete: function() {
                form.find('button[type="submit"]').prop('disabled', false);
                $('#uploadProgress').hide();
                $('.progress-bar').css('width', '0%');
            }
        });
    });
});
</script>
@endpush

