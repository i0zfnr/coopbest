<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="CoopBest - sistem pengurusan koperasi untuk ahli, staff, stok, jualan, vendor, pembayaran dan saham.">
    <meta name="theme-color" content="#2563EB">
    <title>CoopBest - Sistem Pengurusan Koperasi</title>
    <style>
        :root {
            --primary: #2563EB;
            --primary-dark: #1D4ED8;
            --dark: #0F172A;
            --body: #64748B;
            --line: #E2E8F0;
            --light: #F8FAFC;
            --white: #ffffff;
            --success: #10B981;
            --radius: 8px;
            --shadow: 0 10px 35px rgba(37, 99, 235, .16);
            --container: 1180px;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            color: var(--dark);
            background: var(--white);
            line-height: 1.6;
        }
        a { color: inherit; text-decoration: none; }
        img, svg { display: block; max-width: 100%; }

        .site-header {
            position: fixed;
            inset: 0 0 auto;
            z-index: 20;
            background: rgba(255, 255, 255, .92);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(231, 231, 231, .72);
        }
        .nav {
            width: min(var(--container), calc(100% - 32px));
            height: 78px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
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
        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
            color: var(--dark);
            font-size: 15px;
            font-weight: 700;
        }
        .nav-links a:hover { color: var(--primary); }
        .nav-actions { display: flex; align-items: center; gap: 12px; }
        .button {
            min-height: 46px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 22px;
            border: 0;
            border-radius: var(--radius);
            font-weight: 800;
            cursor: pointer;
            transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
        }
        .button.primary { background: var(--primary); color: #fff; box-shadow: var(--shadow); }
        .button.primary:hover { background: var(--primary-dark); transform: translateY(-1px); }
        .button.soft { background: rgba(37, 99, 235, .08); color: var(--primary); }
        .button.soft:hover { background: rgba(37, 99, 235, .14); }

        .hero {
            position: relative;
            overflow: hidden;
            padding: 150px 0 92px;
            background:
                radial-gradient(circle at 88% 22%, rgba(19, 194, 150, .22), transparent 30%),
                linear-gradient(135deg, #2563EB 0%, #1D4ED8 58%, #0F172A 100%);
            color: #fff;
        }
        .hero::before {
            content: "";
            position: absolute;
            inset: auto -8% -28% auto;
            width: 520px;
            height: 520px;
            border-radius: 999px;
            border: 78px solid rgba(255, 255, 255, .06);
        }
        .hero-inner {
            position: relative;
            width: min(var(--container), calc(100% - 32px));
            margin: 0 auto;
            display: grid;
            grid-template-columns: minmax(0, .9fr) minmax(340px, 1fr);
            gap: 52px;
            align-items: center;
        }
        .eyebrow {
            display: inline-flex;
            width: fit-content;
            min-height: 32px;
            align-items: center;
            gap: 8px;
            padding: 0 14px;
            border-radius: 999px;
            background: rgba(255,255,255,.13);
            color: #dbeafe;
            font-size: 13px;
            font-weight: 800;
        }
        h1 {
            margin: 20px 0 18px;
            max-width: 680px;
            font-size: clamp(38px, 6vw, 64px);
            line-height: 1.08;
            letter-spacing: -.03em;
        }
        .lead {
            max-width: 620px;
            margin: 0;
            color: #e4eaff;
            font-size: 18px;
        }
        .hero-actions { display: flex; gap: 14px; flex-wrap: wrap; margin-top: 34px; }
        .hero .button.primary { background: #fff; color: var(--primary); box-shadow: 0 16px 36px rgba(0,0,0,.16); }
        .hero .button.primary:hover { background: #EFF6FF; }
        .hero .button.soft { background: rgba(255,255,255,.12); color: #fff; border: 1px solid rgba(255,255,255,.18); }
        .hero-preview {
            border: 1px solid rgba(255,255,255,.22);
            border-radius: 18px;
            padding: 14px;
            background: rgba(255,255,255,.12);
            box-shadow: 0 30px 80px rgba(3, 7, 18, .28);
        }
        .mock-browser {
            overflow: hidden;
            border-radius: 12px;
            background: #fff;
            color: var(--dark);
            min-height: 320px;
        }
        .mock-topbar {
            height: 46px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 16px;
            border-bottom: 1px solid #e5e7eb;
            background: #F8FAFC;
        }
        .mock-dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            background: #cbd5e1;
        }
        .mock-body {
            padding: 18px;
            display: grid;
            gap: 16px;
        }
        .mock-cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }
        .mock-card {
            min-height: 82px;
            padding: 14px;
            border: 1px solid #eef2f7;
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 8px 20px rgba(15, 23, 42, .06);
        }
        .mock-card span {
            display: block;
            width: 54px;
            height: 9px;
            margin-bottom: 16px;
            border-radius: 999px;
            background: #dbe4ff;
        }
        .mock-card strong {
            display: block;
            height: 18px;
            border-radius: 999px;
            background: #2563EB;
        }
        .mock-chart {
            height: 168px;
            border: 1px solid #eef2f7;
            border-radius: 12px;
            background:
                linear-gradient(#eef2f7 1px, transparent 1px) 0 0 / 100% 42px,
                linear-gradient(180deg, rgba(37, 99, 235, .16), rgba(37, 99, 235, 0));
            position: relative;
        }
        .mock-chart::before,
        .mock-chart::after {
            content: '';
            position: absolute;
            left: 28px;
            right: 28px;
            height: 54px;
            border-radius: 999px;
            border-top: 5px solid #2563EB;
            transform: skewX(-18deg);
        }
        .mock-chart::before { top: 64px; }
        .mock-chart::after {
            top: 90px;
            border-color: #86a3ff;
            opacity: .9;
        }

        .section {
            width: min(var(--container), calc(100% - 32px));
            margin: 0 auto;
            padding: 86px 0;
        }
        .section-head { max-width: 660px; margin: 0 auto 44px; text-align: center; }
        .section-head span { color: var(--primary); font-weight: 900; }
        .section-head h2 { margin: 10px 0 14px; font-size: clamp(28px, 4vw, 42px); line-height: 1.15; }
        .section-head p { margin: 0; color: var(--body); }
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
        }
        .feature {
            padding: 34px 28px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: #fff;
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }
        .feature:hover { transform: translateY(-4px); border-color: rgba(37, 99, 235, .25); box-shadow: 0 18px 45px rgba(15, 23, 42, .08); }
        .feature-icon {
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            margin-bottom: 22px;
            color: #fff;
            background: var(--primary);
        }
        .feature h3 { margin: 0 0 12px; font-size: 20px; }
        .feature p { margin: 0; color: var(--body); }

        .about {
            background: var(--light);
        }
        .about-grid {
            width: min(var(--container), calc(100% - 32px));
            margin: 0 auto;
            padding: 86px 0;
            max-width: 760px;
        }
        .about-copy span { color: var(--primary); font-weight: 900; }
        .about-copy h2 { margin: 12px 0 16px; font-size: clamp(28px, 4vw, 42px); line-height: 1.15; }
        .about-copy p { color: var(--body); margin: 0 0 18px; }
        .cta {
            width: min(var(--container), calc(100% - 32px));
            margin: 86px auto;
            padding: 48px;
            border-radius: 16px;
            background: var(--primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }
        .cta h2 { margin: 0 0 8px; font-size: clamp(26px, 4vw, 40px); }
        .cta p { margin: 0; color: #e4eaff; }
        .footer {
            padding: 26px 16px;
            border-top: 1px solid var(--line);
            color: var(--body);
            text-align: center;
            font-size: 14px;
        }

        @media (max-width: 980px) {
            .nav-links { display: none; }
            .hero-inner, .about-grid { grid-template-columns: 1fr; }
            .hero-preview { max-width: 620px; }
            .feature-grid { grid-template-columns: 1fr; }
            .cta { align-items: flex-start; flex-direction: column; }
        }
        @media (max-width: 620px) {
            .nav { height: 68px; }
            .brand-subtitle { display: none; }
            .brand-title { font-size: 19px; }
            .nav-actions .soft { display: none; }
            .button { width: 100%; }
            .nav-actions .button { width: auto; min-height: 40px; padding: 0 16px; }
            .hero { padding: 112px 0 58px; }
            .hero-inner { gap: 30px; }
            .hero-actions { flex-direction: column; }
            .section, .about-grid { padding: 58px 0; }
            .mock-cards { grid-template-columns: 1fr; }
            .cta { margin: 58px auto; padding: 28px; }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <nav class="nav" aria-label="Main navigation">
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
            <div class="nav-links">
                <a href="#features">Modul</a>
                <a href="#about">Operasi</a>
                <a href="{{ route('login') }}">Login</a>
            </div>
            <div class="nav-actions">
                <a class="button soft" href="#features">Lihat Modul</a>
                <a class="button primary" href="{{ route('login') }}">Login</a>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div class="hero-inner">
                <div>
                    <span class="eyebrow">Sistem pengurusan koperasi kolej</span>
                    <h1>Urus ahli, jualan dan kewangan koperasi dalam satu sistem.</h1>
                    <p class="lead">
                        CoopBest membantu admin, staff dan ahli mengurus import data, tempahan, stok, jualan, pembayaran vendor, saham dan dividen dengan aliran kerja yang jelas.
                    </p>
                    <div class="hero-actions">
                        <a class="button primary" href="{{ route('login') }}">Masuk Sistem</a>
                        <a class="button soft" href="#about">Lihat Operasi</a>
                    </div>
                </div>
                <div class="hero-preview" aria-label="CoopBest dashboard preview">
                    <div class="mock-browser">
                        <div class="mock-topbar">
                            <span class="mock-dot"></span>
                            <span class="mock-dot"></span>
                            <span class="mock-dot"></span>
                        </div>
                        <div class="mock-body">
                            <div class="mock-cards">
                                <div class="mock-card"><span></span><strong style="width:68%"></strong></div>
                                <div class="mock-card"><span></span><strong style="width:82%"></strong></div>
                                <div class="mock-card"><span></span><strong style="width:55%"></strong></div>
                            </div>
                            <div class="mock-chart"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="features">
            <div class="section-head">
                <span>Modul Utama</span>
                <h2>Dibina untuk kerja koperasi harian</h2>
                <p>Setiap peranan masuk ke paparan yang sesuai: ahli untuk profil dan tempahan, staff untuk operasi, admin untuk pengurusan sistem.</p>
            </div>
            <div class="feature-grid">
                <article class="feature">
                    <div class="feature-icon">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/>
                            <circle cx="9.5" cy="7" r="3.5"/>
                            <path d="M21 21v-2a3.5 3.5 0 0 0-3-3.46"/>
                            <path d="M16.5 3.4a3.5 3.5 0 0 1 0 6.8"/>
                        </svg>
                    </div>
                    <h3>Ahli dan Saham</h3>
                    <p>Import data ahli, kemaskini profil, semak syer, yuran dan dividen koperasi.</p>
                </article>
                <article class="feature">
                    <div class="feature-icon">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m21 8-9-5-9 5 9 5 9-5Z"/>
                            <path d="M3 8v8l9 5 9-5V8"/>
                            <path d="M12 13v8"/>
                        </svg>
                    </div>
                    <h3>Stok dan Jualan</h3>
                    <p>Staff boleh tambah stok, rekod jualan dan sistem akan mengurangkan kuantiti secara automatik.</p>
                </article>
                <article class="feature">
                    <div class="feature-icon">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="6.5" width="18" height="11" rx="2"/>
                            <circle cx="12" cy="12" r="2"/>
                            <path d="M7 12h.01"/>
                            <path d="M17 12h.01"/>
                        </svg>
                    </div>
                    <h3>Vendor dan Pembayaran</h3>
                    <p>Admin boleh urus vendor, kira komisen, simpan bayaran akhir dan jana laporan.</p>
                </article>
            </div>
        </section>

        <section class="about" id="about">
            <div class="about-grid">
                <div class="about-copy">
                    <span>Aliran Kerja</span>
                    <h2>Direka untuk admin, staff dan ahli koperasi.</h2>
                    <p>Dashboard menggunakan struktur peranan yang jelas supaya setiap pengguna hanya melihat fungsi yang relevan dengan tugas mereka.</p>
                </div>
            </div>
        </section>

        <section class="cta">
            <div>
                <h2>Sedia untuk masuk ke CoopBest?</h2>
                <p>Gunakan peranan anda untuk akses dashboard yang betul.</p>
            </div>
            <a class="button primary" href="{{ route('login') }}">Pergi ke Login</a>
        </section>
    </main>

    <footer class="footer">
        &copy; {{ date('Y') }} CoopBest. Sistem Pengurusan Koperasi.
    </footer>
</body>
</html>
