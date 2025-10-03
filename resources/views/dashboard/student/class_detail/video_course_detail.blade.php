@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('students.dashboard') }}" data-toggle="ajax">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('students.class-detail', ['course' => $course->hashid]) }}" data-toggle="ajax">Detail Kelas</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('content')
    <style>
        /* Clean Course Interface */
        .course-header {
            color: #333;
            padding: 2rem 0;
            margin-bottom: 2rem;
            border-bottom: 1px solid #e9ecef;
        }

        .course-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .course-description {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 1rem;
        }

        .course-meta {
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #666;
        }

        .video-player-container {
            position: relative;
            width: 100%;
            height: 0;
            padding-bottom: 56.25%; /* 16:9 aspect ratio */
            background: #000;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 1.5rem;
        }

        .video-player-container iframe,
        .video-player-container video,
        .video-player-container embed,
        .video-player-container object {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        .video-sidebar {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 1.5rem;
            height: fit-content;
            position: sticky;
            top: 2rem;
        }

        .video-list {
            max-height: 70vh;
            overflow-y: auto;
        }

        .video-item {
            padding: 1rem;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
        }

        .video-item:hover {
            border-color: #667eea;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.15);
        }

        .video-item.active {
            border-color: #667eea;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .video-item.active .video-title {
            color: white;
        }

        .video-item.active .video-duration {
            color: rgba(255, 255, 255, 0.8);
        }

        .video-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .video-duration {
            font-size: 0.9rem;
            color: #666;
        }

        .video-description {
            font-size: 0.9rem;
            color: #666;
            margin-top: 0.5rem;
        }

        .video-item.active .video-description {
            color: rgba(255, 255, 255, 0.8);
        }

        .progress-bar {
            height: 4px;
            background: #e9ecef;
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 1rem;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
            transition: width 0.3s ease;
        }

        .course-stats {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            padding: 1rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: #667eea;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #666;
        }

        .video-content {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .video-info h3 {
            margin-bottom: 1rem;
            color: #333;
        }

        .video-info p {
            color: #666;
            line-height: 1.6;
        }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .course-title {
                font-size: 2rem;
            }

            .course-meta {
                flex-direction: column;
                gap: 1rem;
            }

            .video-sidebar {
                position: static;
                margin-top: 2rem;
            }

            .video-list {
                max-height: 50vh;
            }
        }

        /* Custom scrollbar for video list */
        .video-list::-webkit-scrollbar {
            width: 6px;
        }

        .video-list::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .video-list::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }

        .video-list::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    </style>

    <div class="course-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h1 class="course-title">{{ $teachingMaterial->name }}</h1>
                    @if($teachingMaterial->description)
                        <p class="course-description">{{ $teachingMaterial->description }}</p>
                    @endif
                    <div class="course-meta">
                        <div class="meta-item">
                            <i class="fa fa-video"></i>
                            <span>{{ $videoCourseDetails->count() }} Video</span>
                        </div>
                        <div class="meta-item">
                            <i class="fa fa-clock-o"></i>
                            <span>Self-Paced</span>
                        </div>
                        <div class="meta-item">
                            <i class="fa fa-graduation-cap"></i>
                            <span>{{ $course->subject->name }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mb-5">
        <div class="row">
            <!-- Video Player Section -->
            <div class="col-lg-8">
                <div class="video-content">
                    @if($videoCourseDetails->count() > 0)
                        @php $firstVideo = $videoCourseDetails->first(); @endphp
                        <div class="video-player-container" id="videoPlayer">
                            <div class="video-content-wrapper">
                                {!! $firstVideo->embedded_video !!}
                            </div>
                        </div>

                        <div class="video-info">
                            <h3 id="currentVideoTitle">{{ $firstVideo->title }}</h3>
                            @if($firstVideo->description)
                                <p id="currentVideoDescription">{{ $firstVideo->description }}</p>
                            @endif
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fa fa-video fa-3x text-muted mb-3"></i>
                            <h4 class="text-muted">Belum ada video course</h4>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Video Sidebar -->
            <div class="col-lg-4">
                <div class="video-sidebar">
                    <div class="course-stats">
                        <div class="stat-item">
                            <div class="stat-number">{{ $videoCourseDetails->count() }}</div>
                            <div class="stat-label">Videos</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">0%</div>
                            <div class="stat-label">Progress</div>
                        </div>
                    </div>

                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 0%"></div>
                    </div>

                    <h5 class="mb-3">Daftar Video</h5>
                    <div class="video-list">
                        @foreach($videoCourseDetails as $index => $videoDetail)
                            <div class="video-item {{ $loop->first ? 'active' : '' }}"
                                 data-video-id="{{ $videoDetail->hashid }}"
                                 data-embedded-video="{{ $videoDetail->embedded_video }}"
                                 data-title="{{ $videoDetail->title }}"
                                 data-description="{{ $videoDetail->description }}">
                                <div class="video-title">{{ $index + 1 }}. {{ $videoDetail->title }}</div>
                                <div class="video-duration">
                                    <i class="fa fa-play-circle"></i> Video {{ $index + 1 }}
                                </div>
                                @if($videoDetail->description)
                                    <div class="video-description">{{ Str::limit($videoDetail->description, 100) }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('mods/mod_student_video_course_detail.js') }}"></script>
@endsection
