<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Pengguna Tidak Aktif - E-Learning App</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #dc3545;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .content {
            background-color: #ffffff;
            padding: 20px;
            border: 1px solid #e9ecef;
            border-radius: 8px;
        }
        .summary {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .user-list {
            margin: 15px 0;
        }
        .user-item {
            background-color: #f8f9fa;
            padding: 10px;
            margin: 5px 0;
            border-left: 4px solid #dc3545;
            border-radius: 4px;
        }
        .user-name {
            font-weight: bold;
            color: #dc3545;
        }
        .user-email {
            color: #6c757d;
            font-size: 14px;
        }
        .last-activity {
            color: #6c757d;
            font-size: 12px;
        }
        .button {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 4px;
            margin: 20px 0;
        }
        .footer {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
            font-size: 12px;
            color: #6c757d;
        }
        .no-users {
            text-align: center;
            color: #28a745;
            font-style: italic;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>E-Learning App</h1>
        <h2>Laporan Pengguna Tidak Aktif</h2>
    </div>

    <div class="content">
        <p>Halo Admin,</p>

        <p>Berikut adalah laporan pengguna yang tidak aktif selama <strong>{{ $inactiveDays }} hari</strong> terakhir:</p>

        <div class="summary">
            <h3>Ringkasan Laporan</h3>
            <p><strong>Total Pengguna Tidak Aktif:</strong> {{ $totalInactiveUsers }}</p>
            <p><strong>Guru Tidak Aktif:</strong> {{ $inactiveTeachers->count() }}</p>
            <p><strong>Siswa Tidak Aktif:</strong> {{ $inactiveStudents->count() }}</p>
        </div>

        @if($inactiveTeachers->count() > 0)
            <h3>Guru Tidak Aktif ({{ $inactiveTeachers->count() }} orang)</h3>
            <div class="user-list">
                @foreach($inactiveTeachers as $teacher)
                    <div class="user-item">
                        <div class="user-name">{{ $teacher->name }}</div>
                        <div class="user-email">{{ $teacher->email }}</div>
                        @if($teacher->last_activity_at)
                            <div class="last-activity">
                                Terakhir aktivitas: {{ \Carbon\Carbon::parse($teacher->last_activity_at)->format('d F Y H:i') }}
                            </div>
                        @else
                            <div class="last-activity">Belum pernah login</div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        @if($inactiveStudents->count() > 0)
            <h3>Siswa Tidak Aktif ({{ $inactiveStudents->count() }} orang)</h3>
            <div class="user-list">
                @foreach($inactiveStudents as $student)
                    <div class="user-item">
                        <div class="user-name">{{ $student->name }}</div>
                        <div class="user-email">{{ $student->email }}</div>
                        @if($student->last_activity_at)
                            <div class="last-activity">
                                Terakhir aktivitas: {{ \Carbon\Carbon::parse($student->last_activity_at)->format('d F Y H:i') }}
                            </div>
                        @else
                            <div class="last-activity">Belum pernah login</div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        @if($totalInactiveUsers == 0)
            <div class="no-users">
                <p>✅ Tidak ada pengguna yang tidak aktif pada periode ini.</p>
            </div>
        @else
            <p><strong>Rekomendasi:</strong></p>
            <ul>
                <li>Hubungi guru/siswa yang tidak aktif untuk mengetahui kendala mereka</li>
                <li>Periksa apakah ada masalah teknis dengan sistem login</li>
                <li>Pertimbangkan untuk mengirim pengingat tambahan</li>
            </ul>

            <p>Silakan klik tombol di bawah ini untuk mengakses dashboard admin:</p>
            <a href="{{ $adminDashboardUrl }}" class="button">Buka Dashboard Admin</a>
        @endif

        <p>Laporan ini dikirim secara otomatis oleh sistem E-Learning App.</p>
    </div>

    <div class="footer">
        <p>Email ini dikirim secara otomatis oleh sistem E-Learning App pada {{ \Carbon\Carbon::now()->format('d F Y H:i') }} WIB.</p>
    </div>
</body>
</html>
