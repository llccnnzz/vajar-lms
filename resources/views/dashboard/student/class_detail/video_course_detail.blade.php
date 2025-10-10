@extends('layouts.ajax')

@section('breadcrumb')
    <ol class="breadcrumb">
        <li class="breadcrumb-item">{{ getSetting('web_name') }}</li>
        <li class="breadcrumb-item"><a href="{{ route('students.dashboard') }}" data-toggle="ajax">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('students.class-detail', ['course' => $course->hashid]) }}"
                data-toggle="ajax">Detail Kelas</a></li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('content')
    <meta name="user-id" content="{{ Auth::id() }}">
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
            padding-bottom: 56.25%;
            /* 16:9 aspect ratio */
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
            border-radius: 8px;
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
            position: relative;
        }

        .video-item .video-status-icon {
            position: absolute;
            top: 1rem;
            right: 1rem;
            font-size: 1.2rem;
        }

        .video-item:hover {
            border-color: #5156be;
            box-shadow: 0 2px 8px rgba(81, 86, 190, 0.15);
        }

        .video-item.active {
            border: 1px solid #5156be;
            background: #5156be;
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

        .video-item.completed {
            border: 1px solid #e9ecef;
            background: white;
        }

        .video-item.completed .video-title {
            color: #333;
        }

        .video-item.completed .video-duration {
            color: #666;
        }

        .video-item.completed .video-description {
            color: #666;
        }

        /* Active video takes priority over completed style */
        .video-item.active.completed {
            border: 1px solid #5156be;
            background: #5156be;
        }

        .video-item.active.completed .video-title {
            color: white;
        }

        .video-item.active.completed .video-duration {
            color: rgba(255, 255, 255, 0.8);
        }

        .video-item.active.completed .video-description {
            color: rgba(255, 255, 255, 0.8);
        }

        .video-item.locked {
            opacity: 0.6;
            cursor: not-allowed !important;
            background: #f8f9fa;
            border-color: #e9ecef;
            user-select: none;
        }

        .video-item.locked:hover {
            border-color: #e9ecef;
            box-shadow: none;
            transform: none;
        }

        .video-item.locked .video-title {
            color: #999;
        }

        .video-item.locked .video-duration {
            color: #999;
        }

        .video-item.locked .video-description {
            color: #999;
        }

        .video-progress {
            margin-top: 0.5rem;
        }

        .video-progress .progress {
            height: 4px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 2px;
        }

        .video-progress .progress-bar {
            border-radius: 2px;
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
            background: #5156be;
            border-radius: 2px;
            transition: width 0.3s ease;
        }

        .course-stats {
            flex-direction: row;
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            padding: 1rem;
            background: white;
            border-radius: 8px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: #5156be;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #666;
        }

        /* .video-content {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        } */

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
            justify-content: between;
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
            background: #5156be;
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

        /* Progress Detail Styles */
        .progress-detail {
            border: 1px solid #e9ecef;
            border-radius: 8px;
        }

        .progress-detail .card-header {
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
        }

        .progress-detail .card-header .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.8rem;
        }

        .progress-detail .card-header .btn:disabled {
            opacity: 0.6;
        }

        .progress-stat {
            padding: 0.5rem;
        }

        .progress-stat .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .progress-stat .stat-label {
            font-size: 0.8rem;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .video-progress-list {
            max-height: 300px;
            overflow-y: auto;
        }

        .video-progress-item {
            border-bottom: 1px solid #f0f0f0;
            transition: background-color 0.2s ease;
        }

        .video-progress-item:last-child {
            border-bottom: none;
        }

        .video-progress-item:hover {
            background-color: #f8f9fa;
        }

        .video-progress-item.completed {
            background-color: #f8fff8;
        }

        .video-progress-item.completed:hover {
            background-color: #f0fff0;
        }

        .video-title-small {
            font-size: 0.9rem;
            font-weight: 500;
            color: #333;
            margin-bottom: 0.25rem;
        }

        .progress-icon {
            width: 20px;
            text-align: center;
        }

        .progress-status .badge {
            font-size: 0.7rem;
            padding: 0.25rem 0.5rem;
        }

        /* Custom scrollbar for progress list */
        .video-progress-list::-webkit-scrollbar {
            width: 4px;
        }

        .video-progress-list::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 2px;
        }

        .video-progress-list::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 2px;
        }

        .video-progress-list::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    </style>

    <div class="course-header">
        <div class="row">
            <div class="col-12">
                <h1 class="course-title">{{ $teachingMaterial->name }}</h1>
                @if ($teachingMaterial->description)
                    <p class="course-description">{{ $teachingMaterial->description }}</p>
                @endif
                <div class="course-meta">
                    <div class="meta-item">
                        <i class="fa fa-video"></i>
                        <span>{{ $videoCourseDetails->count() }} Video</span>
                    </div>
                    <div class="meta-item">
                        <i class="fa fa-graduation-cap"></i>
                        <span>{{ $course->subject->name }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-5" data-course-id="{{ $course->hashid }}" data-teaching-material-id="{{ $teachingMaterial->hashid }}">
        <!-- Video Player Section -->
        <div class="col-lg-8">
            <!-- Video Player Card -->
            <div class="video-content card mb-4">
                <div class="card-body">
                    @if ($videoCourseDetails->count() > 0)
                        @php $firstVideo = $videoCourseDetails->first(); @endphp
                        <div class="video-player-container" id="videoPlayer">
                            <div class="video-content-wrapper">
                                {!! $firstVideo->embedded_video !!}
                            </div>
                        </div>

                        <div class="video-info">
                            <h3 id="currentVideoTitle">{{ $firstVideo->title }}</h3>
                            @if ($firstVideo->description)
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

            <!-- Discussion Forum Card -->
            @if ($videoCourseDetails->count() > 0)
                <div class="discussion-forum" id="discussionForum">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fa fa-comments"></i> Diskusi Video
                                <span class="badge bg-primary ms-2" id="discussionCount">0</span>
                            </h5>
                        </div>
                        <div class="card-body">
                            <!-- Add Discussion Form -->
                            <div class="mb-4">
                                <form id="discussionForm" class="discussion-form">
                                    <div class="mb-3">
                                        <textarea class="form-control" id="discussionContent" name="content" rows="3"
                                            placeholder="Tulis komentar atau pertanyaan Anda..." maxlength="1000"></textarea>
                                        <div class="form-text">
                                            <span id="charCount">0</span>/1000 karakter
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary" id="submitDiscussion">
                                            <i class="fa fa-paper-plane"></i> Kirim Komentar
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- Discussions List -->
                            <div id="discussionsList" class="discussions-list">
                                <!-- Discussions will be loaded here -->
                            </div>

                            <!-- Loading indicator -->
                            <div id="discussionsLoading" class="text-center py-3" style="display: none;">
                                <div class="spinner-border spinner-border-sm" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <span class="ms-2">Memuat diskusi...</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Video Sidebar -->
        <div class="col-lg-4">
            <div class="video-sidebar">
                    <div class="course-stats card">
                        <div class="stat-item">
                            <div class="stat-number">{{ $videoCourseDetails->count() }}</div>
                            <div class="stat-label">Videos</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number" id="overallProgress">{{ $overallProgress }}%</div>
                            <div class="stat-label">Progress</div>
                        </div>
                    </div>

                    <div class="progress-bar">
                        <div class="progress-fill" id="progressBar" style="width: {{ $overallProgress }}%"></div>
                    </div>

                <!-- Progress Detail Section -->
                <div class="progress-detail card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="fa fa-chart-line"></i> Progress Detail
                        </h6>
                        <button class="btn btn-sm btn-outline-primary" id="refreshProgressBtn" title="Refresh Progress">
                            <i class="fa fa-refresh"></i>
                        </button>
                    </div>
                    <div class="card-body">
                        @php
                            $totalVideos = $videoCourseDetails->count();
                            $watchedVideos = collect($videoProgress)->where('is_watched', true)->count();
                            $unwatchedVideos = $totalVideos - $watchedVideos;
                        @endphp

                        <div class="row text-center">
                            <div class="col-4">
                                <div class="progress-stat">
                                    <div class="stat-number text-success">{{ $watchedVideos }}</div>
                                    <div class="stat-label">Selesai</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="progress-stat">
                                    <div class="stat-number text-warning">{{ $unwatchedVideos }}</div>
                                    <div class="stat-label">Belum</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="progress-stat">
                                    <div class="stat-number text-primary">{{ $totalVideos }}</div>
                                    <div class="stat-label">Total</div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-3">

                        <!-- Video Progress List -->
                        <div class="video-progress-list">
                            <h6 class="mb-2">Status Video:</h6>
                            @foreach ($videoCourseDetails as $index => $videoDetail)
                                @php
                                    $progress = $videoProgress[$videoDetail->id] ?? null;
                                    $isWatched = $progress ? $progress->is_watched : false;
                                    $watchedAt = $progress ? $progress->watched_at : null;
                                @endphp
                                <div class="video-progress-item d-flex justify-content-between align-items-center py-2 {{ $isWatched ? 'completed' : '' }}">
                                    <div class="d-flex align-items-center">
                                        <div class="progress-icon me-2">
                                            @if($isWatched)
                                                <i class="fa fa-check-circle text-success"></i>
                                            @else
                                                <i class="fa fa-circle text-muted"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="video-title-small">{{ $index + 1 }}. {{ Str::limit($videoDetail->title, 30) }}</div>
                                            @if($isWatched && $watchedAt)
                                                <small class="text-muted">
                                                    <i class="fa fa-clock"></i>
                                                    Selesai: {{ $watchedAt->format('d/m/Y H:i') }}
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="progress-status">
                                        @if($isWatched)
                                            <span class="badge bg-success">Selesai</span>
                                        @else
                                            <span class="badge bg-secondary">Belum</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <h5 class="mb-3">Daftar Video</h5>
                <div class="video-list">
                    @foreach ($videoCourseDetails as $index => $videoDetail)
                        @php
                            $progress = $videoProgress[$videoDetail->id] ?? null;
                            $isWatched = $progress ? $progress->is_watched : false;

                            // Check if video is unlocked
                            // First video is always unlocked
                            // Other videos are unlocked only if previous video is watched
                            $isUnlocked = true;
                            if ($index > 0) {
                                $previousVideo = $videoCourseDetails[$index - 1];
                                $previousProgress = $videoProgress[$previousVideo->id] ?? null;
                                $isUnlocked = $previousProgress && $previousProgress->is_watched;
                            }
                        @endphp
                        <div class="video-item {{ $loop->first ? 'active' : '' }} {{ $isWatched ? 'completed' : '' }} {{ !$isUnlocked ? 'locked' : '' }}"
                            data-video-id="{{ $videoDetail->hashid }}"
                            data-embedded-video="{{ $videoDetail->embedded_video }}"
                            data-title="{{ $videoDetail->title }}"
                            data-description="{{ $videoDetail->description }}"
                            data-locked="{{ !$isUnlocked ? 'true' : 'false' }}">
                            @if($isWatched)
                                <i class="fa fa-check-circle text-success video-status-icon"></i>
                            @elseif(!$isUnlocked)
                                <i class="fa fa-lock text-muted video-status-icon"></i>
                            @endif
                            <div class="video-title">
                                {{ $index + 1 }}. {{ $videoDetail->title }}
                            </div>
                            <div class="video-duration">
                                <i class="fa fa-play-circle"></i> Video {{ $index + 1 }}
                                @if(!$isUnlocked)
                                    <span class="text-muted"> - Terkunci</span>
                                @endif
                            </div>
                            @if ($videoDetail->description)
                                <div class="video-description">{{ Str::limit($videoDetail->description, 100) }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
