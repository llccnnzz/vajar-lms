@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('classroom.home', $course) }}" data-toggle="ajax">Classroom</a></li>
        <li class="breadcrumb-item"><a href="{{ route('classroom.quiz.index', $course) }}" data-toggle="ajax">Quiz</a></li>
        <li class="breadcrumb-item active">Detail</li>
    </ol>
@endsection

@section('content')
<style>
.accordion-header {
    position: relative;
}

.accordion-actions {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    z-index: 10;
}

.accordion-button {
    padding-right: 120px !important;
}

.accordion-actions .btn {
    margin: 0 2px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.accordion-actions .btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

/* Quiz Question Form Styling */
.option-item {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 15px;
    transition: all 0.3s ease;
}

.option-item:hover {
    background: #f1f3f4;
    border-color: #dee2e6;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.option-item .form-check {
    margin-bottom: 0;
}

.option-item .form-check-input {
    margin-top: 0.25rem;
}

.option-item .form-check-label {
    font-weight: 500;
    color: #495057;
    margin-left: 0.5rem;
}

.option-item .form-control {
    border-radius: 6px;
    border: 1px solid #ced4da;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.option-item .form-control:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.option-item .btn {
    border-radius: 6px;
    transition: all 0.2s ease;
}

.option-item .btn-outline-primary {
    border-color: #007bff;
    color: #007bff;
}

.option-item .btn-outline-primary:hover {
    background-color: #007bff;
    border-color: #007bff;
    color: white;
}

.option-item .btn-danger {
    background-color: #dc3545;
    border-color: #dc3545;
}

.option-item .btn-danger:hover {
    background-color: #c82333;
    border-color: #bd2130;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

#addOption {
    margin-top: 10px;
    border-radius: 6px;
    padding: 8px 16px;
    font-weight: 500;
}

#addOption:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
</style>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Detail Quiz</h4>
                        <div class="d-flex gap-2">
                            @can('update-quiz')
                                <a href="{{ route('classroom.quiz.edit', [$course, $quiz]) }}" class="btn btn-warning waves-effect"
                                    data-toggle="ajax">
                                    <i class="bx bx-edit"></i> Edit Quiz
                                </a>
                            @endcan
                            @can('delete-quiz')
                                <button class="btn btn-danger waves-effect" data-toggle="delete" data-id="{{ $quiz->hashid }}">
                                    <i class="bx bx-trash"></i> Hapus Quiz
                                </button>
                            @endcan
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h5>{{ $quiz->title }}</h5>
                            @if ($quiz->description)
                                <p class="text-muted">{{ $quiz->description }}</p>
                            @endif

                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <div class="mb-2">
                                        <strong>Batas Waktu:</strong>
                                        {{ $quiz->time_limit ? $quiz->time_limit . ' menit' : 'Tidak ada batas waktu' }}
                                    </div>
                                    <div class="mb-2">
                                        <strong>Maksimal Percobaan:</strong> {{ $quiz->max_attempts }}
                                    </div>
                                    <div class="mb-2">
                                        <strong>Nilai Kelulusan:</strong> {{ $quiz->passing_score }}%
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-2">
                                        <strong>Status:</strong>
                                        <span class="badge bg-{{ $quiz->is_active ? 'success' : 'danger' }}">
                                            {{ $quiz->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                        </span>
                                    </div>
                                    @if ($quiz->start_date)
                                        <div class="mb-2">
                                            <strong>Tanggal Mulai:</strong> {{ $quiz->start_date->format('d/m/Y H:i') }}
                                        </div>
                                    @endif
                                    @if ($quiz->end_date)
                                        <div class="mb-2">
                                            <strong>Tanggal Selesai:</strong> {{ $quiz->end_date->format('d/m/Y H:i') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="card-title">Statistik Quiz</h6>
                                    <div class="row">
                                        <div class="col-6">
                                            <h4 class="text-primary">{{ $quiz->questions->count() }}</h4>
                                            <small class="text-muted">Pertanyaan</small>
                                        </div>
                                        <div class="col-6">
                                            <h4 class="text-success">{{ $quiz->attempts->count() }}</h4>
                                            <small class="text-muted">Percobaan</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Questions Section -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Pertanyaan Quiz</h4>
                        <div class="d-flex gap-2">
                            @can('create-quiz-question')
                                <button class="btn btn-info waves-effect" data-bs-toggle="modal" data-bs-target="#importQuestionModal">
                                    <i class="bx bx-import"></i> Import Excel
                                </button>
                                <button class="btn btn-primary waves-effect" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                                    <i class="bx bx-plus"></i> Tambah Pertanyaan
                                </button>
                            @endcan
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if ($quiz->questions->count() > 0)
                        <div class="accordion" id="questionsAccordion">
                            @foreach ($quiz->questions as $index => $question)
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading{{ $question->id }}">
                                        <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapse{{ $question->id }}"
                                            aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                            aria-controls="collapse{{ $question->id }}">
                                            <div class="d-flex justify-content-between align-items-center w-100">
                                                <div class="d-flex align-items-center">
                                                    <div class="me-3">
                                                        <strong>Pertanyaan {{ $index + 1 }}:</strong>
                                                        <span class="text-muted">{{ Str::limit($question->question_text, 80) }}</span>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center gap-2">
                                                    <span
                                                        class="badge bg-{{ in_array($question->question_type, ['multiple_choice','multiple_select']) ? 'primary' : ($question->question_type === 'essay' ? 'warning' : 'info') }}">
                                                        @if($question->question_type === 'multiple_choice')
                                                            Pilihan Ganda
                                                        @elseif($question->question_type === 'multiple_select')
                                                            Pilihan Ganda Asosisasi
                                                        @elseif($question->question_type === 'essay')
                                                            Esai
                                                        @else
                                                            {{ ucfirst(str_replace('_', ' ', $question->question_type)) }}
                                                        @endif
                                                    </span>
                                                    <span class="badge bg-secondary me-2">{{ $question->points }} poin</span>
                                                </div>
                                            </div>
                                        </button>
                                        <div class="accordion-actions">
                                            @can('update-quiz-question')
                                                <button class="btn btn-sm btn-warning waves-effect edit-question me-2"
                                                    data-id="{{ $question->hashid }}" title="Edit Pertanyaan">
                                                    <i class="bx bx-edit"></i>
                                                </button>
                                            @endcan
                                            @can('delete-quiz-question')
                                                <button class="btn btn-sm btn-danger waves-effect"
                                                    data-toggle="delete"
                                                    data-id="{{ $question->hashid }}"
                                                    data-url="{{ route('classroom.quiz.questions.destroy', [$course, $quiz, $question]) }}"
                                                    data-callback="{{ route('classroom.quiz.show', [$course, $quiz]) }}"
                                                    title="Hapus Pertanyaan">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                            @endcan
                                        </div>
                                    </h2>
                                    <div id="collapse{{ $question->id }}"
                                        class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                                        aria-labelledby="heading{{ $question->id }}" data-bs-parent="#questionsAccordion">
                                        <div class="accordion-body">
                                            <div class="row">
                                                <div class="col-12">
                                                    @if ($question->question_image)
                                                        <div class="mb-4">
                                                            <img src="{{ asset('storages/quiz-questions/' . $question->question_image) }}"
                                                                alt="Question Image" class="img-fluid rounded" style="max-height: 300px;">
                                                        </div>
                                                    @endif

                                                    <div class="mb-4">
                                                        <h6 class="text-primary mb-2">
                                                            Pertanyaan:
                                                        </h6>
                                                        <div class="bg-light p-3 rounded">
                                                            <p class="mb-0">{{ $question->question_text }}</p>
                                                        </div>
                                                    </div>

                                                    @if ($question->question_type !== 'essay')
                                                        <div class="mb-3">
                                                            <h6 class="text-success mb-3">
                                                                <i class="bx bx-list-ul me-2"></i>Opsi Jawaban:
                                                            </h6>
                                                            <div class="row">
                                                                @foreach ($question->options as $optionIndex => $option)
                                                                    <div class="col-md-6 mb-2">
                                                                        <div class="card border-{{ $option->is_correct ? 'success' : 'light' }}">
                                                                            <div class="card-body p-3">
                                                                                <div class="d-flex align-items-center">
                                                                                    <div class="me-3">
                                                                                        <span class="badge bg-{{ $option->is_correct ? 'success' : 'secondary' }} rounded-circle">
                                                                                            {{ chr(65 + $optionIndex) }}
                                                                                        </span>
                                                                                    </div>
                                                                                    <div class="flex-grow-1">
                                                                                        @if ($option->option_image)
                                                                                            <img src="{{ asset('storages/quiz-options/' . $option->option_image) }}"
                                                                                                alt="Option Image" class="me-2 mb-2"
                                                                                                style="max-height: 40px; max-width: 60px; object-fit: cover;">
                                                                                        @endif
                                                                                        <span class="{{ $option->is_correct ? 'fw-bold text-success' : '' }}">
                                                                                            {{ $option->option_text }}
                                                                                        </span>
                                                                                    </div>
                                                                                    @if ($option->is_correct)
                                                                                        <div class="ms-2">
                                                                                            <i class="bx bx-check-circle text-success fs-5"></i>
                                                                                        </div>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bx bx-question-mark display-4 text-muted"></i>
                            <h5 class="mt-3 text-muted">Belum ada pertanyaan</h5>
                            <p class="text-muted">Tambahkan pertanyaan pertama untuk quiz ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Attempts Section -->
    @if ($quiz->attempts->count() > 0)
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Percobaan Siswa</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Siswa</th>
                                        <th>Status</th>
                                        <th>Skor</th>
                                        <th>Persentase</th>
                                        <th>Tanggal Mulai</th>
                                        <th>Tanggal Submit</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($quiz->attempts as $index => $attempt)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $attempt->student->name }}</td>
                                            <td>
                                                <span
                                                    class="badge bg-{{ $attempt->status === 'completed' ? 'success' : ($attempt->status === 'in_progress' ? 'warning' : 'danger') }}">
                                                    {{ ucfirst($attempt->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $attempt->score ?? '-' }}</td>
                                            <td>{{ $attempt->percentage ? $attempt->percentage . '%' : '-' }}</td>
                                            <td>{{ $attempt->started_at ? $attempt->started_at->format('d/m/Y H:i') : '-' }}
                                            </td>
                                            <td>{{ $attempt->submitted_at ? $attempt->submitted_at->format('d/m/Y H:i') : '-' }}
                                            </td>
                                            <td>
                                                @if($attempt->status === 'completed')
                                                    <a href="{{ route('classroom.quiz.attempt.detail', [$course, $quiz, $attempt]) }}"
                                                       class="btn btn-sm btn-info waves-effect" data-toggle="ajax">
                                                        <i class="bx bx-show"></i> Lihat Detail
                                                    </a>
                                                @else
                                                    <span class="text-muted">Belum selesai</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    </div>

    <!-- Add Question Modal -->
    <div class="modal fade" id="addQuestionModal" tabindex="-1" aria-labelledby="addQuestionModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addQuestionModalLabel">Tambah Pertanyaan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addQuestionForm" action="{{ route('classroom.quiz.questions.store', [$course, $quiz]) }}" method="POST"
                    data-request="ajax" data-success-callback="{{ route('classroom.quiz.show', [$course, $quiz]) }}"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="form-group mb-3">
                            <label for="question_type">Tipe Pertanyaan <span class="text-danger">*</span></label>
                            <select class="form-control" id="question_type" name="question_type" required>
                                <option value="">Pilih Tipe Pertanyaan</option>
                                <option value="multiple_choice" {{ old('question_type') == 'multiple_choice' ? 'selected' : '' }}>Pilihan Ganda</option>
                                <option value="multiple_select" {{ old('question_type') == 'multiple_select' ? 'selected' : '' }}>Pilihan Ganda Asosisasi</option>
                                <option value="essay" {{ old('question_type') == 'essay' ? 'selected' : '' }}>Esai</option>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="question_text">Teks Pertanyaan</label>
                            <textarea class="form-control" id="question_text" name="question_text" rows="3"
                                placeholder="Masukkan teks pertanyaan" autocomplete="off">{{ old('question_text') }}</textarea>
                        </div>

                        <div class="form-group mb-3">
                            <label for="question_image">Gambar Pertanyaan</label>
                            <input type="file" class="form-control" id="question_image" name="question_image"
                                accept="image/*">
                        </div>

                        <div class="form-group mb-3">
                            <label for="points">Nilai Poin <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="points" name="points" value="{{ old('points', 1) }}"
                                min="0.01" step="0.01" placeholder="Masukkan nilai poin" autocomplete="off" required>
                        </div>

                        <div id="optionsContainer" style="display: none;">
                            <div class="form-group mb-4">
                                <label class="form-label fw-bold text-dark mb-3">
                                    <i class="bx bx-list-ul me-2"></i>Opsi Jawaban
                                </label>
                                <div id="optionsList" class="mb-3">
                                    <!-- Options will be added dynamically -->
                                </div>
                                <div class="text-center">
                                    <button type="button" class="btn btn-outline-primary" id="addOption">
                                        <i class="bx bx-plus me-2"></i>Tambah Opsi
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary waves-effect">Simpan Pertanyaan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Question Modal -->
    <div class="modal fade" id="editQuestionModal" tabindex="-1" aria-labelledby="editQuestionModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editQuestionModalLabel">Edit Pertanyaan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editQuestionForm" action="" method="POST"
                    data-request="ajax" data-success-callback="{{ route('classroom.quiz.show', [$course, $quiz]) }}"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="form-group mb-3">
                            <label for="edit_question_type">Tipe Pertanyaan <span class="text-danger">*</span></label>
                            <select class="form-control" id="edit_question_type" name="question_type" required>
                                <option value="">Pilih Tipe Pertanyaan</option>
                                <option value="multiple_choice">Pilihan Ganda</option>
                                <option value="multiple_select">Pilihan Ganda Asosisasi</option>
                                <option value="essay">Esai</option>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="edit_question_text">Teks Pertanyaan</label>
                            <textarea class="form-control" id="edit_question_text" name="question_text" rows="3"
                                placeholder="Masukkan teks pertanyaan" autocomplete="off"></textarea>
                        </div>

                        <div class="form-group mb-3">
                            <label for="edit_question_image">Gambar Pertanyaan</label>
                            <input type="file" class="form-control" id="edit_question_image" name="question_image"
                                accept="image/*">
                            <div id="edit_current_image" class="mt-2" style="display: none;">
                                <img id="edit_image_preview" src="" alt="Current Image" class="img-fluid" style="max-height: 150px;">
                                <p class="text-muted small mt-1">Gambar saat ini</p>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="edit_points">Nilai Poin <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="edit_points" name="points" value="1"
                                min="0.01" step="0.01" placeholder="Masukkan nilai poin" autocomplete="off" required>
                        </div>

                        <div id="edit_optionsContainer" style="display: none;">
                            <div class="form-group mb-4">
                                <label class="form-label fw-bold text-dark mb-3">
                                    <i class="bx bx-list-ul me-2"></i>Opsi Jawaban
                                </label>
                                <div id="edit_optionsList" class="mb-3">
                                    <!-- Options will be added dynamically -->
                                </div>
                                <div class="text-center">
                                    <button type="button" class="btn btn-outline-primary" id="edit_addOption">
                                        <i class="bx bx-plus me-2"></i>Tambah Opsi
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="edit_is_active" name="is_active" value="1">
                                <label class="form-check-label" for="edit_is_active">
                                    Pertanyaan Aktif
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary waves-effect">Update Pertanyaan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Import Question Modal -->
    <div class="modal fade" id="importQuestionModal" tabindex="-1" aria-labelledby="importQuestionModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importQuestionModalLabel">Import Pertanyaan dari Excel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="importQuestionForm" action="{{ route('classroom.quiz.questions.import', [$course, $quiz]) }}" method="POST"
                    data-request="ajax" data-success-callback="{{ route('classroom.quiz.show', [$course, $quiz]) }}"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <h6><i class="bx bx-info-circle me-2"></i>Petunjuk Import:</h6>
                            <ul class="mb-0">
                                <li>Download template Excel terlebih dahulu</li>
                                <li>Isi data sesuai format template</li>
                                <li>Upload file Excel yang sudah diisi</li>
                                <li>Maksimal ukuran file: 10MB</li>
                            </ul>
                        </div>

                        <div class="form-group mb-3">
                            <label for="" class="d-block">1. Download Template Excel</label>
                            <a href="{{ route('classroom.quiz.questions.import-template', [$course, $quiz]) }}"
                                 class="btn btn-success btn-sm waves-effect">
                                  <i class="bx bx-download me-2"></i>Download Template Excel
                              </a>
                        </div>

                        <div class="form-group mb-3">
                            <label for="import_file" class="form-label">2. Masukkan File Excel (yang sudah diisi) <span class="text-danger">*</span></label>
                            <input type="file" class="form-control" id="import_file" name="import_file"
                                   accept=".xlsx,.xls" required>
                            <div class="form-text">Format yang didukung: .xlsx, .xls (Maksimal 10MB)</div>
                        </div>

                        <div class="alert alert-warning">
                            <h6><i class="bx bx-error me-2"></i>Format Template:</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Kolom Wajib:</strong>
                                    <ul class="mb-0">
                                        <li>Tipe Pertanyaan (Pilihan Ganda/Esai)</li>
                                        <li>Teks Pertanyaan</li>
                                        <li>Poin</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <strong>Untuk Pilihan Ganda:</strong>
                                    <ul class="mb-0">
                                        <li>Opsi A, B, C, D</li>
                                        <li>Jawaban Benar (A/B/C/D)</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary waves-effect">
                            <i class="bx bx-import me-2"></i>Import Pertanyaan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
