<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 | Akses ditolak</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0f172a;
            --card: #111827;
            --accent: #06b6d4;
            --muted: #94a3b8;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at 20% 20%, rgba(6, 182, 212, 0.08), transparent 40%),
                        radial-gradient(circle at 80% 0%, rgba(14, 165, 233, 0.06), transparent 35%),
                        var(--bg);
            color: #e2e8f0;
            font-family: 'Nunito', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        .card {
            width: min(540px, 92vw);
            background: var(--card);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.35);
            position: relative;
            overflow: hidden;
        }
        .glow {
            position: absolute;
            inset: -40% auto auto -10%;
            width: 60%;
            height: 60%;
            background: radial-gradient(circle, rgba(6,182,212,0.12), transparent 60%);
            filter: blur(6px);
            pointer-events: none;
        }
        h1 {
            margin: 0 0 12px;
            font-size: 40px;
            letter-spacing: -1px;
        }
        p {
            margin: 0 0 20px;
            color: var(--muted);
            line-height: 1.6;
        }
        a.btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.12);
            color: #e2e8f0;
            text-decoration: none;
            background: linear-gradient(135deg, rgba(6,182,212,0.2), rgba(14,165,233,0.15));
            transition: transform 160ms ease, box-shadow 160ms ease, border-color 160ms ease;
        }
        a.btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 30px rgba(6, 182, 212, 0.18);
            border-color: rgba(6,182,212,0.5);
        }
        .code {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 8px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.06);
            font-weight: 700;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>
<div class="card">
    <div class="glow"></div>
    <div class="code">403</div>
    <h1>Akses ditolak</h1>
    <p>
        Maaf, Anda tidak memiliki izin untuk mengakses halaman ini.
        Jika Anda merasa ini seharusnya bisa diakses, silakan hubungi admin.
    </p>
    <a class="btn" href="{{ route('auth') }}">
        ⟵ Kembali ke halaman login
    </a>
</div>
</body>
</html>
