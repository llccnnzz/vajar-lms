    <!-- sample modal content -->
    <div id="myModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true"
        data-bs-scroll="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myModalLabel">Tambah Tahun Ajaran Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ $action }}" method="post" data-request="ajax"
                    data-success-callback="{{ route('study-years') }}">
                    <div class="modal-body">
                        <div class="alert alert-info mb-3">
                            <i class="bx bx-info-circle me-1"></i>
                            <strong>Petunjuk Pengisian:</strong><br>
                            Tahun ajaran dimulai dari bulan Juli. Jika sekarang adalah bulan Juli tahun 2025 dan ingin menambahkan tahun ajaran 2025/2026, cukup isi dengan angka <strong>2025</strong> saja.
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Tahun Ajaran <span class="text-danger">*</span></label>
                            <input type="text" name="year" id="year" class="form-control" placeholder="Contoh: 2025"
                                autocomplete="off" pattern="\d{4}" maxlength="4" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 4)" title="Masukkan 4 digit angka tahun">
                            <small class="text-muted">Masukkan 4 digit angka tahun (contoh: 2025)</small>
                        </div>
                        <div class="form-group mb-3 d-none" id="statusField">
                            <label for="">Status</label>
                            <div class="form-check form-switch form-switch-lg">
                                <input type="checkbox" class="form-check-input" id="status" name="status" value="1">
                                <label class="form-check-label" for="status" id="statusLabel">Tidak Aktif</label>
                            </div>
                            <small class="text-muted">Mengaktifkan tahun ajaran ini akan menonaktifkan tahun ajaran lainnya</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary waves-effect"
                            data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-primary waves-effect wafes-primary mx-1" type="submit"><i
                                class="fa fa-paper-plane"></i> Submit</button>
                    </div>
                </form>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
