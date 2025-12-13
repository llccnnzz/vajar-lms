<!-- sample modal content -->
<div id="myModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true"
    data-bs-scroll="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="teaching-material-modal-title">Tambah Bahan Ajar Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ $action }}" id="teaching-material-form" method="post" enctype="multipart/form-data"
                data-success-callback="{{ route('classroom.teaching-materials', ['course' => hashId(getClassroomInfo()->id)]) }}">
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="type">Jenis / Format <span class="text-danger">*</span></label>
                        <select name="type" id="type" class="form-control">
                            <option value="">Pilih Jenis Bahan Ajar</option>
                            <option value="file">File</option>
                            <option value="image">Gambar</option>
                            <option value="video">Video</option>
                            <option value="audio">Audio</option>
                            <option value="youtube">Link YouTube</option>
                            <option value="article">Link Artikel</option>
                            <option value="video_course">Video Course</option>
                        </select>
                        <span class="text-danger small error-message" data-error="type"></span>
                    </div>
                    <div class="form-group mb-3 attachment"> </div>
                    <div class="form-group mb-3">
                        <label for="name">Nama Bahan Ajar <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="name" placeholder="Nama Bahan Ajar"
                            autocomplete="off">
                        <span class="text-danger small error-message" data-error="name"></span>
                    </div>
                    <div class="form-group mb-3">
                        <label for="core-competence">Kompetensi Inti (KI) <span class="text-danger">*</span></label>
                        <select name="core_competence_id" class="form-control" id="core-competence">
                            <option value="">Pilih Kompetensi Inti</option>
                            @foreach ($coreCompetences as $item)
                                <option value="{{ $item->id }}">{{ '(' . $item->code . ') - ' . $item->name }}</option>
                            @endforeach
                        </select>
                        <span class="text-danger small error-message" data-error="core_competence_id"></span>
                    </div>
                    <div class="form-group mb-3">
                        <label for="basic-competence">Kompetensi Dasar (KD) <span class="text-danger">*</span></label>
                        <select name="basic_competence_id" class="form-control" id="basic-competence">
                            <option value="">Pilih Kompetensi Dasar</option>
                            @foreach ($basicCompetences as $basicCompetence)
                                <option value="{{ $basicCompetence->id }}"
                                    data-ki="{{ $basicCompetence->core_competence_id }}">
                                    ({{ $basicCompetence->coreCompetence->code }}.{{ $basicCompetence->code }})
                                    {{ $basicCompetence->name }}
                                </option>
                            @endforeach
                        </select>
                        <span class="text-danger small error-message" data-error="basic_competence_id"></span>
                    </div>
                    <div class="form-group mb-3 attachment-link">
                        <label for="attachment-link" id="attachment-link-label">Lampiran <span
                                class="text-danger">*</span></label>
                        <textarea name="attachment_item" class="form-control" id="attachment-link" rows="3"
                            placeholder="Masukkan Tautan Lampiran"></textarea>
                        <small class="text-muted d-none" id="embed-video-help">Paste kode embed dari YouTube (klik Share
                            > Embed pada video YouTube)</small>
                        <span class="text-danger small error-message" data-error="attachment_item"></span>
                    </div>
                    <div class="form-group mb-3 attachment-media d-none">
                        <label for="attachment-media">Lampiran <span class="text-danger">*</span></label>
                        <input type="file" name="attachment_item"
                            class="form-control custom-dropify-error-message dropify" id="attachment-media" accept=""
                            data-allowed-file-types="" />
                        <span class="text-danger small error-message" data-error="attachment_item"></span>
                    </div>
                    <div class="form-group mb-3">
                        <label for="description">Keterangan </label>
                        <textarea name="description" class="form-control" id="description" cols="30"
                            rows="3"></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label for="">Share Bahan Ajar ? </label>
                        <div class="form-check form-switch form-switch-md mb-3" dir="ltr">
                            <input type="checkbox" class="form-check-input" id="share-material" name="is_share">
                            <label class="form-check-label" for="share-material"></label>
                        </div>
                        <small>Bahan Ajar yang Anda bagikan
                            apakah akan langsung dishare ke siswa ?</small>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between align-items-center">
                    <div id="upload-progress-info" class="opacity-0">
                        <div class="d-flex align-items-center gap-2">
                            <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                            <div class="d-flex flex-column">
                                <div>
                                    <span id="upload-percentage" class="fw-bold text-primary">0%</span>
                                    <span id="upload-status" class="text-muted ms-1">Uploading...</span>
                                </div>
                                <div id="upload-size-info" class="text-muted small">
                                    <span id="upload-loaded">0 MB</span> / <span id="upload-total">0 MB</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <button type="button" class="btn btn-secondary waves-effect"
                            data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-primary waves-effect wafes-primary mx-1" type="submit"><i
                                class="fa fa-paper-plane"></i> Submit</button>
                    </div>
                </div>
            </form>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->