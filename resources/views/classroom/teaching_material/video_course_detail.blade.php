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
                                                data-id="{{ $videoDetail->hashid }}">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                        @endcan
                                        @can('delete-teaching-materials')
                                            <button class="btn btn-outline-danger waves-effect waves-light"
                                                data-toggle="delete"
                                                data-callback="{{ route('classroom.teaching-materials.video-course-detail', ['course' => hashId(getClassroomInfo()->id), 'teachingMaterial' => $teachingMaterial->hashid]) }}"
                                                data-id="{{ $videoDetail->hashid }}">
                                                <i class="fa fa-trash"></i>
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
                            <label for="orderIndex" class="form-label">Urutan <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('order_index') is-invalid @enderror" id="orderIndex" name="order_index" min="0"
                                value="{{ old('order_index', 0) }}">
                            @error('order_index')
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
@endsection
