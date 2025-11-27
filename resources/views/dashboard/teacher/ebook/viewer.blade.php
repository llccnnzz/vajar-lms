<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $ebook->title }} - E-Book Viewer</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet">
    <style>
        body { margin: 0; padding: 0; overflow: hidden; background: #2b3940; }
        .viewer-header {
            background: #1e272e;
            color: white;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        .viewer-container {
            width: 100%;
            height: calc(100vh - 60px);
            background: #2b3940;
        }
        iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
        .expiry-warning {
            background: #f39c12;
            padding: 5px 15px;
            border-radius: 4px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="viewer-header">
        <div>
            <h5 class="mb-0">
                <i class="mdi mdi-book-open-page-variant"></i> {{ $ebook->title }}
            </h5>
            <small class="text-muted">{{ $ebook->author }}</small>
        </div>
        <div class="d-flex align-items-center gap-3">
            @php
                $daysLeft = now()->diffInDays($access->expiry_date, false);
            @endphp
            @if($daysLeft >= 0 && $daysLeft <= 3)
                <div class="expiry-warning">
                    <i class="mdi mdi-alert"></i> Akses berakhir dalam {{ $daysLeft }} hari
                </div>
            @endif
            <button onclick="window.close()" class="btn btn-sm btn-secondary">
                <i class="mdi mdi-close"></i> Tutup
            </button>
        </div>
    </div>

    <div class="viewer-container">
        <iframe src="{{ route('teacher.ebook.stream', $access->hashid) }}" title="E-Book Viewer"></iframe>
    </div>

    <script src="{{ asset('assets/libs/jquery/jquery.min.js') }}"></script>
    <script>
        // Check access periodically (every 5 minutes)
        setInterval(function() {
            $.get('{{ route('teacher.ebook.check-access', $access->hashid) }}', function(response) {
                if (!response.access) {
                    alert('Akses Anda telah berakhir');
                    window.close();
                }
            });
        }, 300000); // 5 minutes
    </script>
</body>
</html>
