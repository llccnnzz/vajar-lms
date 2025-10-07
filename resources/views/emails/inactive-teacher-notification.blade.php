<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengingat Login - E-Learning App</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #f8f9fa;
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
    </style>
</head>
<body>
    <div class="header">
        <h1>E-Learning App</h1>
        <h2>Pengingat Login</h2>
    </div>

    <div class="content">
        <p>Halo <strong>{{ $userName }}</strong>,</p>

        <p>Kami ingin mengingatkan bahwa Anda belum melakukan login ke sistem E-Learning App selama {{ $inactiveDays }} hari terakhir.</p>

        <p>Untuk memastikan Anda tetap terhubung dengan aktivitas pembelajaran dan tidak ketinggalan informasi penting, silakan login kembali ke akun Anda.</p>

        @if($lastActivityAt)
            <p><strong>Terakhir aktivitas:</strong> {{ \Carbon\Carbon::parse($lastActivityAt)->format('d F Y H:i') }}</p>
        @else
            <p><strong>Status:</strong> Belum pernah login</p>
        @endif

        <p>Silakan klik tombol di bawah ini untuk login:</p>

        <a href="{{ $loginUrl }}" class="button">Login Sekarang</a>

        <p>Jika Anda mengalami kesulitan dalam login atau memiliki pertanyaan, silakan hubungi administrator sistem.</p>

        <p>Terima kasih atas perhatiannya.</p>
    </div>

    <div class="footer">
        <p>Email ini dikirim secara otomatis oleh sistem E-Learning App.</p>
    </div>
</body>
</html>
