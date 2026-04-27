<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login - {{ config('app.name', 'WABlast') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Admin uses Purple/Indigo theme instead of WA Green */
            --wa-green: #6366f1; /* Changed to Indigo */
            --wa-green-dark: #4f46e5;
            --wa-green-glow: rgba(99, 102, 241, 0.12);
            --bg-dark: #0d0d0d;
            --bg-card: #141414;
            --bg-input: #1a1a1a;
            --border: rgba(255,255,255,0.08);
            --border-focus: rgba(99, 102, 241, 0.5);
            --text-primary: #f5f5f5;
            --text-secondary: #a0a0a0;
            --text-muted: #555;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-dark);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 50% 50% at 20% 20%, rgba(99, 102, 241, 0.06) 0%, transparent 70%),
                radial-gradient(ellipse 40% 40% at 80% 80%, rgba(99, 102, 241, 0.04) 0%, transparent 70%);
            pointer-events: none;
        }

        .auth-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: 900;
            color: var(--text-primary);
            text-decoration: none;
            margin-bottom: 32px;
        }
        .auth-logo-icon {
            width: 40px; height: 40px;
            background: var(--wa-green);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
        }
        .auth-logo span { color: var(--wa-green); }

        .auth-card {
            width: 100%;
            max-width: 440px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 32px 64px rgba(0,0,0,0.5);
            position: relative;
        }
        .auth-card::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 20px;
            background: radial-gradient(ellipse 80% 40% at 50% 0%, rgba(99, 102, 241, 0.05) 0%, transparent 60%);
            pointer-events: none;
        }
        .auth-card > * { position: relative; }

        .form-group { margin-bottom: 20px; }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 8px;
            letter-spacing: 0.3px;
        }
        .form-input {
            width: 100%;
            padding: 12px 16px;
            background: var(--bg-input);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text-primary);
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-input:focus {
            border-color: var(--border-focus);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }
        .form-error {
            font-size: 12px;
            color: #f87171;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .btn-submit {
            width: 100%;
            padding: 13px;
            background: var(--wa-green);
            color: white;
            font-weight: 700;
            font-size: 15px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: all .2s;
            margin-top: 8px;
        }
        .btn-submit:hover {
            background: var(--wa-green-dark);
            transform: translateY(-1px);
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #f87171;
            padding: 12px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .admin-badge {
            position: absolute;
            top: -12px;
            right: 30px;
            background: linear-gradient(135deg, #ef4444, #f59e0b);
            color: white;
            font-size: 11px;
            font-weight: 800;
            padding: 4px 12px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }
    </style>
</head>
<body>
    <div class="auth-logo">
        <div class="auth-logo-icon">🛡️</div>
        WA<span>Gateway</span>
    </div>

    <div class="auth-card">
        <div class="admin-badge">Admin Portal</div>
        <h2 style="font-size:22px;font-weight:800;margin-bottom:6px;">Login Administrator</h2>
        <p style="font-size:14px;color:var(--text-secondary);margin-bottom:28px;">Akses khusus staf internal.</p>

        @if ($errors->any())
            <div class="alert-error">
                ⚠ {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login') }}">
            @csrf
            <div class="form-group">
                <label class="form-label" for="email">Admin Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="form-input">
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input id="password" type="password" name="password" required class="form-input">
            </div>

            <button type="submit" class="btn-submit">Login ke Dashboard Admin →</button>
        </form>
    </div>
</body>
</html>
