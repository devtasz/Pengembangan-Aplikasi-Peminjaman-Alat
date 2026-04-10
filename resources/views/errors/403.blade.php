<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: linear-gradient(160deg, #e8edf5, #dce4f0); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .box { text-align: center; padding: 40px; }
        .code { font-size: 96px; font-weight: 800; color: #3B6FE8; line-height: 1; }
        .msg { font-size: 22px; font-weight: 700; color: #111827; margin-top: 8px; }
        .sub { color: #6B7280; font-size: 14px; margin-top: 8px; }
        .btn { display: inline-block; margin-top: 24px; background: #3B6FE8; color: white; text-decoration: none; padding: 12px 28px; border-radius: 10px; font-weight: 600; font-size: 14px; }
        .btn:hover { background: #2D5DD4; }
    </style>
</head>
<body>
    <div class="box">
        <div class="code">403</div>
        <div class="msg">Akses Ditolak</div>
        <p class="sub">Anda tidak memiliki izin untuk mengakses halaman ini.</p>
        <a href="{{ route('dashboard') }}" class="btn">Kembali ke Dashboard</a>
    </div>
</body>
</html>
