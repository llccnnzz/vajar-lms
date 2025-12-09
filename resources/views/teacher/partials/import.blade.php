    <!-- sample modal content -->
    <div id="myModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true"
        data-bs-scroll="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myModalLabel">Import Guru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('teacher.import') }}" method="post" data-request="ajax"
                    data-success-callback="{{ route('teacher') }}" enctype="multipart/form-data">
                    <div class="modal-body">

                        <div class="alert alert-info">
                            <strong><i class="mdi mdi-information-outline"></i> Cara Import:</strong>
                            <ol class="mb-0 mt-2">
                                <li>Download dan isi template Excel</li>
                                <li>Isi kolom <code>ID Jabatan</code> sesuai dengan daftar pada sheet <code>Jabatan</code></li>
                                <li>Upload Excel file di bawah</li>
                                <li>Klik Import</li>
                            </ol>
                        </div>

                        <div class="form-group mb-3">
                            <a href="{{ route('teacher.exportTemplate') }}" target="_blank"
                                class="btn btn-rounded shadow btn-outline-success btn-sm"><i class="fa fa-download"></i>
                                Download Template Import</a>
                        </div>
                        <div class="form-group">
                            <label for="">File <span class="text-danger">*</span></label>
                            <input type="file" name="file" id="input-file-now" class="dropify" accept=".xlsx, .xls, .csv"/>
                            <p class="text-muted small">Keterangan : Upload file dengan format (.xlx, .xlsx, .csv).</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary waves-effect"
                            data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-primary waves-effect wafes-primary mx-1" type="submit"><i
                                class="fa fa-upload"></i> Import</button>
                    </div>
                </form>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->

    @push('scripts')
    <script>
    $(document).ready(function() {
        // Initialize Dropify on page load
        var drEvent = $('#input-file-now').dropify();
        
        // Reinitialize Dropify when modal is shown
        $('#myModal').on('shown.bs.modal', function () {
            // Destroy existing instance if any
            if ($('#input-file-now').data('dropify')) {
                $('#input-file-now').dropify('destroy');
            }
            // Reinitialize
            $('#input-file-now').dropify();
        });
        
        // Reset Dropify when modal is hidden
        $('#myModal').on('hidden.bs.modal', function () {
            if ($('#input-file-now').data('dropify')) {
                var dropify = $('#input-file-now').data('dropify');
                dropify.resetPreview();
                dropify.clearElement();
            }
        });
    });
    </script>
    @endpush
