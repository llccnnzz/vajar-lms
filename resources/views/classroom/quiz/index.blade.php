@extends('layouts.ajax')

@section('breadcrumb')
<ol class="breadcrumb">
    <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
    <li class="breadcrumb-item"><a href="{{ route('classroom.home', $course) }}" data-toggle="ajax">{{ $course->classGroup->degree->degree .' ' .$course->classGroup->name .'_' .$course->subject->name }}</a></li>
    <li class="breadcrumb-item active">{{ getMenuLabel('quiz') }}</li>
</ol>
@endsection

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Daftar Quiz</h4>
                        @can('create-quiz')
                        <a href="{{ route('classroom.quiz.create', $course) }}" class="btn btn-primary waves-effect" data-toggle="ajax">
                            <i class="bx bx-plus"></i> Buat Quiz Baru
                        </a>
                        @endcan
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="quizTable" class="table align-middle datatable dt-responsive table-check nowrap"
                            style="border-collapse: collapse; border-spacing: 0 8px; width: 100%;"
                            data-url="{{ route('classroom.quiz.getData', $course) }}"
                            width="100%">
                            <thead class="table-light">
                                <tr>
                                    <th>Judul Quiz</th>
                                    <th>Tipe</th>
                                    <th>Deskripsi</th>
                                    <th>Batas Waktu</th>
                                    <th>Maksimal Percobaan</th>
                                    <th>Nilai Kelulusan</th>
                                    <th>Status</th>
                                    <th>Tanggal Mulai</th>
                                    <th>Tanggal Selesai</th>
                                    <th>Jumlah Pertanyaan</th>
                                    <th>Jumlah Percobaan</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus quiz ini? Tindakan ini tidak dapat dibatalkan.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger waves-effect" id="confirmDelete">Hapus</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Pass course ID to JavaScript (check if already exists)
    if (typeof window.courseId === 'undefined') {
        window.courseId = '{{ $course->hashid }}';
    }
</script>
<script src="{{ asset('mods/mod_quiz.js') }}"></script>
@endpush
