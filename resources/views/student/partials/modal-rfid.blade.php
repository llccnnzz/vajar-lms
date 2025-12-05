
    <!-- RFID Modal -->
    <div id="rfidModal" class="modal fade" tabindex="-1" aria-labelledby="rfidModalLabel" aria-hidden="true" data-bs-scroll="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="rfidModalLabel"><i class="mdi mdi-card-account-details me-2"></i>Tambah Kartu Siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <strong><i class="mdi mdi-information-outline"></i> Cara Menambahkan RFID:</strong>
                        <ol class="mb-0 mt-2">
                            <li>Siapkan kartu RFID dan RFID reader</li>
                            <li>Tempelkan kartu RFID pada reader</li>
                            <li>UID akan tersimpan otomatis setelah scan berhasil</li>
                        </ol>
                    </div>
                    
                    <div class="text-center my-4">
                        <i class="mdi mdi-contactless-payment" style="font-size: 80px; color: #5369f8;"></i>
                        <h5 class="mt-3">Menunggu scan kartu RFID...</h5>
                        <p class="text-muted">Tempelkan kartu pada reader</p>
                    </div>
                    
                    <div class="form-group">
                        <label for="modalUidInput" class="form-label">UID RFID</label>
                        <input type="text" class="form-control" id="modalUidInput" placeholder="Scan kartu RFID...">
                        <input type="hidden" id="rfidCsrfToken" value="{{ csrf_token() }}">
                        <small class="text-muted">UID akan muncul di sini setelah scan</small>
                    </div>
                </div>
            </div>
        </div>
    </div>