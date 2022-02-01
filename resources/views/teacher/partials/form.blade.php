    <!-- sample modal content -->
    <div id="myModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true"
        data-bs-scroll="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myModalLabel">Tambah Guru Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ $action }}" method="post" data-request="ajax"
                    data-success-callback="{{ route('teacher') }}" class="dropzone"
                    enctype="multipart/form-data" >
                    @csrf
                    <input type="hidden" name="status" value="1">
                    <div class="modal-body">
                        <div class="alert alert-info alert-border-left alert-dismissible fade show mb-3" role="alert">
                            <i class="mdi mdi-alert-circle-outline align-middle me-3"></i><strong>Info</strong>: Guru
                            yang telah dibuat akan otomatis aktif.
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Nomor Identitas <span class="text-danger">*</span></label>
                            <input type="text" name="identity_number" id="identity_number" class="form-control"
                                placeholder="Nomor Identitas" autocomplete="off">
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Nama Guru <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Nama Guru"
                                autocomplete="off">
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select class="form-select" id="gender" type="text" name="gender">
                                <option>Pilih..</option>
                                <option value="male">Laki-Laki</option>
                                <option value="female">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Nomor Telepon <span class="text-danger">*</span></label>
                            <input type="text" name="phone_number" id="phone_number" class="form-control" placeholder="Nomor Telephone Guru"
                                autocomplete="off">
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Email <span class="text-danger">*</span></label>
                            <input type="text" name="email" id="email" class="form-control" placeholder="Email Guru"
                                autocomplete="off">
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Tempat Lahir <span class="text-danger">*</span></label>
                            <input type="text" name="birthplace" id="birthplace" class="form-control" placeholder="Tempat Lahir Guru"
                                autocomplete="off">
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input class="form-control" type="date" value="2019-08-19" name="birthdate" id="birthdate">
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Alamat <span class="text-danger">*</span></label>
                            <input type="text" name="address" id="address" class="form-control" placeholder="Alamat Guru"
                                autocomplete="off">
                        </div>

                        <div class="form-group mb-3">
                            <label for="">Tahun Masuk <span class="text-danger">*</span></label>
                            <input type="text" name="year_of_entry" id="year_of_entry" class="form-control" placeholder="Tahun Masuk Guru"
                                autocomplete="off">
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Pendidikan Terakhir <span class="text-danger">*</span></label>
                            <input type="text" name="last_education" id="last_education" class="form-control" placeholder="Pendidikan Terakhir Guru"
                                autocomplete="off">
                        </div>
                        <div class="form-group mb-3">
                            <label for="">Foto <span class="text-danger">*</span></label>
                                <div class="fallback">
                                    <input name="picture" id="picture" type="file" multiple="multiple">
                                </div>
                                <div class="dz-message needsclick">
                                    <div class="mb-3">
                                        <i class="display-4 text-muted bx bx-cloud-upload"></i>
                                    </div>

                                    <h5>Drop files here or click to upload.</h5>
                                </div>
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
