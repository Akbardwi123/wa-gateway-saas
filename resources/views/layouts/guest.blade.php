<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'WABlast') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --wa-green: #25D366;
            --wa-green-dark: #1aab52;
            --wa-green-glow: rgba(37, 211, 102, 0.12);
            --bg-dark: #0d0d0d;
            --bg-card: #141414;
            --bg-input: #1a1a1a;
            --border: rgba(255,255,255,0.08);
            --border-focus: rgba(37,211,102,0.5);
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
                radial-gradient(ellipse 50% 50% at 20% 20%, rgba(37,211,102,0.06) 0%, transparent 70%),
                radial-gradient(ellipse 40% 40% at 80% 80%, rgba(37,211,102,0.04) 0%, transparent 70%);
            pointer-events: none;
        }

        /* Logo */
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

        /* Card */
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
            background: radial-gradient(ellipse 80% 40% at 50% 0%, rgba(37,211,102,0.05) 0%, transparent 60%);
            pointer-events: none;
        }
        .auth-card > * { position: relative; }

        /* Form elements */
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
            box-shadow: 0 0 0 3px rgba(37,211,102,0.1);
        }
        .form-input::placeholder { color: var(--text-muted); }
        .form-input:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 100px #1a1a1a inset;
            -webkit-text-fill-color: var(--text-primary);
        }

        /* Error */
        .form-error {
            font-size: 12px;
            color: #f87171;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* Checkbox */
        .form-check {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            font-size: 14px;
            color: var(--text-secondary);
        }
        .form-check input[type="checkbox"] {
            width: 16px; height: 16px;
            accent-color: var(--wa-green);
            cursor: pointer;
        }

        /* Button */
        .btn-submit {
            width: 100%;
            padding: 13px;
            background: var(--wa-green);
            color: #000;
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
            box-shadow: 0 8px 24px rgba(37,211,102,0.25);
        }

        /* Links */
        .auth-link {
            color: var(--wa-green);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: opacity .2s;
        }
        .auth-link:hover { opacity: 0.8; text-decoration: underline; }

        /* Session status */
        .session-status {
            background: var(--wa-green-glow);
            border: 1px solid rgba(37,211,102,0.2);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 14px;
            color: var(--wa-green);
            margin-bottom: 20px;
        }

        /* Divider */
        .auth-divider {
            text-align: center;
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 24px;
        }
        .auth-divider a { color: var(--wa-green); font-weight: 600; text-decoration: none; }
        .auth-divider a:hover { text-decoration: underline; }

        .row-between {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        /* Back to home */
        .back-home {
            margin-top: 24px;
            text-align: center;
            font-size: 13px;
            color: var(--text-muted);
        }
        .back-home a { color: var(--text-secondary); text-decoration: none; }
        .back-home a:hover { color: var(--text-primary); }
    </style>
</head>
<body>
    <a href="{{ url('/') }}" class="auth-logo">
        <div class="auth-logo-icon">💬</div>
        WA<span>Blast</span>
    </a>

    <div class="auth-card">
        {{ $slot }}
    </div>

    <div class="back-home">
        <a href="{{ url('/') }}">← Kembali ke Beranda</a>
    </div>
</body>
</html>
