@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('classroom.home', ['course' => hashId(getClassroomInfo()->id)]) }}"
                data-toggle="ajax">{{ getClassroomInfo()->classGroup->degree->degree . ' ' . getClassroomInfo()->classGroup->name . '_' . getClassroomInfo()->subject->name }}</a>
        </li>
        <li class="breadcrumb-item"><a
                href="{{ route('classroom.teaching-materials', ['course' => hashId(getClassroomInfo()->id)]) }}"
                data-toggle="ajax">Bahan Ajar</a>
        </li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('content')
    <meta name="user-id" content="{{ Auth::id() }}">
    <meta name="user-role" content="{{ Auth::user()->userable ? (Auth::user()->userable instanceof \App\Models\Teacher ? 'Guru' : 'Siswa') : 'User' }}">
    <style>
        /* Responsive Video Container */
        .video-container {
            position: relative;
            width: 100%;
            height: 0;
            padding-bottom: 56.25%;
            /* 16:9 aspect ratio */
            overflow: hidden;
        }

        .video-container iframe,
        .video-container video,
        .video-container embed,
        .video-container object {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        /* Ensure embedded videos are responsive */
        .embed-responsive {
            position: relative;
            display: block;
            width: 100%;
            padding: 0;
            overflow: hidden;
        }

        .embed-responsive-16by9 {
            padding-bottom: 56.25%;
        }

        .embed-responsive iframe,
        .embed-responsive embed,
        .embed-responsive object,
        .embed-responsive video {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        /* Card responsive adjustments */
        .card {
            overflow: hidden;
        }

        .card-body {
            overflow: hidden;
        }

        /* Mobile responsiveness */
        @media (max-width: 768px) {
            .video-container {
                padding-bottom: 60%;
                /* Slightly taller on mobile */
            }
        }

        /* Discussion Forum Styles */
        .discussion-forum {
            margin-top: 2rem;
        }

        .discussion-item {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            background: white;
        }

        .discussion-item.pinned {
            border-color: #ffc107;
            background: #fff8e1;
        }

        .discussion-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .discussion-user {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .discussion-user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #667eea;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 0.8rem;
        }

        .discussion-user-info {
            display: flex;
            flex-direction: column;
        }

        .discussion-user-name {
            font-weight: 600;
            font-size: 0.9rem;
            color: #333;
        }

        .discussion-user-role {
            font-size: 0.8rem;
            color: #666;
        }

        .discussion-actions {
            display: flex;
            gap: 0.5rem;
        }

        .discussion-actions .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.8rem;
        }

        .discussion-content {
            margin-bottom: 0.5rem;
            line-height: 1.5;
        }

        .discussion-meta {
            font-size: 0.8rem;
            color: #666;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }

        .discussion-replies {
            margin-top: 1rem;
            padding-left: 2rem;
            border-left: 2px solid #e9ecef;
        }

        .discussion-reply {
            margin-bottom: 0.5rem;
            padding: 0.5rem;
            background: #f8f9fa;
            border-radius: 4px;
        }

        .discussion-reply .discussion-user-avatar {
            width: 24px;
            height: 24px;
            font-size: 0.7rem;
        }

        .discussion-reply .discussion-user-name {
            font-size: 0.8rem;
        }

        .discussion-reply .discussion-content {
            font-size: 0.9rem;
        }

        .discussion-reply .discussion-meta {
            font-size: 0.7rem;
        }

        .reply-form {
            margin-top: 1rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .reply-form textarea {
            font-size: 0.9rem;
        }

        .reply-form .btn {
            padding: 0.25rem 0.75rem;
            font-size: 0.8rem;
        }

        .discussion-empty {
            text-align: center;
            padding: 2rem;
            color: #666;
        }

        .discussion-empty i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        /* Student Progress Summary Styles */
        .stat-card {
            padding: 1rem;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            background: white;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }

        .stat-card .stat-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stat-card .stat-label {
            font-size: 0.9rem;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        #studentProgressTable {
            font-size: 0.9rem;
        }

        #studentProgressTable th {
            font-weight: 600;
            border-top: none;
        }

        .progress-bar {
            height: 8px;
            border-radius: 4px;
            background-color: #e9ecef;
        }

        .progress-bar .progress-bar-fill {
            height: 100%;
            border-radius: 4px;
            transition: width 0.3s ease;
        }

        .student-status {
            padding: 0.25rem 0.5rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .status-completed {
            background-color: #d4edda;
            color: #155724;
        }

        .status-in-progress {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-not-started {
            background-color: #f8d7da;
            color: #721c24;
        }

        .refresh-btn {
            transition: all 0.3s ease;
        }

        .refresh-btn:hover {
            transform: rotate(180deg);
        }

        .refresh-btn:disabled {
            opacity: 0.6;
            transform: none;
        }

        .btn-group .btn {
            margin-left: 0.25rem;
        }

        .btn-group .btn:first-child {
            margin-left: 0;
        }

        #exportProgressExcelBtn {
            transition: all 0.3s ease;
        }

        #exportProgressExcelBtn:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        #exportProgressExcelBtn:disabled {
            opacity: 0.6;
            transform: none;
            box-shadow: none;
        }
    </style>
    <div class="card shadow-sm mb-3">
        <div class="card-header">
            <h5 class="card-title mb-0">{{ $teachingMaterial->name }}</h5>
            <p class="text-muted mb-0">{{ $teachingMaterial->description }}</p>
        </div>
        <div class="card-body">
            @can('create-teaching-materials')
                <div class="mb-4">
                    <div class="text-end">
                        <button class="btn btn-primary add-video-btn" data-bs-toggle="modal" data-bs-target="#videoModal">
                            <i class="fa fa-plus"></i> Tambah Video
                        </button>
                    </div>
                </div>
            @endcan

            <div class="row" id="video-course-list">
                @foreach ($videoCourseDetails as $index => $videoDetail)
                    <div class="col-md-6 mb-4" data-video-id="{{ $videoDetail->hashid }}">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">{{ $index + 1 }}. {{ $videoDetail->title }}</h6>
                                @canany(['update-teaching-materials', 'delete-teaching-materials'])
                                    <div class="btn-group btn-group-sm">
                                        @can('update-teaching-materials')
                                            <button class="btn btn-outline-primary edit-video-btn"
                                                data-id="{{ $videoDetail->hashid }}"
                                                data-order-index="{{ $videoDetail->order_index }}">
                                                <i class="fa fa-edit"></i>
                                                Edit
                                            </button>
                                        @endcan
                                        <button class="btn btn-outline-info discussion-video-btn"
                                            data-id="{{ $videoDetail->hashid }}"
                                            data-title="{{ $videoDetail->title }}">
                                            <i class="fa fa-comments"></i>
                                            Diskusi
                                        </button>
                                        @can('delete-teaching-materials')
                                            <button class="btn btn-outline-danger waves-effect waves-light"
                                                data-toggle="delete"
                                                data-callback="{{ route('classroom.teaching-materials.video-course-detail', ['course' => hashId(getClassroomInfo()->id), 'teachingMaterial' => $teachingMaterial->hashid]) }}"
                                                data-id="{{ $videoDetail->hashid }}">
                                                <i class="fa fa-trash"></i>
                                                Hapus
                                            </button>
                                        @endcan
                                    </div>
                                @endcanany
                            </div>
                            <div class="card-body">
                                <div class="video-container mb-3">
                                    <div class="embed-responsive embed-responsive-16by9">
                                        {!! $videoDetail->embedded_video !!}
                                    </div>
                                </div>
                                @if ($videoDetail->description)
                                    <p class="text-muted">{{ $videoDetail->description }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($videoCourseDetails->isEmpty())
                <div class="text-center py-5">
                    <i class="fa fa-video fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada video course</h5>
                    <p class="text-muted">Klik tombol "Tambah Video" untuk menambahkan video pertama</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Student Progress Summary Section -->
    @if ($videoCourseDetails->count() > 0)
        <div class="card shadow-sm mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fa fa-users"></i> Ringkasan Progress Siswa
                </h5>
                <div class="btn-group">
                    <button class="btn btn-sm btn-outline-primary" id="refreshStudentProgressBtn" title="Refresh Progress Siswa">
                        <i class="fa fa-refresh"></i> Refresh
                    </button>
                    <button class="btn btn-sm btn-outline-success" id="exportProgressExcelBtn" title="Export ke Excel">
                        <i class="fa fa-file-excel"></i> Export Excel
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Progress Statistics -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <div class="stat-number text-primary" id="totalStudents">-</div>
                            <div class="stat-label">Total Siswa</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <div class="stat-number text-success" id="completedStudents">-</div>
                            <div class="stat-label">Selesai</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <div class="stat-number text-warning" id="inProgressStudents">-</div>
                            <div class="stat-label">Sedang Belajar</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <div class="stat-number text-danger" id="notStartedStudents">-</div>
                            <div class="stat-label">Belum Mulai</div>
                        </div>
                    </div>
                </div>

                <!-- Student Progress Table -->
                <div class="table-responsive">
                    <table class="table table-hover" id="studentProgressTable">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>Progress</th>
                                <th>Video Selesai</th>
                                <th>Terakhir Update</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="studentProgressTableBody">
                            <tr>
                                <td colspan="6" class="text-center">
                                    <div class="spinner-border spinner-border-sm" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    Memuat data progress siswa...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif


    <!-- Video Modal -->
    <div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="videoModalLabel">Tambah Video Course</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="videoForm" method="POST" data-request="ajax"
                    data-success-callback="{{ route('classroom.teaching-materials.video-course-detail', ['course' => hashId(getClassroomInfo()->id), 'teachingMaterial' => $teachingMaterial->hashid]) }}"
                    data-store-url="{{ route('classroom.teaching-materials.store-video-course-detail', ['course' => hashId(getClassroomInfo()->id), 'teachingMaterial' => $teachingMaterial->hashid]) }}"
                    data-update-url="{{ route('classroom.teaching-materials.update-video-course-detail', ['course' => hashId(getClassroomInfo()->id), 'teachingMaterial' => $teachingMaterial->hashid, 'videoCourseDetail' => 'VIDEO_ID_PLACEHOLDER']) }}"
                    data-delete-url="{{ route('classroom.teaching-materials.delete-video-course-detail', ['course' => hashId(getClassroomInfo()->id), 'teachingMaterial' => $teachingMaterial->hashid, 'videoCourseDetail' => 'VIDEO_ID_PLACEHOLDER']) }}">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="videoTitle" class="form-label">Judul Video <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="videoTitle" name="title" value="{{ old('title') }}">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="embeddedVideo" class="form-label">Embedded Video Code <span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control @error('embedded_video') is-invalid @enderror" id="embeddedVideo" name="embedded_video" rows="4"
                                placeholder="Paste embed code dari YouTube, Vimeo, atau platform video lainnya. Contoh: &lt;iframe src=&quot;https://www.youtube.com/embed/VIDEO_ID&quot;&gt;&lt;/iframe&gt;">{{ old('embedded_video') }}</textarea>
                            @error('embedded_video')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="videoDescription" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="videoDescription" name="description" rows="3">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="orderIndex" class="form-label">Urutan (Kosongi untuk urutan terakhir)</label>
                            <input type="number" class="form-control @error('order_index') is-invalid @enderror" id="orderIndex" name="order_index" min="1"
                                value="{{ old('order_index') }}">
                            @error('order_index')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="minimalMinutes" class="form-label">Minimal Durasi Tonton (Menit)</label>
                            <input type="number" class="form-control @error('minimal_minutes') is-invalid @enderror" id="minimalMinutes" name="minimal_minutes" min="1" max="999"
                                value="{{ old('minimal_minutes', 3) }}" placeholder="3">
                            <div class="form-text">
                                Minimal durasi menonton video (dalam menit) sebelum dapat melanjutkan ke video berikutnya. Default: 3 menit.
                            </div>
                            @error('minimal_minutes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Discussion Modal -->
    <div class="modal fade" id="discussionModal" tabindex="-1" aria-labelledby="discussionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="discussionModalLabel">
                        <i class="fa fa-comments"></i> Diskusi Video
                        <span class="badge bg-primary ms-2" id="modalDiscussionCount">0</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" data-course-id="{{ hashId(getClassroomInfo()->id) }}" data-teaching-material-id="{{ $teachingMaterial->hashid }}">
                    <!-- Add Discussion Form -->
                    <div class="mb-4">
                        <form id="modalDiscussionForm" class="discussion-form">
                            <div class="mb-3">
                                <label for="modalDiscussionContent" class="form-label">Tambah Diskusi</label>
                                <textarea class="form-control" id="modalDiscussionContent" name="content" rows="3"
                                    placeholder="Tulis diskusi atau pengumuman untuk siswa..." maxlength="1000"></textarea>
                                <div class="form-text">
                                    <span id="modalCharCount">0</span>/1000 karakter
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary" id="submitModalDiscussion">
                                    <i class="fa fa-paper-plane"></i> Kirim Diskusi
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Discussions List -->
                    <div id="modalDiscussionsList" class="discussions-list">
                        <!-- Discussions will be loaded here -->
                    </div>

                    <!-- Loading indicator -->
                    <div id="modalDiscussionsLoading" class="text-center py-3" style="display: none;">
                        <div class="spinner-border spinner-border-sm" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <span class="ms-2">Memuat diskusi...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
