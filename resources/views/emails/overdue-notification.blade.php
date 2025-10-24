<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Peringatan: Buku Terlambat Dikembalikan</title>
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
            background-color: #dc3545;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background-color: #f8f9fa;
            padding: 30px;
            border: 1px solid #dee2e6;
        }
        .book-info {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #dc3545;
        }
        .fine-info {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            background-color: #6c757d;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 0 0 5px 5px;
            font-size: 12px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 0;
        }
        .urgent {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>⚠️ Peringatan: Buku Terlambat Dikembalikan</h1>
    </div>

    <div class="content">
        <p>Halo <strong>{{ $student_name }}</strong>,</p>

        <p>Kami ingin mengingatkan bahwa Anda memiliki buku yang terlambat dikembalikan ke perpustakaan.</p>

        <div class="book-info">
            <h3>📚 Detail Buku</h3>
            <p><strong>Judul:</strong> {{ $book_title }}</p>
            <p><strong>Penulis:</strong> {{ $book_author }}</p>
            <p><strong>ISBN:</strong> {{ $book_isbn }}</p>
            <p><strong>Tanggal Pinjam:</strong> {{ $loan_date }}</p>
            <p><strong>Tanggal Jatuh Tempo:</strong> {{ $due_date }}</p>
        </div>

        <div class="fine-info">
            <h3>💰 Informasi Denda</h3>
            <p><strong>Terlambat:</strong> <span class="urgent">{{ $overdue_days }} hari</span></p>
            <p><strong>Denda per hari:</strong> Rp {{ number_format($fine_per_day, 0, ',', '.') }}</p>
            <p><strong>Total Denda:</strong> <span class="urgent">Rp {{ number_format($total_fine, 0, ',', '.') }}</span></p>
        </div>

        <p><strong>Silakan segera kembalikan buku ini untuk menghindari denda yang lebih besar.</strong></p>

        <p>Jika Anda memiliki pertanyaan atau kendala, silakan hubungi petugas perpustakaan.</p>

        <p>Terima kasih atas perhatiannya.</p>

        <p>Salam,<br>
        <strong>Tim Perpustakaan</strong></p>
    </div>

    <div class="footer">
        <p>Email ini dikirim secara otomatis oleh sistem perpustakaan digital.</p>
        <p>Jika Anda merasa email ini salah, silakan hubungi petugas perpustakaan.</p>
    </div>
</body>
</html>
