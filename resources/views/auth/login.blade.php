<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ToolLend - Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            background: linear-gradient(160deg, #e8edf5 0%, #dce4f0 40%, #cdd8ec 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        /* Top branding */
        .brand-section {
            text-align: center;
            margin-bottom: 28px;
        }
        .brand-icon {
            width: 72px;
            height: 72px;
            background: #3B6FE8;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            box-shadow: 0 8px 24px rgba(59,111,232,0.35);
        }
        .brand-icon i { font-size: 32px; color: white; }
        .brand-name {
            font-size: 32px;
            font-weight: 800;
            color: #111827;
            letter-spacing: -0.5px;
        }
        .brand-sub {
            font-size: 15px;
            color: #6B7280;
            margin-top: 4px;
        }

        /* Card */
        .login-card {
            background: white;
            border-radius: 24px;
            padding: 32px 28px 24px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 4px 32px rgba(0,0,0,0.08);
        }
        .login-card h2 {
            font-size: 22px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 24px;
        }

        /* Form */
        .form-group { margin-bottom: 18px; }
        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 8px;
        }
        .input-wrap { position: relative; }
        .input-wrap input {
            width: 100%;
            background: #F3F4F6;
            border: 2px solid transparent;
            border-radius: 12px;
            padding: 13px 16px;
            font-size: 15px;
            color: #111827;
            outline: none;
            transition: border-color 0.2s, background 0.2s;
        }
        .input-wrap input::placeholder { color: #9CA3AF; }
        .input-wrap input:focus {
            background: #EEF2FF;
            border-color: #3B6FE8;
        }
        .input-wrap input.is-invalid {
            border-color: #EF4444;
            background: #FEF2F2;
        }
        .toggle-pass {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #9CA3AF;
            cursor: pointer;
            font-size: 18px;
            padding: 0;
            line-height: 1;
        }
        .toggle-pass:hover { color: #6B7280; }

        .error-msg {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 13px;
            color: #DC2626;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-login {
            width: 100%;
            background: #3B6FE8;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s, box-shadow 0.2s;
            margin-top: 4px;
        }
        .btn-login:hover {
            background: #2D5DD4;
            box-shadow: 0 4px 16px rgba(59,111,232,0.4);
        }
        .btn-login:active { transform: scale(0.98); }

        .divider {
            border: none;
            border-top: 1px solid #F3F4F6;
            margin: 20px 0 16px;
        }
        .demo-text {
            text-align: center;
            font-size: 13px;
            color: #9CA3AF;
        }
        .demo-text strong { color: #374151; }

        .footer-text {
            margin-top: 20px;
            font-size: 12px;
            color: #9CA3AF;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="brand-section">
        <div class="brand-icon">
            <i class="bi bi-wrench-adjustable"></i>
        </div>
        <div class="brand-name">ToolLend</div>
        <div class="brand-sub">Sistem Peminjaman Alat</div>
    </div>

    <div class="login-card">
        <h2>Masuk ke Akun</h2>

        @if($errors->any())
        <div class="error-msg">
            <i class="bi bi-exclamation-circle-fill"></i>
            {{ $errors->first() }}
        </div>
        @endif

        @if(session('success'))
        <div style="background:#F0FDF4;border:1px solid #BBF7D0;border-radius:10px;padding:10px 14px;font-size:13px;color:#16A34A;margin-bottom:18px;display:flex;align-items:center;gap:8px;">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Username</label>
                <div class="input-wrap">
                    <input type="text" name="username" placeholder="Masukkan username"
                           value="{{ old('username') }}" required autofocus
                           class="{{ $errors->any() ? 'is-invalid' : '' }}">
                </div>
            </div>
            <div class="form-group">
                <label>Password</label>
                <div class="input-wrap">
                    <input type="password" name="password" id="passInput"
                           placeholder="Masukkan password" required
                           class="{{ $errors->any() ? 'is-invalid' : '' }}">
                    <button type="button" class="toggle-pass" onclick="togglePass()">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn-login">Masuk</button>
        </form>

        <hr class="divider">
        <p class="demo-text">Demo: gunakan <strong>admin</strong> / password apapun</p>
    </div>

    <p class="footer-text">© 2025/2026 SMK Rekayasa Perangkat Lunak</p>

    <script>
        function togglePass() {
            const i = document.getElementById('passInput');
            const e = document.getElementById('eyeIcon');
            if (i.type === 'password') { i.type = 'text'; e.className = 'bi bi-eye-slash'; }
            else { i.type = 'password'; e.className = 'bi bi-eye'; }
        }
    </script>
</body>
</html>
