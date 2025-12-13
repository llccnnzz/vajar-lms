@extends('layouts.ajax')

@section('breadcrumb')
<ol class="breadcrumb">
    <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
    <li class="breadcrumb-item"><a href="{{ route('classroom.home', ['course' => hashId(getClassroomInfo()->id)]) }}"
            data-toggle="ajax">{{ getClassroomInfo()->classGroup->degree->degree .' ' .getClassroomInfo()->classGroup->name .'_' .getClassroomInfo()->subject->name }}</a>
    </li>
    <li class="breadcrumb-item active">{{ $title }}</li>
</ol>
@endsection

@section('content')

<div class="alert alert-warning d-none" id="alert-unsaved"><i class="fa fa-sync-alt fa-spin mr-3"></i> Perubahan akan otomatis di simpan dalam 5 detik.</div>
<div class="alert alert-success d-none" id="alert-saved"><i class="fa fa-check-circle mr-3"></i> Data telah disimpan.</div>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        @can('create-video-conference')
            <div class="mb-4">
                <div class="text-end">
                    <button type="button" class="btn btn-primary waves-effect waves-light me-2" data-bs-toggle="modal" data-bs-target="#calculateModal">
                        <i class="fa fa-calculator"></i> Hitung Nilai
                    </button>
                    <a href="{{ route('classroom.quiz-assessments.export', ['course' => hashId(getClassroomInfo()->id)]) }}" target="_blank" class="btn btn-light add waves-effect waves-light add-btn"><i class="fa fa-download"></i> Export Excel</a>
                </div>
            </div>
        @endcan
        <table id="dataTable" class="table align-middle datatable dt-responsive table-check nowrap" style="border-collapse: collapse; border-spacing: 0 8px; width: 100%;" data-url="{{ route('classroom.quiz-assessments.getData', ['course' => hashId(getClassroomInfo()->id)]) }}" width="100%">
            <thead class="table-light">
                <th>No</th>
                <th>Nama</th>
                <th>TTL</th>
                <th>Jenis Kelamin</th>
                <th>Nilai Pas</th>
                <th>Nilai Akhir</th>
            </thead>
        </table>
    </div><!-- end card-body -->
</div>

<!-- Calculate Modal -->
<div class="modal fade" id="calculateModal" tabindex="-1" aria-labelledby="calculateModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="calculateModalLabel">Hitung Nilai Quiz</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label mb-0">Pilih Quiz</label>
                        <div>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="selectAllQuizzes">
                                <i class="fa fa-check-double"></i> Pilih Semua
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="deselectAllQuizzes">
                                <i class="fa fa-times"></i> Hapus Semua
                            </button>
                        </div>
                    </div>
                    <div id="quizList" class="border rounded p-3" style="max-height: 300px; overflow-y: auto;">
                        <div class="text-center text-muted py-3">
                            <i class="fa fa-spinner fa-spin"></i> Loading...
                        </div>
                    </div>
                    <small class="text-muted">Pilih satu atau beberapa quiz untuk dihitung rata-ratanya</small>
                </div>
                <div class="alert alert-info mb-0">
                    <i class="fa fa-info-circle"></i> Nilai Pas akan diisi dengan rata-rata dari quiz yang dipilih untuk setiap siswa.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="calculateBtn">
                    <i class="fa fa-calculator"></i> Hitung dan Terapkan
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Embed quiz data
    const availableQuizzes = @json($quizzesData);
    
    // Embed quiz attempts data grouped by student and quiz
    const quizAttemptsData = @json($attemptsData);
</script>
@endpush
