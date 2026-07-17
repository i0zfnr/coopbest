<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Login CoopBest untuk ahli, staff dan admin koperasi.">
    <meta name="theme-color" content="#2563EB">
    <title>Login - CoopBest</title>
    <style>
        :root {
            --primary: #2563EB;
            --primary-dark: #1D4ED8;
            --dark: #0F172A;
            --body: #64748B;
            --line: #E2E8F0;
            --light: #F8FAFC;
            --white: #ffffff;
            --danger: #EF4444;
            --danger-soft: #FEF2F2;
            --success: #10B981;
            --radius: 8px;
            --shadow: 0 20px 50px rgba(9, 14, 52, .12);
        }

        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            margin: 0;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            color: var(--dark);
            background:
                radial-gradient(circle at 12% 12%, rgba(37, 99, 235, .14), transparent 28%),
                linear-gradient(180deg, #ffffff 0%, #F8FAFC 100%);
            line-height: 1.55;
        }
        a { color: inherit; text-decoration: none; }
        button, input { font: inherit; }

        .topbar {
            width: min(1180px, calc(100% - 32px));
            height: 76px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-weight: 900;
        }
        .brand-mark {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            color: #fff;
            background: var(--primary);
            box-shadow: 0 10px 22px rgba(37, 99, 235, .24);
        }
        .brand-title { display: block; font-size: 22px; line-height: 1; }
        .brand-subtitle { display: block; margin-top: 4px; color: var(--body); font-size: 12px; font-weight: 700; }
        .home-link {
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0 16px;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: #fff;
            color: var(--primary);
            font-weight: 800;
            transition: background .18s ease, border-color .18s ease;
        }
        .home-link:hover { background: rgba(48,86,211,.06); border-color: rgba(48,86,211,.25); }

        .login-wrap {
            width: min(1120px, calc(100% - 32px));
            min-height: calc(100vh - 118px);
            margin: 18px auto 24px;
            display: grid;
            grid-template-columns: minmax(0, .9fr) minmax(420px, 1fr);
            border: 1px solid var(--line);
            border-radius: 16px;
            overflow: hidden;
            background: #fff;
            box-shadow: var(--shadow);
        }
        .visual {
            position: relative;
            min-height: 620px;
            padding: 58px;
            overflow: hidden;
            color: #fff;
            background:
                radial-gradient(circle at 82% 18%, rgba(19, 194, 150, .34), transparent 26%),
                linear-gradient(135deg, #2563EB, #0F172A);
        }
        .visual::before {
            content: "";
            position: absolute;
            right: -130px;
            bottom: -160px;
            width: 420px;
            height: 420px;
            border-radius: 999px;
            border: 70px solid rgba(255,255,255,.07);
        }
        .visual-content { position: relative; z-index: 1; max-width: 440px; }
        .visual h1 {
            margin: 18px 0 16px;
            font-size: clamp(34px, 5vw, 52px);
            line-height: 1.08;
            letter-spacing: -.03em;
        }
        .visual p { margin: 0; color: #e4eaff; font-size: 17px; }
        .visual-image {
            position: relative;
            z-index: 1;
            margin-top: 42px;
            border: 1px solid rgba(255,255,255,.18);
            border-radius: 14px;
            padding: 12px;
            background: rgba(255,255,255,.12);
            box-shadow: 0 28px 70px rgba(3,7,18,.28);
        }
        .login-mock {
            overflow: hidden;
            border-radius: 10px;
            background: #fff;
            color: var(--dark);
        }
        .login-mock-top {
            height: 42px;
            border-bottom: 1px solid #e5e7eb;
            background: #F8FAFC;
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 0 14px;
        }
        .login-mock-dot {
            width: 9px;
            height: 9px;
            border-radius: 999px;
            background: #cbd5e1;
        }
        .login-mock-body {
            padding: 16px;
            display: grid;
            gap: 12px;
        }
        .login-mock-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .login-mock-card {
            min-height: 80px;
            padding: 14px;
            border: 1px solid #eef2f7;
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 8px 20px rgba(15, 23, 42, .06);
        }
        .login-mock-card span,
        .login-mock-line {
            display: block;
            height: 10px;
            border-radius: 999px;
            background: #dbe4ff;
        }
        .login-mock-card span { width: 58%; margin-bottom: 18px; }
        .login-mock-card strong {
            display: block;
            width: 76%;
            height: 18px;
            border-radius: 999px;
            background: #2563EB;
        }
        .login-mock-chart {
            height: 126px;
            border: 1px solid #eef2f7;
            border-radius: 10px;
            background:
                linear-gradient(#eef2f7 1px, transparent 1px) 0 0 / 100% 32px,
                linear-gradient(180deg, rgba(37, 99, 235, .14), transparent);
            position: relative;
        }
        .login-mock-chart::before {
            content: '';
            position: absolute;
            left: 26px;
            right: 26px;
            top: 70px;
            border-top: 5px solid #2563EB;
            border-radius: 999px;
            transform: skewX(-18deg);
        }
        .visual-stats {
            position: relative;
            z-index: 1;
            margin-top: 22px;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }
        .visual-stat {
            padding: 16px;
            border: 1px solid rgba(255,255,255,.18);
            border-radius: 10px;
            background: rgba(255,255,255,.11);
        }
        .visual-stat strong { display: block; font-size: 22px; }
        .visual-stat span { color: #dbeafe; font-size: 12px; font-weight: 800; }

        .login-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 56px;
        }
        .login-card {
            width: 100%;
            max-width: 430px;
        }
        .kicker {
            color: var(--primary);
            font-weight: 900;
            font-size: 14px;
        }
        .login-card h2 {
            margin: 10px 0 8px;
            font-size: 34px;
            line-height: 1.15;
            letter-spacing: -.025em;
        }
        .subcopy { margin: 0 0 28px; color: var(--body); }

        .alert {
            margin-bottom: 18px;
            padding: 13px 14px;
            border-radius: var(--radius);
            border: 1px solid #fda29b;
            background: var(--danger-soft);
            color: var(--danger);
            font-weight: 800;
            font-size: 14px;
        }
        .alert.success {
            border-color: rgba(19, 194, 150, .35);
            background: rgba(19, 194, 150, .08);
            color: #078467;
        }
        .form-group { margin-bottom: 18px; }
        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 850;
        }
        .label-hint { color: var(--body); font-size: 12px; font-weight: 600; }
        input {
            width: 100%;
            height: 48px;
            border: 1px solid #CBD5E1;
            border-radius: var(--radius);
            background: #fff;
            color: var(--dark);
            padding: 0 14px;
            outline: none;
            transition: border-color .18s ease, box-shadow .18s ease;
        }
        input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(48,86,211,.11);
        }
        input::placeholder { color: #94A3B8; }

        .role-tabs {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 5px;
            padding: 5px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: var(--light);
        }
        .role-tabs input {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
            pointer-events: none;
        }
        .role-tab {
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            border-radius: 8px;
            color: var(--body);
            font-weight: 900;
            cursor: pointer;
        }
        .role-tabs input:checked + .role-tab {
            background: var(--primary);
            color: #fff;
            box-shadow: 0 10px 22px rgba(37,99,235,.24);
        }
        .role-tabs input:focus-visible + .role-tab { outline: 2px solid var(--primary); outline-offset: 2px; }

        .form-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-top: 6px;
            color: var(--body);
            font-size: 14px;
        }
        .checkline {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin: 0;
            color: var(--body);
            font-weight: 700;
        }
        .checkline input {
            width: 17px;
            height: 17px;
            padding: 0;
            accent-color: var(--primary);
        }
        .form-row a { color: var(--primary); font-weight: 800; }

        .submit {
            width: 100%;
            height: 48px;
            margin-top: 26px;
            border: 0;
            border-radius: var(--radius);
            background: var(--primary);
            color: #fff;
            font-weight: 900;
            cursor: pointer;
            transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
        }
        .submit:hover { background: var(--primary-dark); transform: translateY(-1px); box-shadow: var(--shadow); }
        .submit:disabled { opacity: .65; cursor: progress; transform: none; }

        .help {
            margin-top: 26px;
            padding: 18px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: #fcfcff;
            display: grid;
            gap: 10px;
            color: var(--body);
            font-size: 13px;
        }
        .help-row { display: flex; align-items: center; gap: 10px; }
        .badge {
            min-width: 64px;
            min-height: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            background: rgba(37,99,235,.09);
            color: var(--primary);
            font-size: 11px;
            font-weight: 900;
        }
        .badge.staff { background: rgba(19,194,150,.10); color: #078467; }
        .badge.admin { background: rgba(217,45,32,.08); color: #b42318; }

        @media (max-width: 980px) {
            .login-wrap { grid-template-columns: 1fr; }
            .visual { display: none; }
            .login-panel { min-height: calc(100vh - 118px); }
        }
        @media (max-width: 560px) {
            .topbar { height: 68px; }
            .brand-subtitle { display: none; }
            .brand-title { font-size: 19px; }
            .home-link { min-height: 38px; padding: 0 12px; font-size: 13px; }
            .login-wrap {
                width: 100%;
                min-height: calc(100vh - 68px);
                margin: 0;
                border: 0;
                border-radius: 0;
            }
            .login-panel { padding: 34px 18px; align-items: flex-start; }
            .login-card h2 { font-size: 28px; }
            .role-tab { font-size: 13px; }
            .form-row { align-items: flex-start; flex-direction: column; }
            input { font-size: 16px; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <a class="brand" href="{{ url('/') }}">
            <span class="brand-mark" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 10h16"/>
                    <path d="M6 10V8l6-4 6 4v2"/>
                    <path d="M7 10v8"/>
                    <path d="M12 10v8"/>
                    <path d="M17 10v8"/>
                    <path d="M4 18h16"/>
                </svg>
            </span>
            <span>
                <span class="brand-title">CoopBest</span>
                <span class="brand-subtitle">Koperasi Dashboard</span>
            </span>
        </a>
        <a class="home-link" href="{{ url('/') }}">Back to homepage</a>
    </header>

    <main class="login-wrap">
        <section class="visual" aria-label="CoopBest overview">
            <div class="visual-content">
                <span class="kicker" style="color:#dbeafe">Secure Role Access</span>
                <h1>Masuk mengikut peranan koperasi anda.</h1>
                <p>Student, staff dan admin menggunakan akses berasingan supaya dashboard kekal kemas dan fokus kepada tugas masing-masing.</p>
            </div>
            <div class="visual-image">
                <div class="login-mock">
                    <div class="login-mock-top">
                        <span class="login-mock-dot"></span>
                        <span class="login-mock-dot"></span>
                        <span class="login-mock-dot"></span>
                    </div>
                    <div class="login-mock-body">
                        <div class="login-mock-row">
                            <div class="login-mock-card"><span></span><strong></strong></div>
                            <div class="login-mock-card"><span></span><strong style="width:58%"></strong></div>
                        </div>
                        <div class="login-mock-chart"></div>
                    </div>
                </div>
            </div>
            <div class="visual-stats">
                <div class="visual-stat"><strong>3</strong><span>Role Login</span></div>
                <div class="visual-stat"><strong>7+</strong><span>Modul</span></div>
                <div class="visual-stat"><strong>24/7</strong><span>Akses</span></div>
            </div>
        </section>

        <section class="login-panel" aria-label="Login form">
            <div class="login-card">
                <span class="kicker">Welcome Back</span>
                <h2>Sign in to CoopBest</h2>
                <p class="subcopy">Pilih peranan dan masukkan maklumat login anda.</p>

                @if ($errors->any())
                    <div class="alert" role="alert">{{ $errors->first() }}</div>
                @endif

                @if (session('status'))
                    <div class="alert success" role="status">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" id="login-form" autocomplete="off">
                    @csrf

                    <div class="form-group">
                        <label>
                            Account type <span class="label-hint">(select your role)</span>
                        </label>
                        <div class="role-tabs" role="radiogroup" aria-describedby="role-help" aria-label="Account type">
                            <input id="role-ahli" name="role" type="radio" value="ahli" @checked(old('role', 'ahli') === 'ahli')>
                            <label class="role-tab" for="role-ahli">Student</label>

                            <input id="role-staff" name="role" type="radio" value="staff" @checked(old('role') === 'staff')>
                            <label class="role-tab" for="role-staff">Staff</label>

                            <input id="role-admin" name="role" type="radio" value="admin" @checked(old('role') === 'admin')>
                            <label class="role-tab" for="role-admin">Admin</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="identifier">No Matrik / NRIC</label>
                        <input id="identifier" name="identifier" type="text" value="{{ old('identifier') }}" required autofocus placeholder="13DDT22F1001" autocomplete="username" inputmode="text">
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input id="password" name="password" type="password" required placeholder="Enter your password" autocomplete="current-password">
                    </div>

                    <div class="form-row">
                        <label class="checkline" for="remember">
                            <input id="remember" name="remember" type="checkbox" @checked(old('remember'))>
                            Remember me
                        </label>
                        <a href="#">Forgot password?</a>
                    </div>

                    <button class="submit" type="submit" id="login-btn">Sign in</button>
                </form>

                <div class="help" id="role-help">
                    <div class="help-row"><span class="badge">Student</span><span>No Matrik + password NRIC</span></div>
                    <div class="help-row"><span class="badge staff">Staff</span><span>NRIC + password staff12345</span></div>
                    <div class="help-row"><span class="badge admin">Admin</span><span>NRIC + password aadmin12345</span></div>
                </div>
            </div>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('login-form');
            const submitBtn = document.getElementById('login-btn');
            const roleInputs = document.querySelectorAll('input[name="role"]');
            const identifierInput = document.getElementById('identifier');
            const placeholders = {
                ahli: '13DDT22F1001',
                staff: '820101010001',
                admin: '800101010001'
            };

            function updatePlaceholder() {
                const selected = document.querySelector('input[name="role"]:checked');
                const role = selected ? selected.value : 'ahli';
                identifierInput.placeholder = placeholders[role] || placeholders.ahli;
            }

            roleInputs.forEach(function (input) {
                input.addEventListener('change', updatePlaceholder);
            });
            updatePlaceholder();

            form.addEventListener('submit', function () {
                if (form.checkValidity()) {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Signing in...';
                }
            });
        });
    </script>
</body>
</html>
